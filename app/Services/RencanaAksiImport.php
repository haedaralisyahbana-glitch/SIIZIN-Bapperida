<?php

namespace App\Services;

use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

/**
 * Import data Rencana Aksi dari JSON (skema dokumen) atau file Excel
 * (format RENCANA AKSI Bapperida Kabupaten Tegal).
 *
 * Hierarki: Tujuan > Sasaran > Program > Kegiatan > Sub Kegiatan.
 * Bagian rencana_aksi/tahapan pada skema lama tidak lagi menjadi node;
 * jadwalnya digabungkan ke Sub Kegiatan induk.
 *
 * @phpstan-type ImportStats array{created: int, per_jenis: array<string, int>, skipped: int, merged: int, pengesahan: bool, judul_dokumen: ?string, instansi: ?string}
 */
class RencanaAksiImport
{
    /**
     * Kunci array anak untuk setiap jenis node (skema JSON).
     */
    protected const CHILD_KEY = [
        'Tujuan' => 'sasaran',
        'Sasaran' => 'program',
        'Program' => 'kegiatan',
        'Kegiatan' => 'sub_kegiatan',
    ];

    protected const BULAN_INDO = [
        'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
        'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
        'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
        'jan' => 1, 'feb' => 2, 'mar' => 3, 'apr' => 4, 'jun' => 6,
        'jul' => 7, 'agu' => 8, 'agt' => 8, 'ags' => 8, 'okt' => 10,
        'nov' => 11, 'des' => 12,
    ];

    /**
     * Import dari string JSON mengikuti skema dokumen Rencana Aksi.
     *
     * @return ImportStats
     */
    public function fromJson(string $json, ?int $tahun = null, bool $replace = true): array
    {
        $data = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($data)) {
            throw new \InvalidArgumentException('Format JSON tidak valid: '.json_last_error_msg());
        }

        $judul = $data['judul_dokumen'] ?? null;
        $instansi = $data['instansi'] ?? null;
        $tahun = $tahun ?? $this->inferTahun($judul) ?? (int) config('moci.tahun_aktif', 2026);

        $tujuanList = $data['tujuan'] ?? $data['nodes'] ?? $data['data'] ?? [];
        if (isset($tujuanList['nama'])) {
            $tujuanList = [$tujuanList];
        }

        $stats = $this->statsAwal($judul, $instansi);

        DB::transaction(function () use ($tujuanList, $data, $tahun, $replace, $judul, $instansi, &$stats) {
            if ($replace) {
                RencanaAksi::where('tahun', $tahun)->delete();
            }

            foreach ($tujuanList as $tujuan) {
                if (! is_array($tujuan)) {
                    $stats['skipped']++;

                    continue;
                }

                $this->simpanNodeJson($tujuan, RencanaAksi::JENIS_TUJUAN, null, $tahun, $stats);
            }

            $stats['pengesahan'] = $this->simpanPengesahan($tahun, [
                'judul_dokumen' => $judul,
                'instansi' => $instansi,
                'tempat' => $data['pengesahan']['tempat'] ?? null,
                'tanggal' => $data['pengesahan']['tanggal'] ?? null,
                'jabatan' => $data['pengesahan']['jabatan'] ?? null,
                'nama' => $data['pengesahan']['nama'] ?? null,
                'nip' => $data['pengesahan']['nip'] ?? null,
            ]);
        });

        return $stats;
    }

    /**
     * Import dari file Excel (.xlsx) format RENCANA AKSI Bapperida.
     *
     * @return ImportStats
     */
    public function fromXlsx(string $path, ?int $tahun = null, bool $replace = true): array
    {
        if (! file_exists($path)) {
            throw new \InvalidArgumentException("File tidak ditemukan pada path: {$path}");
        }

        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getSheet(0);

        $judul = $this->trimVal($sheet, 'A', 1);
        $instansi = $this->trimVal($sheet, 'A', 2);
        $tahun = $tahun ?? $this->inferTahun($judul) ?? (int) config('moci.tahun_aktif', 2026);

        $stats = $this->statsAwal($judul !== '' ? $judul : null, $instansi !== '' ? $instansi : null);

        DB::transaction(function () use ($sheet, $tahun, $replace, &$stats, $judul, $instansi) {
            if ($replace) {
                RencanaAksi::where('tahun', $tahun)->delete();
            }

            $lastDataRow = $this->parseSheet($sheet, $tahun, $stats);

            $stats['pengesahan'] = $this->simpanPengesahan($tahun, array_merge(
                ['judul_dokumen' => $judul !== '' ? $judul : null, 'instansi' => $instansi !== '' ? $instansi : null],
                $this->parseBlokTandaTangan($sheet, $lastDataRow)
            ));
        });

        return $stats;
    }

    /**
     * Parse seluruh baris data sheet Rencana Aksi.
     * Mengembalikan nomor baris data terakhir.
     *
     * @param  ImportStats  $stats
     */
    protected function parseSheet(Worksheet $sheet, int $tahun, array &$stats): int
    {
        $maxRow = (int) filter_var($sheet->getHighestRow(), FILTER_SANITIZE_NUMBER_INT) ?: 7;
        $lastDataRow = $this->cariLastDataRow($sheet, 7, $maxRow);

        $programRefs = $this->kumpulkanReferensiFormulaA($sheet, 7, $lastDataRow);

        $tujuan = null;
        $sasaranAktif = null;
        $programAktif = null;
        $kegiatanAktif = null;
        $subKegiatanAktif = null;
        $lastGNode = null;
        $gCountSejakA = 0;

        for ($r = 7; $r <= $lastDataRow; $r++) {
            $a = $this->trimVal($sheet, 'A', $r);
            $b = $this->trimVal($sheet, 'B', $r);
            $g = $this->trimVal($sheet, 'G', $r);
            $h = $this->trimVal($sheet, 'H', $r);
            $i = $this->stringIndikator($sheet, 'I', $r);
            $k = $this->trimVal($sheet, 'K', $r);
            $x = $this->trimVal($sheet, 'X', $r);

            if ($a !== '') {
                $jenis = $tujuan === null ? RencanaAksi::JENIS_TUJUAN : RencanaAksi::JENIS_SASARAN;

                $node = $this->simpanNode([
                    'parent_id' => $tujuan?->id,
                    'tahun' => $tahun,
                    'jenis' => $jenis,
                    'nama' => $a,
                    'indikator_kinerja_utama' => $b !== '' ? $b : null,
                    'target_indikator' => $i,
                    'target_tw1' => $this->floatVal($sheet, 'C', $r),
                    'target_tw2' => $this->floatVal($sheet, 'D', $r),
                    'target_tw3' => $this->floatVal($sheet, 'E', $r),
                    'target_tw4' => $this->floatVal($sheet, 'F', $r),
                    'anggaran_rp' => $this->anggaranVal($sheet, $r),
                    'penanggung_jawab' => $x !== '' ? $x : null,
                ], $stats);

                if ($jenis === RencanaAksi::JENIS_TUJUAN) {
                    $tujuan = $node;
                }
                $sasaranAktif = $node;
                $programAktif = null;
                $kegiatanAktif = null;
                $subKegiatanAktif = null;
                $lastGNode = null;
                $gCountSejakA = 0;

                continue;
            }

            if ($g !== '') {
                $gCountSejakA++;

                $jenis = $this->klasifikasiBarisG($g, $r, $gCountSejakA, $programRefs, $sheet);

                $parent = match ($jenis) {
                    RencanaAksi::JENIS_PROGRAM => $sasaranAktif,
                    RencanaAksi::JENIS_KEGIATAN => $programAktif ?? $sasaranAktif,
                    default => $kegiatanAktif ?? $programAktif ?? $sasaranAktif,
                };

                if ($parent === null) {
                    $stats['skipped']++;

                    continue;
                }

                $node = $this->simpanNode([
                    'parent_id' => $parent->id,
                    'tahun' => $tahun,
                    'jenis' => $jenis,
                    'nama' => $g,
                    'indikator' => $h !== '' ? $h : null,
                    'target_indikator' => $i,
                    'anggaran_rp' => $this->anggaranVal($sheet, $r),
                    'penanggung_jawab' => $x !== '' ? $x : null,
                ], $stats);

                if ($jenis === RencanaAksi::JENIS_PROGRAM) {
                    $programAktif = $node;
                    $kegiatanAktif = null;
                    $subKegiatanAktif = null;
                } elseif ($jenis === RencanaAksi::JENIS_KEGIATAN) {
                    $kegiatanAktif = $node;
                    $subKegiatanAktif = null;
                } else {
                    $subKegiatanAktif = $node;
                }
                $lastGNode = $node;

                continue;
            }

            if ($k !== '') {
                if ($subKegiatanAktif === null) {
                    $stats['skipped']++;

                    continue;
                }

                $this->campurJadwal($subKegiatanAktif, $this->bacaJadwal($sheet, $r));

                continue;
            }

            $anggaran = $this->anggaranVal($sheet, $r);

            if ($b !== '' || $h !== '' || $i !== null || $anggaran > 0) {
                if ($anggaran > 0) {
                    $parent = $kegiatanAktif ?? $programAktif ?? $sasaranAktif;

                    if ($parent === null) {
                        $stats['skipped']++;

                        continue;
                    }

                    $subKegiatanAktif = $this->simpanNode([
                        'parent_id' => $parent->id,
                        'tahun' => $tahun,
                        'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
                        'nama' => null,
                        'indikator' => $h !== '' ? $h : null,
                        'target_indikator' => $i,
                        'anggaran_rp' => $anggaran,
                    ], $stats);
                    $lastGNode = $subKegiatanAktif;

                    continue;
                }

                /**
                 * Baris lanjutan (merged-cell) milik node G di atasnya:
                 * duplikat indikator di-skip, indikator baru digabung.
                 */
                if ($lastGNode !== null && ($h !== '' || $i !== null)) {
                    $this->gabungIndikator($lastGNode, $h, $i);
                    $stats['merged']++;
                } else {
                    $stats['skipped']++;
                }

                continue;
            }

            $stats['skipped']++;
        }

        return $lastDataRow;
    }

    /**
     * Klasifikasi baris kolom G menjadi Program / Kegiatan / Sub Kegiatan.
     *
     * Aturan (berdasar struktur dokumen Bapperida):
     *  1. Baris G pertama setelah baris A (Sasaran) = Program.
     *  2. Baris G yang direferensikan formula J milik baris A = Program.
     *  3. Nama diawali kata "Program" = Program.
     *  4. Kolom J berisi formula (rollup) = Kegiatan.
     *  5. Selebihnya (J numerik / kosong) = Sub Kegiatan.
     *
     * @param  array<int>  $programRefs
     */
    protected function klasifikasiBarisG(string $g, int $row, int $gCount, array $programRefs, Worksheet $sheet): string
    {
        if ($gCount === 1) {
            return RencanaAksi::JENIS_PROGRAM;
        }

        if (in_array($row, $programRefs, true)) {
            return RencanaAksi::JENIS_PROGRAM;
        }

        if (str_starts_with(strtolower($g), 'program')) {
            return RencanaAksi::JENIS_PROGRAM;
        }

        $jRaw = $sheet->getCell('J'.$row)->getValue();

        if (is_string($jRaw) && str_starts_with($jRaw, '=')) {
            return RencanaAksi::JENIS_KEGIATAN;
        }

        return RencanaAksi::JENIS_SUB_KEGIATAN;
    }

    /**
     * Kumpulkan nomor baris yang direferensikan formula J pada baris A
     * (Tujuan/Sasaran) — referensi tersebut menunjuk baris Program.
     *
     * @return array<int>
     */
    protected function kumpulkanReferensiFormulaA(Worksheet $sheet, int $dari, int $sampai): array
    {
        $refs = [];

        for ($r = $dari; $r <= $sampai; $r++) {
            if ($this->trimVal($sheet, 'A', $r) === '') {
                continue;
            }

            $jRaw = $sheet->getCell('J'.$r)->getValue();
            if (! is_string($jRaw) || ! str_starts_with($jRaw, '=')) {
                continue;
            }

            if (preg_match_all('/J(\d+)/', $jRaw, $m)) {
                foreach ($m[1] as $ref) {
                    $refs[] = (int) $ref;
                }
            }

            if (preg_match_all('/SUM\(J(\d+):J(\d+)\)/i', $jRaw, $ranges)) {
                foreach ($ranges[1] as $idx => $start) {
                    for ($rr = (int) $start; $rr <= (int) $ranges[2][$idx]; $rr++) {
                        $refs[] = $rr;
                    }
                }
            }
        }

        return array_values(array_unique($refs));
    }

    /**
     * Parse blok tanda tangan (teks bebas) setelah baris data terakhir.
     *
     * @return array{tempat: ?string, tanggal: ?string, jabatan: ?string, nama: ?string, nip: ?string}
     */
    protected function parseBlokTandaTangan(Worksheet $sheet, int $lastDataRow): array
    {
        $lines = [];
        $maxScan = $lastDataRow + 20;

        for ($r = $lastDataRow + 1; $r <= $maxScan; $r++) {
            foreach (range('A', 'X') as $col) {
                $v = $this->trimVal($sheet, $col, $r);
                if ($v !== '') {
                    $lines[] = $v;

                    break;
                }
            }
        }

        $nip = null;
        $rest = [];

        foreach ($lines as $line) {
            if (preg_match('/^nip/i', $line)) {
                $nip = trim((string) preg_replace('/^nip\.?\s*/i', '', $line));

                continue;
            }
            $rest[] = $line;
        }

        $tempat = null;
        $tanggal = null;

        if (isset($rest[0]) && preg_match('/^(.+),(.+)$/', $rest[0], $m)) {
            $tempat = trim($m[1]);
            $tanggal = $this->parseTanggalIndo(trim($m[2]));
            array_shift($rest);
        }

        return [
            'tempat' => $tempat,
            'tanggal' => $tanggal,
            'jabatan' => $rest[0] ?? null,
            'nama' => $rest[1] ?? null,
            'nip' => $nip,
        ];
    }

    /**
     * Konversi teks tanggal Indonesia ("9 Januari 2026") ke format Y-m-d.
     */
    protected function parseTanggalIndo(string $teks): ?string
    {
        if (preg_match('/(\d{1,2})\s+([A-Za-z]+)[,.]?\s+(\d{4})/', $teks, $m)) {
            $bulan = self::BULAN_INDO[strtolower($m[2])] ?? null;
            if ($bulan !== null) {
                return sprintf('%04d-%02d-%02d', (int) $m[3], $bulan, (int) $m[1]);
            }
        }

        try {
            return Carbon::parse($teks)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Simpan pengesahan (update-or-create per tahun).
     *
     * @param  array{judul_dokumen: ?string, instansi: ?string, tempat: ?string, tanggal: ?string, jabatan: ?string, nama: ?string, nip: ?string}  $data
     */
    protected function simpanPengesahan(int $tahun, array $data): bool
    {
        $adaIsi = collect($data)->filter(fn ($v) => filled($v))->isNotEmpty();
        if (! $adaIsi) {
            return false;
        }

        RencanaAksiPengesahan::updateOrCreate(
            ['tahun' => $tahun],
            [
                'judul_dokumen' => $data['judul_dokumen'],
                'instansi' => $data['instansi'],
                'tempat' => $data['tempat'],
                'tanggal' => $data['tanggal'],
                'jabatan' => $data['jabatan'],
                'nama' => $data['nama'],
                'nip' => $data['nip'],
            ]
        );

        return true;
    }

    /**
     * Walker rekursif skema JSON.
     *
     * @param  ImportStats  $stats
     */
    protected function simpanNodeJson(array $data, string $jenis, ?int $parentId, int $tahun, array &$stats): RencanaAksi
    {
        $target = $data['target'] ?? [];

        $node = $this->simpanNode([
            'parent_id' => $parentId,
            'tahun' => $tahun,
            'jenis' => $jenis,
            'nama' => $this->ambilNama($data),
            'indikator_kinerja_utama' => $data['indikator_kinerja_utama'] ?? null,
            'indikator' => $data['indikator'] ?? null,
            'target_indikator' => isset($data['target_indikator']) ? (string) $data['target_indikator'] : null,
            'target_tw1' => $this->numOrNull($target['tw1'] ?? $data['target_tw1'] ?? null),
            'target_tw2' => $this->numOrNull($target['tw2'] ?? $data['target_tw2'] ?? null),
            'target_tw3' => $this->numOrNull($target['tw3'] ?? $data['target_tw3'] ?? null),
            'target_tw4' => $this->numOrNull($target['tw4'] ?? $data['target_tw4'] ?? null),
            'anggaran_rp' => (float) ($data['anggaran_rp'] ?? 0),
            'penanggung_jawab' => $data['penanggung_jawab'] ?? null,
            'jadwal_bulan' => $this->normalisasiJadwal($data['jadwal_bulan'] ?? null),
        ], $stats);

        if ($jenis === RencanaAksi::JENIS_SUB_KEGIATAN) {
            $this->mergeJadwalLegacy($node, $data);

            return $node;
        }

        $childKey = self::CHILD_KEY[$jenis] ?? null;
        if ($childKey !== null && ! empty($data[$childKey]) && is_array($data[$childKey])) {
            $childJenis = RencanaAksi::HIERARKI[$jenis];
            foreach ($data[$childKey] as $child) {
                if (is_array($child)) {
                    $this->simpanNodeJson($child, $childJenis, $node->id, $tahun, $stats);
                }
            }
        }

        return $node;
    }

    /**
     * Gabungkan jadwal bulanan dari bagian rencana_aksi/tahapan (skema lama)
     * ke node Sub Kegiatan — node tambahan tidak dibuat.
     *
     * @param  array<string, mixed>  $data
     */
    protected function mergeJadwalLegacy(RencanaAksi $subKegiatan, array $data): void
    {
        $legacyStack = array_merge(
            (array) ($data['rencana_aksi'] ?? []),
            (array) ($data['tahapan'] ?? [])
        );

        while ($legacyStack !== []) {
            $entry = array_shift($legacyStack);

            if (! is_array($entry)) {
                continue;
            }

            $this->campurJadwal($subKegiatan, $this->normalisasiJadwal($entry['jadwal_bulan'] ?? null));

            foreach (['rencana_aksi', 'tahapan'] as $nestedKey) {
                foreach ((array) ($entry[$nestedKey] ?? []) as $nested) {
                    $legacyStack[] = $nested;
                }
            }
        }
    }

    /**
     * Gabungkan (OR) jadwal 12 bulan baru ke jadwal node existing.
     *
     * @param  array<bool>|null  $jadwalBaru
     */
    protected function campurJadwal(RencanaAksi $node, ?array $jadwalBaru): void
    {
        if ($jadwalBaru === null) {
            return;
        }

        $jadwal = $node->jadwalBulanNormalized();
        $berubah = false;

        foreach ($jadwalBaru as $idx => $aktif) {
            if ($aktif && empty($jadwal[$idx])) {
                $jadwal[$idx] = true;
                $berubah = true;
            }
        }

        if ($berubah) {
            $node->jadwal_bulan = $jadwal;
            $node->save();
        }
    }

    /**
     * Ambil nama node dari variasi kunci skema JSON.
     */
    protected function ambilNama(array $data): ?string
    {
        $nama = $data['nama'] ?? $data['ringkasan_aksi'] ?? $data['deskripsi'] ?? null;

        return $nama !== null ? trim((string) $nama) : null;
    }

    /**
     * Gabungkan indikator/target dari baris lanjutan ke node induknya
     * (multi-indikator dipisah baris baru; duplikat diabaikan).
     */
    protected function gabungIndikator(RencanaAksi $node, string $indikator, ?string $target): void
    {
        $ubah = false;

        if ($indikator !== '') {
            $lines = array_filter(array_map('trim', explode("\n", (string) $node->indikator)));
            if (! in_array($indikator, $lines, true)) {
                $lines[] = $indikator;
                $node->indikator = implode("\n", $lines);
                $ubah = true;
            }
        }

        if ($target !== null && $target !== '') {
            $lines = array_filter(array_map('trim', explode("\n", (string) $node->target_indikator)));
            if (! in_array($target, $lines, true)) {
                $lines[] = $target;
                $node->target_indikator = implode("\n", $lines);
                $ubah = true;
            }
        }

        if ($ubah) {
            $node->save();
        }
    }

    /**
     * Simpan satu node + update statistik. bidang_id diisi otomatis dari
     * teks penanggung jawab bila cocok dengan tepat satu bidang.
     *
     * @param  array<string, mixed>  $attributes
     * @param  ImportStats  $stats
     */
    protected function simpanNode(array $attributes, array &$stats): RencanaAksi
    {
        $node = RencanaAksi::create($attributes);

        if (! empty($node->penanggung_jawab)) {
            $bidangId = $this->resolveBidangId($node->penanggung_jawab);
            if ($bidangId !== null) {
                $node->bidang_id = $bidangId;
                $node->save();
            }
        }

        $stats['created']++;
        $stats['per_jenis'][$node->jenis] = ($stats['per_jenis'][$node->jenis] ?? 0) + 1;

        return $node;
    }

    /**
     * Resolusi bidang_id dari teks penanggung jawab (hanya jika tepat satu cocok).
     */
    protected function resolveBidangId(string $penanggungJawab): ?int
    {
        return app(MonitoringRencanaAksiService::class)->resolveBidangIdFromPJ($penanggungJawab);
    }

    /**
     * Baca jadwal 12 bulan dari arsiran sel kolom L-W (solid non-putih).
     *
     * @return array<bool>|null
     */
    protected function bacaJadwal(Worksheet $sheet, int $row): ?array
    {
        $bulanCols = ['L', 'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W'];

        $adaIsi = false;
        $jadwal = [];

        foreach ($bulanCols as $col) {
            $filled = $this->isArsir($sheet->getCell($col.$row));
            $jadwal[] = $filled;
            $adaIsi = $adaIsi || $filled;
        }

        return $adaIsi ? $jadwal : null;
    }

    /**
     * Deteksi arsiran solid non-putih pada satu sel.
     */
    protected function isArsir(Cell $cell): bool
    {
        $fill = $cell->getStyle()->getFill();

        if ($fill === null || $fill->getFillType() !== Fill::FILL_SOLID) {
            return false;
        }

        $rgb = strtoupper((string) $fill->getStartColor()->getRGB());

        return $rgb !== '' && $rgb !== 'FFFFFF';
    }

    /**
     * Nilai teks ter-trim dari satu sel (formula dihitung nilainya).
     */
    protected function trimVal(Worksheet $sheet, string $col, int $row): string
    {
        $value = $sheet->getCell($col.$row)->getValue();

        if ($value === null) {
            return '';
        }

        if (is_string($value) && str_starts_with($value, '=')) {
            try {
                $value = $sheet->getCell($col.$row)->getCalculatedValue();
            } catch (Throwable) {
                return '';
            }
        }

        return trim((string) $value);
    }

    /**
     * Nilai kolom I (target indikator) sebagai string bebas (angka/teks campuran).
     */
    protected function stringIndikator(Worksheet $sheet, string $col, int $row): ?string
    {
        $value = trim($this->trimVal($sheet, $col, $row));

        return $value !== '' ? $value : null;
    }

    /**
     * Nilai float dari sel (null bila kosong/non-numerik).
     */
    protected function floatVal(Worksheet $sheet, string $col, int $row): ?float
    {
        $value = $this->trimVal($sheet, $col, $row);

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * Nilai anggaran (kolom J): hitung formula, fallback nilai mentah.
     */
    protected function anggaranVal(Worksheet $sheet, int $row): float
    {
        $raw = $sheet->getCell('J'.$row)->getValue();

        if ($raw === null || $raw === '') {
            return 0.0;
        }

        if (is_string($raw) && str_starts_with($raw, '=')) {
            try {
                $calc = $sheet->getCell('J'.$row)->getCalculatedValue();

                return is_numeric($calc) ? (float) $calc : 0.0;
            } catch (Throwable) {
                return 0.0;
            }
        }

        return is_numeric($raw) ? (float) $raw : 0.0;
    }

    /**
     * Cari baris data terakhir (kolom A-K terisi) — blok tanda tangan
     * dan sisa lembar kosong tidak dihitung sebagai data.
     */
    protected function cariLastDataRow(Worksheet $sheet, int $dari, int $sampai): int
    {
        $last = $dari - 1;

        for ($r = $dari; $r <= $sampai; $r++) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'] as $col) {
                if ($this->trimVal($sheet, $col, $r) !== '') {
                    $last = $r;

                    continue 2;
                }
            }
        }

        return $last;
    }

    /**
     * Normalisasi jadwal 12 bulan dari input JSON.
     *
     * @return array<bool>|null
     */
    protected function normalisasiJadwal(mixed $jadwal): ?array
    {
        if (! is_array($jadwal) || $jadwal === []) {
            return null;
        }

        $hasil = [];
        for ($i = 0; $i < 12; $i++) {
            $hasil[] = (bool) ($jadwal[$i] ?? false);
        }

        return $hasil;
    }

    protected function numOrNull(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return is_numeric($value) ? (float) $value : null;
    }

    /**
     * Inferensi tahun dari judul dokumen ("RENCANA AKSI TAHUN 2026").
     */
    protected function inferTahun(?string $judul): ?int
    {
        if ($judul && preg_match('/(19|20)\d{2}/', $judul, $m)) {
            return (int) $m[0];
        }

        return null;
    }

    /**
     * @return ImportStats
     */
    protected function statsAwal(?string $judul, ?string $instansi): array
    {
        return [
            'created' => 0,
            'per_jenis' => [],
            'skipped' => 0,
            'merged' => 0,
            'pengesahan' => false,
            'judul_dokumen' => $judul,
            'instansi' => $instansi,
        ];
    }
}

<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Ekspor Rencana Aksi ke Excel berbasis template resmi
 * (storage/app/templates/RENCANA AKSI 2026 NEW OK.xlsx).
 *
 * Template dipertahankan utuh (kop, header, gaya, grid jadwal, blok tanda
 * tangan); hanya blok data statis (baris 7-244) yang diganti pohon Rencana
 * Aksi live dari database dan blok tanda tangan digeser mengikuti data.
 */
class RencanaAksiExcelExport
{
    protected const DATA_START_ROW = 7;

    protected const SIG_TANGGAL_ROW = 246;

    protected const SIG_JABATAN_ROW = 247;

    protected const SIG_NAMA_ROW = 250;

    protected const SIG_NIP_ROW = 251;

    protected const LAST_COLUMN_INDEX = 29;

    /** @var array<string, array<string, int>> */
    protected array $rowProfiles = [];

    /** @var array<string, int> */
    protected array $jadwalStyles = [];

    /** @var array<string, int> */
    protected array $signatureStyles = [];

    /** @var array<string, string> */
    protected array $signatureDefaults = [];

    /**
     * @return array<int, string>
     */
    protected function columns(): array
    {
        return array_map(
            fn (int $index) => Coordinate::stringFromColumnIndex($index),
            range(1, self::LAST_COLUMN_INDEX)
        );
    }

    public function export(int $tahun, ?int $bidangId = null): Spreadsheet
    {
        $spreadsheet = $this->loadTemplate();
        $sheet = $spreadsheet->getActiveSheet();

        $this->captureReferences($sheet);
        $this->clearDataBlock($sheet);

        $pengesahan = RencanaAksiPengesahan::where('tahun', $tahun)->first();

        $sheet->setCellValue('A1', 'RENCANA AKSI TAHUN '.$tahun);
        $sheet->setCellValue('A2', $pengesahan?->instansi ?: config('moci.instansi.nama'));

        $nodes = $this->flattenTree($this->buildTree($tahun, $bidangId));
        $lastRow = $this->writeNodes($sheet, $nodes, $tahun);
        $this->writeSignature($sheet, $lastRow, $pengesahan);

        return $spreadsheet;
    }

    protected function loadTemplate(): Spreadsheet
    {
        $path = config('moci.template.rencana_aksi_xlsx');

        if (! is_string($path) || ! is_file($path)) {
            abort(500, 'Template Rencana Aksi (xlsx) belum tersedia di storage/app/templates.');
        }

        return IOFactory::load($path);
    }

    protected function buildTree(int $tahun, ?int $bidangId): Collection
    {
        $roots = RencanaAksi::with(['children.children.children.children.children.children'])
            ->whereNull('parent_id')
            ->where('tahun', $tahun)
            ->orderBy('id')
            ->get();

        if ($bidangId !== null && $bidang = Bidang::find($bidangId)) {
            $roots = $roots
                ->filter(fn (RencanaAksi $node) => $this->subtreeMatchesBidang($node, $bidang))
                ->values();
        }

        return $roots;
    }

    protected function subtreeMatchesBidang(RencanaAksi $node, Bidang $bidang): bool
    {
        $pj = Str::lower((string) $node->penanggung_jawab);

        if ($pj !== '' && (Str::contains($pj, Str::lower($bidang->nama)) || Str::contains($pj, Str::lower((string) $bidang->kode)))) {
            return true;
        }

        return $node->children->contains(fn (RencanaAksi $child) => $this->subtreeMatchesBidang($child, $bidang));
    }

    /**
     * Flatten pohon secara pre-order (induk sebelum anak) lengkap dengan
     * indeks anak untuk perakitan formula anggaran per induk.
     *
     * @param  Collection<int, RencanaAksi>  $roots
     * @return array<int, array{node: RencanaAksi, children: array<int>}>
     */
    protected function flattenTree(Collection $roots): array
    {
        $flat = [];

        $walk = function (RencanaAksi $node) use (&$flat, &$walk): int {
            $index = count($flat);
            $flat[$index] = ['node' => $node, 'children' => []];

            foreach ($node->children->sortBy('id')->values() as $child) {
                $flat[$index]['children'][] = $walk($child);
            }

            return $index;
        };

        foreach ($roots as $root) {
            $walk($root);
        }

        return $flat;
    }

    /**
     * @param  array<int, array{node: RencanaAksi, children: array<int>}>  $nodes
     */
    protected function writeNodes(Worksheet $sheet, array $nodes, int $tahun): int
    {
        if ($nodes === []) {
            $sheet->getCell('K'.self::DATA_START_ROW)
                ->setValue("Belum ada data Rencana Aksi Tahun {$tahun}.");

            return self::DATA_START_ROW;
        }

        $row = self::DATA_START_ROW;

        foreach ($nodes as $entry) {
            $this->writeNodeRow($sheet, $row, $entry);
            $row++;
        }

        return $row - 1;
    }

    /**
     * @param  array{node: RencanaAksi, children: array<int>}  $entry
     */
    protected function writeNodeRow(Worksheet $sheet, int $row, array $entry): void
    {
        $node = $entry['node'];
        $profile = $this->profileFor($node->jenis);

        foreach ($this->columns() as $column) {
            $cell = $sheet->getCell($column.$row);
            $cell->setValue(null);
            $cell->setXfIndex($profile[$column] ?? 0);
        }

        if (in_array($node->jenis, [RencanaAksi::JENIS_TUJUAN, RencanaAksi::JENIS_SASARAN], true)) {
            $sheet->setCellValue('A'.$row, $node->nama);
            $sheet->setCellValue('B'.$row, $node->indikator_kinerja_utama);

            foreach ([1 => 'C', 2 => 'D', 3 => 'E', 4 => 'F'] as $tw => $column) {
                $target = $node->{'target_tw'.$tw};
                if ($target !== null) {
                    $sheet->setCellValue($column.$row, (float) $target);
                }
            }

            $sheet->setCellValue('I'.$row, $node->target_indikator);
            $sheet->setCellValue('X'.$row, $node->penanggung_jawab);
        } elseif (in_array($node->jenis, [RencanaAksi::JENIS_PROGRAM, RencanaAksi::JENIS_KEGIATAN, RencanaAksi::JENIS_SUB_KEGIATAN], true)) {
            $sheet->setCellValue('G'.$row, $node->nama);
            $sheet->setCellValue('H'.$row, $node->indikator);
            $sheet->setCellValue('I'.$row, $node->target_indikator);
            $sheet->setCellValue('X'.$row, $node->penanggung_jawab);
        } else {
            $sheet->setCellValue('K'.$row, $node->nama);
            $this->writeJadwal($sheet, $row, $node);
        }

        $this->writeAnggaran($sheet, $row, $entry);
        $this->estimateRowHeight($sheet, $row, $node);
    }

    protected function writeJadwal(Worksheet $sheet, int $row, RencanaAksi $node): void
    {
        $jadwal = $node->jadwal_bulan ?? [];

        foreach (range(1, 12) as $month) {
            $marked = ! empty($jadwal[$month - 1]);
            $quarterEnd = in_array($month, [3, 6, 9, 12], true);

            $styleKey = match (true) {
                $marked && $quarterEnd => 'marked_quarter',
                $marked => 'marked',
                $quarterEnd => 'unmarked_quarter',
                default => 'unmarked',
            };

            $sheet->getCell(Coordinate::stringFromColumnIndex(11 + $month).$row)
                ->setXfIndex($this->jadwalStyles[$styleKey]);
        }
    }

    /**
     * @param  array{node: RencanaAksi, children: array<int>}  $entry
     */
    protected function writeAnggaran(Worksheet $sheet, int $row, array $entry): void
    {
        $childRows = array_map(fn (int $index) => self::DATA_START_ROW + $index, $entry['children']);

        if ($childRows !== []) {
            $sheet->setCellValue('J'.$row, '='.implode('+', array_map(fn (int $r) => 'J'.$r, $childRows)));
        } elseif ((float) $entry['node']->anggaran_rp > 0) {
            $sheet->setCellValue('J'.$row, (float) $entry['node']->anggaran_rp);
        }
    }

    protected function estimateRowHeight(Worksheet $sheet, int $row, RencanaAksi $node): void
    {
        $texts = array_filter([
            $node->nama,
            $node->indikator_kinerja_utama,
            $node->indikator,
        ], fn ($value) => is_string($value) && $value !== '');

        $maxLen = 0;
        foreach ($texts as $text) {
            $maxLen = max($maxLen, mb_strlen($text));
        }

        $lines = max(1, (int) ceil($maxLen / 45));
        $sheet->getRowDimension($row)->setRowHeight(min(15 * $lines, 120));
    }

    protected function writeSignature(Worksheet $sheet, int $lastDataRow, ?RencanaAksiPengesahan $pengesahan): void
    {
        $base = $lastDataRow + 2;

        $tempatTanggal = $pengesahan && ($pengesahan->tempat || $pengesahan->tanggal)
            ? trim(($pengesahan->tempat ?: '').', '.$pengesahan->tanggal?->translatedFormat('j F Y'))
            : $this->signatureDefaults['tempat_tanggal'];

        $this->writeSignatureCell($sheet, 'Q'.$base, $tempatTanggal, 'tanggal');
        $this->writeSignatureCell($sheet, 'Q'.($base + 1), $pengesahan?->jabatan ?: $this->signatureDefaults['jabatan'], 'jabatan');
        $this->writeSignatureCell($sheet, 'Q'.($base + 4), $pengesahan?->nama ?: $this->signatureDefaults['nama'], 'nama');

        $nip = $pengesahan?->nip ? 'NIP. '.$pengesahan->nip : $this->signatureDefaults['nip'];
        $this->writeSignatureCell($sheet, 'Q'.($base + 5), $nip, 'nip');
    }

    protected function writeSignatureCell(Worksheet $sheet, string $coordinate, ?string $value, string $styleKey): void
    {
        $cell = $sheet->getCell($coordinate);
        $cell->setValue($value !== '' && $value !== null ? $value : null);
        $cell->setXfIndex($this->signatureStyles[$styleKey]);
    }

    /**
     * Ambil profil style per jenis baris + style jadwal + tanda tangan dari
     * baris referensi template, sebelum blok data dibersihkan.
     */
    protected function captureReferences(Worksheet $sheet): void
    {
        $columns = $this->columns();

        $this->rowProfiles = [
            'sasaran' => $this->captureRowProfile($sheet, 7, $columns),
            'program' => $this->captureRowProfile($sheet, 9, $columns),
            'kegiatan' => $this->captureRowProfile($sheet, 231, $columns),
            'rencana_aksi' => $this->captureRowProfile($sheet, 232, $columns),
        ];

        $this->jadwalStyles = [
            'marked' => $sheet->getCell('M232')->getXfIndex(),
            'marked_quarter' => $sheet->getCell('N232')->getXfIndex(),
            'unmarked' => $sheet->getCell('M233')->getXfIndex(),
            'unmarked_quarter' => $sheet->getCell('N233')->getXfIndex(),
        ];

        $this->signatureStyles = [
            'tanggal' => $sheet->getCell('Q'.self::SIG_TANGGAL_ROW)->getXfIndex(),
            'jabatan' => $sheet->getCell('Q'.self::SIG_JABATAN_ROW)->getXfIndex(),
            'nama' => $sheet->getCell('Q'.self::SIG_NAMA_ROW)->getXfIndex(),
            'nip' => $sheet->getCell('Q'.self::SIG_NIP_ROW)->getXfIndex(),
        ];

        $this->signatureDefaults = [
            'tempat_tanggal' => (string) $sheet->getCell('Q'.self::SIG_TANGGAL_ROW)->getValue(),
            'jabatan' => (string) $sheet->getCell('Q'.self::SIG_JABATAN_ROW)->getValue(),
            'nama' => (string) $sheet->getCell('Q'.self::SIG_NAMA_ROW)->getValue(),
            'nip' => (string) $sheet->getCell('Q'.self::SIG_NIP_ROW)->getValue(),
        ];
    }

    /**
     * @param  array<int, string>  $columns
     * @return array<string, int>
     */
    protected function captureRowProfile(Worksheet $sheet, int $row, array $columns): array
    {
        $profile = [];
        foreach ($columns as $column) {
            $profile[$column] = $sheet->getCell($column.$row)->getXfIndex();
        }

        return $profile;
    }

    /**
     * Kosongkan blok data statis template (nilai, style, tinggi baris) agar
     * siap diisi data live. Merge tidak ada di area data (sudah diverifikasi).
     */
    protected function clearDataBlock(Worksheet $sheet): void
    {
        foreach (range(self::DATA_START_ROW, self::SIG_NIP_ROW) as $row) {
            foreach ($this->columns() as $column) {
                $cell = $sheet->getCell($column.$row);
                $cell->setValue(null);
                $cell->setXfIndex(0);
            }

            $sheet->getRowDimension($row)->setRowHeight(-1);
        }
    }

    /**
     * @return array<string, int>
     */
    protected function profileFor(string $jenis): array
    {
        return match ($jenis) {
            RencanaAksi::JENIS_TUJUAN, RencanaAksi::JENIS_SASARAN => $this->rowProfiles['sasaran'],
            RencanaAksi::JENIS_PROGRAM => $this->rowProfiles['program'],
            RencanaAksi::JENIS_KEGIATAN, RencanaAksi::JENIS_SUB_KEGIATAN => $this->rowProfiles['kegiatan'],
            default => $this->rowProfiles['rencana_aksi'],
        };
    }
}

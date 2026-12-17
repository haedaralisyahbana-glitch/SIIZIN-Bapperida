<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\MonitoringIndikatorRenstra;
use App\Models\MonitoringRencanaAksi;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use Illuminate\Support\Collection;

/**
 * Service perhitungan monev capaian kinerja berbasis Rencana Aksi.
 */
class MonitoringRencanaAksiService
{
    /**
     * Hitung % capaian fisik berjalan sementara:
     * (Realisasi Bulan tercentang 1..3T / Rencana Bulan terjadwal 1..3T) * 100%
     */
    public function persentaseBerjalan(RencanaAksi $node, ?RealisasiRencanaAksi $realisasi, int $triwulan): float
    {
        return $this->persentaseBerjalanDenganJadwal(
            $node->jadwalBulanNormalized(),
            $realisasi,
            $triwulan
        );
    }

    /**
     * Sama dengan persentaseBerjalan() namun memakai jadwal efektif (dari rencana
     * aksi perubahan atau jadwal yang diwarisi induk), bukan jadwal milik node.
     *
     * @param  array<bool>  $jadwal
     */
    public function persentaseBerjalanDenganJadwal(array $jadwal, ?RealisasiRencanaAksi $realisasi, int $triwulan): float
    {
        $rencanaSampai = 0;
        for ($i = 0; $i < min(12, $triwulan * 3); $i++) {
            if (! empty($jadwal[$i])) {
                $rencanaSampai++;
            }
        }

        $realisasiSampai = $realisasi ? $realisasi->jumlahBulanSampai($triwulan) : 0;

        if ($rencanaSampai === 0) {
            return $realisasiSampai > 0 ? 100.0 : 0.0;
        }

        return round(($realisasiSampai / $rencanaSampai) * 100, 2);
    }

    /**
     * Hitung akumulasi capaian kinerja manual s.d. triwulan berjalan: TW1 + ... + TW(T)
     *
     * Menggunakan relasi sebagai property agar memanfaatkan eager load
     * "monitoringSemua" bila tersedia (mencegah query N+1 per baris).
     */
    public function akumulasiCapaian(RencanaAksi $node, int $sampaiTriwulan): float
    {
        return (float) $node->monitoringSemua
            ->filter(fn (MonitoringRencanaAksi $monitoring): bool => $monitoring->isTersimpan())
            ->where('tahun', $node->tahun)
            ->where('triwulan', '<=', $sampaiTriwulan)
            ->sum('capaian_kinerja');
    }

    /**
     * Status warna visual badge menggunakan standar MOCI:
     *  >= 100  -> positive (Evergreen)
     *  50 - 79 -> warning (Muted Amber)
     *  < 50    -> critical (Crimson Danger)
     *  80 - 99 -> normal
     */
    public function capaianTerpakai(RencanaAksi $node, int $tahun, int $triwulan): float
    {
        $node->loadMissing([
            'monitoringSemua',
            'monitoringIndikatorRenstra',
        ]);

        $metadataMonitoring = $node->monitoringIndikatorRenstra->firstWhere(
            fn (MonitoringIndikatorRenstra $monitoring): bool => (int) $monitoring->tahun === $tahun && (int) $monitoring->triwulan === $triwulan
        );
        if ($metadataMonitoring?->capaian_terpakai !== null) {
            return (float) $metadataMonitoring->capaian_terpakai;
        }

        $monitoring = $node->monitoringSemua->firstWhere(
            fn (MonitoringRencanaAksi $monitoring): bool => (int) $monitoring->tahun === $tahun && (int) $monitoring->triwulan === $triwulan
        );
        if ($monitoring?->capaian_kinerja !== null) {
            return (float) $monitoring->capaian_kinerja;
        }

        $latest = $node->monitoringSemua
            ->where('tahun', $tahun)
            ->whereNotNull('capaian_kinerja')
            ->sortByDesc('triwulan')
            ->first();

        return $latest?->capaian_kinerja !== null ? (float) $latest->capaian_kinerja : 0.0;
    }

    public function klasifikasiCapaian(float $capaian): string
    {
        return app(CapaianService::class)->klasifikasiCapaian($capaian);
    }

    public function resolvePJ(RencanaAksi $node): string
    {
        if (! empty($node->penanggung_jawab)) {
            return (string) $node->penanggung_jawab;
        }

        $parent = $node->parent;
        while ($parent !== null) {
            if (! empty($parent->penanggung_jawab)) {
                return (string) $parent->penanggung_jawab;
            }
            $parent = $parent->parent;
        }

        return 'BAPPERIDA';
    }

    /**
     * Cache daftar bidang untuk resolusi penanggung jawab.
     *
     * @var Collection<int, Bidang>|null
     */
    protected ?Collection $bidangListCache = null;

    /**
     * Resolusi bidang_id dari teks penanggung jawab (hanya jika tepat satu bidang cocok).
     */
    public function resolveBidangIdFromPJ(string $penanggungJawab): ?int
    {
        if ($this->bidangListCache === null) {
            $this->bidangListCache = Bidang::orderBy('id')->get();
        }

        $stub = new RencanaAksi(['penanggung_jawab' => $penanggungJawab]);
        $matches = $this->bidangListCache->filter(fn (Bidang $b) => $this->matchesBidang($stub, $b));

        return $matches->count() === 1 ? (int) $matches->first()->id : null;
    }

    /**
     * Id node pemilik pagu yang dipakai resolveAnggaran(): node itu sendiri
     * bila punya anggaran, jika tidak ancestor pertama yang punya anggaran.
     *
     * Dipakai sebagai kunci dedup penjumlahan pagu supaya pagu Sub Kegiatan
     * yang diwarisi banyak Rencana Aksi hanya terhitung satu kali.
     */
    public function resolveAnggaranNodeId(RencanaAksi $node): ?int
    {
        if ((float) $node->anggaran_rp > 0) {
            return (int) $node->id;
        }

        $curr = $node->parent;
        while ($curr) {
            if ((float) $curr->anggaran_rp > 0) {
                return (int) $curr->id;
            }
            $curr = $curr->parent;
        }

        return null;
    }

    public function resolveAnggaran(RencanaAksi $node): float
    {
        if ((float) $node->anggaran_rp > 0) {
            return (float) $node->anggaran_rp;
        }

        $curr = $node->parent;
        while ($curr) {
            if ((float) $curr->anggaran_rp > 0) {
                return (float) $curr->anggaran_rp;
            }
            $curr = $curr->parent;
        }

        return 0.0;
    }

    public function matchesBidang(RencanaAksi $node, Bidang $bidang): bool
    {
        $pj = strtolower($this->resolvePJ($node));
        $kode = strtolower($bidang->kode ?? '');
        $nama = strtolower($bidang->nama ?? '');

        if ($kode === 'rendalev') {
            return str_contains($pj, 'rendalev') || str_contains($pj, 'ppepd');
        }

        if ($kode === 'ppm') {
            return str_contains($pj, 'ppm') || str_contains($pj, 'pemerintahan') || str_contains($pj, 'pendidikan');
        }

        if ($kode === 'psda') {
            return str_contains($pj, 'psda') || str_contains($pj, 'perekonomian');
        }

        if ($kode === 'infraswill') {
            return str_contains($pj, 'ipw') || str_contains($pj, 'infras') || str_contains($pj, 'infrastruktur');
        }

        if ($kode === 'rida') {
            return str_contains($pj, 'rida') || str_contains($pj, 'riset') || str_contains($pj, 'litbang');
        }

        if ($kode === 'sekretariat') {
            return str_contains($pj, 'sekretar');
        }

        if ($kode === 'kepala') {
            return str_contains($pj, 'kepala') || str_contains($pj, 'kaban');
        }

        return ($kode !== '' && str_contains($pj, $kode)) || ($nama !== '' && str_contains($pj, $nama));
    }

    /**
     * Ambil data laporan kinerja (LAKIP/LKJIP) yang sudah tersimpan.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function getTersimpanLaporanRows(int $tahun, int $triwulan, ?int $bidangId = null): Collection
    {
        $bidang = $bidangId ? Bidang::find($bidangId) : null;

        $tersimpanMonitoring = MonitoringRencanaAksi::with([
            'rencanaAksi.parent.parent.parent.parent',
            'rencanaAksi.indikatorRenstra',
            'rencanaAksi.monitoringIndikatorRenstra',
        ])
            ->where('tahun', $tahun)
            ->where('triwulan', $triwulan)
            ->tersimpan()
            ->get();

        $rows = collect();

        foreach ($tersimpanMonitoring as $m) {
            $node = $m->rencanaAksi;
            if (! $node) {
                continue;
            }

            if ($bidang && ! $this->matchesBidang($node, $bidang)) {
                continue;
            }

            $realisasi = RealisasiRencanaAksi::where('rencana_aksi_id', $node->id)
                ->where('tahun', $tahun)
                ->first();

            $anggaran = $this->resolveAnggaran($node);
            $persentaseBerjalan = $this->persentaseBerjalan($node, $realisasi, $triwulan);
            $akumulasiCapaian = $this->akumulasiCapaian($node, $triwulan);
            $capaianKinerja = $this->capaianTerpakai($node, $tahun, $triwulan);
            $capaianPerhitungan = $anggaran > 0 ? round(($capaianKinerja / 100) * $anggaran, 2) : 0.0;
            $capaianRp = $m->realisasi_anggaran !== null ? (float) $m->realisasi_anggaran : $capaianPerhitungan;
            $capaianAnggaran = $anggaran > 0 ? round(($capaianRp / $anggaran) * 100, 2) : null;
            $rencanaBulan = $node->jumlahRencanaBulanSampai($triwulan);
            $realisasiBulan = $realisasi ? $realisasi->jumlahBulanSampai($triwulan) : 0;

            $rows->push([
                'id' => 'ra_'.$m->id,
                'type' => 'rencana_aksi',
                'nama' => $node->nama,
                'jenis' => $node->jenis,
                'parent_nama' => $node->parent?->nama ?? '-',
                'penanggung_jawab' => $this->resolvePJ($node),
                'target_jadwal' => $rencanaBulan > 0 ? $rencanaBulan.' Bulan' : 'Terjadwal',
                'realisasi_fisik' => number_format($persentaseBerjalan, 0).'% ('.$realisasiBulan.' bln)',
                'persentase_berjalan' => $persentaseBerjalan,
                'capaian_kinerja' => $capaianKinerja,
                'akumulasi_capaian' => $akumulasiCapaian,
                'anggaran' => $anggaran,
                'realisasi_anggaran' => $capaianRp,
                'capaian_anggaran' => $capaianAnggaran,
                'capaian_rp' => $capaianRp,
                'catatan_evaluasi' => $m->catatan_evaluasi,
                'rekomendasi' => $m->rekomendasi,
                'status' => 'Tersimpan',
                'disimpan_at' => $m->updated_at?->format('d/m/Y H:i'),
            ]);
        }

        return $rows;
    }
}

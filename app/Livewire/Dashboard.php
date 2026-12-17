<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Bidang;
use App\Models\MonitoringRencanaAksi;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use App\Services\MetadataFormulaService;
use App\Services\MonitoringRencanaAksiService;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public int $tahun;

    public int $triwulan = 2;

    public ?int $filterBidang = null;

    public string $sortBy = 'serapan';

    public string $sortDir = 'asc';

    /**
     * Cache baris Rencana Aksi per kombinasi filter agar tidak dihitung ulang
     * ketika beberapa computed membaca data yang sama dalam satu siklus.
     *
     * @var array<int, array<string, mixed>>|null
     */
    protected ?array $raRowsCache = null;

    protected ?string $raRowsCacheKey = null;

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
    }

    public function updatedTahun(): void
    {
        $this->invalidateRaRowsCache();
    }

    public function updatedTriwulan(): void
    {
        $this->invalidateRaRowsCache();
    }

    public function updatedFilterBidang(): void
    {
        $this->invalidateRaRowsCache();
    }

    protected function invalidateRaRowsCache(): void
    {
        $this->raRowsCache = null;
        $this->raRowsCacheKey = null;
    }

    public function setSort(string $kolom): void
    {
        if ($this->sortBy === $kolom) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortBy = $kolom;
        $this->sortDir = 'asc';
    }

    public function resetFilter(): void
    {
        $this->filterBidang = null;
        $this->invalidateRaRowsCache();
    }

    public function render()
    {
        return view('livewire.dashboard')->title('Dashboard Monitoring Operasional');
    }

    /**
     * @return Collection<int, Bidang>
     */
    #[Computed]
    public function bidangList(): Collection
    {
        return Bidang::orderBy('id')->get();
    }

    /**
     * Ringkasan anggaran untuk triwulan & bidang aktif.
     *
     * Pagu dijumlahkan berdasarkan node pemilik pagu (lihat
     * MonitoringRencanaAksiService::resolveAnggaranNodeId) supaya pagu Sub
     * Kegiatan yang diwarisi banyak Rencana Aksi hanya terhitung satu kali.
     *
     * @return array<string, float|int>
     */
    #[Computed]
    public function ringkasanAnggaran(): array
    {
        $paguMap = [];
        $totalRealisasi = 0.0;
        $jumlahOver = 0;

        foreach ($this->rencanaAksiData() as $row) {
            $anggaran = (float) $row['anggaran'];
            $key = 'pagu-'.($row['pagu_node_id'] ?? 'node-'.$row['id']);

            if ($anggaran > 0 && ! isset($paguMap[$key])) {
                $paguMap[$key] = $anggaran;
            }

            $totalRealisasi += (float) $row['realisasi_anggaran'];

            if ((float) $row['sisa_pagu'] < 0) {
                $jumlahOver++;
            }
        }

        $totalAnggaran = (float) array_sum($paguMap);

        return [
            'total_anggaran' => $totalAnggaran,
            'total_realisasi' => $totalRealisasi,
            'persen_serapan' => $totalAnggaran > 0 ? round(($totalRealisasi / $totalAnggaran) * 100, 2) : 0.0,
            'sisa_pagu' => $totalAnggaran - $totalRealisasi,
            'jumlah_over' => $jumlahOver,
        ];
    }

    /**
     * Realisasi anggaran per triwulan (nilai riil bila operator mengisi
     * realisasi_anggaran, fallback ke turunan capaian kinerja).
     *
     * @return array<int, array<string, float|int>>
     */
    #[Computed]
    public function distribusiRealisasiPerTriwulan(): array
    {
        $distribusi = array_fill(1, 4, ['realisasi' => 0.0, 'performa' => 0.0, 'jumlah_item' => 0]);

        foreach ($this->rencanaAksiData() as $row) {
            foreach ($row['realisasi_per_tw'] as $tw => $nilai) {
                $distribusi[$tw]['realisasi'] += (float) $nilai['realisasi'];
                $distribusi[$tw]['performa'] += (float) $nilai['performa'];
                $distribusi[$tw]['jumlah_item']++;
            }
        }

        $pagu = (float) $this->ringkasanAnggaran()['total_anggaran'];

        foreach ($distribusi as $tw => $nilai) {
            $distribusi[$tw]['persen_serapan'] = $pagu > 0
                ? round(((float) $nilai['realisasi'] / $pagu) * 100, 2)
                : 0.0;
        }

        return $distribusi;
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function statistikPagu(): array
    {
        $raTanpaPagu = 0;
        $skTanpaPagu = 0;
        $paguTanpaRa = 0;

        foreach ($this->rencanaAksiData() as $row) {
            $tanpaPagu = (float) $row['anggaran'] <= 0;

            if ($row['node']->isRencanaAksi()) {
                $raTanpaPagu += $tanpaPagu ? 1 : 0;
            } else {
                $skTanpaPagu += $tanpaPagu ? 1 : 0;
                $paguTanpaRa += (! $tanpaPagu && (int) $row['jumlah_ra_anak'] === 0) ? 1 : 0;
            }
        }

        return [
            'ra_tanpa_pagu' => $raTanpaPagu,
            'sk_tanpa_pagu' => $skTanpaPagu,
            'pagu_tanpa_ra' => $paguTanpaRa,
        ];
    }

    /**
     * @return array<string, float|int>
     */
    #[Computed]
    public function ringkasanKinerja(): array
    {
        $jumlahRa = 0;
        $jumlahTerentri = 0;
        $nilaiCapaian = [];

        foreach ($this->rencanaAksiData() as $row) {
            $jumlahRa++;

            if ($row['monitoring'] === null) {
                continue;
            }

            $jumlahTerentri++;
            $nilaiCapaian[] = (float) $row['capaian_kinerja'];
        }

        return [
            'jumlah_ra' => $jumlahRa,
            'jumlah_terentri' => $jumlahTerentri,
            'rata_capaian' => $nilaiCapaian !== []
                ? round(array_sum($nilaiCapaian) / count($nilaiCapaian), 2)
                : 0.0,
        ];
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function earlyWarnings(): array
    {
        $capaianService = app(MonitoringRencanaAksiService::class);
        $filter = ['positive' => 0, 'normal' => 0, 'warning' => 0, 'critical' => 0, 'overdue' => 0];

        foreach ($this->rencanaAksiData() as $row) {
            if ($row['monitoring'] === null) {
                $filter['overdue']++;

                continue;
            }

            $klasifikasi = $capaianService->klasifikasiCapaian((float) $row['capaian_kinerja']);
            $filter[$klasifikasi] = ($filter[$klasifikasi] ?? 0) + 1;
        }

        $statistik = $this->statistikPagu();

        return [
            'positive' => $filter['positive'],
            'normal' => $filter['normal'],
            'warning' => $filter['warning'],
            'critical' => $filter['critical'],
            'overdue' => $filter['overdue'],
            'ra_tanpa_pagu' => $statistik['ra_tanpa_pagu'],
            'pagu_tanpa_ra' => $statistik['pagu_tanpa_ra'],
            'total' => $filter['critical'] + $filter['warning'] + $filter['overdue'],
        ];
    }

    /**
     * Status entri monev dan serapan anggaran per bidang.
     *
     * Dihitung dari Rencana Aksi (bukan Sub Kegiatan) dan pagu di-dedup per
     * node pemilik supaya pagu SK yang diwarisi banyak RA tidak terhitung
     * berulang di satu bidang.
     *
     * @return Collection<int, array<string, mixed>>
     */
    #[Computed]
    public function statusEntriRencanaAksi(): Collection
    {
        $rekap = [];

        foreach ($this->rencanaAksiData() as $row) {
            if (! $row['node']->isRencanaAksi()) {
                continue;
            }

            $bidangId = (int) ($row['bidang_id'] ?? 0);

            if (! isset($rekap[$bidangId])) {
                $rekap[$bidangId] = [
                    'bidang_id' => $bidangId,
                    'total_ra' => 0,
                    'terentri' => 0,
                    'pagu_map' => [],
                    'realisasi' => 0.0,
                ];
            }

            $rekap[$bidangId]['total_ra']++;

            if ($row['monitoring'] !== null) {
                $rekap[$bidangId]['terentri']++;
            }

            $paguKey = (int) ($row['pagu_node_id'] ?? 0);
            if ((float) $row['anggaran'] > 0 && ! isset($rekap[$bidangId]['pagu_map'][$paguKey])) {
                $rekap[$bidangId]['pagu_map'][$paguKey] = (float) $row['anggaran'];
            }

            $rekap[$bidangId]['realisasi'] += (float) $row['realisasi_anggaran'];
        }

        $namaBidang = $this->bidangList()->keyBy('id');

        return collect($rekap)
            ->map(function (array $item) use ($namaBidang): array {
                $bidang = $namaBidang->get($item['bidang_id']);
                $totalRa = $item['total_ra'];
                $totalPagu = (float) array_sum($item['pagu_map']);

                return [
                    'bidang_id' => $item['bidang_id'],
                    'bidang' => $bidang?->nama ?? 'Tanpa Bidang',
                    'kode' => $bidang?->kode ?? '-',
                    'total_ra' => $totalRa,
                    'terentri' => $item['terentri'],
                    'belum_entri' => $totalRa - $item['terentri'],
                    'persen_entri' => $totalRa > 0 ? round(($item['terentri'] / $totalRa) * 100, 1) : 0.0,
                    'pagu' => $totalPagu,
                    'realisasi' => $item['realisasi'],
                    'persen_serapan' => $totalPagu > 0 ? round(($item['realisasi'] / $totalPagu) * 100, 1) : 0.0,
                ];
            })
            ->sortByDesc('persen_serapan')
            ->values();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function matriksProgresRencanaAksi(): array
    {
        return $this->sortRows($this->rencanaAksiData());
    }

    /**
     * @return Collection<int, object>
     */
    #[Computed]
    public function recentLogs(): Collection
    {
        $logs = ActivityLog::latest()->take(5)->get();

        if ($logs->isEmpty()) {
            return MonitoringRencanaAksi::with('rencanaAksi')
                ->latest('updated_at')
                ->take(5)
                ->get()
                ->map(fn (MonitoringRencanaAksi $monitoring) => (object) [
                    'description' => 'Monev Rencana Aksi TW '.$monitoring->triwulan.' - '.($monitoring->rencanaAksi?->nama_tampil ?? 'Rencana Aksi'),
                    'event' => $monitoring->status,
                    'causer_name' => 'Operator / Admin',
                    'created_at' => $monitoring->updated_at,
                ]);
        }

        return $logs->map(fn ($log) => (object) [
            'description' => $log->description,
            'event' => $log->event ?? 'update',
            'causer_name' => $log->causer?->name ?? 'Sistem',
            'created_at' => $log->created_at,
        ]);
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    protected function sortRows(array $rows): array
    {
        $asc = $this->sortDir === 'asc';

        usort($rows, function (array $a, array $b) use ($asc): int {
            $result = match ($this->sortBy) {
                'nama' => strcasecmp((string) $a['nama'], (string) $b['nama']),
                'pagu' => (float) $a['anggaran'] <=> (float) $b['anggaran'],
                'realisasi' => (float) $a['realisasi_anggaran'] <=> (float) $b['realisasi_anggaran'],
                'sisa' => (float) $a['sisa_pagu'] <=> (float) $b['sisa_pagu'],
                'capaian' => (float) $a['capaian_kinerja'] <=> (float) $b['capaian_kinerja'],
                default => ($a['capaian_anggaran'] ?? -1) <=> ($b['capaian_anggaran'] ?? -1),
            };

            return $asc ? $result : -$result;
        });

        return $rows;
    }

    /**
     * Baris Rencana Aksi terjadwal pada triwulan aktif beserta pagu, realisasi,
     * dan data monev (mengikuti node & logika baris yang sama dengan
     * Monev\Index::buildRaRows).
     *
     * @return array<int, array<string, mixed>>
     */
    protected function rencanaAksiData(): array
    {
        $cacheKey = implode('|', [$this->tahun, $this->triwulan, $this->filterBidang ?? 'semua']);

        if ($this->raRowsCache !== null && $this->raRowsCacheKey === $cacheKey) {
            return $this->raRowsCache;
        }

        $raSvc = app(MonitoringRencanaAksiService::class);
        $metadataService = app(MetadataFormulaService::class);
        $bidangAktif = $this->filterBidang !== null
            ? $this->bidangList()->firstWhere('id', $this->filterBidang)
            : null;

        $nodes = RencanaAksi::with([
            'parent.parent.parent',
            'parent.indikatorRenstra',
            'parent.monitoringIndikatorRenstra' => fn ($q) => $q->where('tahun', $this->tahun),
            'children',
            'perubahan',
            'indikatorRenstra',
            'monitoringIndikatorRenstra' => fn ($q) => $q->where('tahun', $this->tahun),
            'monitoringSemua' => fn ($q) => $q->where('tahun', $this->tahun),
        ])
            ->where('tahun', $this->tahun)
            ->where(function ($query): void {
                $query->where(function ($query): void {
                    $query->where('jenis', RencanaAksi::JENIS_RENCANA_AKSI)
                        ->whereHas('parent', fn ($parent) => $parent->where('jenis', RencanaAksi::JENIS_SUB_KEGIATAN));
                })->orWhere(function ($query): void {
                    $query->where('jenis', RencanaAksi::JENIS_SUB_KEGIATAN)
                        ->whereDoesntHave('children', fn ($child) => $child->where('jenis', RencanaAksi::JENIS_RENCANA_AKSI));
                });
            })
            ->orderBy('id')
            ->get();

        $maxBulan = min(12, $this->triwulan * 3);

        $nodes = $nodes->filter(function (RencanaAksi $node) use ($maxBulan, $bidangAktif, $raSvc): bool {
            $change = $node->perubahan->sortByDesc('updated_at')->first();
            $jadwal = $change?->jadwalBulanNormalized() ?? $node->jadwalBulanNormalized();

            $terjadwal = false;
            for ($i = 0; $i < $maxBulan; $i++) {
                if (! empty($jadwal[$i])) {
                    $terjadwal = true;
                    break;
                }
            }

            if (! $terjadwal) {
                return false;
            }

            if ($bidangAktif === null) {
                return true;
            }

            $bidangEfektif = $node->bidangIdEfektif();

            return $bidangEfektif !== null
                ? $bidangEfektif === (int) $bidangAktif->id
                : $raSvc->matchesBidang($node, $bidangAktif);
        })->values();

        $realisasiMap = RealisasiRencanaAksi::whereIn('rencana_aksi_id', $nodes->pluck('id'))
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('rencana_aksi_id');

        $namaBidang = $this->bidangList()->keyBy('id');
        $rows = [];

        foreach ($nodes as $node) {
            $change = $node->perubahan->sortByDesc('updated_at')->first();
            $jadwalNorm = $change?->jadwalBulanNormalized() ?? $node->jadwalBulanNormalized();
            $parentSubKegiatan = $node->isRencanaAksi() && $node->parent?->isSubKegiatan()
                ? $node->parent
                : null;
            $realisasi = $realisasiMap->get($node->id);
            $monitoring = $node->monitoringSemua->firstWhere('triwulan', $this->triwulan);
            $anggaran = $raSvc->resolveAnggaran($node);
            $paguNodeId = $raSvc->resolveAnggaranNodeId($node);
            $capaianKinerja = $raSvc->capaianTerpakai($node, $this->tahun, $this->triwulan);
            $capaianPerhitungan = $anggaran > 0 ? round(($capaianKinerja / 100) * $anggaran, 2) : 0.0;
            $realisasiAnggaran = $monitoring?->realisasi_anggaran !== null
                ? (float) $monitoring->realisasi_anggaran
                : $capaianPerhitungan;
            $capaianAnggaran = $anggaran > 0 ? round(($realisasiAnggaran / $anggaran) * 100, 2) : null;
            $jumlahRaAnak = $node->isSubKegiatan()
                ? $node->children->where('jenis', RencanaAksi::JENIS_RENCANA_AKSI)->count()
                : 0;

            $realisasiPerTw = [];
            foreach ([1, 2, 3, 4] as $tw) {
                $m = $node->monitoringSemua->firstWhere('triwulan', $tw);
                $performa = $anggaran > 0 && $m?->capaian_kinerja !== null
                    ? round(((float) $m->capaian_kinerja / 100) * $anggaran, 2)
                    : 0.0;

                $realisasiPerTw[$tw] = [
                    'realisasi' => $m?->realisasi_anggaran !== null ? (float) $m->realisasi_anggaran : $performa,
                    'performa' => $performa,
                ];
            }

            $metadataNode = $node->indikatorRenstra ? $node : $parentSubKegiatan?->indikatorRenstra;
            $metadataSource = $node->indikatorRenstra ? $node : $parentSubKegiatan;
            $metadataMonitoring = $metadataSource?->monitoringIndikatorRenstra
                ?->firstWhere('triwulan', $this->triwulan);
            $bidangId = $node->bidangIdEfektif();

            $rows[] = [
                'id' => $node->id,
                'node' => $node,
                'nama' => $node->nama_tampil,
                'jenis' => $node->jenis,
                'is_ra' => $node->isRencanaAksi(),
                'parent_nama' => $parentSubKegiatan?->nama_tampil ?? $node->parent?->nama_tampil ?? '-',
                'penanggung_jawab' => $raSvc->resolvePJ($node),
                'bidang_id' => $bidangId,
                'bidang_nama' => $namaBidang->get($bidangId)?->nama ?? 'Tanpa Bidang',
                'jadwal' => $jadwalNorm,
                'realisasi_bulan' => $realisasi ? $realisasi->realisasiBulanNormalized() : array_fill(0, 12, false),
                'anggaran' => $anggaran,
                'pagu_node_id' => $paguNodeId,
                'capaian_kinerja' => $capaianKinerja,
                'capaian_perhitungan' => $capaianPerhitungan,
                'realisasi_anggaran' => $realisasiAnggaran,
                'capaian_anggaran' => $capaianAnggaran,
                'sisa_pagu' => $anggaran - $realisasiAnggaran,
                'persentase_berjalan' => $raSvc->persentaseBerjalan($node, $realisasi, $this->triwulan),
                'akumulasi_capaian' => $raSvc->akumulasiCapaian($node, $this->triwulan),
                'realisasi_per_tw' => $realisasiPerTw,
                'jumlah_ra_anak' => $jumlahRaAnak,
                'sumber_data' => $change ? 'Rencana Aksi Perubahan' : 'Rencana Aksi Utama',
                'is_revisi' => $node->hasPerubahan(),
                'monitoring' => $monitoring,
                'catatan' => $monitoring?->catatan_evaluasi,
                'rekomendasi' => $monitoring?->rekomendasi,
                'metadata' => $metadataNode === null ? null : [
                    'kode' => $metadataNode->kode_indikator,
                    'indikator' => $metadataNode->indikator,
                    'sumber' => $metadataSource?->id === $node->id ? 'Rencana Aksi' : 'Induk Sub Kegiatan',
                    'target' => $metadataMonitoring?->target_nilai !== null ? (float) $metadataMonitoring->target_nilai : null,
                    'hasil' => $metadataMonitoring?->capaian_formula !== null ? (float) $metadataMonitoring->capaian_formula : null,
                    'tercapai' => $metadataService->achievementAgainstTarget(
                        $metadataMonitoring?->capaian_formula !== null ? (float) $metadataMonitoring->capaian_formula : null,
                        $metadataMonitoring?->target_nilai !== null ? (float) $metadataMonitoring->target_nilai : null,
                    ),
                    'error' => $metadataMonitoring?->error_message,
                ],
            ];
        }

        $this->raRowsCache = $rows;
        $this->raRowsCacheKey = $cacheKey;

        return $rows;
    }
}

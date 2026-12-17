<?php

namespace App\Livewire\Monev;

use App\Livewire\Concerns\HasEditMode;
use App\Models\Bidang;
use App\Models\IndikatorRenstra;
use App\Models\IndikatorRenstraTahun;
use App\Models\MonitoringIndikatorRenstra;
use App\Models\MonitoringRencanaAksi;
use App\Models\PeriodLock;
use App\Models\RealisasiRencanaAksi;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPerubahan;
use App\Services\MetadataFormulaService;
use App\Services\MonitoringRencanaAksiService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;

    public int $tahun;

    public int $triwulan = 2;

    public ?int $filterBidang = null;

    public ?string $filterPJ = null;

    public string $search = '';

    public string $sortBy = '';

    public string $sortDir = 'desc';

    // Rencana Aksi properties
    public bool $showFormRA = false;

    public ?int $activeRAId = null;

    public ?int $activeRealisasiRAId = null;

    public bool $realisasi_bulan_1 = false;

    public bool $realisasi_bulan_2 = false;

    public bool $realisasi_bulan_3 = false;

    public bool $realisasi_bulan_4 = false;

    public bool $realisasi_bulan_5 = false;

    public bool $realisasi_bulan_6 = false;

    public bool $realisasi_bulan_7 = false;

    public bool $realisasi_bulan_8 = false;

    public bool $realisasi_bulan_9 = false;

    public bool $realisasi_bulan_10 = false;

    public bool $realisasi_bulan_11 = false;

    public bool $realisasi_bulan_12 = false;

    public string $capaian_kinerja_ra = '';

    public string $realisasi_anggaran = '';

    public string $capaian_tw_1 = '';

    public string $capaian_tw_2 = '';

    public string $capaian_tw_3 = '';

    public string $capaian_tw_4 = '';

    public string $metadataMappingMode = 'auto';

    public ?int $metadataRenstraId = null;

    public ?int $metadataSourceNodeId = null;

    public bool $metadataInherited = false;

    public array $metadataOperands = [];

    public string $metadataTarget = '';

    public string $metadataMappingMessage = '';

    public string $tipeInputMonev = 'semua';

    public string $catatan_evaluasi = '';

    public string $rekomendasi_ra = '';

    public function updatedCapaianTw1($val): void
    {
        if ($this->triwulan === 1) {
            $this->capaian_kinerja_ra = (string) $val;
        }
    }

    public function updatedCapaianTw2($val): void
    {
        if ($this->triwulan === 2) {
            $this->capaian_kinerja_ra = (string) $val;
        }
    }

    public function updatedCapaianTw3($val): void
    {
        if ($this->triwulan === 3) {
            $this->capaian_kinerja_ra = (string) $val;
        }
    }

    public function updatedCapaianTw4($val): void
    {
        if ($this->triwulan === 4) {
            $this->capaian_kinerja_ra = (string) $val;
        }
    }

    public function updatedCapaianKinerjaRa($val): void
    {
        $prop = 'capaian_tw_'.$this->triwulan;
        $this->{$prop} = (string) $val;
    }

    public function updatedMetadataRenstraId($value): void
    {
        $metadata = $value ? IndikatorRenstra::find($value) : null;
        $this->metadataInherited = false;
        $this->metadataSourceNodeId = $this->activeRAId;
        $this->metadataOperands = [];
        $this->metadataTarget = $metadata
            ? (string) (IndikatorRenstraTahun::where('indikator_renstra_id', $metadata->id)->where('tahun', $this->tahun)->value('target') ?? '')
            : '';
        $this->metadataMappingMessage = $metadata
            ? 'Metadata dipilih manual.'
            : 'Pilih indikator Renstra.';
    }

    public function updatedMetadataMappingMode($value): void
    {
        if ($value !== 'auto' || ! $this->activeRAId) {
            return;
        }

        $node = RencanaAksi::find($this->activeRAId);
        if ($node) {
            $node->metadata_mapping_source = 'auto';
            $node->indikator_renstra_id = null;
            $this->loadMetadataForNode($node);
        }
    }

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));

        $user = auth()->user();
        if ($user->isOperator() && $user->bidang_id) {
            $this->filterBidang = $user->bidang_id;
        }
    }

    // ─── Computeds ───────────────────────────────────────

    #[Computed]
    public function bidangList()
    {
        return Bidang::orderBy('id')->get();
    }

    #[Computed]
    public function selectedBidang(): ?Bidang
    {
        return $this->filterBidang ? $this->bidangList->firstWhere('id', $this->filterBidang) : null;
    }

    #[Computed]
    public function isLocked(): bool
    {
        return PeriodLock::isLocked($this->tahun, $this->triwulan);
    }

    // ─── Rencana Aksi Computeds ──────────────────────────

    #[Computed]
    public function pjList(): array
    {
        $raSvc = app(MonitoringRencanaAksiService::class);

        return RencanaAksi::with('parent.parent.parent.parent')
            ->where('tahun', $this->tahun)
            ->get()
            ->map(fn (RencanaAksi $node) => $raSvc->resolvePJ($node))
            ->filter(fn (string $pj) => $pj !== '' && $pj !== 'BAPPERIDA')
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function setSort(string $kolom): void
    {
        if ($this->sortBy === $kolom) {
            $this->sortDir = $this->sortDir === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortBy = $kolom;
        $this->sortDir = 'desc';
    }

    public function render()
    {
        return view('livewire.monev.index', [
            'bidangList' => $this->bidangList,
            'triwulan' => $this->triwulan,
            'raRows' => $this->buildRaRows(),
        ])->title('Monev Triwulanan');
    }

    #[Computed]
    public function activeRANode(): ?RencanaAksi
    {
        if (! $this->showFormRA || ! $this->activeRAId) {
            return null;
        }

        return RencanaAksi::with([
            'parent.indikatorRenstra',
            'parent.monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
            'indikatorRenstra',
            'monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
        ])->find($this->activeRAId);
    }

    #[Computed]
    public function metadataOptions()
    {
        return IndikatorRenstra::terurut()->get();
    }

    #[Computed]
    public function activeMetadataRenstra(): ?IndikatorRenstra
    {
        return $this->metadataRenstraId
            ? IndikatorRenstra::find($this->metadataRenstraId)
            : null;
    }

    #[Computed]
    public function activeMetadataDefinition(): array
    {
        if (! $this->activeMetadataRenstra) {
            return ['type' => 'manual', 'operands' => []];
        }

        return app(MetadataFormulaService::class)->definitionFor($this->activeMetadataRenstra);
    }

    public function resolveAnggaranNodeId(RencanaAksi $node): ?int
    {
        return app(MonitoringRencanaAksiService::class)->resolveAnggaranNodeId($node);
    }

    #[Computed]
    public function ringkasanKeuangan(): array
    {
        $rows = $this->buildRaRows();

        $budgetMap = [];
        $totalCapaianRp = 0.0;

        foreach ($rows as $r) {
            $node = $r['node'];
            $budgetKey = 'pagu-'.($this->resolveAnggaranNodeId($node) ?? 'node-'.$node->id);
            $anggaran = (float) $r['anggaran'];

            if ($anggaran > 0 && ! isset($budgetMap[$budgetKey])) {
                $budgetMap[$budgetKey] = $anggaran;
            }

            $totalCapaianRp += (float) $r['capaian_rp'];
        }

        $totalAnggaran = array_sum($budgetMap);
        $persenCapaian = $totalAnggaran > 0 ? round(($totalCapaianRp / $totalAnggaran) * 100, 2) : 0.0;

        return [
            'total_anggaran' => $totalAnggaran,
            'total_capaian_rp' => $totalCapaianRp,
            'persen_capaian' => $persenCapaian,
        ];
    }

    /**
     * Cache baris Rencana Aksi per kombinasi filter agar tidak dihitung ulang
     * saat render() dan computed ringkasanKeuangan() membaca data yang sama
     * dalam satu siklus request. Panggil invalidateRaRowsCache() setelah mutasi data.
     *
     * @var array<int, array<string, mixed>>|null
     */
    protected ?array $raRowsCache = null;

    protected ?string $raRowsCacheKey = null;

    protected function invalidateRaRowsCache(): void
    {
        $this->raRowsCache = null;
        $this->raRowsCacheKey = null;
    }

    protected function hasScheduleThroughQuarter(RencanaAksi $node): bool
    {
        $jadwal = $node->jadwalBulanNormalized();
        $maxBulan = $this->triwulan * 3;

        for ($i = 0; $i < min(12, $maxBulan); $i++) {
            if (! empty($jadwal[$i])) {
                return true;
            }
        }

        return false;
    }

    protected function scheduleNodeFor(RencanaAksi $node): ?RencanaAksi
    {
        if ($this->hasScheduleThroughQuarter($node)) {
            return $node;
        }

        if ($node->isRencanaAksi() && $node->parent?->isSubKegiatan() && $this->hasScheduleThroughQuarter($node->parent)) {
            return $node->parent;
        }

        return null;
    }

    protected function scheduleHasQuarter(array $schedule, int $triwulan): bool
    {
        $limit = min(12, max(1, $triwulan * 3));

        for ($index = 0; $index < $limit; $index++) {
            if (! empty($schedule[$index])) {
                return true;
            }
        }

        return false;
    }

    protected function buildRaRows(): array
    {
        $cacheKey = implode('|', [
            $this->tahun,
            $this->triwulan,
            $this->filterBidang ?? 'semua',
            ($this->filterPJ ?? '') !== '' ? $this->filterPJ : 'semua',
            $this->search,
            $this->sortBy,
            $this->sortDir,
        ]);

        if ($this->raRowsCache !== null && $this->raRowsCacheKey === $cacheKey) {
            return $this->raRowsCache;
        }

        $raSvc = app(MonitoringRencanaAksiService::class);

        $nodes = RencanaAksi::with([
            'parent.parent.parent.parent',
            'parent.indikatorRenstra',
            'parent.monitoringSemua' => fn ($q) => $q->where('tahun', $this->tahun),
            'parent.monitoringIndikatorRenstra' => fn ($q) => $q->where('tahun', $this->tahun),
            'indikatorRenstra',
            'monitoringSemua' => fn ($q) => $q->where('tahun', $this->tahun),
            'monitoringIndikatorRenstra' => fn ($q) => $q->where('tahun', $this->tahun),
            'perubahan',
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
            ->when($this->filterPJ, function ($q) {
                $q->where(function ($qq) {
                    $qq->where('penanggung_jawab', 'like', "%{$this->filterPJ}%")
                        ->orWhereHas('parent', function ($qqq) {
                            $qqq->where('penanggung_jawab', 'like', "%{$this->filterPJ}%");
                        });
                });
            })
            ->when($this->search !== '', function ($q) {
                $q->where(function ($query): void {
                    $query->where('nama', 'like', "%{$this->search}%")
                        ->orWhere('indikator', 'like', "%{$this->search}%")
                        ->orWhereHas('parent', function ($parent): void {
                            $parent->where('nama', 'like', "%{$this->search}%")
                                ->orWhere('indikator', 'like', "%{$this->search}%");
                        });
                });
            })
            ->orderBy('id')
            ->get()
            ->filter(function (RencanaAksi $node) use ($raSvc) {
                if ($this->filterBidang) {
                    $bidang = $this->bidangList->firstWhere('id', $this->filterBidang);
                    if ($bidang) {
                        $bidangEfektif = $node->bidangIdEfektif();
                        $cocok = $bidangEfektif !== null
                            ? $bidangEfektif === (int) $bidang->id
                            : $raSvc->matchesBidang($node, $bidang);

                        if (! $cocok) {
                            return false;
                        }
                    }
                }

                return true;
            })
            ->values();

        $changeMap = RencanaAksiPerubahan::where('tahun', $this->tahun)
            ->whereNotNull('rencana_aksi_id')
            ->orderByDesc('updated_at')
            ->get()
            ->keyBy('rencana_aksi_id');
        $legacyChangeMap = RencanaAksiPerubahan::where('tahun', $this->tahun)
            ->whereNull('rencana_aksi_id')
            ->orderByDesc('updated_at')
            ->get()
            ->keyBy('nama');

        $nodes = $nodes->filter(function (RencanaAksi $node) use ($changeMap, $legacyChangeMap): bool {
            $change = $changeMap->get($node->id) ?? $legacyChangeMap->get($node->nama);
            $schedule = $change?->jadwalBulanNormalized() ?? ($this->scheduleNodeFor($node)?->jadwalBulanNormalized() ?? []);

            return $this->scheduleHasQuarter($schedule, $this->triwulan);
        })->values();

        $nodeIds = $nodes->pluck('id');

        $realisasiMap = RealisasiRencanaAksi::whereIn('rencana_aksi_id', $nodeIds)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('rencana_aksi_id');

        $rows = [];
        foreach ($nodes as $node) {
            $change = $changeMap->get($node->id) ?? $legacyChangeMap->get($node->nama);
            $parentSubKegiatan = $node->isRencanaAksi() && $node->parent?->isSubKegiatan()
                ? $node->parent
                : null;
            $scheduleNode = $this->scheduleNodeFor($node);
            $schedule = $change?->jadwalBulanNormalized() ?? ($scheduleNode?->jadwalBulanNormalized() ?? []);
            $realisasi = $realisasiMap->get($node->id);
            $monitoring = $node->monitoringSemua->firstWhere('triwulan', $this->triwulan);
            $metadataNode = $node->indikatorRenstra ?? $parentSubKegiatan?->indikatorRenstra;
            // Hasil rumus disimpan pada node yang diinput, sehingga metadata yang
            // diwarisi dari induk tetap memakai operand/capaian milik node ini.
            $metadataMonitoring = $node->monitoringIndikatorRenstra->firstWhere('triwulan', $this->triwulan);
            $parentMetadataMonitoring = $parentSubKegiatan?->monitoringIndikatorRenstra
                ?->firstWhere('triwulan', $this->triwulan);
            $parentMonitoring = $parentSubKegiatan?->monitoringSemua
                ?->firstWhere('triwulan', $this->triwulan);
            $capaianTerpakai = $this->capaianTerpakaiForRow($node, $monitoring, $metadataMonitoring);
            $parentCapaian = $parentSubKegiatan
                ? $raSvc->capaianTerpakai($parentSubKegiatan, $this->tahun, $this->triwulan)
                : null;
            $anggaran = $change?->anggaran_rp !== null && (float) $change->anggaran_rp > 0
                ? (float) $change->anggaran_rp
                : $raSvc->resolveAnggaran($node);
            $parentAnggaran = $parentSubKegiatan ? (float) $parentSubKegiatan->anggaran_rp : null;
            $akumulasiCapaian = $raSvc->akumulasiCapaian($node, $this->triwulan);
            $metadataMonitoringUntukTarget = $metadataMonitoring ?? $parentMetadataMonitoring;
            $metadataTarget = $metadataMonitoringUntukTarget?->target_nilai !== null
                ? (float) $metadataMonitoringUntukTarget->target_nilai
                : null;
            $metadataComparison = app(MetadataFormulaService::class)->achievementAgainstTarget(
                $metadataMonitoring?->capaian_formula !== null ? (float) $metadataMonitoring->capaian_formula : null,
                $metadataTarget,
            );
            $capaianRp = $anggaran > 0 ? round(($capaianTerpakai / 100) * $anggaran, 2) : 0.0;
            $realisasiAnggaran = $monitoring?->realisasi_anggaran !== null
                ? (float) $monitoring->realisasi_anggaran
                : $capaianRp;
            $capaianAnggaran = $anggaran > 0 ? round(($realisasiAnggaran / $anggaran) * 100, 2) : null;

            $rows[] = [
                'node' => $node,
                'baseline_node' => $change ?? $node,
                'perubahan' => $change,
                'sumber_data' => $change ? 'Rencana Aksi Perubahan' : 'Rencana Aksi Utama',
                'parent_sub_kegiatan' => $parentSubKegiatan,
                'schedule' => $schedule,
                'schedule_inherited' => $scheduleNode !== null && $scheduleNode->id !== $node->id,
                'realisasi' => $realisasi,
                'monitoring' => $monitoring,
                'parent_monitoring' => $parentMonitoring,
                'metadata' => $metadataNode,
                'metadata_monitoring' => $metadataMonitoring,
                'metadata_source' => $metadataNode && $metadataNode->id === $node->id ? 'Aksi' : ($metadataNode ? 'Induk Sub Kegiatan' : null),
                'formula_text' => $metadataNode?->formula_perhitungan,
                'metadata_target' => $metadataTarget,
                'metadata_comparison' => $metadataComparison,
                'target_indikator' => $change?->target_indikator ?? $node->target_indikator,
                'target_tw1' => $change?->target_tw1 ?? $node->target_tw1,
                'target_tw2' => $change?->target_tw2 ?? $node->target_tw2,
                'target_tw3' => $change?->target_tw3 ?? $node->target_tw3,
                'target_tw4' => $change?->target_tw4 ?? $node->target_tw4,
                'capaian_terpakai' => $capaianTerpakai,
                'parent_capaian' => $parentCapaian,
                'delta_capaian' => $parentCapaian !== null ? round($capaianTerpakai - $parentCapaian, 2) : null,
                'capaian_rp' => $realisasiAnggaran,
                'capaian_perhitungan' => $capaianRp,
                'realisasi_anggaran' => $realisasiAnggaran,
                'capaian_anggaran' => $capaianAnggaran,
                'pj' => $change?->penanggung_jawab ?: $raSvc->resolvePJ($node),
                'anggaran' => $anggaran,
                'parent_anggaran' => $parentAnggaran,
                'akumulasi_capaian' => $akumulasiCapaian,
                'persentase_berjalan' => $raSvc->persentaseBerjalanDenganJadwal($schedule, $realisasi, $this->triwulan),
                'rencana_bulan_sampai' => count(array_filter(array_slice($schedule, 0, $this->triwulan * 3))),
                'realisasi_bulan_sampai' => $realisasi?->jumlahBulanSampai($this->triwulan) ?? 0,
            ];
        }

        $rows = $this->sortRaRows($rows);

        $this->raRowsCache = $rows;
        $this->raRowsCacheKey = $cacheKey;

        return $rows;
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    protected function sortRaRows(array $rows): array
    {
        if ($this->sortBy === '') {
            return $rows;
        }

        $dir = $this->sortDir === 'asc' ? 1 : -1;

        usort($rows, function (array $a, array $b) use ($dir) {
            return match ($this->sortBy) {
                'nama' => $dir * strcasecmp($a['node']->nama_tampil, $b['node']->nama_tampil),
                'capaian' => $dir * (($a['capaian_terpakai'] ?? $a['akumulasi_capaian']) <=> ($b['capaian_terpakai'] ?? $b['akumulasi_capaian'])),
                'progres' => $dir * ($a['persentase_berjalan'] <=> $b['persentase_berjalan']),
                default => 0,
            };
        });

        return $rows;
    }

    protected function capaianTerpakaiForRow(RencanaAksi $node, ?MonitoringRencanaAksi $monitoring, ?MonitoringIndikatorRenstra $metadataMonitoring): float
    {
        if ($metadataMonitoring?->capaian_terpakai !== null) {
            return (float) $metadataMonitoring->capaian_terpakai;
        }

        if ($monitoring?->capaian_kinerja !== null) {
            return (float) $monitoring->capaian_kinerja;
        }

        $latest = $node->monitoringSemua
            ->where('tahun', $node->tahun)
            ->whereNotNull('capaian_kinerja')
            ->sortByDesc('triwulan')
            ->first();

        return $latest?->capaian_kinerja !== null ? (float) $latest->capaian_kinerja : 0.0;
    }

    protected function loadMetadataForNode(RencanaAksi $node): void
    {
        $node->loadMissing([
            'parent.indikatorRenstra',
            'parent.monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
            'indikatorRenstra',
            'monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
        ]);

        $parentSubKegiatan = $node->isRencanaAksi() && $node->parent?->isSubKegiatan()
            ? $node->parent
            : null;
        $mode = in_array($node->metadata_mapping_source, ['auto', 'manual'], true)
            ? $node->metadata_mapping_source
            : ($node->indikator_renstra_id ? 'manual' : 'auto');
        $metadata = $node->indikatorRenstra;
        $sourceNode = $node;

        if ($mode === 'auto' && ! $metadata) {
            $metadata = $this->findAutomaticMetadata($node);
        }

        if (! $metadata && $parentSubKegiatan?->indikatorRenstra) {
            $metadata = $parentSubKegiatan->indikatorRenstra;
            $sourceNode = $parentSubKegiatan;
            $mode = 'auto';
        }

        $this->metadataMappingMode = $mode;
        $this->metadataRenstraId = $metadata?->id;
        $this->metadataSourceNodeId = $metadata ? $sourceNode->id : null;
        $this->metadataInherited = $metadata !== null && $sourceNode->id !== $node->id;
        $this->metadataMappingMessage = $metadata
            ? ($this->metadataInherited
                ? 'Metadata diwarisi dari Induk Sub Kegiatan.'
                : ($mode === 'auto' ? 'Metadata ditemukan otomatis.' : 'Metadata dipilih manual.'))
            : 'Metadata tidak ditemukan. Pilih indikator secara manual.';

        $stored = $sourceNode->monitoringIndikatorRenstra->firstWhere('triwulan', $this->triwulan);
        $this->metadataOperands = is_array($stored?->operand_values) ? $stored->operand_values : [];
        $this->metadataTarget = $metadata ? (string) ($this->targetForMetadata($metadata) ?? '') : '';
    }

    protected function findAutomaticMetadata(RencanaAksi $node): ?IndikatorRenstra
    {
        $texts = collect([$node->indikator_kinerja_utama, $node->indikator])
            ->flatMap(fn (?string $value): array => preg_split('/\R/', (string) $value) ?: [])
            ->filter()
            ->map(fn (string $value): string => $this->normalizeMetadataText($value));

        $matches = IndikatorRenstra::terurut()->get()->filter(
            fn (IndikatorRenstra $metadata): bool => $texts->contains(
                fn (string $text): bool => $text === $this->normalizeMetadataText($metadata->indikator)
            )
        );

        return $matches->count() === 1 ? $matches->first() : null;
    }

    protected function normalizeMetadataText(string $value): string
    {
        $value = mb_strtolower(trim($value));
        $value = preg_replace('/[^\pL\pN]+/u', ' ', $value) ?: '';

        return trim($value);
    }

    protected function targetForMetadata(IndikatorRenstra $metadata): ?float
    {
        $target = IndikatorRenstraTahun::where('indikator_renstra_id', $metadata->id)
            ->where('tahun', $this->tahun)
            ->value('target');

        if ($target === null && $this->tahun === 2025) {
            $target = $metadata->target_2025;
        }

        return $target === null ? null : (float) $target;
    }

    protected function numericInput(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        $value = str_replace(',', '.', trim((string) $value));

        return is_numeric($value) ? (float) $value : null;
    }

    protected function dependencyResults(IndikatorRenstra $metadata): array
    {
        $definition = app(MetadataFormulaService::class)->definitionFor($metadata);
        $codes = collect($definition['operands'])
            ->pluck('metadata_code')
            ->filter()
            ->unique()
            ->values();

        if ($codes->isEmpty()) {
            return [];
        }

        $metadataIds = IndikatorRenstra::whereIn('kode_indikator', $codes)->pluck('id', 'kode_indikator');

        return RencanaAksi::with('indikatorRenstra')
            ->where('tahun', $this->tahun)
            ->whereIn('indikator_renstra_id', $metadataIds->values())
            ->get()
            ->mapWithKeys(function (RencanaAksi $node) use ($metadataIds): array {
                $code = $metadataIds->search($node->indikator_renstra_id);
                $stored = MonitoringIndikatorRenstra::where('rencana_aksi_id', $node->id)
                    ->where('tahun', $this->tahun)
                    ->where('triwulan', $this->triwulan)
                    ->first();

                return $code === false || ! $stored
                    ? []
                    : [$code => $stored->capaian_formula ?? $stored->capaian_terpakai];
            })
            ->filter(fn ($value): bool => $value !== null)
            ->all();
    }

    protected function metadataPreviewForNode(RencanaAksi $node): array
    {
        $metadata = $this->activeMetadataRenstra ?: $node->indikatorRenstra;
        $manual = $this->capaian_kinerja_ra !== ''
            ? $this->numericInput($this->capaian_kinerja_ra)
            : $this->numericInput($node->monitoringSemua->firstWhere('triwulan', $this->triwulan)?->capaian_kinerja);

        if (! $metadata) {
            return [
                'available' => false,
                'result' => null,
                'manual' => $manual,
                'selected' => $manual,
                'target' => null,
                'comparison' => null,
                'formula' => null,
                'error' => null,
                'operands' => [],
            ];
        }

        $service = app(MetadataFormulaService::class);
        $evaluation = $service->evaluate($metadata, $this->metadataOperands, $this->dependencyResults($metadata));
        $target = $this->numericInput($this->metadataTarget) ?? $this->targetForMetadata($metadata);
        $result = $evaluation['result'];

        return [
            'available' => true,
            'result' => $result,
            'manual' => $manual,
            'selected' => $result ?? $manual,
            'target' => $target,
            'comparison' => $service->achievementAgainstTarget($result, $target),
            'formula' => $metadata->formula_perhitungan,
            'error' => $evaluation['error'],
            'operands' => $evaluation['operands'],
        ];
    }

    // ─── Rencana Aksi Actions ────────────────────────────

    protected function latestPerubahanForNode(RencanaAksi $node): ?RencanaAksiPerubahan
    {
        return RencanaAksiPerubahan::where('tahun', $this->tahun)
            ->where(function ($query) use ($node): void {
                $query->where('rencana_aksi_id', $node->id)
                    ->orWhere(function ($fallback) use ($node): void {
                        $fallback->whereNull('rencana_aksi_id')
                            ->where('nama', $node->nama);
                    });
            })
            ->latest('updated_at')
            ->first();
    }

    public function openInputRA(int $nodeId): void
    {
        if ($this->isLocked) {
            $this->dispatch('notify', message: 'Periode triwulan ini telah dikunci. Input ditolak.', type: 'error');

            return;
        }

        // Formulir entri juga dipakai sebagai mode lihat, jadi cukup hak akses
        // halaman; hak input tetap diperiksa di userCanEditNode().
        $this->authorize('monev.view');

        $node = RencanaAksi::with([
            'parent.indikatorRenstra',
            'parent.monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
            'indikatorRenstra',
            'monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
        ])->findOrFail($nodeId);
        $realisasi = $node->realisasiTahun;

        // Satu query untuk seluruh monitoring triwulan pada tahun aktif
        $allMonitoring = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('triwulan');

        $this->activeRAId = $nodeId;
        $this->activeRealisasiRAId = $realisasi?->id;

        // Load realisasi bulan
        $normalized = $realisasi ? $realisasi->realisasiBulanNormalized() : array_fill(0, 12, false);
        $this->realisasi_bulan_1 = $normalized[0] ?? false;
        $this->realisasi_bulan_2 = $normalized[1] ?? false;
        $this->realisasi_bulan_3 = $normalized[2] ?? false;
        $this->realisasi_bulan_4 = $normalized[3] ?? false;
        $this->realisasi_bulan_5 = $normalized[4] ?? false;
        $this->realisasi_bulan_6 = $normalized[5] ?? false;
        $this->realisasi_bulan_7 = $normalized[6] ?? false;
        $this->realisasi_bulan_8 = $normalized[7] ?? false;
        $this->realisasi_bulan_9 = $normalized[8] ?? false;
        $this->realisasi_bulan_10 = $normalized[9] ?? false;
        $this->realisasi_bulan_11 = $normalized[10] ?? false;
        $this->realisasi_bulan_12 = $normalized[11] ?? false;

        // Load monitoring data across all 4 triwulans
        $this->capaian_tw_1 = $allMonitoring->get(1)?->capaian_kinerja !== null ? (string) $allMonitoring->get(1)->capaian_kinerja : '';
        $this->capaian_tw_2 = $allMonitoring->get(2)?->capaian_kinerja !== null ? (string) $allMonitoring->get(2)->capaian_kinerja : '';
        $this->capaian_tw_3 = $allMonitoring->get(3)?->capaian_kinerja !== null ? (string) $allMonitoring->get(3)->capaian_kinerja : '';
        $this->capaian_tw_4 = $allMonitoring->get(4)?->capaian_kinerja !== null ? (string) $allMonitoring->get(4)->capaian_kinerja : '';

        // Load active triwulan monitoring data
        $monitoring = $allMonitoring->get($this->triwulan);
        $this->capaian_kinerja_ra = $monitoring?->capaian_kinerja !== null ? (string) $monitoring->capaian_kinerja : ($this->{'capaian_tw_'.$this->triwulan} ?: '');
        $this->realisasi_anggaran = $monitoring?->realisasi_anggaran !== null ? (string) (float) $monitoring->realisasi_anggaran : '';
        $this->catatan_evaluasi = $monitoring?->catatan_evaluasi ?? '';
        $this->rekomendasi_ra = $monitoring?->rekomendasi ?? '';
        $this->loadMetadataForNode($node);

        $this->showFormRA = true;
    }

    public function getLivePreviewRAProperty(): array
    {
        $default = [
            'persentaseBerjalan' => 0.0,
            'akumulasiCapaian' => 0.0,
            'anggaran' => 0.0,
            'realisasiAnggaran' => 0.0,
            'capaianKeuanganRp' => 0.0,
            'metadata' => [
                'available' => false,
                'result' => null,
                'manual' => null,
                'selected' => null,
                'target' => null,
                'comparison' => null,
                'formula' => null,
                'error' => null,
                'operands' => [],
            ],
            'rencanaAwal' => [
                'ada' => false,
                'sumber' => null,
                'target_indikator' => null,
                'jumlah_rencana_bulan' => 0,
                'anggaran' => 0.0,
                'target_tw' => [],
            ],
        ];

        if (! $this->showFormRA || ! $this->activeRAId) {
            return $default;
        }

        $node = RencanaAksi::with([
            'parent.parent.parent.parent',
            'parent.indikatorRenstra',
            'parent.monitoringSemua' => fn ($query) => $query->where('tahun', $this->tahun),
            'parent.monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
            'indikatorRenstra',
            'monitoringSemua' => fn ($query) => $query->where('tahun', $this->tahun),
            'monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
        ])->find($this->activeRAId);
        if (! $node) {
            return $default;
        }

        $svc = app(MonitoringRencanaAksiService::class);

        // Build realisasi bulan array from form fields
        $realisasiBulan = [
            $this->realisasi_bulan_1, $this->realisasi_bulan_2, $this->realisasi_bulan_3,
            $this->realisasi_bulan_4, $this->realisasi_bulan_5, $this->realisasi_bulan_6,
            $this->realisasi_bulan_7, $this->realisasi_bulan_8, $this->realisasi_bulan_9,
            $this->realisasi_bulan_10, $this->realisasi_bulan_11, $this->realisasi_bulan_12,
        ];

        $tempRealisasi = new RealisasiRencanaAksi([
            'realisasi_bulan' => $realisasiBulan,
        ]);

        $baselineChange = $this->latestPerubahanForNode($node);
        $baselineSchedule = $baselineChange?->jadwalBulanNormalized() ?? $node->jadwalBulanNormalized();
        $scheduleLimit = min(12, $this->triwulan * 3);
        $rencanaSampai = count(array_filter(array_slice($baselineSchedule, 0, $scheduleLimit)));
        $realisasiSampai = $tempRealisasi->jumlahBulanSampai($this->triwulan);
        $persentaseBerjalan = $rencanaSampai > 0
            ? round(($realisasiSampai / $rencanaSampai) * 100, 2)
            : ($realisasiSampai > 0 ? 100.0 : 0.0);

        // Hitung akumulasi capaian triwulan 1 s.d. triwulan aktif
        $monitoringByTw = MonitoringRencanaAksi::where('rencana_aksi_id', $node->id)
            ->where('tahun', $this->tahun)
            ->get()
            ->keyBy('triwulan');

        $akumulasiCapaian = 0.0;
        for ($t = 1; $t <= $this->triwulan; $t++) {
            $val = $this->{'capaian_tw_'.$t};
            if ($t === $this->triwulan && $val === '' && $this->capaian_kinerja_ra !== '') {
                $val = $this->capaian_kinerja_ra;
            }
            if ($val !== '') {
                $akumulasiCapaian += (float) $val;
            } else {
                $akumulasiCapaian += (float) ($monitoringByTw->get($t)?->capaian_kinerja ?? 0);
            }
        }

        $anggaran = $baselineChange?->anggaran_rp !== null && (float) $baselineChange->anggaran_rp > 0
            ? (float) $baselineChange->anggaran_rp
            : $svc->resolveAnggaran($node);
        $metadataPreview = $this->metadataPreviewForNode($node);
        $capaianUntukKeuangan = $metadataPreview['selected'] ?? $akumulasiCapaian;
        $realisasiAnggaran = $this->realisasi_anggaran !== ''
            ? (float) $this->realisasi_anggaran
            : ($anggaran > 0 ? round(((float) $capaianUntukKeuangan / 100) * $anggaran, 2) : 0.0);
        $capaianKeuanganRp = $realisasiAnggaran;

        return [
            'persentaseBerjalan' => $persentaseBerjalan,
            'akumulasiCapaian' => round($akumulasiCapaian, 2),
            'anggaran' => $anggaran,
            'realisasiAnggaran' => $realisasiAnggaran,
            'capaianKeuanganRp' => $capaianKeuanganRp,
            'metadata' => $metadataPreview,
            'rencanaAwal' => $this->rencanaAwalUntuk($node),
        ];
    }

    /**
     * Hasil rumus metadata yang sedang aktif, null bila belum ada indikator
     * yang dipilih atau rumusnya belum menghasilkan nilai.
     */
    protected function activeMetadataRenstraResult(): ?float
    {
        $metadata = $this->activeMetadataRenstra;

        if ($metadata === null) {
            return null;
        }

        $evaluation = app(MetadataFormulaService::class)->evaluate(
            $metadata,
            $this->metadataOperands,
            $this->dependencyResults($metadata)
        );

        return $evaluation['result'];
    }

    /**
     * Data rencana awal (baseline) node aktif beserta perbandingannya dengan
     * capaian yang sedang diinput, dipakai form entri Monev.
     *
     * @return array<string, mixed>
     */
    protected function rencanaAwalUntuk(RencanaAksi $node): array
    {
        $change = $this->latestPerubahanForNode($node);
        $schedule = $change?->jadwalBulanNormalized()
            ?? ($this->scheduleNodeFor($node)?->jadwalBulanNormalized() ?? []);
        $anggaran = $change?->anggaran_rp !== null && (float) $change->anggaran_rp > 0
            ? (float) $change->anggaran_rp
            : app(MonitoringRencanaAksiService::class)->resolveAnggaran($node);

        $hasilMetadata = $this->metadataRenstraId
            ? $this->activeMetadataRenstraResult()
            : null;

        $targetTw = [];
        for ($tw = 1; $tw <= 4; $tw++) {
            $target = $change?->{'target_tw'.$tw} ?? $node->{'target_tw'.$tw};
            $target = $target === null || $target === '' ? null : (float) $target;
            $capaian = $tw === $this->triwulan
                ? ($hasilMetadata ?? $this->numericInput($this->{'capaian_tw_'.$tw}))
                : $this->numericInput($this->{'capaian_tw_'.$tw});

            $targetTw[$tw] = [
                'target' => $target,
                'capaian' => $capaian,
                'selisih' => $target !== null && $capaian !== null ? round($capaian - $target, 2) : null,
                'persentase' => $target !== null && $target > 0 && $capaian !== null
                    ? round(($capaian / $target) * 100, 2)
                    : null,
                'terjadwal' => count(array_filter(array_slice($schedule, ($tw - 1) * 3, 3))),
            ];
        }

        return [
            'ada' => true,
            'sumber' => $change ? 'Rencana Aksi Perubahan' : 'Rencana Aksi Utama',
            'target_indikator' => $change?->target_indikator ?? $node->target_indikator,
            'jumlah_rencana_bulan' => count(array_filter($schedule)),
            'anggaran' => $anggaran,
            'target_tw' => $targetTw,
        ];
    }

    public function closeFormRA(): void
    {
        $this->showFormRA = false;
        $this->activeRAId = null;
        $this->activeRealisasiRAId = null;
        $this->capaian_kinerja_ra = '';
        $this->realisasi_anggaran = '';
        $this->capaian_tw_1 = '';
        $this->capaian_tw_2 = '';
        $this->capaian_tw_3 = '';
        $this->capaian_tw_4 = '';
        $this->metadataMappingMode = 'auto';
        $this->metadataRenstraId = null;
        $this->metadataSourceNodeId = null;
        $this->metadataInherited = false;
        $this->metadataOperands = [];
        $this->metadataTarget = '';
        $this->metadataMappingMessage = '';
        $this->catatan_evaluasi = '';
        $this->rekomendasi_ra = '';

        for ($i = 1; $i <= 12; $i++) {
            $this->{'realisasi_bulan_'.$i} = false;
        }

        $this->resetErrorBag();
    }

    /**
     * @param  array{result: ?float, error: ?string, operands: array<string, mixed>}  $evaluation
     */
    protected function saveMetadataMonitoring(RencanaAksi $node, ?IndikatorRenstra $metadata, array $evaluation, ?float $target, ?float $capaianTersimpan): void
    {
        if ($metadata === null) {
            return;
        }

        $this->authorize('monev.metadata-input');

        if ($target !== null) {
            IndikatorRenstraTahun::updateOrCreate(
                [
                    'indikator_renstra_id' => $metadata->id,
                    'tahun' => $this->tahun,
                ],
                ['target' => $target],
            );
        }

        MonitoringIndikatorRenstra::updateOrCreate(
            [
                'rencana_aksi_id' => $node->id,
                'tahun' => $this->tahun,
                'triwulan' => $this->triwulan,
            ],
            [
                'indikator_renstra_id' => $metadata->id,
                'formula_key' => $metadata->formula_key,
                'formula_snapshot' => $metadata->formula_perhitungan,
                'target_nilai' => $target,
                'capaian_formula' => $evaluation['result'],
                'capaian_terpakai' => $evaluation['result'] ?? $capaianTersimpan,
                'operand_values' => $this->metadataOperands,
                'error_message' => $evaluation['error'],
            ],
        );
    }

    public function saveInputRA(): void
    {
        $this->requireEditMode();
        if ($this->isLocked) {
            $this->dispatch('notify', message: 'Periode triwulan ini telah dikunci.', type: 'error');

            return;
        }

        $this->authorize('monev.input');

        if ($this->capaian_kinerja_ra === '' && $this->{'capaian_tw_'.$this->triwulan} !== '') {
            $this->capaian_kinerja_ra = $this->{'capaian_tw_'.$this->triwulan};
        } elseif ($this->capaian_kinerja_ra !== '' && $this->{'capaian_tw_'.$this->triwulan} === '') {
            $this->{'capaian_tw_'.$this->triwulan} = $this->capaian_kinerja_ra;
        }

        if ($this->metadataTarget !== '') {
            $this->metadataTarget = str_replace(',', '.', $this->metadataTarget);
        }

        $manualRequired = ! $this->metadataRenstraId;

        $this->validate([
            'capaian_kinerja_ra' => ($manualRequired ? 'required' : 'nullable').'|numeric|min:0|max:100',
            'realisasi_anggaran' => 'nullable|numeric|min:0',
            'capaian_tw_1' => 'nullable|numeric|min:0|max:100',
            'capaian_tw_2' => 'nullable|numeric|min:0|max:100',
            'capaian_tw_3' => 'nullable|numeric|min:0|max:100',
            'capaian_tw_4' => 'nullable|numeric|min:0|max:100',
            'metadataOperands' => 'array',
            'metadataTarget' => 'nullable|numeric|min:0',
            'catatan_evaluasi' => 'nullable|string|max:2000',
            'rekomendasi_ra' => 'nullable|string|max:2000',
        ]);

        $node = RencanaAksi::with([
            'indikatorRenstra',
            'monitoringIndikatorRenstra' => fn ($query) => $query->where('tahun', $this->tahun),
        ])->findOrFail($this->activeRAId);

        if (! $this->userCanEditNode($node)) {
            $this->denyNodeEdit();

            return;
        }

        if (! $this->metadataInherited) {
            if ($this->metadataRenstraId && RencanaAksi::where('indikator_renstra_id', $this->metadataRenstraId)
                ->where('id', '!=', $node->id)
                ->exists()) {
                $this->addError('metadataRenstraId', 'Indikator metadata sudah dipetakan ke Sub Kegiatan lain.');

                return;
            }

            $mappingSource = $this->metadataRenstraId
                ? ($this->metadataMappingMode === 'manual' ? 'manual' : 'auto')
                : null;
            $node->update([
                'indikator_renstra_id' => $this->metadataRenstraId,
                'metadata_mapping_source' => $mappingSource,
            ]);
        }

        // Save or update realisasi bulan
        $realisasiBulan = [
            $this->realisasi_bulan_1, $this->realisasi_bulan_2, $this->realisasi_bulan_3,
            $this->realisasi_bulan_4, $this->realisasi_bulan_5, $this->realisasi_bulan_6,
            $this->realisasi_bulan_7, $this->realisasi_bulan_8, $this->realisasi_bulan_9,
            $this->realisasi_bulan_10, $this->realisasi_bulan_11, $this->realisasi_bulan_12,
        ];

        RealisasiRencanaAksi::updateOrCreate(
            [
                'rencana_aksi_id' => $node->id,
                'tahun' => $this->tahun,
            ],
            [
                'realisasi_bulan' => $realisasiBulan,
            ]
        );

        // Hasil metadata menjadi capaian resmi triwulan ini; bila rumus tidak
        // menghasilkan nilai, kembali ke input manual. Metadata hanya diproses
        // bila pengguna memang berhak menginput metadata.
        $metadata = $this->metadataRenstraId && $this->canInputMetadataNode($node)
            ? IndikatorRenstra::findOrFail($this->metadataRenstraId)
            : null;
        $evaluation = $metadata
            ? app(MetadataFormulaService::class)->evaluate($metadata, $this->metadataOperands, $this->dependencyResults($metadata))
            : ['result' => null, 'error' => null, 'operands' => []];
        $targetMetadata = $metadata
            ? ($this->numericInput($this->metadataTarget) ?? $this->targetForMetadata($metadata))
            : null;
        $capaianTersimpan = $evaluation['result'] ?? $this->numericInput($this->capaian_kinerja_ra);

        // Save or update active triwulan monitoring
        MonitoringRencanaAksi::updateOrCreate(
            [
                'rencana_aksi_id' => $node->id,
                'tahun' => $this->tahun,
                'triwulan' => $this->triwulan,
            ],
            [
                'tahun' => $this->tahun,
                'capaian_kinerja' => $capaianTersimpan,
                'realisasi_anggaran' => $this->realisasi_anggaran !== '' ? (float) $this->realisasi_anggaran : null,
                'catatan_evaluasi' => $this->catatan_evaluasi ?: null,
                'rekomendasi' => $this->rekomendasi_ra ?: null,
                'status' => MonitoringRencanaAksi::STATUS_DRAFT,
            ]
        );

        // Simpan capaian triwulan lain dari isian 4 bagian. Nilai yang dikosongkan
        // ikut disimpan sebagai null; triwulan yang terkunci tidak boleh ditimpa.
        $terkunci = PeriodLock::where('tahun', $this->tahun)
            ->where('is_locked', true)
            ->pluck('triwulan')
            ->all();

        foreach ([1, 2, 3, 4] as $tw) {
            if ($tw === $this->triwulan || in_array($tw, $terkunci, true)) {
                continue;
            }

            MonitoringRencanaAksi::updateOrCreate(
                [
                    'rencana_aksi_id' => $node->id,
                    'tahun' => $this->tahun,
                    'triwulan' => $tw,
                ],
                [
                    'tahun' => $this->tahun,
                    'capaian_kinerja' => $this->numericInput($this->{'capaian_tw_'.$tw}),
                    'status' => MonitoringRencanaAksi::STATUS_DRAFT,
                ]
            );
        }

        $this->saveMetadataMonitoring($node, $metadata, $evaluation, $targetMetadata, $capaianTersimpan);

        $this->dispatch('notify', message: 'Data Rencana Aksi tersimpan.', type: 'success');
        $this->closeFormRA();
        $this->invalidateRaRowsCache();
    }

    // ─── Helpers ─────────────────────────────────────────

    /**
     * Hak edit node monev: Admin Perencana bebas (gate Mode Edit tetap berlaku
     * via canMutate); Operator Bidang hanya pada node milik bidangnya;
     * node tanpa bidang hanya bisa diinput Admin Perencana.
     */
    public function canInputMetadataNode(RencanaAksi $node): bool
    {
        $user = auth()->user();

        return $user
            && $user->canMutate('monev.metadata-input')
            && $this->userCanEditNode($node);
    }

    public function userCanEditNode(RencanaAksi $node): bool
    {
        $user = auth()->user();

        if (! $user || ! $user->canMutate('monev.input')) {
            return false;
        }

        if (! $user->isOperator()) {
            return true;
        }

        $bidangEfektif = $node->bidangIdEfektif();

        return $bidangEfektif !== null && $bidangEfektif === (int) $user->bidang_id;
    }

    protected function denyNodeEdit(): void
    {
        $this->dispatch('notify', message: 'Anda tidak berhak mengubah data rencana aksi bidang lain.', type: 'error');
    }
}

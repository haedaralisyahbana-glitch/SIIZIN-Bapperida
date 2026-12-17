@props([
    'row',
    'triwulan',
    'triwulanLabel' => [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'],
    'bulanNama' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
    'editable' => false,
])

@php
    $node = $row['node'];
    $monitoring = $row['monitoring'] ?? null;
    $realisasi = $row['realisasi'] ?? null;
    $parentSubKegiatan = $row['parent_sub_kegiatan'] ?? null;
    $parentCapaian = $row['parent_capaian'] ?? null;
    $deltaCapaian = $row['delta_capaian'] ?? null;
    $metadata = $row['metadata'] ?? null;
    $metadataSource = $row['metadata_source'] ?? null;
    $formulaText = $row['formula_text'] ?? null;
    $pj = $row['pj'] ?? '-';
    $capaianTerpakai = (float) ($row['capaian_terpakai'] ?? 0);
    $anggaran = (float) ($row['anggaran'] ?? 0);
    $capaianRp = (float) ($row['capaian_rp'] ?? 0);
    $budgetPercent = $anggaran > 0 ? min(100, max(0, ($capaianRp / $anggaran) * 100)) : 0.0;
    $baselineNode = $row['baseline_node'] ?? $node;
    $sumberData = $row['sumber_data'] ?? 'Rencana Aksi Utama';
    $targetIndikator = $row['target_indikator'] ?? $node->target_indikator;
    $targetTw = [
        $row['target_tw1'] ?? $node->target_tw1,
        $row['target_tw2'] ?? $node->target_tw2,
        $row['target_tw3'] ?? $node->target_tw3,
        $row['target_tw4'] ?? $node->target_tw4,
    ];
    $realisasiAnggaran = (float) ($row['realisasi_anggaran'] ?? $capaianRp);
    $capaianAnggaran = $row['capaian_anggaran'] ?? null;
    $jadwalNorm = $row['schedule'] ?? $node->jadwalBulanNormalized();
    $realisasiNorm = $realisasi ? $realisasi->realisasiBulanNormalized() : array_fill(0, 12, false);
    $lastCapaian = null;
    $lastTw = null;

    foreach ($node->monitoringSemua->sortByDesc('triwulan') as $monitoringItem) {
        if ($monitoringItem->capaian_kinerja !== null) {
            $lastTw = (int) $monitoringItem->triwulan;
            $lastCapaian = (float) $monitoringItem->capaian_kinerja;
            break;
        }
    }

    $jumlahRencana = count(array_filter($jadwalNorm));
    $jumlahRealisasi = count(array_filter($realisasiNorm));
    $deltaPositive = $deltaCapaian === null || (float) $deltaCapaian >= 0;
    $persentaseBerjalan = (float) ($row['persentase_berjalan'] ?? 0);
    $akumulasiCapaian = $row['akumulasi_capaian'] ?? null;
    $rencanaBulanSampai = (int) ($row['rencana_bulan_sampai'] ?? 0);
    $realisasiBulanSampai = (int) ($row['realisasi_bulan_sampai'] ?? 0);
    $metadataTarget = $row['metadata_target'] ?? null;
    $metadataComparison = $row['metadata_comparison'] ?? null;
    $scheduleInherited = (bool) ($row['schedule_inherited'] ?? false);
    $parentAnggaran = $row['parent_anggaran'] ?? null;
    $capaianPerhitungan = (float) ($row['capaian_perhitungan'] ?? 0);
    $capaianAnggaranEfektif = $capaianAnggaran !== null
        ? (float) $capaianAnggaran
        : ($anggaran > 0 ? round(($realisasiAnggaran / $anggaran) * 100, 2) : null);
    $selisihBulan = $rencanaBulanSampai - $realisasiBulanSampai;
@endphp

<article
    wire:key="monev-card-{{ $node->id }}"
    data-ra-key="{{ $node->id }}"
    x-bind:class="isOpen({{ $node->id }}) ? 'xl:col-span-2 border-teal-300 ring-2 ring-teal-500/20 dark:border-teal-700' : ''"
    class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_8px_28px_rgba(15,23,42,0.05)] transition duration-200 hover:border-teal-200 hover:shadow-[0_14px_34px_rgba(15,118,110,0.10)] dark:border-slate-800 dark:bg-slate-900 dark:shadow-none dark:hover:border-teal-800"
>
    <div class="flex items-start gap-2 p-4 sm:gap-3 sm:px-5">
        <button type="button" x-on:click="toggle({{ $node->id }})" :aria-expanded="isOpen({{ $node->id }}) ? 'true' : 'false'" class="flex min-w-0 flex-1 flex-wrap items-center gap-x-3 gap-y-2 rounded-xl text-left outline-none focus-visible:ring-2 focus-visible:ring-teal-500/40">
            <div class="flex shrink-0 flex-col items-center gap-1">
                <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg px-1.5 text-[10px] font-extrabold tracking-wide {{ $node->isRencanaAksi() ? 'bg-violet-100 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' }}">
                    {{ $node->isRencanaAksi() ? 'RA' : 'SK' }}
                </span>
                @if ($node->hasPerubahan())
                    <span class="inline-flex h-4 items-center rounded bg-amber-100 px-1 text-[9px] font-extrabold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300" title="Ada perubahan rencana aksi">P</span>
                @endif
            </div>

            <div class="min-w-0 flex-1 basis-56">
                <h2 class="line-clamp-2 text-[13px] font-bold leading-snug tracking-tight text-slate-800 dark:text-slate-100" title="{{ $baselineNode->nama_tampil }}">{{ $baselineNode->nama_tampil }}</h2>
                <p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                    @if ($parentSubKegiatan)
                        <span class="line-clamp-1 max-w-full" title="{{ $parentSubKegiatan->nama_tampil }}">Induk: {{ $parentSubKegiatan->nama_tampil }}</span>
                    @else
                        <span class="text-slate-400">Tanpa induk Sub Kegiatan</span>
                    @endif
                    <span class="inline-flex items-center gap-1 text-slate-400">
                        <span class="material-symbols-outlined text-[13px] text-teal-600 dark:text-teal-300">person</span>{{ $pj }}
                    </span>
                    <span class="rounded bg-slate-100 px-1 py-0.5 text-[9px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-300">{{ $sumberData }}</span>
                </p>
            </div>

            <div class="flex shrink-0 items-center gap-1.5">
                <span class="flex flex-col rounded-lg bg-slate-50 px-2 py-1 dark:bg-slate-800/60">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Capaian RA</span>
                    <span class="text-xs font-extrabold tabular leading-tight text-emerald-600 dark:text-emerald-400">{{ number_format($capaianTerpakai, 2, ',', '.') }}%</span>
                </span>
                <span class="hidden flex-col rounded-lg bg-slate-50 px-2 py-1 dark:bg-slate-800/60 sm:flex">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Capaian SK</span>
                    <span class="text-xs font-extrabold tabular leading-tight text-blue-600 dark:text-blue-300">{{ $parentCapaian !== null ? number_format((float) $parentCapaian, 2, ',', '.') . '%' : '—' }}</span>
                </span>
                <span class="hidden flex-col rounded-lg bg-slate-50 px-2 py-1 dark:bg-slate-800/60 md:flex">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Anggaran</span>
                    <span class="text-xs font-extrabold tabular leading-tight text-teal-700 dark:text-teal-300">{{ $capaianAnggaranEfektif !== null ? number_format($capaianAnggaranEfektif, 1, ',', '.') . '%' : '—' }}</span>
                </span>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                @if ($monitoring)
                    <x-status-badge :status="$monitoring->status" />
                @else
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                        <span class="material-symbols-outlined text-[15px]">schedule</span>
                        Belum Entri
                    </span>
                @endif
                <span class="inline-flex items-center gap-1 rounded-lg px-1.5 py-1 text-[11px] font-bold text-slate-500 transition group-hover:text-teal-700 dark:text-slate-400 dark:group-hover:text-teal-300">
                    <span x-text="isOpen({{ $node->id }}) ? 'Tutup Detail' : 'Lihat Detail'">Lihat Detail</span>
                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200" :class="isOpen({{ $node->id }}) ? 'rotate-180' : ''">keyboard_arrow_down</span>
                </span>
            </div>
        </button>

        <div class="flex shrink-0 items-center gap-1.5">
            @if ($editable)
                <button wire:click="openInputRA({{ $node->id }})" wire:target="openInputRA({{ $node->id }})" wire:loading.attr="disabled" type="button" class="inline-flex h-8 items-center gap-1.5 rounded-lg bg-teal-600 px-2.5 text-[11px] font-bold text-white shadow-sm transition hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500/30 disabled:cursor-wait disabled:opacity-60">
                    <span class="material-symbols-outlined text-[15px]">edit</span>
                    {{ $monitoring ? 'Edit' : 'Entri' }}
                </button>
            @else
                <button wire:click="openInputRA({{ $node->id }})" wire:target="openInputRA({{ $node->id }})" wire:loading.attr="disabled" type="button" title="Buka formulir entri (mode lihat)" class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 text-[11px] font-semibold text-slate-600 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-700 dark:hover:bg-teal-950/40">
                    <span class="material-symbols-outlined text-[15px]">visibility</span>
                    Lihat
                </button>
            @endif
        </div>
    </div>

    <template x-if="isOpen({{ $node->id }})">
        <div x-transition class="border-t border-slate-100 dark:border-slate-800">
            <div class="grid gap-px bg-slate-100 dark:bg-slate-800 md:grid-cols-[1.1fr_1.5fr_1fr]">
                <div class="bg-white p-5 dark:bg-slate-900">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-teal-700 dark:bg-teal-950/50 dark:text-teal-300">
                            <span class="material-symbols-outlined text-[27px]">checklist_rtl</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Realisasi</p>
                            <p class="mt-0.5 text-sm font-extrabold tracking-wide text-slate-800 dark:text-slate-100">JFM…ND</p>
                            <p class="mt-0.5 text-[11px] text-slate-500 dark:text-slate-400">Rencana (12 Bln) · {{ $jumlahRencana }} bulan</p>
                            <p class="mt-0.5 text-[11px] text-emerald-600 dark:text-emerald-400">Realisasi (12 Bln) · {{ $jumlahRealisasi }} bulan</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white p-5 dark:bg-slate-900">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Rumus Metadata</p>
                        @if ($metadata)
                            <span class="rounded-md bg-teal-50 px-1.5 py-0.5 text-[9px] font-bold text-teal-700 dark:bg-teal-950/50 dark:text-teal-300">{{ $metadataSource }}</span>
                        @endif
                    </div>
                    @if ($metadata)
                        <p class="mt-1 text-xs font-bold text-teal-700 dark:text-teal-300">{{ $metadata->kode_indikator }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-600 dark:text-slate-300" title="{{ $formulaText }}">{{ $formulaText ?: 'Rumus belum tersedia.' }}</p>
                    @else
                        <p class="mt-2 text-xs text-slate-400">Belum terhubung ke metadata.</p>
                    @endif
                </div>
                <div class="bg-white p-5 dark:bg-slate-900">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Capaian TW Terakhir</p>
                    @if ($lastCapaian !== null)
                        <p class="mt-1 text-xl font-extrabold tabular tracking-tight text-emerald-600 dark:text-emerald-400">{{ number_format($lastCapaian, 2, ',', '.') }}%</p>
                        <p class="mt-0.5 text-[11px] font-semibold text-slate-400">TW {{ $triwulanLabel[$lastTw] ?? '-' }}</p>
                    @else
                        <p class="mt-2 text-lg font-bold text-slate-300 dark:text-slate-600">—</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Belum ada data</p>
                    @endif
                </div>
            </div>

            <div class="border-b border-slate-100 p-5 dark:border-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-extrabold text-slate-800 dark:text-slate-100">Target Acuan Admin</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Baseline yang menjadi patokan bidang untuk periode ini.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @if ($scheduleInherited)
                            <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold text-amber-700 dark:bg-amber-950/40 dark:text-amber-300">Jadwal diwarisi</span>
                        @endif
                        <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">{{ $sumberData }}</span>
                    </div>
                </div>
                <div class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Tahunan</p>
                        <p class="mt-1 text-sm font-extrabold text-slate-800 dark:text-slate-100">{{ $targetIndikator ?: '—' }}</p>
                    </div>
                    @foreach ($targetTw as $index => $target)
                        <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target TW {{ $triwulanLabel[$index + 1] }}</p>
                            <p class="mt-1 text-sm font-extrabold tabular text-slate-800 dark:text-slate-100">{{ $target !== null && $target !== '' ? number_format((float) $target, 2, ',', '.') : '—' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 border-b border-slate-100 dark:border-slate-800 sm:grid-cols-4">
                <div class="border-r border-slate-100 px-5 py-4 dark:border-slate-800">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian RA</p>
                    <p class="mt-1 text-base font-extrabold tabular text-emerald-600 dark:text-emerald-400">{{ number_format($capaianTerpakai, 2, ',', '.') }}%</p>
                </div>
                <div class="border-r border-slate-100 px-5 py-4 dark:border-slate-800 sm:border-r">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian SK</p>
                    <p class="mt-1 text-base font-extrabold tabular text-blue-600 dark:text-blue-300">{{ $parentCapaian !== null ? number_format((float) $parentCapaian, 2, ',', '.') . '%' : '—' }}</p>
                </div>
                <div class="border-r border-slate-100 px-5 py-4 dark:border-slate-800">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Selisih</p>
                    <p class="mt-1 text-base font-extrabold tabular {{ $deltaPositive ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $deltaCapaian !== null ? ($deltaCapaian > 0 ? '+' : '') . number_format((float) $deltaCapaian, 2, ',', '.') . '%' : '—' }}</p>
                </div>
                <div class="px-5 py-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Akumulasi Capaian</p>
                    <p class="mt-1 text-base font-extrabold tabular text-slate-800 dark:text-slate-100">{{ $akumulasiCapaian !== null ? number_format((float) $akumulasiCapaian, 2, ',', '.') . '%' : '—' }}</p>
                </div>
            </div>

            <div class="border-b border-slate-100 p-5 dark:border-slate-800">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="text-xs font-extrabold text-slate-800 dark:text-slate-100">Progres &amp; Baseline</p>
                        <p class="mt-0.5 text-[11px] text-slate-400">Perbandingan realisasi terhadap rencana sampai triwulan berjalan.</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold {{ $monitoring ? 'text-emerald-600 dark:text-emerald-400' : 'text-amber-600 dark:text-amber-400' }}">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Status &amp; Aksi</span>
                        <span class="h-2 w-2 rounded-full {{ $monitoring ? 'bg-emerald-500' : 'bg-amber-400' }}"></span>
                        {{ $monitoring ? 'Tersimpan' : 'Belum tersimpan' }}
                    </span>
                </div>
                <div class="mt-3 grid gap-2 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">% Fisik Berjalan</p>
                        <p class="mt-1 text-sm font-extrabold tabular {{ $persentaseBerjalan >= 100 ? 'text-emerald-600 dark:text-emerald-400' : ($persentaseBerjalan >= 50 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">{{ number_format($persentaseBerjalan, 1, ',', '.') }}%</p>
                        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                            <div class="h-full rounded-full bg-teal-600 dark:bg-teal-400" style="width: {{ min(100, max(0, $persentaseBerjalan)) }}%"></div>
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Bulan Twins (sampai TW {{ $triwulanLabel[$triwulan] }})</p>
                        <p class="mt-1 text-sm font-extrabold tabular text-slate-800 dark:text-slate-100">{{ $rencanaBulanSampai }} / {{ $realisasiBulanSampai }}</p>
                        <p class="mt-1 text-[10px] font-semibold {{ $selisihBulan > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400' }}">Selisih {{ $selisihBulan > 0 ? '+' : '' }}{{ $selisihBulan }} bulan</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Metadata</p>
                        <p class="mt-1 text-sm font-extrabold tabular text-slate-800 dark:text-slate-100">{{ $metadataTarget !== null ? number_format((float) $metadataTarget, 2, ',', '.') : '—' }}</p>
                        <p class="mt-1 text-[10px] font-semibold text-slate-400">Tercapai: {{ $metadataComparison !== null ? number_format((float) $metadataComparison, 2, ',', '.') . '%' : '—' }}</p>
                    </div>
                    <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pagu Anggaran</p>
                        <p class="mt-1 truncate text-sm font-extrabold tabular text-slate-800 dark:text-slate-100" title="Rp {{ number_format($anggaran, 0, ',', '.') }}">{{ $anggaran > 0 ? 'Rp ' . number_format($anggaran, 0, ',', '.') : '—' }}</p>
                        <p class="mt-1 truncate text-[10px] font-semibold text-slate-400" title="Rp {{ number_format((float) $parentAnggaran, 0, ',', '.') }}">Pagu induk: {{ $parentAnggaran !== null ? 'Rp ' . number_format((float) $parentAnggaran, 0, ',', '.') : '—' }}</p>
                    </div>
                </div>
                @if ($capaianPerhitungan > 0 && abs($capaianPerhitungan - $realisasiAnggaran) > 0.5)
                    <p class="mt-2 text-[11px] font-semibold text-slate-500 dark:text-slate-400">Capaian performatif setara Rp {{ number_format($capaianPerhitungan, 0, ',', '.') }}, sedangkan realisasi tercatat Rp {{ number_format($realisasiAnggaran, 0, ',', '.') }}.</p>
                @endif
            </div>

            <div class="space-y-4 p-5">
                <x-monev-row-detail :row="$row" :triwulan="$triwulan" :bulan-nama="$bulanNama" />
            </div>
        </div>
    </template>
</article>

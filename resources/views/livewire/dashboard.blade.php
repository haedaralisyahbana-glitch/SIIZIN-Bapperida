@php
    $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
    $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $ringkasan = $this->ringkasanAnggaran;
    $kinerja = $this->ringkasanKinerja;
    $paguStatistik = $this->statistikPagu;
    $perTriwulan = $this->distribusiRealisasiPerTriwulan;
    $warnings = $this->earlyWarnings;
    $statusBidang = $this->statusEntriRencanaAksi;
    $filterAktif = $filterBidang !== null;
@endphp

<div class="space-y-5 pb-10">
    {{-- Breadcrumb + Judul --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_8px_28px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900 sm:p-6">
        <nav class="mb-4 flex items-center gap-2 text-[11px] font-medium text-slate-400" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}" class="transition hover:text-teal-700 dark:hover:text-teal-300">Beranda</a>
            <span>/</span>
            <span class="font-semibold text-teal-700 dark:text-teal-300">Dashboard</span>
        </nav>
        <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Dashboard Monitoring Operasional</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-3 py-1 text-xs font-extrabold tracking-wide text-teal-700 dark:bg-teal-950/50 dark:text-teal-300">TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}</span>
                </div>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500 dark:text-slate-400">Ringkasan pagu, realisasi, dan serapan anggaran pelaksanaan Rencana Aksi beserta status entri monev per bidang.</p>
            </div>
            <div class="flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
                <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 transition focus-within:border-teal-400 focus-within:ring-2 focus-within:ring-teal-500/10 dark:border-slate-800 dark:bg-slate-900">
                    <span class="material-symbols-outlined text-[17px] text-slate-400">calendar_today</span>
                    <span class="sr-only">Tahun anggaran</span>
                    <select wire:model.live="tahun" class="max-w-[110px] bg-transparent text-xs font-bold text-slate-700 outline-none dark:text-slate-200">
                        @foreach (range(($tahun - 2), ($tahun + 1)) as $th)
                            <option value="{{ $th }}">Tahun {{ $th }}</option>
                        @endforeach
                    </select>
                </label>
                <div class="flex items-center gap-1 rounded-xl border border-slate-200 bg-slate-50 p-1 dark:border-slate-800 dark:bg-slate-800/50" role="tablist" aria-label="Pilih triwulan">
                    @foreach ([1, 2, 3, 4] as $tw)
                        <button wire:click="$set('triwulan', {{ $tw }})" type="button" role="tab" aria-selected="{{ $triwulan === $tw ? 'true' : 'false' }}" class="rounded-lg px-2.5 py-1.5 text-[11px] font-bold transition focus:outline-none focus:ring-2 focus:ring-teal-500/30 {{ $triwulan === $tw ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white hover:text-teal-700 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-teal-300' }}">TW {{ $triwulanLabel[$tw] }}</button>
                    @endforeach
                </div>
                @can('laporan.export')
                    <a href="{{ route('laporan.index') }}" class="btn-primary inline-flex items-center gap-2 rounded-xl bg-teal-600 px-3.5 py-2.5 text-xs font-bold text-white transition hover:bg-teal-700">
                        <span class="material-symbols-outlined text-[17px]">download</span>
                        Ekspor Laporan
                    </a>
                @endcan
            </div>
        </div>
    </section>

    {{-- KPI Anggaran --}}
    <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Ringkasan anggaran">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_5px_18px_rgba(15,23,42,0.035)] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pagu Anggaran</p>
                <span class="material-symbols-outlined text-[18px] text-teal-600 dark:text-teal-300">account_balance_wallet</span>
            </div>
            <p class="mt-2 truncate text-base font-extrabold tabular tracking-tight text-slate-900 dark:text-white" title="Rp {{ number_format($ringkasan['total_anggaran'], 0, ',', '.') }}">{{ $ringkasan['total_anggaran'] > 0 ? 'Rp ' . number_format($ringkasan['total_anggaran'], 0, ',', '.') : '—' }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Pagu node TW {{ $triwulanLabel[$triwulan] }} (tanpa dobel hitung)</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/20">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-700 dark:text-emerald-300">Realisasi / Capaian Berhasil</p>
                <span class="material-symbols-outlined text-[18px] text-emerald-600 dark:text-emerald-400">trending_up</span>
            </div>
            <p class="mt-2 truncate text-base font-extrabold tabular tracking-tight text-emerald-700 dark:text-emerald-300" title="Rp {{ number_format($ringkasan['total_realisasi'], 0, ',', '.') }}">{{ $ringkasan['total_realisasi'] > 0 ? 'Rp ' . number_format($ringkasan['total_realisasi'], 0, ',', '.') : '—' }}</p>
            <p class="mt-1 text-[11px] text-emerald-700/70 dark:text-emerald-400/70">Nilai riil entri operator</p>
        </div>
        <div class="rounded-2xl border border-teal-200 bg-teal-50/70 p-4 dark:border-teal-900/60 dark:bg-teal-950/20">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">% Serapan Anggaran</p>
                <span class="material-symbols-outlined text-[18px] text-teal-600 dark:text-teal-400">donut_large</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold tabular tracking-tight text-teal-700 dark:text-teal-300">{{ number_format($ringkasan['persen_serapan'], 1) }}<span class="text-sm">%</span></p>
            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/70 dark:bg-slate-800">
                <div class="h-full rounded-full bg-teal-600 transition-all dark:bg-teal-400" style="width: {{ min(100, max(0, $ringkasan['persen_serapan'])) }}%"></div>
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_5px_18px_rgba(15,23,42,0.035)] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Sisa Pagu</p>
                <span class="material-symbols-outlined text-[18px] text-blue-600 dark:text-blue-300">savings</span>
            </div>
            <p class="mt-2 truncate text-base font-extrabold tabular tracking-tight {{ $ringkasan['sisa_pagu'] < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-blue-700 dark:text-blue-300' }}" title="Rp {{ number_format($ringkasan['sisa_pagu'], 0, ',', '.') }}">{{ $ringkasan['sisa_pagu'] !== 0.0 ? 'Rp ' . number_format($ringkasan['sisa_pagu'], 0, ',', '.') : '—' }}</p>
            <p class="mt-1 text-[11px] text-slate-400">
                @if ($ringkasan['jumlah_over'] > 0)
                    <span class="font-semibold text-rose-600 dark:text-rose-400">{{ $ringkasan['jumlah_over'] }} item over-spend</span>
                @else
                    Belum ada over-spend
                @endif
            </p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_5px_18px_rgba(15,23,42,0.035)] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Rencana Aksi</p>
                <span class="material-symbols-outlined text-[18px] text-violet-600 dark:text-violet-300">assignment</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold tabular tracking-tight text-slate-900 dark:text-white">{{ number_format($kinerja['jumlah_ra'], 0) }}<span class="ml-1 text-xs font-semibold text-slate-400">item</span></p>
            <p class="mt-1 text-[11px] text-slate-400">{{ $kinerja['jumlah_terentri'] }} terentri · rata-rata {{ number_format($kinerja['rata_capaian'], 2) }}%</p>
        </div>
        <div class="rounded-2xl border {{ $paguStatistik['ra_tanpa_pagu'] > 0 ? 'border-amber-200 bg-amber-50/70 dark:border-amber-900/60 dark:bg-amber-950/20' : 'border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900' }} p-4">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] {{ $paguStatistik['ra_tanpa_pagu'] > 0 ? 'text-amber-700 dark:text-amber-300' : 'text-slate-400' }}">RA Tanpa Pagu</p>
                <span class="material-symbols-outlined text-[18px] {{ $paguStatistik['ra_tanpa_pagu'] > 0 ? 'text-amber-600 dark:text-amber-400' : 'text-slate-400' }}">report_problem</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold tabular tracking-tight {{ $paguStatistik['ra_tanpa_pagu'] > 0 ? 'text-amber-700 dark:text-amber-300' : 'text-slate-900 dark:text-white' }}">{{ number_format($paguStatistik['ra_tanpa_pagu'], 0) }}</p>
            <p class="mt-1 text-[11px] text-slate-400">{{ $paguStatistik['pagu_tanpa_ra'] }} pagu tanpa RA anak</p>
        </div>
    </section>

    {{-- Realisasi per Triwulan --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900" aria-label="Realisasi anggaran per triwulan">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Realisasi Anggaran per Triwulan</p>
                <p class="mt-0.5 text-[11px] text-slate-400">Nilai riil entri operator per triwulan, dibandingkan pagu {{ number_format($ringkasan['total_anggaran'], 0, ',', '.') }}.</p>
            </div>
            <div class="flex items-center gap-3 text-[10px] font-semibold text-slate-400">
                <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-teal-600"></span>Realisasi</span>
                <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-slate-300"></span>Performa (capaian × pagu)</span>
            </div>
        </div>
        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($perTriwulan as $tw => $nilai)
                @php $persen = (float) $nilai['persen_serapan']; @endphp
                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">TW {{ $triwulanLabel[$tw] }}</p>
                        @if ($tw === $triwulan)
                            <span class="rounded-md bg-teal-600 px-1.5 py-0.5 text-[9px] font-extrabold text-white">Aktif</span>
                        @elseif ($tw < $triwulan)
                            <span class="text-[10px] font-semibold text-slate-400">Lalu</span>
                        @else
                            <span class="text-[10px] font-semibold text-slate-400">Nanti</span>
                        @endif
                    </div>
                    <p class="mt-1.5 truncate text-sm font-extrabold tabular text-slate-800 dark:text-slate-100" title="Rp {{ number_format((float) $nilai['realisasi'], 0, ',', '.') }}">{{ $nilai['realisasi'] > 0 ? 'Rp ' . number_format((float) $nilai['realisasi'], 0, ',', '.') : '—' }}</p>
                    <div class="relative mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                        <div class="absolute inset-y-0 left-0 rounded-full bg-slate-300 dark:bg-slate-600" style="width: {{ min(100, $nilai['performa'] > 0 && $ringkasan['total_anggaran'] > 0 ? ((float) $nilai['performa'] / $ringkasan['total_anggaran']) * 100 : 0) }}%"></div>
                        <div class="absolute inset-y-0 left-0 rounded-full bg-teal-600 transition-all dark:bg-teal-400" style="width: {{ min(100, max(0, $persen)) }}%"></div>
                    </div>
                    <p class="mt-1.5 text-[10px] font-semibold text-slate-500">{{ number_format($persen, 1) }}% dari pagu</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Peringatan Dini --}}
    @if ($warnings['total'] > 0 || $warnings['ra_tanpa_pagu'] > 0)
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_8px_28px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900">
            <div class="flex flex-wrap items-center justify-between gap-2 bg-rose-600 px-4 py-3 text-white">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">warning</span>
                    <h2 class="text-sm font-bold">Peringatan Dini Kinerja</h2>
                </div>
                <span class="rounded bg-white/20 px-2 py-0.5 text-xs font-semibold">{{ $warnings['total'] }} isu kinerja</span>
            </div>
            <div class="grid grid-cols-2 gap-3 bg-slate-50/50 p-4 lg:grid-cols-4 dark:bg-slate-800/20">
                @php
                    $warningCards = [
                        ['label' => 'Kritis (< 50%)', 'value' => $warnings['critical'], 'color' => 'text-rose-600 dark:text-rose-400'],
                        ['label' => 'Perhatian (50–79%)', 'value' => $warnings['warning'], 'color' => 'text-amber-600 dark:text-amber-400'],
                        ['label' => 'Aman (80–99%)', 'value' => $warnings['normal'], 'color' => 'text-teal-700 dark:text-teal-300'],
                        ['label' => 'Melebui Target (≥100%)', 'value' => $warnings['positive'], 'color' => 'text-emerald-600 dark:text-emerald-400'],
                        ['label' => 'Belum Entri Monev', 'value' => $warnings['overdue'], 'color' => 'text-slate-700 dark:text-slate-200'],
                        ['label' => 'RA Tanpa Pagu', 'value' => $warnings['ra_tanpa_pagu'], 'color' => 'text-amber-600 dark:text-amber-400'],
                    ];
                @endphp
                @foreach ($warningCards as $card)
                    <div class="rounded-xl border border-slate-200 bg-white p-2.5 dark:border-slate-700 dark:bg-slate-900">
                        <p class="text-[11px] font-semibold {{ $card['color'] }}">{{ $card['label'] }}</p>
                        <p class="mt-0.5 text-lg font-bold tabular text-slate-900 dark:text-white">{{ number_format($card['value'], 0) }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Status Entri & Serapan per Bidang --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-extrabold text-slate-800 dark:text-slate-100">Status Entri Rencana Aksi per Bidang</p>
                <p class="mt-0.5 text-[11px] text-slate-400">Dihitung dari Rencana Actions, diurutkan dari serapan anggaran terendah.</p>
            </div>
            @if ($filterAktif)
                <button wire:click="resetFilter" type="button" class="inline-flex items-center gap-1.5 self-start rounded-lg px-2.5 py-1.5 text-[11px] font-bold text-teal-700 transition hover:bg-teal-50 dark:text-teal-300 dark:hover:bg-teal-950/40 lg:self-auto">
                    <span class="material-symbols-outlined text-[15px]">restart_alt</span>
                    Reset filter
                </button>
            @endif
        </div>
        <div class="mt-3 flex flex-wrap gap-2" role="tablist" aria-label="Filter bidang">
            @php $isAllActive = is_null($filterBidang); @endphp
            <button wire:click="$set('filterBidang', null)" type="button" class="pill-bidang {{ $isAllActive ? 'pill-bidang-active' : 'pill-bidang-inactive' }}"><span class="material-symbols-outlined text-[16px]">apps</span>Semua Bidang</button>
            @foreach ($this->bidangList as $b)
                @php $isActive = (int) $filterBidang === (int) $b->id; @endphp
                <button wire:click="$set('filterBidang', {{ $b->id }})" type="button" class="pill-bidang {{ $isActive ? 'pill-bidang-active' : 'pill-bidang-inactive' }}">{{ $b->nama }}</button>
            @endforeach
        </div>
        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-left text-[10px] font-extrabold uppercase tracking-wider text-slate-400 dark:border-slate-800">
                        <th class="px-3 py-2.5">Bidang</th>
                        <th class="px-3 py-2.5 text-right">Total RA</th>
                        <th class="px-3 py-2.5 text-right">Terentri</th>
                        <th class="px-3 py-2.5 text-right">Belum Entri</th>
                        <th class="px-3 py-2.5 text-right">Pagu</th>
                        <th class="px-3 py-2.5 text-right">Realisasi</th>
                        <th class="px-3 py-2.5 text-right">% Serapan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse ($statusBidang as $item)
                        <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <td class="px-3 py-2.5">
                                <p class="truncate text-xs font-bold text-slate-800 dark:text-slate-100" title="{{ $item['bidang'] }}">{{ $item['bidang'] }}</p>
                                <p class="mt-0.5 font-mono text-[10px] font-bold text-teal-700 dark:text-teal-300">{{ $item['kode'] }}</p>
                            </td>
                            <td class="px-3 py-2.5 text-right tabular text-xs text-slate-600 dark:text-slate-300">{{ number_format($item['total_ra'], 0) }}</td>
                            <td class="px-3 py-2.5 text-right tabular text-xs text-emerald-600 dark:text-emerald-400">{{ number_format($item['terentri'], 0) }}</td>
                            <td class="px-3 py-2.5 text-right tabular text-xs {{ $item['belum_entri'] > 0 ? 'font-semibold text-amber-600 dark:text-amber-400' : 'text-slate-400' }}">{{ number_format($item['belum_entri'], 0) }}</td>
                            <td class="px-3 py-2.5 text-right tabular text-xs text-slate-600 dark:text-slate-300">{{ $item['pagu'] > 0 ? 'Rp ' . number_format($item['pagu'], 0, ',', '.') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right tabular text-xs text-slate-600 dark:text-slate-300">{{ $item['realisasi'] > 0 ? 'Rp ' . number_format($item['realisasi'], 0, ',', '.') : '—' }}</td>
                            <td class="px-3 py-2.5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <div class="h-1.5 w-16 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                        <div class="h-full rounded-full {{ $item['persen_serapan'] >= 80 ? 'bg-emerald-500' : ($item['persen_serapan'] >= 50 ? 'bg-amber-500' : 'bg-rose-500') }}" style="width: {{ min(100, max(0, $item['persen_serapan'])) }}%"></div>
                                    </div>
                                    <span class="tabular text-xs font-bold text-slate-700 dark:text-slate-200">{{ number_format($item['persen_serapan'], 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-xs text-slate-400">Belum ada Rencana Aksi terjadwal pada TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Matriks Progres (minimize per default) --}}
    <section
        class="space-y-3"
        aria-label="Matriks progres rencana aksi"
        x-data="{
            openIds: [],
            toggle(id) { this.openIds = this.openIds.includes(id) ? this.openIds.filter(v => v !== id) : [...this.openIds, id] },
            isOpen(id) { return this.openIds.includes(id) },
            visibleIds() { return Array.from(document.querySelectorAll('[data-monev-row]')).map(el => Number(el.dataset.monevRow)) },
            openCount() { return this.openIds.filter(id => this.visibleIds().includes(id)).length },
            openAll() { this.openIds = this.visibleIds() },
            closeAll() { this.openIds = [] },
            sort(kolom) { $wire.setSort(kolom) },
        }"
    >
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Matriks Progres Rencana Aksi</h2>
                <p class="mt-0.5 text-xs text-slate-400">{{ count($this->matriksProgresRencanaAksi) }} data ditampilkan untuk TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}. Tekan baris untuk membuka rincian anggaran.</p>
            </div>
            <div class="flex flex-wrap items-center gap-1.5">
                @foreach (['nama' => 'Nama', 'pagu' => 'Pagu', 'realisasi' => 'Realisasi', 'serapan' => 'Serapan', 'capaian' => 'Capaian'] as $key => $label)
                    <button type="button" x-on:click="sort('{{ $key }}')" class="rounded-lg border px-2 py-1.5 text-[11px] font-bold transition {{ $sortBy === $key ? 'border-teal-300 bg-teal-50 text-teal-700 dark:border-teal-700 dark:bg-teal-950/40 dark:text-teal-300' : 'border-slate-200 bg-white text-slate-500 hover:border-teal-200 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400' }}">
                        {{ $label }}
                        @if ($sortBy === $key)
                            <span class="material-symbols-outlined align-middle text-[13px]">{{ $sortDir === 'asc' ? 'arrow_upward' : 'arrow_downward' }}</span>
                        @endif
                    </button>
                @endforeach
                <button x-show="openCount() === 0" x-on:click="openAll()" type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-teal-700 dark:hover:bg-teal-950/40">
                    <span class="material-symbols-outlined text-[15px]">unfold_more</span>
                    Buka Semua
                </button>
                <button x-show="openCount() > 0" x-on:click="closeAll()" x-cloak type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-700 dark:hover:bg-teal-950/40">
                    <span class="material-symbols-outlined text-[15px]">unfold_less</span>
                    <span x-text="'Tutup Semua (' + openCount() + ')'">Tutup Semua</span>
                </button>
            </div>
        </div>

        <div class="space-y-2.5">
            @forelse ($this->matriksProgresRencanaAksi as $row)
                @php
                    $paguPersen = $row['capaian_anggaran'] ?? null;
                    $paguWarna = $paguPersen === null ? 'bg-slate-300' : ($paguPersen >= 80 ? 'bg-emerald-500' : ($paguPersen >= 50 ? 'bg-amber-500' : 'bg-rose-500'));
                @endphp
                <article
                    wire:key="dash-row-{{ $row['id'] }}-{{ $row['jenis'] }}"
                    data-monev-row="{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}"
                    x-bind:class="isOpen('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}') ? 'ring-2 ring-teal-500/20 border-teal-300 dark:border-teal-700' : ''"
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-[0_5px_18px_rgba(15,23,42,0.035)] transition dark:border-slate-800 dark:bg-slate-900"
                >
                    <div class="flex items-start gap-2 p-4 sm:px-5">
                        <button type="button" x-on:click="toggle('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}')" :aria-expanded="isOpen('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}') ? 'true' : 'false'" class="flex min-w-0 flex-1 flex-wrap items-center gap-x-3 gap-y-2 rounded-xl text-left outline-none focus-visible:ring-2 focus-visible:ring-teal-500/40">
                            <div class="flex shrink-0 flex-col items-center gap-1">
                                <span class="inline-flex h-7 min-w-7 items-center justify-center rounded-lg px-1.5 text-[10px] font-extrabold {{ $row['is_ra'] ? 'bg-violet-100 text-violet-700 dark:bg-violet-950/60 dark:text-violet-300' : 'bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300' }}">{{ $row['is_ra'] ? 'RA' : 'SK' }}</span>
                                @if ($row['is_revisi'])
                                    <span class="inline-flex h-4 items-center rounded bg-amber-100 px-1 text-[9px] font-extrabold text-amber-700 dark:bg-amber-950/70 dark:text-amber-300" title="Ada perubahan rencana aksi">P</span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1 basis-64">
                                <p class="line-clamp-2 text-[13px] font-bold leading-snug text-slate-800 dark:text-slate-100" title="{{ $row['nama'] }}">{{ $row['nama'] }}</p>
                                <p class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-[11px] text-slate-500 dark:text-slate-400">
                                    <span class="line-clamp-1 max-w-full" title="{{ $row['parent_nama'] }}">Induk: {{ $row['parent_nama'] }}</span>
                                    <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[13px] text-teal-600 dark:text-teal-300">person</span>{{ $row['penanggung_jawab'] }}</span>
                                    <span class="rounded bg-slate-100 px-1 py-0.5 text-[9px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-300">{{ $row['bidang_nama'] }}</span>
                                </p>
                            </div>

                            <div class="flex shrink-0 items-center gap-1.5">
                                <span class="hidden flex-col rounded-lg bg-slate-50 px-2 py-1 dark:bg-slate-800/60 sm:flex">
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Pagu</span>
                                    <span class="text-xs font-extrabold tabular leading-tight text-slate-700 dark:text-slate-200">{{ $row['anggaran'] > 0 ? 'Rp ' . number_format($row['anggaran'], 0, ',', '.') : '—' }}</span>
                                </span>
                                <span class="flex flex-col rounded-lg bg-slate-50 px-2 py-1 dark:bg-slate-800/60">
                                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400">Serapan</span>
                                    <span class="text-xs font-extrabold tabular leading-tight text-teal-700 dark:text-teal-300">{{ $paguPersen !== null ? number_format($paguPersen, 1, ',', '.') . '%' : '—' }}</span>
                                </span>
                                <x-status-badge :status="$row['monitoring']?->status ?? 'belum_entri'" />
                                <span class="inline-flex items-center gap-1 rounded-lg px-1.5 py-1 text-[11px] font-bold text-slate-500 dark:text-slate-400">
                                    <span x-text="isOpen('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}') ? 'Tutup' : 'Lihat'">Lihat</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200" :class="isOpen('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}') ? 'rotate-180' : ''">keyboard_arrow_down</span>
                                </span>
                            </div>
                        </button>
                    </div>

                    <template x-if="isOpen('{{ $row['id'] }}-{{ $row['jenis'] === 'Rencana Aksi' ? 'ra' : 'sk' }}')">
                        <div x-transition class="border-t border-slate-100 dark:border-slate-800">
                            <div class="grid gap-3 p-5 sm:grid-cols-2 xl:grid-cols-4">
                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pagu Anggaran</p>
                                    <p class="mt-1 truncate text-sm font-extrabold tabular text-slate-800 dark:text-slate-100" title="Rp {{ number_format($row['anggaran'], 0, ',', '.') }}">{{ $row['anggaran'] > 0 ? 'Rp ' . number_format($row['anggaran'], 0, ',', '.') : 'Belum ada pagu' }}</p>
                                    <p class="mt-1 text-[10px] font-semibold text-slate-400">{{ $row['is_ra'] ? 'Diwarisi dari ' . $row['parent_nama'] : $row['sumber_data'] }}</p>
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Realisasi TW {{ $triwulanLabel[$triwulan] }}</p>
                                    <p class="mt-1 truncate text-sm font-extrabold tabular text-emerald-600 dark:text-emerald-400" title="Rp {{ number_format($row['realisasi_anggaran'], 0, ',', '.') }}">{{ $row['realisasi_anggaran'] > 0 ? 'Rp ' . number_format($row['realisasi_anggaran'], 0, ',', '.') : '—' }}</p>
                                    @if ($row['monitoring']?->realisasi_anggaran === null)
                                        <p class="mt-1 text-[10px] font-semibold text-amber-600 dark:text-amber-400">Performa: Rp {{ number_format($row['capaian_perhitungan'], 0, ',', '.') }}</p>
                                    @else
                                        <p class="mt-1 text-[10px] font-semibold text-slate-400">Nilai riil entri operator</p>
                                    @endif
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">% Serapan &amp; Sisa Pagu</p>
                                    <p class="mt-1 text-sm font-extrabold tabular text-teal-700 dark:text-teal-300">{{ $paguPersen !== null ? number_format($paguPersen, 1, ',', '.') . '%' : '—' }}</p>
                                    <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                        <div class="h-full rounded-full {{ $paguWarna }}" style="width: {{ min(100, max(0, $paguPersen ?? 0)) }}%"></div>
                                    </div>
                                    <p class="mt-1.5 text-[10px] font-semibold {{ $row['sisa_pagu'] < 0 ? 'text-rose-600 dark:text-rose-400' : 'text-slate-500 dark:text-slate-400' }}">Sisa: {{ $row['sisa_pagu'] >= 0 ? '' : '-' }}Rp {{ number_format(abs($row['sisa_pagu']), 0, ',', '.') }}</p>
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian Kinerja</p>
                                    <p class="mt-1 text-sm font-extrabold tabular text-slate-800 dark:text-slate-100">{{ number_format($row['capaian_kinerja'], 2, ',', '.') }}%</p>
                                    <div class="mt-1.5 flex items-center justify-between text-[10px] text-slate-400">
                                        <span>Berjalan {{ number_format($row['persentase_berjalan'], 0) }}%</span>
                                        <span>Akumulasi {{ number_format($row['akumulasi_capaian'], 2, ',', '.') }}%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="grid gap-3 px-5 pb-5 sm:grid-cols-2">
                                <div class="rounded-xl border border-slate-100 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Realisasi per Triwulan</p>
                                    <div class="mt-3 space-y-1.5">
                                        @foreach ($row['realisasi_per_tw'] as $tw => $nilaiTw)
                                            <div class="flex items-center gap-2">
                                                <span class="w-8 shrink-0 text-[10px] font-bold text-slate-400">TW {{ $triwulanLabel[$tw] }}</span>
                                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                                    <div class="h-full rounded-full bg-teal-600 dark:bg-teal-400" style="width: {{ $row['anggaran'] > 0 ? min(100, max(0, ((float) $nilaiTw['realisasi'] / $row['anggaran']) * 100)) : 0 }}%"></div>
                                                </div>
                                                <span class="w-24 shrink-0 text-right tabular text-[10px] font-bold text-slate-600 dark:text-slate-300">{{ $nilaiTw['realisasi'] > 0 ? number_format($nilaiTw['realisasi'], 0, ',', '.') : '—' }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="rounded-xl border border-slate-100 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pelaksanaan 12 Bulan</p>
                                    <div class="mt-3 space-y-2">
                                        <div class="flex items-center gap-2">
                                            <span class="w-14 shrink-0 text-[10px] font-bold text-slate-400">Rencana</span>
                                            <div class="grid flex-1 grid-cols-12 gap-1">
                                                @for ($i = 0; $i < 12; $i++)
                                                    @php $terjadwal = (bool) ($row['jadwal'][$i] ?? false); $dalamTw = $i < $triwulan * 3; @endphp
                                                    <span class="inline-flex h-5 items-center justify-center rounded-md text-[9px] font-bold {{ $terjadwal ? ($dalamTw ? 'bg-teal-600 text-white' : 'bg-teal-200 text-teal-900 dark:bg-teal-800 dark:text-teal-100') : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-600' }}" title="{{ $bulanNama[$i] }}: {{ $terjadwal ? 'Terjadwal' : 'Tidak terjadwal' }}">{{ $bulanNama[$i][0] }}</span>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="w-14 shrink-0 text-[10px] font-bold text-slate-400">Realisasi</span>
                                            <div class="grid flex-1 grid-cols-12 gap-1">
                                                @for ($i = 0; $i < 12; $i++)
                                                    @php $terealisasi = (bool) ($row['realisasi_bulan'][$i] ?? false); $terjadwal = (bool) ($row['jadwal'][$i] ?? false); @endphp
                                                    <span class="inline-flex h-5 items-center justify-center rounded-md text-[9px] font-bold {{ $terealisasi ? 'bg-emerald-600 text-white' : ($terjadwal ? 'bg-amber-200 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-600') }}" title="{{ $bulanNama[$i] }}: {{ $terealisasi ? 'Terealisasi' : 'Belum terealisasi' }}">{{ $bulanNama[$i][0] }}</span>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @if ($row['metadata'] || $row['catatan'] || $row['rekomendasi'])
                                <div class="grid gap-3 px-5 pb-5 sm:grid-cols-2">
                                    @if ($row['metadata'])
                                        <div class="rounded-xl border border-teal-100 bg-teal-50/40 p-3 dark:border-teal-900/60 dark:bg-teal-950/20">
                                            <div class="flex items-center justify-between gap-2">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-teal-700 dark:text-teal-300">Metadata Renstra</p>
                                                <span class="rounded bg-white px-1.5 py-0.5 text-[9px] font-bold text-teal-700 dark:bg-slate-900 dark:text-teal-300">{{ $row['metadata']['sumber'] }}</span>
                                            </div>
                                            <p class="mt-1 text-xs font-bold text-teal-700 dark:text-teal-300">{{ $row['metadata']['kode'] }}</p>
                                            <div class="mt-2 grid grid-cols-3 gap-2 text-[10px]">
                                                <div><span class="block text-slate-400">Target</span><strong class="tabular text-slate-700 dark:text-slate-100">{{ $row['metadata']['target'] !== null ? number_format($row['metadata']['target'], 2, ',', '.') : '—' }}</strong></div>
                                                <div><span class="block text-slate-400">Hasil</span><strong class="tabular text-slate-700 dark:text-slate-100">{{ $row['metadata']['hasil'] !== null ? number_format($row['metadata']['hasil'], 2, ',', '.') : '—' }}</strong></div>
                                                <div><span class="block text-slate-400">Tercapai</span><strong class="tabular text-emerald-600 dark:text-emerald-400">{{ $row['metadata']['tercapai'] !== null ? number_format($row['metadata']['tercapai'], 2, ',', '.') . '%' : '—' }}</strong></div>
                                            </div>
                                            @if ($row['metadata']['error'])
                                                <p class="mt-1.5 text-[10px] font-semibold text-rose-600 dark:text-rose-400">{{ $row['metadata']['error'] }}</p>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($row['catatan'] || $row['rekomendasi'])
                                        <div class="rounded-xl border border-slate-100 bg-slate-50/80 p-3 dark:border-slate-800 dark:bg-slate-800/40">
                                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Catatan &amp; Rekomendasi</p>
                                            @if ($row['catatan'])
                                                <p class="mt-1.5 text-xs leading-relaxed text-slate-600 dark:text-slate-300"><span class="font-bold text-slate-800 dark:text-slate-100">Catatan:</span> {{ $row['catatan'] }}</p>
                                            @endif
                                            @if ($row['rekomendasi'])
                                                <p class="mt-1 text-xs leading-relaxed text-teal-700 dark:text-teal-300"><span class="font-bold">Rekomendasi:</span> {{ $row['rekomendasi'] }}</p>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </template>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-900">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800"><span class="material-symbols-outlined text-2xl">search_off</span></span>
                    <p class="mt-3 text-sm font-bold text-slate-700 dark:text-slate-200">Belum ada Rencana Aksi terjadwal pada triwulan ini.</p>
                    <p class="mt-1 text-xs text-slate-400">Coba ubah triwulan, tahun, atau filter bidang.</p>
                </div>
            @endforelse
        </div>
    </section>

    {{-- Log --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900" aria-label="Log pembaruan data">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px] text-amber-500">history</span>
                <p class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Log Pembaruan Data</p>
            </div>
            <span class="text-[11px] text-slate-400">Audit Trail Aktivitas Sistem</span>
        </div>
        <div class="mt-3 divide-y divide-slate-100 dark:divide-slate-800">
            @forelse ($this->recentLogs as $log)
                <div class="flex items-center justify-between gap-3 py-2.5 text-xs">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-slate-800 dark:text-slate-100" title="{{ $log->description }}">{{ $log->description }}</p>
                        <p class="text-[11px] text-slate-500 dark:text-slate-400">Aktor: <span class="font-medium text-teal-700 dark:text-teal-300">{{ $log->causer_name }}</span></p>
                    </div>
                    <div class="shrink-0 text-right">
                        <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600 dark:bg-slate-800 dark:text-slate-300">{{ $log->event }}</span>
                        <p class="mt-1 text-[10px] text-slate-500 dark:text-slate-500">{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</p>
                    </div>
                </div>
            @empty
                <p class="py-4 text-center text-xs text-slate-400">Belum ada riwayat aktivitas yang tercatat.</p>
            @endforelse
        </div>
    </section>
</div>

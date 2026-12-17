@php
    $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
    $bulanNama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $livePreview = $this->livePreviewRA;
    $ringkasan = $this->ringkasanKeuangan;
    $rencanaAwal = $livePreview['rencanaAwal'];
    $filterAktif = $filterBidang !== null || $filterPJ !== '' || $search !== '';
@endphp

<div class="space-y-5 pb-10">
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-[0_8px_28px_rgba(15,23,42,0.04)] dark:border-slate-800 dark:bg-slate-900 dark:shadow-none sm:p-6">
        <nav class="mb-4 flex items-center gap-2 text-[11px] font-medium text-slate-400" aria-label="Breadcrumb">
            <a href="{{ route('dashboard') }}" class="transition hover:text-teal-700 dark:hover:text-teal-300">Beranda</a>
            <span>/</span>
            <span class="font-semibold text-teal-700 dark:text-teal-300">Monev Triwulanan</span>
        </nav>
        <div class="flex flex-col gap-5 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">Monev Triwulanan</h1>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-teal-50 px-3 py-1 text-xs font-extrabold tracking-wide text-teal-700 dark:bg-teal-950/50 dark:text-teal-300">TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}</span>
                    @if ($this->isLocked)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-1 text-[11px] font-bold text-amber-700 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300">
                            <span class="material-symbols-outlined text-[15px]">lock</span>
                            Dikunci
                        </span>
                    @endif
                </div>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-slate-500 dark:text-slate-400">Pantau capaian Rencana Aksi secara ringkas, bandingkan dengan Sub Kegiatan induk, dan sederhanakan alur kerja dari satu ruang kerja.</p>
            </div>
            <div class="flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 p-1 dark:border-slate-800 dark:bg-slate-800/50" role="tablist" aria-label="Pilih triwulan">
                    <span class="hidden px-2 text-[10px] font-bold uppercase tracking-wider text-slate-400 sm:inline">TW</span>
                    @foreach ([1, 2, 3, 4] as $tw)
                        <button wire:click="$set('triwulan', {{ $tw }})" type="button" role="tab" aria-selected="{{ $triwulan === $tw ? 'true' : 'false' }}" class="rounded-lg px-3 py-2 text-[11px] font-bold transition focus:outline-none focus:ring-2 focus:ring-teal-500/30 {{ $triwulan === $tw ? 'bg-teal-600 text-white shadow-sm' : 'text-slate-500 hover:bg-white hover:text-teal-700 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-teal-300' }}">TW {{ $triwulanLabel[$tw] }}</button>
                    @endforeach
                </div>
                <label class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 transition focus-within:border-teal-400 focus-within:ring-2 focus-within:ring-teal-500/10 dark:border-slate-800 dark:bg-slate-900">
                    <span class="material-symbols-outlined text-[17px] text-slate-400">person_search</span>
                    <span class="sr-only">Filter penanggung jawab</span>
                    <select wire:model.live="filterPJ" class="max-w-[160px] bg-transparent text-xs font-bold text-slate-700 outline-none dark:text-slate-200">
                        <option value="">Semua PJ</option>
                        @foreach ($this->pjList as $pj)
                            <option value="{{ $pj }}">{{ $pj }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="relative flex min-w-0 items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5 transition focus-within:border-teal-400 focus-within:ring-2 focus-within:ring-teal-500/10 dark:border-slate-800 dark:bg-slate-900 sm:w-64">
                    <span class="material-symbols-outlined text-[18px] text-slate-400">search</span>
                    <span class="sr-only">Cari Rencana Aksi</span>
                    <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari Rencana Aksi..." class="min-w-0 flex-1 bg-transparent text-xs font-medium text-slate-700 outline-none placeholder:text-slate-400 dark:text-slate-200">
                    @if ($search !== '')
                        <button wire:click="$set('search', '')" type="button" aria-label="Hapus pencarian" class="text-slate-400 transition hover:text-teal-700 dark:hover:text-teal-300">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                        </button>
                    @endif
                </label>
            </div>
        </div>
    </section>

    <section class="grid grid-cols-2 gap-3 lg:grid-cols-4" aria-label="Ringkasan Monev">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_5px_18px_rgba(15,23,42,0.035)] dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Rencana Aksi</p>
                <span class="material-symbols-outlined text-[18px] text-teal-600 dark:text-teal-300">assignment</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold tabular tracking-tight text-slate-900 dark:text-white">{{ count($raRows) }}<span class="ml-1 text-xs font-semibold text-slate-400">item</span></p>
            <p class="mt-1 text-[11px] text-slate-400">TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-[0_5px_18px_rgba(15,23,42,0.035)] dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pagu Anggaran</p>
                <span class="material-symbols-outlined text-[18px] text-blue-600 dark:text-blue-300">account_balance_wallet</span>
            </div>
            <p class="mt-2 truncate text-base font-extrabold tabular tracking-tight text-slate-900 dark:text-white" title="Rp {{ number_format($ringkasan['total_anggaran'], 0, ',', '.') }}">{{ $ringkasan['total_anggaran'] > 0 ? 'Rp ' . number_format($ringkasan['total_anggaran'], 0, ',', '.') : 'â€”' }}</p>
            <p class="mt-1 text-[11px] text-slate-400">Target kegiatan</p>
        </div>
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4 dark:border-emerald-900/60 dark:bg-emerald-950/20 dark:shadow-none">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-emerald-700 dark:text-emerald-300">Capaian Berhasil</p>
                <span class="material-symbols-outlined text-[18px] text-emerald-600 dark:text-emerald-400">trending_up</span>
            </div>
            <p class="mt-2 truncate text-base font-extrabold tabular tracking-tight text-emerald-700 dark:text-emerald-300" title="Rp {{ number_format($ringkasan['total_capaian_rp'], 0, ',', '.') }}">{{ $ringkasan['total_capaian_rp'] > 0 ? 'Rp ' . number_format($ringkasan['total_capaian_rp'], 0, ',', '.') : 'â€”' }}</p>
            <p class="mt-1 text-[11px] text-emerald-700/70 dark:text-emerald-400/70">Berdasarkan capaian kinerja</p>
        </div>
        <div class="rounded-2xl border border-teal-200 bg-teal-50/70 p-4 dark:border-teal-900/60 dark:bg-teal-950/20 dark:shadow-none">
            <div class="flex items-center justify-between gap-2">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-teal-700 dark:text-teal-300">Pencapaian Keuangan</p>
                <span class="material-symbols-outlined text-[18px] text-teal-600 dark:text-teal-300">donut_large</span>
            </div>
            <p class="mt-2 text-2xl font-extrabold tabular tracking-tight text-teal-700 dark:text-teal-300">{{ number_format($ringkasan['persen_capaian'], 1) }}<span class="text-sm">%</span></p>
            <p class="mt-1 text-[11px] text-teal-700/70 dark:text-teal-400/70">Serapan terhadap pagu</p>
        </div>
    </section>

    <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[11px] text-slate-500 dark:text-slate-400">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Legenda</p>
            <span class="inline-flex items-center gap-1.5"><span class="inline-flex h-5 w-5 items-center justify-center rounded-md bg-violet-100 text-[9px] font-extrabold text-violet-700 dark:bg-violet-950/60 dark:text-violet-300">RA</span>Rencana Aksi</span>
            <span class="inline-flex items-center gap-1.5"><span class="inline-flex h-5 w-5 items-center justify-center rounded-md bg-blue-100 text-[9px] font-extrabold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300">SK</span>Sub Kegiatan / Induk</span>
            <span class="inline-flex items-center gap-1.5"><span class="inline-flex h-5 w-5 items-center justify-center rounded-md bg-amber-100 text-[9px] font-extrabold text-amber-700 dark:bg-amber-950/60 dark:text-amber-300">P</span>Ada perubahan</span>
            <span class="inline-flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-teal-600"></span>Metadata sumber</span>
        </div>
        <p class="text-[11px] text-slate-400">Setiap Rencana Aksi tampil ringkas. Tekan barisnya untuk membuka rincian lengkap.</p>
    </section>

    <section class="rounded-2xl border border-slate-200 bg-white p-4 dark:border-slate-800 dark:bg-slate-900">
        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <p class="text-xs font-extrabold text-slate-800 dark:text-slate-100">Filter bidang</p>
                <p class="mt-0.5 text-[11px] text-slate-400">Pilih bidang untuk mempersempit Rencana Aksi yang ditampilkan.</p>
            </div>
            @if ($filterAktif)
                <button wire:click="$set('filterBidang', null); $set('filterPJ', ''); $set('search', '')" type="button" class="inline-flex items-center gap-1.5 self-start rounded-lg px-2.5 py-1.5 text-[11px] font-bold text-teal-700 transition hover:bg-teal-50 dark:text-teal-300 dark:hover:bg-teal-950/40 lg:self-auto">
                    <span class="material-symbols-outlined text-[15px]">restart_alt</span>
                    Reset filter
                </button>
            @endif
        </div>
        <div class="mt-4 flex flex-wrap gap-2" role="tablist" aria-label="Filter bidang">
            @php $isAllActive = is_null($filterBidang); @endphp
            <button wire:click="$set('filterBidang', null)" type="button" class="pill-bidang {{ $isAllActive ? 'pill-bidang-active' : 'pill-bidang-inactive' }}"><span class="material-symbols-outlined text-[16px]">apps</span>Semua Bidang</button>
            @foreach ($bidangList as $b)
                @php $isActive = (int) $filterBidang === (int) $b->id; @endphp
                <button wire:click="$set('filterBidang', {{ $b->id }})" type="button" class="pill-bidang {{ $isActive ? 'pill-bidang-active' : 'pill-bidang-inactive' }}">{{ $b->nama }}</button>
            @endforeach
        </div>
    </section>

    <section
        class="space-y-3"
        aria-label="Daftar Rencana Aksi"
        x-data="{
            openIds: [],
            toggle(id) { this.openIds = this.openIds.includes(id) ? this.openIds.filter(v => v !== id) : [...this.openIds, id] },
            isOpen(id) { return this.openIds.includes(id) },
            visibleIds() { return Array.from(document.querySelectorAll('[data-ra-key]')).map(el => Number(el.dataset.raKey)) },
            openCount() { return this.openIds.filter(id => this.visibleIds().includes(id)).length },
            openAll() { this.openIds = this.visibleIds() },
            closeAll() { this.openIds = [] },
        }"
    >
        <div class="flex flex-col gap-2 px-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-sm font-extrabold text-slate-800 dark:text-slate-100">Rencana Aksi</h2>
                <p class="mt-0.5 text-xs text-slate-400">{{ count($raRows) }} data ditampilkan untuk TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($filterBidang !== null || $filterPJ !== '' || $search !== '')
                    <div class="flex items-center gap-1.5 text-[11px] font-semibold text-teal-700 dark:text-teal-300"><span class="material-symbols-outlined text-[15px]">filter_alt</span>Filter aktif</div>
                @endif
                @if (count($raRows) > 0)
                    <button x-show="openCount() === 0" x-on:click="openAll()" type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-700 dark:hover:bg-teal-950/40">
                        <span class="material-symbols-outlined text-[15px]">unfold_more</span>
                        Buka Semua ({{ count($raRows) }})
                    </button>
                    <button x-show="openCount() > 0" x-on:click="closeAll()" x-cloak type="button" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-teal-700 dark:hover:bg-teal-950/40">
                        <span class="material-symbols-outlined text-[15px]">unfold_less</span>
                        <span x-text="'Tutup Semua (' + openCount() + ')'">Tutup Semua</span>
                    </button>
                @endif
            </div>
        </div>
        <div class="grid items-start gap-2.5 xl:grid-cols-2">
            @forelse ($raRows as $row)
                @php
                    $node = $row['node'];
                    if (! $node instanceof \App\Models\RencanaAksi) {
                        continue;
                    }
                    $monitoring = $row['monitoring'] ?? null;
                    if ($monitoring !== null && ! $monitoring instanceof \App\Models\MonitoringRencanaAksi) {
                        $monitoring = null;
                    }
                    $editable = !$this->isLocked && $this->userCanEditNode($node);
                @endphp
                <x-monev-rencana-aksi-card :row="$row" :triwulan="$triwulan" :triwulan-label="$triwulanLabel" :bulan-nama="$bulanNama" :editable="$editable" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-900">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800"><span class="material-symbols-outlined text-2xl">search_off</span></span>
                    <p class="mt-3 text-sm font-bold text-slate-700 dark:text-slate-200">{{ $filterAktif ? 'Tidak ada data yang sesuai dengan filter.' : 'Belum ada Rencana Aksi pada triwulan ini.' }}</p>
                    <p class="mt-1 text-xs text-slate-400">Coba ubah triwulan, bidang, atau kata pencarian.</p>
                </div>
            @endforelse
        </div>
    </section>

    @if ($showFormRA)
        @php
            $activeNode = $this->activeRANode;
            $canEditNode = $activeNode !== null && $this->userCanEditNode($activeNode);
            $canEditMetadata = $activeNode !== null && $this->canInputMetadataNode($activeNode);
            $formReadonly = ! $canEditNode;
            $parentSubKegiatan = $activeNode?->parent?->isSubKegiatan() ? $activeNode->parent : null;
            $parentCapaian = $parentSubKegiatan
                ? app(\App\Services\MonitoringRencanaAksiService::class)->capaianTerpakai($parentSubKegiatan, $tahun, $triwulan)
                : null;
            $baselineChange = $activeNode ? $this->latestPerubahanForNode($activeNode) : null;
            $nodeJadwal = $baselineChange?->jadwalBulanNormalized() ?? ($activeNode ? $activeNode->jadwalBulanNormalized() : array_fill(0, 12, false));
            $twMonths = [
                1 => [1 => 'Jan', 2 => 'Feb', 3 => 'Mar'],
                2 => [4 => 'Apr', 5 => 'Mei', 6 => 'Jun'],
                3 => [7 => 'Jul', 8 => 'Agu', 9 => 'Sep'],
                4 => [10 => 'Okt', 11 => 'Nov', 12 => 'Des'],
            ];
        @endphp
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/50 px-4 py-6 backdrop-blur-sm" wire:click.self="closeFormRA">
            <div class="mx-auto w-full max-w-4xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <div class="flex items-start justify-between gap-4 border-b border-slate-200 bg-slate-50 px-5 py-4 dark:border-slate-800 dark:bg-slate-800/50 sm:px-6">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white">Entri Monitoring Rencana Aksi</h2>
                            <span class="rounded-full bg-teal-100 px-2.5 py-1 text-[10px] font-extrabold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}</span>
                        </div>
                        <p class="mt-1 truncate text-sm font-semibold text-slate-600 dark:text-slate-300" title="{{ $activeNode?->nama_tampil }}">{{ $activeNode?->nama_tampil }}</p>
                        @if ($parentSubKegiatan)
                            <p class="mt-0.5 truncate text-xs text-slate-400">Induk Sub Kegiatan: {{ $parentSubKegiatan->nama_tampil }} @if ($parentCapaian !== null) Â· Capaian SK {{ number_format($parentCapaian, 2, ',', '.') }}% @endif</p>
                        @endif
                    </div>
                    <button wire:click="closeFormRA" type="button" aria-label="Tutup formulir" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-200 hover:text-slate-700 dark:hover:bg-slate-700 dark:hover:text-white"><span class="material-symbols-outlined text-xl">close</span></button>
                </div>

                <form wire:submit="saveInputRA" class="max-h-[calc(100dvh-12rem)] space-y-5 overflow-y-auto p-5 sm:p-6">
                    <div class="grid grid-cols-2 gap-2.5 rounded-2xl border border-slate-200 bg-slate-50 p-3 sm:grid-cols-4">
                        <div class="rounded-xl bg-white p-3 shadow-sm dark:bg-slate-900">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">% Fisik TW</p>
                            @php $pvBerjalan = (float) $livePreview['persentaseBerjalan']; @endphp
                            <p class="mt-1 text-lg font-extrabold tabular {{ $pvBerjalan >= 100 ? 'text-emerald-600 dark:text-emerald-400' : ($pvBerjalan >= 50 ? 'text-amber-600 dark:text-amber-400' : 'text-rose-600 dark:text-rose-400') }}">{{ number_format($pvBerjalan, 0) }}%</p>
                        </div>
                        <div class="rounded-xl bg-white p-3 shadow-sm dark:bg-slate-900">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian</p>
                            <p class="mt-1 text-lg font-extrabold tabular text-slate-800 dark:text-slate-100">{{ number_format((float) ($livePreview['metadata']['selected'] ?? $livePreview['akumulasiCapaian']), 2) }}%</p>
                        </div>
                        <div class="rounded-xl bg-white p-3 shadow-sm dark:bg-slate-900">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Anggaran:</p>
                            <p class="mt-1 truncate text-sm font-extrabold tabular text-slate-800 dark:text-slate-100" title="Rp {{ number_format($livePreview['anggaran'], 0, ',', '.') }}">{{ $livePreview['anggaran'] > 0 ? 'Rp ' . number_format($livePreview['anggaran'], 0, ',', '.') : 'â€”' }}</p>
                        </div>
                        <div class="rounded-xl bg-white p-3 shadow-sm dark:bg-slate-900">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Capaian Berhasil:</p>
                            <p class="mt-1 truncate text-sm font-extrabold tabular text-emerald-600 dark:text-emerald-400" title="Rp {{ number_format($livePreview['capaianKeuanganRp'], 0, ',', '.') }}">{{ $livePreview['capaianKeuanganRp'] > 0 ? 'Rp ' . number_format($livePreview['capaianKeuanganRp'], 0, ',', '.') : 'â€”' }}</p>
                        </div>
                    </div>

                    @if ($rencanaAwal['ada'])
                        <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3 dark:border-slate-800">
                                <div>
                                    <p class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100">Rencana Awal vs Realisasi</p>
                                    <p class="mt-0.5 text-[11px] text-slate-400">Target awal yang jadi acuan, dibandingkan dengan capaian yang diinput.</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-blue-700 dark:bg-blue-950/50 dark:text-blue-300">{{ $rencanaAwal['sumber'] }}</span>
                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-500 dark:bg-slate-800 dark:text-slate-300">{{ $rencanaAwal['jumlah_rencana_bulan'] }} bln terjadwal</span>
                                </div>
                            </div>
                            <div class="mt-4 grid gap-2 sm:grid-cols-3">
                                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Tahunan</p>
                                    <p class="mt-1 text-sm font-extrabold text-slate-800 dark:text-slate-100">{{ $rencanaAwal['target_indikator'] ?: 'â€”' }}</p>
                                </div>
                                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pagu Anggaran Awal</p>
                                    <p class="mt-1 truncate text-sm font-extrabold tabular text-slate-800 dark:text-slate-100" title="Rp {{ number_format($rencanaAwal['anggaran'], 0, ',', '.') }}">{{ $rencanaAwal['anggaran'] > 0 ? 'Rp ' . number_format($rencanaAwal['anggaran'], 0, ',', '.') : 'â€”' }}</p>
                                </div>
                                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-800/50">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Target TW {{ $triwulanLabel[$triwulan] }}</p>
                                    <p class="mt-1 text-sm font-extrabold tabular text-slate-800 dark:text-slate-100">{{ $rencanaAwal['target_tw'][$triwulan]['target'] !== null ? number_format($rencanaAwal['target_tw'][$triwulan]['target'], 2, ',', '.') : 'â€”' }}</p>
                                </div>
                            </div>
                            <div class="mt-4 overflow-x-auto">
                                <table class="w-full min-w-[34rem] text-left text-[11px]">
                                    <thead>
                                        <tr class="border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400 dark:border-slate-800">
                                            <th class="pb-2 pr-2">Triwulan</th>
                                            <th class="pb-2 pr-2 text-right">Rencana Awal</th>
                                            <th class="pb-2 pr-2 text-right">Capaian Input</th>
                                            <th class="pb-2 pr-2 text-right">Selisih</th>
                                            <th class="pb-2 text-right">% Tercapai</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ([1, 2, 3, 4] as $tw)
                                            @php
                                                $baris = $rencanaAwal['target_tw'][$tw];
                                                $isCurrentTw = $tw === $triwulan;
                                                $selisihPositif = $baris['selisih'] === null || $baris['selisih'] >= 0;
                                            @endphp
                                            <tr class="border-b border-slate-50 last:border-0 dark:border-slate-800/60 {{ $isCurrentTw ? 'bg-teal-50/60 dark:bg-teal-950/20' : '' }}">
                                                <td class="py-2 pr-2 font-extrabold {{ $isCurrentTw ? 'text-teal-700 dark:text-teal-300' : 'text-slate-600 dark:text-slate-300' }}">TW {{ $triwulanLabel[$tw] }} @if ($isCurrentTw)<span class="ml-1 rounded bg-teal-600 px-1 py-0.5 text-[9px] font-extrabold text-white">Aktif</span>@endif</td>
                                                <td class="py-2 pr-2 text-right tabular font-bold text-slate-700 dark:text-slate-200">{{ $baris['target'] !== null ? number_format($baris['target'], 2, ',', '.') : 'â€”' }}</td>
                                                <td class="py-2 pr-2 text-right tabular font-bold text-slate-700 dark:text-slate-200">{{ $baris['capaian'] !== null ? number_format($baris['capaian'], 2, ',', '.') : 'â€”' }}</td>
                                                <td class="py-2 pr-2 text-right tabular font-extrabold {{ $selisihPositif ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $baris['selisih'] !== null ? ($baris['selisih'] > 0 ? '+' : '') . number_format($baris['selisih'], 2, ',', '.') : 'â€”' }}</td>
                                                <td class="py-2 text-right tabular font-extrabold {{ $baris['persentase'] !== null && $baris['persentase'] >= 100 ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-200' }}">{{ $baris['persentase'] !== null ? number_format($baris['persentase'], 2, ',', '.') . '%' : 'â€”' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <div class="rounded-2xl border border-teal-200 bg-teal-50/50 p-4 dark:border-teal-900/60 dark:bg-teal-950/20">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                            <div class="flex-1">
                                <label for="realisasi-anggaran" class="text-xs font-extrabold text-teal-800 dark:text-teal-300">Realisasi Anggaran Bidang</label>
                                <p class="mt-0.5 text-[11px] text-teal-700/70 dark:text-teal-400/70">Masukkan nominal realisasi budget yang benar-benar digunakan pada triwulan ini.</p>
                                <div class="relative mt-2">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">Rp</span>
                                    <input id="realisasi-anggaran" type="number" step="0.01" min="0" @disabled($formReadonly) wire:model.live.debounce.300ms="realisasi_anggaran" placeholder="0" class="w-full rounded-lg border border-teal-200 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold tabular text-slate-700 outline-none transition focus:border-teal-500 focus:ring-2 focus:ring-teal-500/10 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-teal-900 dark:bg-slate-900 dark:text-slate-100 dark:disabled:bg-slate-800/60">
                                </div>
                                @error('realisasi_anggaran') <p class="mt-1 text-[11px] text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="rounded-xl bg-white px-4 py-3 dark:bg-slate-900 sm:min-w-44">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Perkiraan Capaian Anggaran</p>
                                <p class="mt-1 text-lg font-extrabold tabular text-emerald-600 dark:text-emerald-400">{{ $livePreview['anggaran'] > 0 && $livePreview['realisasiAnggaran'] > 0 ? number_format(($livePreview['realisasiAnggaran'] / $livePreview['anggaran']) * 100, 1, ',', '.') : '0,0' }}%</p>
                            </div>
                        </div>
                    </div>

                    @if ($activeNode && ($canEditMetadata || $this->activeMetadataRenstra))
                        <div class="space-y-3 rounded-2xl border border-teal-200 bg-teal-50/50 p-4 dark:border-teal-900/60 dark:bg-teal-950/20">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-teal-200 pb-3 dark:border-teal-900/60">
                                <div>
                                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-teal-800 dark:text-teal-300">Rumus Metadata</h3>
                                    <p class="mt-0.5 text-[11px] text-teal-700/70 dark:text-teal-400/70">Pilih metadata, isi operand, dan lihat hasil secara langsung.</p>
                                </div>
                                @if ($canEditMetadata)
                                    <select @disabled($formReadonly) wire:model.live="metadataMappingMode" class="rounded-lg border border-teal-200 bg-white px-2.5 py-1.5 text-[11px] font-bold text-slate-600 outline-none dark:border-teal-900 dark:bg-slate-900 dark:text-slate-200">
                                        <option value="auto">Otomatis</option>
                                        <option value="manual">Manual</option>
                                    </select>
                                @endif
                            </div>
                            @if ($canEditMetadata && $metadataMappingMode === 'manual')
                                <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Indikator Renstra
                                    <select wire:model.live="metadataRenstraId" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                        <option value="">Pilih indikator...</option>
                                        @foreach ($this->metadataOptions as $metadataOption)
                                            <option value="{{ $metadataOption->id }}">{{ $metadataOption->kode_indikator }} â€” {{ $metadataOption->indikator }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            @endif
                            <p class="text-[11px] text-teal-700/80 dark:text-teal-400/80">{{ $metadataMappingMessage }}</p>
                            @if ($this->activeMetadataRenstra)
                                <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-700 dark:bg-slate-900">
                                    <p class="text-xs font-extrabold text-teal-700 dark:text-teal-300">{{ $this->activeMetadataRenstra->kode_indikator }} â€” {{ $this->activeMetadataRenstra->indikator }}</p>
                                    <p class="mt-1 whitespace-pre-line font-mono text-[10px] leading-relaxed text-slate-600 dark:text-slate-300">{{ $this->activeMetadataRenstra->formula_perhitungan }}</p>
                                </div>
                                @if ($this->activeMetadataDefinition['operands'])
                                    <div class="grid gap-2.5 sm:grid-cols-2">
                                        @foreach ($this->activeMetadataDefinition['operands'] as $operand)
                                            <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">{{ $operand['label'] }}
                                                <input type="text" inputmode="decimal" @disabled(! $canEditMetadata) wire:model.live.debounce.300ms="metadataOperands.{{ $operand['key'] }}" placeholder="0,00" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold tabular text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($canEditMetadata)
                                    <label class="block text-[11px] font-bold text-slate-600 dark:text-slate-300">Target tahun {{ $tahun }}
                                        <input type="text" inputmode="decimal" wire:model.live.debounce.300ms="metadataTarget" placeholder="Kosongkan jika belum ada" class="mt-1.5 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-bold tabular text-slate-700 outline-none focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                                    </label>
                                @endif
                                <div class="grid grid-cols-2 gap-2 rounded-xl bg-white/80 p-3 text-[11px] dark:bg-slate-900/80 sm:grid-cols-4">
                                    <div><span class="block text-slate-400">Hasil formula</span><strong class="tabular text-slate-700 dark:text-slate-100">{{ $livePreview['metadata']['result'] !== null ? number_format((float) $livePreview['metadata']['result'], 2, ',', '.') : 'â€”' }}</strong></div>
                                    <div><span class="block text-slate-400">Input manual</span><strong class="tabular text-slate-700 dark:text-slate-100">{{ $livePreview['metadata']['manual'] !== null ? number_format((float) $livePreview['metadata']['manual'], 2, ',', '.') : 'â€”' }}</strong></div>
                                    <div><span class="block text-slate-400">Target</span><strong class="tabular text-slate-700 dark:text-slate-100">{{ $livePreview['metadata']['target'] !== null ? number_format((float) $livePreview['metadata']['target'], 2, ',', '.') : 'â€”' }}</strong></div>
                                    <div><span class="block text-slate-400">Tercapai</span><strong class="tabular text-emerald-600 dark:text-emerald-400">{{ $livePreview['metadata']['comparison'] !== null ? number_format((float) $livePreview['metadata']['comparison'], 2, ',', '.') . '%' : 'â€”' }}</strong></div>
                                </div>
                                @if ($livePreview['metadata']['error'])
                                    <p class="text-[11px] font-semibold text-amber-700 dark:text-amber-300">{{ $livePreview['metadata']['error'] }}</p>
                                @endif
                            @else
                                <p class="text-xs font-semibold text-amber-700 dark:text-amber-300">Pilih indikator metadata untuk menghitung capaian.</p>
                            @endif
                        </div>
                    @endif

                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="flex items-center justify-between gap-3 border-b border-slate-100 pb-3 dark:border-slate-800">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100">Target Capaian Kinerja (4 Bagian / Triwulan)</p>
                                <p class="mt-0.5 text-[11px] text-slate-400">Isi capaian sampai triwulan berjalan dalam persen atau skor 0â€“100.</p>
                            </div>
                            <span class="hidden rounded-full bg-teal-50 px-2.5 py-1 text-[10px] font-bold text-teal-700 dark:bg-teal-950/50 dark:text-teal-300 sm:inline">TW {{ $triwulanLabel[$triwulan] }} aktif</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            @foreach ([1, 2, 3, 4] as $tw)
                                @php $isCurrentTw = $tw === $triwulan; @endphp
                                <div class="rounded-xl border p-3 transition {{ $isCurrentTw ? 'border-teal-500 bg-teal-50/60 ring-2 ring-teal-500/10 dark:border-teal-500 dark:bg-teal-950/30' : 'border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-800/40' }}">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-extrabold {{ $isCurrentTw ? 'text-teal-700 dark:text-teal-300' : 'text-slate-600 dark:text-slate-300' }}">TW {{ $triwulanLabel[$tw] }}</span>
                                        @if ($isCurrentTw)
                                            <span class="rounded-md bg-teal-600 px-1.5 py-0.5 text-[9px] font-extrabold text-white">Aktif</span>
                                        @elseif ($tw < $triwulan)
                                            <span class="text-[10px] text-slate-400">Lalu</span>
                                        @else
                                            <span class="text-[10px] text-slate-400">Nanti</span>
                                        @endif
                                    </div>
                                    <div class="relative mt-2">
                                        <input type="number" step="0.01" min="0" max="100" @disabled($formReadonly) wire:model.live.debounce.300ms="capaian_tw_{{ $tw }}" placeholder="0.00" class="w-full rounded-lg border border-slate-200 bg-white py-2 pl-3 pr-7 text-center text-xs font-extrabold tabular text-slate-700 outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:disabled:bg-slate-800/60">
                                        <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                                    </div>
                                    @error('capaian_tw_'.$tw)
                                        <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                    @enderror
                                    @if ($isCurrentTw)
                                        @error('capaian_kinerja_ra')
                                            <p class="mt-1 text-[10px] text-rose-600">{{ $message }}</p>
                                        @enderror
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 p-4 dark:border-slate-800">
                        <div class="border-b border-slate-100 pb-3 dark:border-slate-800">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-800 dark:text-slate-100">Realisasi Pelaksanaan (Checkbox 12 Bulan)</p>
                            <p class="mt-0.5 text-[11px] text-slate-400">Centang bulan yang sudah terealisasi. Label jadwal mengikuti Rencana Aksi.</p>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                            @foreach ($twMonths as $gTw => $months)
                                @php $isGroupTwActive = $gTw === $triwulan; @endphp
                                <div class="rounded-xl border p-3 {{ $isGroupTwActive ? 'border-teal-500/40 bg-teal-50/40 dark:border-teal-500/50 dark:bg-teal-950/20' : 'border-slate-200 bg-slate-50 dark:border-slate-800 dark:bg-slate-800/40' }}">
                                    <div class="mb-2 flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-extrabold {{ $isGroupTwActive ? 'text-teal-700 dark:text-teal-300' : 'text-slate-600 dark:text-slate-300' }}">TW {{ $triwulanLabel[$gTw] }}</span>
                                        @if ($isGroupTwActive)
                                            <span class="rounded-md bg-teal-100 px-1.5 py-0.5 text-[9px] font-bold text-teal-700 dark:bg-teal-950/60 dark:text-teal-300">Aktif</span>
                                        @endif
                                    </div>
                                    <div class="space-y-1.5">
                                        @foreach ($months as $mIdx => $mName)
                                            @php
                                                $isScheduled = ! empty($nodeJadwal[$mIdx - 1]);
                                                $isChecked = ! empty($this->{'realisasi_bulan_'.$mIdx});
                                            @endphp
                                            <label class="flex items-center gap-2 rounded-lg border px-2.5 py-2 text-[11px] font-semibold transition {{ $isChecked ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300' : 'border-slate-200 bg-white text-slate-600 hover:border-teal-300 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300' }} {{ $formReadonly ? 'opacity-70' : 'cursor-pointer' }}">
                                                <input type="checkbox" @disabled($formReadonly) wire:model.live="realisasi_bulan_{{ $mIdx }}" class="h-3.5 w-3.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500 disabled:cursor-not-allowed">
                                                <span>{{ $mName }}</span>
                                                @if ($isScheduled)
                                                    <span class="ml-auto rounded bg-blue-50 px-1 py-0.5 text-[9px] font-bold text-blue-600 dark:bg-blue-950/50 dark:text-blue-300">Jadwal</span>
                                                @endif
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200">Catatan Evaluasi
                            <textarea @disabled($formReadonly) wire:model="catatan_evaluasi" rows="3" placeholder="Catatan capaian atau kendala..." class="mt-1.5 w-full resize-y rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-medium text-slate-700 outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:disabled:bg-slate-800/60"></textarea>
                            @error('catatan_evaluasi') <span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200">Rekomendasi
                            <textarea @disabled($formReadonly) wire:model="rekomendasi_ra" rows="3" placeholder="Rekomendasi tindakan berikutnya..." class="mt-1.5 w-full resize-y rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-xs font-medium text-slate-700 outline-none transition focus:border-teal-400 focus:ring-2 focus:ring-teal-500/10 disabled:cursor-not-allowed disabled:bg-slate-50 disabled:text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:disabled:bg-slate-800/60"></textarea>
                            @error('rekomendasi_ra') <span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span> @enderror
                        </label>
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2 border-t border-slate-200 pt-4 dark:border-slate-800">
                        <button type="button" wire:click="closeFormRA" class="rounded-lg border border-slate-200 px-4 py-2.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">{{ $formReadonly ? 'Tutup' : 'Batal' }}</button>
                        @if ($canEditNode)
                            <button type="submit" wire:loading.attr="disabled" wire:target="saveInputRA" class="rounded-lg bg-teal-600 px-5 py-2.5 text-xs font-extrabold text-white shadow-sm transition hover:bg-teal-700 disabled:cursor-wait disabled:opacity-60">
                                <span wire:loading.remove wire:target="saveInputRA">Simpan Data</span>
                                <span wire:loading wire:target="saveInputRA">Menyimpan...</span>
                            </button>
                        @else
                            <span class="rounded-lg border border-slate-200 px-4 py-2.5 text-xs font-semibold text-slate-400 dark:border-slate-700">Mode lihat â€” data tidak dapat diubah</span>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>

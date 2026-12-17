@php
    $canCreate = auth()->user()->canMutate('rencana-aksi.create');
    $canEdit = auth()->user()->canMutate('rencana-aksi.edit');
    $canDelete = auth()->user()->canMutate('rencana-aksi.delete');
    $bulanLabel = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
@endphp

<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#0F766E] dark:text-[#4ADECB]">Rencana Aksi</span>
        </nav>
        <h1 class="text-xl font-bold text-[#102A43] dark:text-white">Rencana Aksi {{ $tahun }}</h1>
        <p class="text-xs text-[#486581] dark:text-slate-400 mt-0.5">Hierarki: Tujuan &rarr; Sasaran &rarr; Program &rarr; Kegiatan &rarr; Sub Kegiatan &rarr; Rencana Aksi</p>
    </div>

    {{-- Toolbar: Import & Tambah --}}
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <div class="ml-auto flex items-center gap-2">
            @if ($canCreate)
                <button wire:click="generateDariPohonKinerja" type="button" wire:confirm="Generate ulang data Rencana Aksi berdasarkan Sub Kegiatan Pohon Kinerja?"
                    class="inline-flex items-center gap-2 rounded-lg border border-[#0F766E] bg-white dark:bg-[#1E293B] px-4 py-2 text-sm font-semibold text-[#0F766E] dark:text-[#4ADECB] shadow-xs hover:bg-[#82E8E6]/20 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Generate dari Pohon Kinerja
                </button>
                <button wire:click="$set('showImport', true)" type="button"
                    class="inline-flex items-center gap-2 rounded-lg border border-[#4ADECB] bg-white dark:bg-[#1E293B] px-4 py-2 text-sm font-semibold text-[#0F766E] dark:text-[#4ADECB] shadow-xs hover:bg-[#82E8E6]/20 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Import
                </button>
                <button wire:click="openCreate()" type="button"
                    class="btn-primary inline-flex items-center gap-2 rounded-lg bg-[#F98800] hover:bg-[#E07B00] px-4 py-2 text-sm font-semibold text-white shadow-xs hover:shadow transition cursor-pointer"
                    style="background-color: #F98800 !important; color: #FFFFFF !important;">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tambah
                </button>
            @endif
        </div>
    </div>

    {{-- Info Dokumen & Pengesahan --}}
    <div class="mb-4 rounded-lg border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3">
            <div class="min-w-0">
                <p class="text-sm font-bold text-[#102A43] dark:text-white">{{ $this->pengesahan?->judul_dokumen ?: 'Rencana Aksi Tahun '.$tahun }}</p>
                <p class="text-[11px] text-[#486581] dark:text-slate-400">{{ $this->pengesahan?->instansi ?: config('moci.instansi.nama', 'BAPPERIDA Kabupaten Tegal') }}</p>
            </div>
            @if ($canEdit)
                <button wire:click="$toggle('showPengesahan')" type="button"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-[#D9E2EC] dark:border-slate-700 px-3 py-1.5 text-xs font-semibold text-[#486581] dark:text-slate-300 hover:bg-[#F4F7FB] dark:hover:bg-slate-800 transition cursor-pointer">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    {{ $showPengesahan ? 'Tutup Pengesahan' : 'Ubah Pengesahan' }}
                </button>
            @endif
        </div>

        {{-- Ringkasan Pengesahan --}}
        @if ($this->pengesahan && ! $showPengesahan)
            <div class="border-t border-[#D9E2EC] dark:border-slate-800 px-4 py-3 flex flex-wrap gap-x-8 gap-y-1.5 text-xs text-[#486581] dark:text-slate-400">
                @if ($this->pengesahan->tempat || $this->pengesahan->tanggal)
                    <span><span class="font-semibold text-[#102A43] dark:text-slate-200">Tanda tangan:</span> {{ trim(($this->pengesahan->tempat ?: '').(($this->pengesahan->tempat && $this->pengesahan->tanggal) ? ', ' : '').($this->pengesahan->tanggal?->format('d F Y') ?: '')) }}</span>
                @endif
                @if ($this->pengesahan->jabatan)
                    <span><span class="font-semibold text-[#102A43] dark:text-slate-200">Jabatan:</span> {{ $this->pengesahan->jabatan }}</span>
                @endif
                @if ($this->pengesahan->nama)
                    <span><span class="font-semibold text-[#102A43] dark:text-slate-200">Nama:</span> {{ $this->pengesahan->nama }}</span>
                @endif
                @if ($this->pengesahan->nip)
                    <span><span class="font-semibold text-[#102A43] dark:text-slate-200">NIP:</span> {{ $this->pengesahan->nip }}</span>
                @endif
            </div>
        @endif

        {{-- Form Pengesahan --}}
        @if ($showPengesahan)
            <form wire:submit="savePengesahan" class="border-t border-[#D9E2EC] dark:border-slate-800 p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Judul Dokumen</label>
                    <input type="text" wire:model="pengesahan_judul" placeholder="RENCANA AKSI TAHUN {{ $tahun }}"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Instansi</label>
                    <input type="text" wire:model="pengesahan_instansi"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Tempat</label>
                    <input type="text" wire:model="pengesahan_tempat" placeholder="Slawi"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Tanggal</label>
                    <input type="date" wire:model="pengesahan_tanggal"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                    @error('pengesahan_tanggal') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Jabatan Penanda Tangan</label>
                    <input type="text" wire:model="pengesahan_jabatan" placeholder="Kepala Bapperida Kab. Tegal"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">NIP</label>
                    <input type="text" wire:model="pengesahan_nip"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Nama Penanda Tangan</label>
                    <input type="text" wire:model="pengesahan_nama"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div class="sm:col-span-2 flex justify-end pt-1">
                    <button type="submit" wire:loading.attr="disabled"
                        class="btn-primary rounded-lg bg-[#F98800] hover:bg-[#E07B00] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:shadow transition disabled:opacity-60 cursor-pointer"
                        style="background-color: #F98800 !important; color: #FFFFFF !important;">
                        <span wire:loading.remove>Simpan Pengesahan</span>
                        <span wire:loading>Menyimpan...</span>
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- List Rencana Aksi Hierarki --}}
    <div class="space-y-3">
        @forelse ($this->roots as $root)
            <x-rencana-aksi.node :node="$root" :level="0" :can-create="$canCreate" :can-edit="$canEdit" :can-delete="$canDelete" :bulan-label="$bulanLabel" />
        @empty
            <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] p-8 text-center text-sm text-[#486581] dark:text-slate-400">
                <svg class="mx-auto h-12 w-12 text-[#4ADECB]/60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <p class="font-medium text-[#102A43] dark:text-slate-200">Belum ada Rencana Aksi pada tahun {{ $tahun }}.</p>
                <p class="text-xs mt-1">Klik tombol <span class="font-semibold text-[#F98800]">Tambah</span> untuk membuat node Tujuan, atau <span class="font-semibold text-[#0F766E]">Import</span> dari file Excel/JSON.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Form Tambah / Ubah Node --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs px-4" wire:click.self="$set('showModal', false)">
            <div class="w-full max-w-2xl rounded-xl bg-white dark:bg-[#1E293B] shadow-2xl border border-[#D9E2EC] dark:border-slate-700 overflow-hidden">
                <div class="flex items-center justify-between bg-[#4ADECB] px-5 py-3.5 text-[#0F172A]">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-[#0F172A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <h3 class="text-sm font-bold">{{ $editingId ? 'Ubah Node Rencana Aksi' : 'Tambah Node Rencana Aksi' }}</h3>
                    </div>
                    <button wire:click="$set('showModal', false)" class="text-[#0F172A]/70 hover:text-[#0F172A] text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form wire:submit="save" class="space-y-4 p-5 max-h-[85vh] overflow-y-auto">
                    {{-- Tingkat Hierarki --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Tingkat Hierarki</label>
                            <select wire:model.live="jenis"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                @foreach (['Tujuan', 'Sasaran', 'Program', 'Kegiatan', 'Sub Kegiatan', 'Rencana Aksi'] as $j)
                                    <option value="{{ $j }}">{{ $j }}</option>
                                @endforeach
                            </select>
                            @error('jenis') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        </div>

                        @if ($jenis !== 'Tujuan')
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">
                                    Parent Induk <span class="text-[#DC2626] font-bold">*</span>
                                    <span class="text-[10px] text-[#DC2626] font-normal">(Wajib berjenis {{ array_search($jenis, \App\Models\RencanaAksi::HIERARKI) }})</span>
                                </label>
                                <select wire:model.live="parent_id"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                    <option value="">-- Pilih Induk --</option>
                                    @foreach ($this->availableParents as $pOpt)
                                        <option value="{{ $pOpt->id }}">[{{ $pOpt->jenis }}] {{ Str::limit($pOpt->nama_tampil, 70) }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    {{-- Uraian / Nama --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Uraian / Deskripsi <span class="text-[#DC2626]">*</span></label>
                        <textarea wire:model="nama" rows="2" placeholder="Masukkan uraian {{ strtolower($jenis) }}..."
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        @error('nama') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    {{-- Field khusus Tujuan / Sasaran --}}
                    @if ($this->isLevelSasaran())
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Indikator Kinerja Utama (IKU)</label>
                            <input type="text" wire:model="indikator_kinerja_utama" placeholder="Contoh: Indeks Perencanaan dan Riset Inovasi"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach (['target_tw1' => 'Target TW I', 'target_tw2' => 'Target TW II', 'target_tw3' => 'Target TW III', 'target_tw4' => 'Target TW IV'] as $field => $label)
                                <div>
                                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">{{ $label }}</label>
                                    <input type="number" step="0.001" min="0" wire:model="{{ $field }}" placeholder="0"
                                        class="tabular w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                    @error($field) <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Target Tahunan</label>
                                <input type="text" wire:model="target_indikator" placeholder="Contoh: 90,3"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                @error('target_indikator') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Satuan</label>
                                <select wire:model="satuan"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach ($this->satuanOptions as $satuanOption)
                                        <option value="{{ $satuanOption }}" @selected($satuan === $satuanOption)>{{ $satuanOption }}</option>
                                    @endforeach
                                </select>
                                @error('satuan') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    {{-- Field khusus Program / Kegiatan / Sub Kegiatan --}}
                    @if ($this->isLevelProgramatik())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Indikator</label>
                                <textarea wire:model="indikator" rows="2" placeholder="Contoh: Jumlah Dokumen Perencanaan..."
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Target Kinerja Tahunan</label>
                                <input type="text" wire:model="target_indikator" placeholder="Contoh: 2 / 100"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                @error('target_indikator') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Satuan</label>
                                <select wire:model="satuan"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach ($this->satuanOptions as $satuanOption)
                                        <option value="{{ $satuanOption }}" @selected($satuan === $satuanOption)>{{ $satuanOption }}</option>
                                    @endforeach
                                </select>
                                @error('satuan') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                        </div>
                        @if ($jenis === 'Rencana Aksi')
                            <div class="rounded-lg border border-[#0F766E]/30 bg-[#F0FDFB] dark:border-[#4ADECB]/30 dark:bg-slate-800/40 p-3.5 space-y-2">
                                <p class="text-xs font-bold text-[#0F766E] dark:text-[#4ADECB]">Target Kinerja per Triwulan <span class="text-[#DC2626]">*</span></p>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                    @foreach (['target_tw1' => 'TW I', 'target_tw2' => 'TW II', 'target_tw3' => 'TW III', 'target_tw4' => 'TW IV'] as $field => $label)
                                        <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400">{{ $label }}
                                            <input type="number" step="0.01" min="0" wire:model="{{ $field }}" placeholder="0"
                                                class="mt-1 w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-2 text-xs tabular outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                            @error($field) <span class="mt-1 block text-[10px] text-[#DC2626]">{{ $message }}</span> @enderror
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endif

                    {{-- Anggaran & Penanggung Jawab (semua tingkat) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Anggaran Tahunan (Rp.) <span class="text-[#DC2626]">*</span></label>
                            <input type="number" step="1" min="0" wire:model="anggaran_rp" placeholder="0"
                                class="tabular w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                            @error('anggaran_rp') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Penanggung Jawab</label>
                            <input type="text" wire:model="penanggung_jawab" placeholder="Contoh: Kepala Badan / Kabid Rida"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        </div>
                    </div>

                    {{-- Bidang Penanggung Jawab (penentu hak input monev) --}}
                    <div class="sm:max-w-[50%]">
                        <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Bidang Penanggung Jawab</label>
                        <select wire:model="bidang_id"
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20 cursor-pointer">
                            <option value="">— Ikuti induk / otomatis dari PJ —</option>
                            @foreach ($this->bidangOptions as $b)
                                <option value="{{ $b->id }}">{{ $b->nama }}</option>
                            @endforeach
                        </select>
                        @error('bidang_id') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        <p class="mt-1 text-[10px] text-[#486581] dark:text-slate-400">Bidang yang berhak menginput dan mengubah data monev aktivitas ini. Jika dikosongkan, mengikuti induk atau ditebak dari teks penanggung jawab.</p>
                    </div>

                    {{-- Jadwal 12 Bulan (Sub Kegiatan) --}}
                    @if ($this->isLevelSubKegiatan() || $jenis === 'Rencana Aksi')
                        <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 p-3.5 bg-[#F4F7FB]/60 dark:bg-slate-800/40">
                            <label class="block text-xs font-bold text-[#102A43] dark:text-slate-200 mb-2">Target/Jadwal Pelaksanaan per Triwulan <span class="text-[#DC2626]">*</span></label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach ([[0, 1, 2, 'TW I'], [3, 4, 5, 'TW II'], [6, 7, 8, 'TW III'], [9, 10, 11, 'TW IV']] as $tw)
                                    <div>
                                        <p class="text-[10px] font-bold text-[#0F766E] dark:text-[#4ADECB] mb-1">{{ $tw[3] }}</p>
                                        <div class="space-y-1.5">
                                            @foreach ($tw as $idx => $bulan)
                                                @if ($idx === 3) @continue @endif
                                                <label class="flex items-center gap-2 text-xs text-[#486581] dark:text-slate-300 cursor-pointer">
                                                    <input type="checkbox" wire:model="jadwal_bulan.{{ $bulan }}"
                                                        class="rounded border-[#D9E2EC] text-[#4ADECB] focus:ring-[#4ADECB] cursor-pointer">
                                                    <span>{{ $bulanLabel[$bulan] }} (Bulan {{ $bulan + 1 }})</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Simpan & Batal --}}
                    <div class="flex justify-end gap-2 border-t border-[#D9E2EC] dark:border-slate-700 pt-3">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-sm font-medium text-[#486581] dark:text-slate-300 hover:bg-[#F4F7FB] dark:hover:bg-slate-800 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="btn-primary rounded-lg bg-[#F98800] hover:bg-[#E07B00] px-5 py-2 text-sm font-semibold text-white shadow-xs hover:shadow transition disabled:opacity-60 cursor-pointer"
                            style="background-color: #F98800 !important; color: #FFFFFF !important;">
                            <span wire:loading.remove>Simpan</span>
                            <span wire:loading>Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Modal Import --}}
    @if ($showImport)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs px-4" wire:click.self="$set('showImport', false)">
            <div class="w-full max-w-xl rounded-xl bg-white dark:bg-[#1E293B] shadow-2xl border border-[#D9E2EC] dark:border-slate-700 overflow-hidden">
                <div class="flex items-center justify-between bg-[#4ADECB] px-5 py-3.5 text-[#0F172A]">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-[#0F172A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <h3 class="text-sm font-bold">Import Rencana Aksi {{ $tahun }}</h3>
                    </div>
                    <button wire:click="$set('showImport', false)" class="text-[#0F172A]/70 hover:text-[#0F172A] text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <div class="p-5 space-y-5 max-h-[85vh] overflow-y-auto">
                    <div class="rounded-lg bg-[#82E8E6]/15 dark:bg-slate-800 border border-[#4ADECB]/30 px-3 py-2 text-xs text-[#0F766E] dark:text-[#82E8E6]">
                        <span class="font-bold">Perhatian:</span> Import akan <span class="font-bold">mengganti seluruh data Rencana Aksi tahun {{ $tahun }}</span> dengan isi file (mode replace).
                    </div>

                    {{-- Upload File Excel / JSON --}}
                    <form wire:submit="importFile" class="space-y-3">
                        <label class="block text-xs font-bold text-[#102A43] dark:text-slate-200">1. Upload File (.xlsx / .json)</label>
                        <input type="file" wire:model="importFile" accept=".xlsx,.xls,.json,.txt"
                            class="block w-full text-sm text-[#486581] dark:text-slate-300 border border-[#D9E2EC] dark:border-slate-700 rounded-lg cursor-pointer bg-white dark:bg-[#0F172A] focus:outline-none
                            file:mr-3 file:py-2 file:px-4 file:rounded-l-lg file:border-0 file:bg-[#82E8E6]/30 file:text-[#0F766E] file:text-xs file:font-semibold file:cursor-pointer">
                        <div wire:loading wire:target="importFile" class="text-xs text-[#0F766E] dark:text-[#4ADECB]">Memproses file...</div>
                        @error('importFile') <p class="text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        <button type="submit" wire:loading.attr="disabled"
                            class="btn-primary rounded-lg bg-[#F98800] hover:bg-[#E07B00] px-4 py-2 text-sm font-semibold text-white shadow-xs transition disabled:opacity-60 cursor-pointer"
                            style="background-color: #F98800 !important; color: #FFFFFF !important;">
                            <span wire:loading.remove>Import File</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </form>

                    <div class="border-t border-dashed border-[#D9E2EC] dark:border-slate-700"></div>

                    {{-- Paste JSON --}}
                    <form wire:submit="importJsonText" class="space-y-3">
                        <label class="block text-xs font-bold text-[#102A43] dark:text-slate-200">2. atau Paste JSON</label>
                        <textarea wire:model="importJson" rows="6" placeholder='{"judul_dokumen": "RENCANA AKSI TAHUN {{ $tahun }}", "tujuan": [...], "pengesahan": {...}}'
                            class="w-full font-mono rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-xs outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        @error('importJson') <p class="text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        <button type="submit" wire:loading.attr="disabled"
                            class="rounded-lg border border-[#4ADECB] bg-[#82E8E6]/20 px-4 py-2 text-sm font-semibold text-[#0F766E] dark:text-[#4ADECB] hover:bg-[#82E8E6]/30 transition disabled:opacity-60 cursor-pointer">
                            <span wire:loading.remove>Import JSON</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

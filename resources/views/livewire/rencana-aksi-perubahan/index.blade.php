@php
    $canCreate = auth()->user()->canMutate('rencana-aksi-perubahan.create');
    $canEdit = auth()->user()->canMutate('rencana-aksi-perubahan.edit');
    $canDelete = auth()->user()->canMutate('rencana-aksi-perubahan.delete');
    $bulanLabel = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
@endphp

<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#0F766E] dark:text-[#4ADECB]">Rencana Aksi Perubahan</span>
        </nav>
        <h1 class="text-xl font-bold text-[#102A43] dark:text-white">Rencana Aksi Perubahan {{ $tahun }}</h1>
        <p class="text-xs text-[#486581] dark:text-slate-400 mt-0.5">Revisi berdasarkan Rencana Aksi utama dan Sub Kegiatan induk; data perubahan menjadi acuan baru di Monev.</p>
    </div>

    {{-- Toolbar: Tambah --}}
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <div class="ml-auto flex items-center gap-2">
            @if ($canCreate)
                <button wire:click="generateDariRencanaAksi" type="button" wire:confirm="Generate ulang data Rencana Aksi Perubahan dari data Rencana Aksi? Nilai yang sudah diubah pada Rencana Aksi Perubahan akan dipertahankan."
                    class="inline-flex items-center gap-2 rounded-lg border border-[#0F766E] bg-white dark:bg-[#1E293B] px-4 py-2 text-sm font-semibold text-[#0F766E] dark:text-[#4ADECB] shadow-xs hover:bg-[#82E8E6]/20 transition cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    Generate dari Rencana Aksi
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
                <p class="text-sm font-bold text-[#102A43] dark:text-white">{{ $this->pengesahan?->judul_dokumen ?: 'Rencana Aksi Perubahan Tahun '.$tahun }}</p>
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

        @if ($showPengesahan)
            <form wire:submit="savePengesahan" class="border-t border-[#D9E2EC] dark:border-slate-800 p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Judul Dokumen</label>
                    <input type="text" wire:model="pengesahan_judul" placeholder="RENCANA AKSI PERUBAHAN TAHUN {{ $tahun }}"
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
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Jabatan Penanda Tangan</label>
                    <input type="text" wire:model="pengesahan_jabatan" placeholder="Kepala Bapperida Kab. Tegal"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Nama Penanda Tangan</label>
                    <input type="text" wire:model="pengesahan_nama"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">NIP Penanda Tangan</label>
                    <input type="text" wire:model="pengesahan_nip"
                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                </div>
                <div class="sm:col-span-2 flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showPengesahan', false)"
                        class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-xs font-semibold text-[#486581] dark:text-slate-300 hover:bg-[#F4F7FB] dark:hover:bg-slate-800 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="btn-primary rounded-lg bg-[#0F766E] hover:bg-[#0D625A] px-4 py-2 text-xs font-semibold text-white shadow-xs transition cursor-pointer">
                        Simpan Pengesahan
                    </button>
                </div>
            </form>
        @endif
    </div>

    {{-- Daftar Hierarki Node Rencana Aksi Perubahan --}}
    <div class="space-y-3">
        @forelse ($this->roots as $root)
            <x-rencana-aksi-perubahan.node :node="$root" :level="0" :can-create="$canCreate" :can-edit="$canEdit" :can-delete="$canDelete" :bulan-label="$bulanLabel" />
        @empty
            <div class="rounded-xl border border-dashed border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-[#9FB3C8] dark:text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="mt-2 text-sm font-bold text-[#102A43] dark:text-slate-200">Belum ada Rencana Aksi Perubahan untuk Tahun {{ $tahun }}</h3>
                <p class="mt-1 text-xs text-[#486581] dark:text-slate-400">Silakan tambahkan data baru menggunakan tombol di atas.</p>
                @if ($canCreate)
                    <div class="mt-4">
                        <button wire:click="openCreate()" type="button"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#0F766E] hover:bg-[#0D625A] px-4 py-2 text-xs font-semibold text-white shadow-xs transition cursor-pointer">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Tambah Rencana Aksi Perubahan Pertama
                        </button>
                    </div>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Modal Form Tambah / Edit Node --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 overflow-y-auto">
            <div class="w-full max-w-2xl rounded-xl bg-white dark:bg-[#1E293B] border border-[#D9E2EC] dark:border-slate-700 shadow-2xl overflow-hidden my-8">
                <div class="flex items-center justify-between border-b border-[#D9E2EC] dark:border-slate-700 px-6 py-4">
                    <h3 class="text-base font-bold text-[#102A43] dark:text-white">
                        {{ $editingId ? 'Edit Rencana Aksi Perubahan' : 'Tambah Rencana Aksi Perubahan' }}
                    </h3>
                    <button wire:click="resetForm(); $set('showModal', false)" type="button" aria-label="Tutup"
                        class="text-[#486581] dark:text-slate-400 hover:text-[#102A43] dark:hover:text-white transition cursor-pointer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4 max-h-[80vh] overflow-y-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Tingkat Hierarki *</label>
                            <select wire:model.live="jenis"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                <option value="Tujuan">Tujuan</option>
                                <option value="Sasaran">Sasaran</option>
                                <option value="Program">Program</option>
                                <option value="Kegiatan">Kegiatan</option>
                                <option value="Sub Kegiatan">Sub Kegiatan</option>
                                <option value="Rencana Aksi">Rencana Aksi</option>
                            </select>
                            @error('jenis') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        </div>

                        @if ($jenis !== 'Tujuan')
                            <div>
                                <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Parent (Induk) *</label>
                                <select wire:model="parent_id"
                                    class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                    <option value="">-- Pilih Induk --</option>
                                    @foreach ($this->availableParents as $p)
                                        <option value="{{ $p->id }}">{{ Str::limit($p->nama, 80) }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    @if ($jenis === 'Rencana Aksi')
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Sumber Rencana Aksi Utama <span class="text-[#DC2626]">*</span></label>
                            <select wire:model.live="rencana_aksi_id" class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                <option value="">-- Pilih Rencana Aksi utama --</option>
                                @foreach ($this->sourceOptions as $source)
                                    <option value="{{ $source->id }}">{{ $source->nama }} — {{ $source->parent?->nama }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-[10px] text-[#486581] dark:text-slate-400">Data acuan akan dimuat otomatis dari node utama dan dapat diubah sebagai revisi.</p>
                            @error('rencana_aksi_id') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div>
                        <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Uraian / Nama {{ $jenis }} *</label>
                        <textarea wire:model="nama" rows="3" placeholder="Masukkan uraian..."
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        @error('nama') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    @if ($jenis === 'Tujuan' || $jenis === 'Sasaran')
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Indikator Kinerja Utama (IKU)</label>
                            <textarea wire:model="indikator_kinerja_utama" rows="2"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        </div>
                    @endif

                    @if ($this->isLevelProgramatik())
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Indikator</label>
                            <textarea wire:model="indikator" rows="2"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Target Indikator</label>
                            <input type="text" wire:model="target_indikator" placeholder="Contoh: 100 atau Baik"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Satuan</label>
                            <select wire:model="satuan"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                <option value="">-- Pilih Satuan --</option>
                                @foreach ($this->satuanOptions as $sat)
                                    <option value="{{ $sat }}">{{ $sat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if ($this->isLevelSasaran())
                        <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-[#F4F7FB] dark:bg-slate-900/50 p-3 space-y-3">
                            <p class="text-xs font-bold text-[#102A43] dark:text-slate-200">Target Triwulanan</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400 mb-1">TW I</label>
                                    <input type="number" step="any" wire:model="target_tw1"
                                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-1.5 text-xs outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400 mb-1">TW II</label>
                                    <input type="number" step="any" wire:model="target_tw2"
                                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-1.5 text-xs outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400 mb-1">TW III</label>
                                    <input type="number" step="any" wire:model="target_tw3"
                                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-1.5 text-xs outline-none">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400 mb-1">TW IV</label>
                                    <input type="number" step="any" wire:model="target_tw4"
                                        class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-1.5 text-xs outline-none">
                                </div>
                            </div>
                        </div>
                    @endif

                    @if ($jenis === 'Rencana Aksi')
                        <div class="rounded-lg border border-[#0F766E]/30 bg-[#F0FDFB] dark:border-[#4ADECB]/30 dark:bg-slate-800/40 p-3.5 space-y-2">
                            <p class="text-xs font-bold text-[#0F766E] dark:text-[#4ADECB]">Target Kinerja per Triwulan <span class="text-[#DC2626]">*</span></p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach (['target_tw1' => 'TW I', 'target_tw2' => 'TW II', 'target_tw3' => 'TW III', 'target_tw4' => 'TW IV'] as $field => $label)
                                    <label class="block text-[10px] font-semibold text-[#486581] dark:text-slate-400">{{ $label }}
                                        <input type="number" step="0.01" min="0" wire:model="{{ $field }}" placeholder="0" class="mt-1 w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-2.5 py-2 text-xs tabular outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                        @error($field) <span class="mt-1 block text-[10px] text-[#DC2626]">{{ $message }}</span> @enderror
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Anggaran (Rp)</label>
                            <input type="number" step="any" wire:model="anggaran_rp" placeholder="0"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Penanggung Jawab / Bidang</label>
                            <input type="text" wire:model="penanggung_jawab" placeholder="Contoh: Bidang PPD / Bapperida"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        </div>
                    </div>

                    @if ($this->isLevelSubKegiatan() || $jenis === 'Rencana Aksi')
                        <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-[#F4F7FB] dark:bg-slate-900/50 p-3 space-y-2">
                            <p class="text-xs font-bold text-[#102A43] dark:text-slate-200">Target/Jadwal Pelaksanaan per Triwulan <span class="text-[#DC2626]">*</span></p>
                            <div class="grid grid-cols-4 sm:grid-cols-6 gap-2">
                                @foreach ($bulanLabel as $idx => $bName)
                                    <label class="flex items-center gap-1.5 rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] px-2 py-1.5 text-xs cursor-pointer">
                                        <input type="checkbox" wire:model="jadwal_bulan.{{ $idx }}" class="rounded text-[#0F766E] focus:ring-[#4ADECB]">
                                        <span class="text-[#102A43] dark:text-slate-200">{{ $bName }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#D9E2EC] dark:border-slate-700">
                        <button type="button" wire:click="resetForm(); $set('showModal', false)"
                            class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-xs font-semibold text-[#486581] dark:text-slate-300 hover:bg-[#F4F7FB] dark:hover:bg-slate-800 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit"
                            class="btn-primary rounded-lg bg-[#0F766E] hover:bg-[#0D625A] px-5 py-2 text-xs font-semibold text-white shadow-xs transition cursor-pointer">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

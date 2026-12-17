@php
    $canCreate = auth()->user()->canMutate('pohon-kinerja.create');
    $canEdit = auth()->user()->canMutate('pohon-kinerja.edit');
    $canDelete = auth()->user()->canMutate('pohon-kinerja.delete');
@endphp

<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#0F766E] dark:text-[#4ADECB]">Pohon Kinerja</span>
        </nav>
        <h1 class="text-xl font-bold text-[#102A43] dark:text-white">Cascading Pohon Kinerja {{ $tahun }}</h1>
        <p class="text-xs text-[#486581] dark:text-slate-400 mt-0.5">Hierarki berurutan: Tujuan &rarr; Sasaran &rarr; Program &rarr; Kegiatan &rarr; Sub Kegiatan</p>
    </div>

    {{-- Toolbar: Filter Penanggung Jawab & Tombol Tambah --}}
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <div class="flex items-center gap-2">
            <label class="text-xs font-semibold text-[#486581] dark:text-slate-300">Penanggung Jawab:</label>
            <select wire:model.live="filterBidang"
                class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#1E293B] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                <option value="">Semua Penanggung Jawab / Bidang</option>
                @foreach ($bidangList as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }}</option>
                @endforeach
            </select>
        </div>

        {{-- Tombol Umum "Tambah" --}}
        @if ($canCreate)
            <button wire:click="openCreate()" type="button"
                class="btn-primary ml-auto inline-flex items-center gap-2 rounded-lg bg-[#F98800] hover:bg-[#E07B00] px-4 py-2 text-sm font-semibold text-white shadow-xs hover:shadow transition cursor-pointer"
                style="background-color: #F98800 !important; color: #FFFFFF !important;">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </button>
        @endif
    </div>

    {{-- List Pohon Kinerja Hierarki --}}
    <div class="space-y-3">
        @forelse ($this->roots as $root)
            <x-pohon-kinerja.node :node="$root" :level="0" :can-create="$canCreate" :can-edit="$canEdit" :can-delete="$canDelete" />
        @empty
            <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] p-8 text-center text-sm text-[#486581] dark:text-slate-400">
                <svg class="mx-auto h-12 w-12 text-[#4ADECB]/60 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.984 1.984 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <p class="font-medium text-[#102A43] dark:text-slate-200">Belum ada Pohon Kinerja pada tahun {{ $tahun }}.</p>
                <p class="text-xs mt-1">Klik tombol <span class="font-semibold text-[#F98800]">Tambah</span> di atas untuk membuat Tujuan utama pertama.</p>
            </div>
        @endforelse
    </div>

    {{-- Modal Form Tambah / Ubah Pohon Kinerja --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs px-4" wire:click.self="$set('showModal', false)">
            <div class="w-full max-w-xl rounded-xl bg-white dark:bg-[#1E293B] shadow-2xl border border-[#D9E2EC] dark:border-slate-700 overflow-hidden">
                {{-- Modal Header dengan warna Cyan (#4ADECB) & teks kontras --}}
                <div class="flex items-center justify-between bg-[#4ADECB] px-5 py-3.5 text-[#0F172A]">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-[#0F172A] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.984 1.984 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <h3 class="text-sm font-bold">{{ $editingId ? 'Ubah Node Pohon Kinerja' : 'Tambah Node Pohon Kinerja' }}</h3>
                    </div>
                    <button wire:click="$set('showModal', false)" class="text-[#0F172A]/70 hover:text-[#0F172A] text-xl font-bold cursor-pointer">&times;</button>
                </div>

                <form wire:submit="save" class="space-y-4 p-5 max-h-[85vh] overflow-y-auto">
                    {{-- Level Hierarki --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Tingkat Hierarki Kinerja</label>
                        <select wire:model.live="jenis_sasaran"
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                            <option value="Tujuan">1. Tujuan</option>
                            <option value="Sasaran">2. Sasaran</option>
                            <option value="Program">3. Program</option>
                            <option value="Kegiatan">4. Kegiatan</option>
                            <option value="Sub Kegiatan">5. Sub Kegiatan</option>
                            @if ($editingId && $jenis_sasaran === 'Sasaran Strategis')
                                <option value="Sasaran Strategis">Sasaran Strategis (legacy)</option>
                            @endif
                        </select>
                        @error('jenis_sasaran') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    {{-- Parent Induk Dinamis --}}
                    @if ($jenis_sasaran !== 'Tujuan')
                        <div>
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">
                                Parent Induk Kinerja
                                @php
                                    $parentLabel = match ($jenis_sasaran) {
                                        'Sasaran' => 'Tujuan',
                                        'Program' => 'Sasaran',
                                        'Kegiatan' => 'Program',
                                        'Sub Kegiatan' => 'Kegiatan',
                                        default => 'Tujuan',
                                    };
                                @endphp
                                <span class="text-[#DC2626] font-bold">*</span>
                                <span class="text-[10px] text-[#DC2626] font-normal">(Wajib pilih parent {{ $parentLabel }})</span>
                            </label>
                            <select wire:model.live="parent_id"
                                class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                                <option value="">-- Pilih Induk ({{ $parentLabel }}) --</option>
                                @foreach ($availableParents as $pOpt)
                                    <option value="{{ $pOpt->id }}">
                                        [{{ $pOpt->kode_unik ?: 'ID:'.$pOpt->id }}] {{ Str::limit($pOpt->deskripsi, 60) }} ({{ $pOpt->penanggung_jawab_label }})
                                    </option>
                                @endforeach
                            </select>
                            @error('parent_id') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    {{-- Kode Unik (Auto-generated SIPD / Manual Input) --}}
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200">
                                Kode Nomenklatur SIPD <span class="text-[#DC2626]">*</span>
                            </label>
                            <button type="button" wire:click="generateKodeOtomatis" class="text-[11px] font-medium text-[#0F766E] dark:text-[#4ADECB] hover:underline cursor-pointer">
                                &#x21bb; Generate Ulang Kode
                            </button>
                        </div>
                        <input type="text" wire:model="kode_unik" placeholder="Contoh: 5.01, 5.01.01, 5.01.01.2.01, 5.01.01.2.01.0001"
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 font-mono text-sm px-3 py-2 outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20">
                        @error('kode_unik') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    {{-- Deskripsi Sasaran/Program --}}
                    <div>
                        <label class="block text-xs font-semibold text-[#102A43] dark:text-slate-200 mb-1">Uraian / Deskripsi <span class="text-[#DC2626]">*</span></label>
                        <textarea wire:model="deskripsi" rows="3" placeholder="Masukkan rumusan Sasaran, Program, Kegiatan, atau Sub Kegiatan kinerja..."
                            class="w-full rounded-lg border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-[#0F172A] text-[#102A43] dark:text-slate-100 px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"></textarea>
                        @error('deskripsi') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    {{-- Field Penanggung Jawab (Master Bidang Checkbox List) --}}
                    <div class="rounded-lg border border-[#D9E2EC] dark:border-slate-700 p-3.5 bg-[#F4F7FB]/60 dark:bg-slate-800/40 space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-[#102A43] dark:text-slate-200">
                                Penanggung Jawab (Bidang) <span class="text-[#DC2626]">*</span>
                            </label>
                            @if (count($selected_bidang_ids) > 0)
                                <span class="text-[11px] font-semibold text-[#0F766E] dark:text-[#4ADECB]">
                                    {{ count($selected_bidang_ids) }} bidang dipilih
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-48 overflow-y-auto p-2 bg-white dark:bg-[#0F172A] rounded-md border border-[#D9E2EC] dark:border-slate-700">
                            @foreach ($bidangList as $b)
                                @php $isSelected = in_array($b->id, $selected_bidang_ids); @endphp
                                <label class="flex items-start gap-2.5 p-2 rounded-md border transition cursor-pointer text-xs
                                    {{ $isSelected 
                                        ? 'bg-[#82E8E6]/20 dark:bg-[#4ADECB]/15 border-[#4ADECB] text-[#0F172A] dark:text-white font-medium shadow-2xs' 
                                        : 'bg-white dark:bg-[#1E293B] border-[#D9E2EC] dark:border-slate-700 text-[#486581] dark:text-slate-300 hover:border-[#4ADECB]/60' }}">
                                    <input type="checkbox" wire:model.live="selected_bidang_ids" value="{{ $b->id }}"
                                        class="mt-0.5 rounded border-[#D9E2EC] text-[#4ADECB] focus:ring-[#4ADECB] cursor-pointer">
                                    <div class="min-w-0 flex-1 leading-snug">
                                        @if ($b->kode)
                                            <span class="inline-block text-[10px] font-bold px-1.5 py-0.2 rounded bg-[#82E8E6]/30 dark:bg-slate-700 text-[#0F766E] dark:text-[#82E8E6] font-mono mr-1">
                                                {{ $b->kode }}
                                            </span>
                                        @endif
                                        <span>{{ $b->nama }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('selected_bidang_ids') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    {{-- Parent Info Banner jika turunan terpilih --}}
                    @if ($parent_id)
                        @php $parentObj = \App\Models\PohonKinerja::find($parent_id); @endphp
                        @if ($parentObj)
                            <div class="rounded-lg bg-[#82E8E6]/15 dark:bg-slate-800 border border-[#4ADECB]/30 px-3 py-2 text-xs text-[#0F766E] dark:text-[#82E8E6]">
                                <span class="font-bold">Induk Kinerja Terpilih:</span> [{{ $parentObj->kode_unik ?? 'ID:'.$parent_id }}] {{ $parentObj->deskripsi }}
                            </div>
                        @endif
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
</div>

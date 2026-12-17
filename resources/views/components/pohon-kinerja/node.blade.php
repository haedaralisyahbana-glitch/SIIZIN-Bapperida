@php
    $normalizedTier = strtolower(trim($node->jenis_sasaran));
    $badgeStyle = match($normalizedTier) {
        'tujuan' => ['bg' => '#4ADECB', 'text' => '#0F172A'],
        'sasaran strategis', 'sasaran' => ['bg' => '#0F766E', 'text' => '#FFFFFF'],
        'program' => ['bg' => '#0E7C3A', 'text' => '#FFFFFF'],
        'kegiatan' => ['bg' => '#C05621', 'text' => '#FFFFFF'],
        'sub kegiatan', 'sub_kegiatan', 'subkegiatan' => ['bg' => '#2563EB', 'text' => '#FFFFFF'],
        default => ['bg' => '#4ADECB', 'text' => '#0F172A'],
    };
    $canAddChild = $canCreate && !in_array($normalizedTier, ['sub kegiatan', 'sub_kegiatan', 'subkegiatan']);
@endphp

<div class="rounded-lg border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] shadow-xs transition-colors" style="margin-left: {{ $level * 22 }}px">
    <div class="flex items-center gap-3 px-4 py-3">
        {{-- Badge Level Hierarki --}}
        <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase shadow-2xs"
              style="background-color: {{ $badgeStyle['bg'] }}; color: {{ $badgeStyle['text'] }};">
            {{ $node->jenis_sasaran }}
        </span>

        {{-- Badge Kode Unik (Auto-generated Primary Identifier) --}}
        @if (!empty($node->kode_unik))
            <span class="inline-flex shrink-0 items-center rounded-md bg-[#82E8E6]/25 dark:bg-slate-700 px-2 py-0.5 text-[11px] font-mono font-bold text-[#0F766E] dark:text-[#82E8E6] border border-[#4ADECB]/30">
                {{ $node->kode_unik }}
            </span>
        @endif

        {{-- Deskripsi & Penanggung Jawab --}}
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-[#102A43] dark:text-slate-100 leading-snug">{{ $node->deskripsi }}</p>
            <div class="flex items-center gap-2 mt-1 text-[11px] text-[#486581] dark:text-slate-400">
                <span class="font-medium text-[#0F766E] dark:text-[#4ADECB] flex items-center gap-1">
                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    Penanggung Jawab:
                </span>
                <span class="font-semibold text-[#102A43] dark:text-slate-200">
                    {{ $node->penanggung_jawab_label }}
                </span>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex shrink-0 items-center gap-1">
            @if ($canAddChild)
                <button wire:click="openCreate({{ $node->id }})" title="Tambah Turunan"
                    class="rounded-lg p-1.5 text-[#0F766E] dark:text-[#4ADECB] transition hover:bg-[#82E8E6]/20 dark:hover:bg-slate-700 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </button>
            @endif
            @if ($canEdit)
                <button wire:click="openEdit({{ $node->id }})" title="Ubah"
                    class="rounded-lg p-1.5 text-[#486581] dark:text-slate-400 transition hover:bg-[#F4F7FB] dark:hover:bg-slate-700 hover:text-[#0F766E] dark:hover:text-[#4ADECB] cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                </button>
            @endif
            @if ($canDelete)
                <button wire:click="delete({{ $node->id }})" wire:confirm="Hapus node ini beserta seluruh turunannya?"
                    title="Hapus" class="rounded-lg p-1.5 text-[#DC2626] transition hover:bg-[#FED7D7] dark:hover:bg-rose-950/40 cursor-pointer">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                </button>
            @endif
        </div>
    </div>

    {{-- Render Children Recursive --}}
    @if ($node->children->isNotEmpty())
        <div class="space-y-2 border-t border-[#D9E2EC] dark:border-slate-800 bg-[#F4F7FB]/40 dark:bg-slate-900/40 p-2.5">
            @foreach ($node->children as $child)
                <x-pohon-kinerja.node :node="$child" :level="$level + 1" :can-create="$canCreate" :can-edit="$canEdit" :can-delete="$canDelete" />
            @endforeach
        </div>
    @endif
</div>

@php
    $badgeStyle = match ($node->jenis) {
        'Tujuan' => ['bg' => '#4ADECB', 'text' => '#0F172A'],
        'Sasaran' => ['bg' => '#0F766E', 'text' => '#FFFFFF'],
        'Program' => ['bg' => '#0E7C3A', 'text' => '#FFFFFF'],
        'Kegiatan' => ['bg' => '#C05621', 'text' => '#FFFFFF'],
        'Sub Kegiatan' => ['bg' => '#2563EB', 'text' => '#FFFFFF'],
        'Rencana Aksi' => ['bg' => '#7C3AED', 'text' => '#FFFFFF'],
        default => ['bg' => '#4ADECB', 'text' => '#0F172A'],
    };
    $canAddChild = $canCreate && $node->jenisAnak() !== null;
    $isSubKegiatan = $node->isSubKegiatan();
    $jadwal = $node->jadwalBulanNormalized();
@endphp

<div class="rounded-lg border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] shadow-xs transition-colors" style="margin-left: {{ $level * 22 }}px">
    <div class="flex items-start gap-3 px-4 py-3">
        {{-- Badge Level Hierarki --}}
        <span class="inline-flex shrink-0 items-center rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase shadow-2xs mt-0.5"
              style="background-color: {{ $badgeStyle['bg'] }}; color: {{ $badgeStyle['text'] }};">
            {{ $node->jenis }}
        </span>

        {{-- Konten --}}
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold text-[#102A43] dark:text-slate-100 leading-snug">{{ $node->nama_tampil }}</p>

            {{-- Meta: Tujuan / Sasaran --}}
            @if ($node->isTujuan() || $node->isSasaran())
                @if ($node->indikator_kinerja_utama)
                    <p class="mt-1 text-[11px] text-[#486581] dark:text-slate-400 leading-snug">
                        <span class="font-semibold text-[#0F766E] dark:text-[#4ADECB]">IKU:</span> {{ $node->indikator_kinerja_utama }}
                        @if ($node->target_indikator)
                            <span class="ml-1 rounded bg-[#82E8E6]/20 dark:bg-slate-700 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#0F766E] dark:text-[#82E8E6]">Target: {{ $node->target_indikator }}</span>
                        @endif
                    </p>
                @endif
                @if ($node->target_tw1 !== null || $node->target_tw2 !== null || $node->target_tw3 !== null || $node->target_tw4 !== null)
                    <div class="mt-1.5 flex flex-wrap gap-1.5">
                        @foreach ([1 => 'TW I', 2 => 'TW II', 3 => 'TW III', 4 => 'TW IV'] as $tw => $label)
                            @php $twVal = $node->{"target_tw{$tw}"}; @endphp
                            @if ($twVal !== null)
                                <span class="tabular inline-flex items-center rounded-md bg-[#82E8E6]/20 dark:bg-slate-700/60 border border-[#4ADECB]/40 px-1.5 py-0.5 text-[10px] font-bold text-[#0F766E] dark:text-[#82E8E6]">
                                    {{ $label }}: {{ number_format((float) $twVal, 2, ',', '.') }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endif

            {{-- Meta: Program / Kegiatan / Sub Kegiatan --}}
            @if ($node->isProgram() || $node->isKegiatan() || $node->isSubKegiatan())
                @if ($node->indikator)
                    <p class="mt-1 text-[11px] text-[#486581] dark:text-slate-400 leading-snug">
                        <span class="font-semibold text-[#0F766E] dark:text-[#4ADECB]">Indikator:</span>
                        <span title="{{ $node->indikator }}">{!! nl2br(e(Str::limit($node->indikator, 160))) !!}</span>
                        @if ($node->target_indikator)
                            <span class="ml-1 rounded bg-[#82E8E6]/20 dark:bg-slate-700 px-1.5 py-0.5 font-mono text-[10px] font-bold text-[#0F766E] dark:text-[#82E8E6]">Target: {{ $node->target_indikator }}</span>
                        @endif
                    </p>
                @endif
            @endif

            {{-- Anggaran & Penanggung Jawab (semua tingkat) --}}
            @if ((float) $node->anggaran_rp > 0)
                <div class="mt-1.5 flex flex-wrap items-center gap-2 text-[11px] text-[#486581] dark:text-slate-400">
                    <span class="tabular inline-flex items-center gap-1 rounded-md bg-[#82E8E6]/20 dark:bg-slate-700/60 border border-[#4ADECB]/40 px-1.5 py-0.5 font-bold text-[#0F766E] dark:text-[#82E8E6]"
                          title="Anggaran Penetapan">
                        <svg class="h-3 w-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Rp {{ number_format((float) $node->anggaran_rp, 0, ',', '.') }}
                    </span>
                </div>
            @endif

            @if ($node->penanggung_jawab)
                <div class="mt-1 flex items-center gap-2 text-[11px] text-[#486581] dark:text-slate-400">
                    <span class="font-medium text-[#0F766E] dark:text-[#4ADECB] flex items-center gap-1">
                        <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Penanggung Jawab:
                    </span>
                    <span class="font-semibold text-[#102A43] dark:text-slate-200">{{ $node->penanggung_jawab }}</span>
                </div>
            @endif

            {{-- Jadwal 12 Bulan (Sub Kegiatan) --}}
            @if ($isSubKegiatan)
                <div class="mt-2">
                    <div class="flex items-center gap-1.5">
                        <span class="text-[10px] font-semibold text-[#486581] dark:text-slate-400 mr-0.5">Jadwal:</span>
                        <div class="flex items-center gap-0.5">
                            @foreach ($jadwal as $idx => $aktif)
                                <span title="{{ $bulanLabel[$idx] }} (Bulan {{ $idx + 1 }})"
                                      class="inline-block h-4 w-4 rounded-sm text-[8px] font-bold leading-4 text-center
                                      {{ $aktif
                                          ? 'bg-[#4ADECB] text-[#0F172A]'
                                          : 'bg-[#F4F7FB] dark:bg-slate-800 text-[#9FB3C8] dark:text-slate-600 border border-[#D9E2EC] dark:border-slate-700' }}">
                                    {{ $idx + 1 }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex shrink-0 items-center gap-1">
            @if ($canAddChild)
                <button wire:click="openCreate({{ $node->id }})" title="Tambah Turunan ({{ $node->jenisAnak() }})"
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
                <button wire:click="delete({{ $node->id }})" wire:confirm="Hapus node {{ $node->jenis }} ini beserta seluruh turunannya?"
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
                <x-rencana-aksi.node :node="$child" :level="$level + 1" :can-create="$canCreate" :can-edit="$canEdit" :can-delete="$canDelete" :bulan-label="$bulanLabel" />
            @endforeach
        </div>
    @endif
</div>

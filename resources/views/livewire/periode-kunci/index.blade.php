<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#0F766E] dark:text-[#4ADECB]">Kunci Periode</span>
        </nav>
        <h1 class="text-xl font-bold text-[#102A43] dark:text-white">Kunci Periode Triwulanan {{ $tahun }}</h1>
        <p class="text-xs text-[#486581] dark:text-slate-400 mt-0.5">Pengamanan integritas data realisasi setelah seluruh input tersimpan</p>
    </div>

    <div class="mb-6 rounded-xl border border-[#D9E2EC] dark:border-slate-800 bg-[#4ADECB]/10 dark:bg-slate-800/50 p-4 text-xs text-[#102A43] dark:text-slate-200">
        <p class="font-bold text-[#0F766E] dark:text-[#4ADECB] text-sm">Pengaturan Kunci Periode Monev</p>
        <p class="mt-1 leading-relaxed">Mengunci periode triwulan akan <strong>mencegah operator bidang melakukan perubahan data realisasi</strong> pada triwulan tersebut. Gunakan setelah seluruh data tersimpan dan laporan siap disetujui pimpinan.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($this->periodes as $p)
            <div class="rounded-xl border border-[#D9E2EC] dark:border-slate-800 bg-white dark:bg-[#1E293B] p-4 shadow-xs {{ $p['is_locked'] ? 'border-t-4 border-t-[#DC2626]' : 'border-t-4 border-t-[#4ADECB]' }}">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-xs font-semibold text-[#486581] dark:text-slate-400">Periode</p>
                        <p class="text-2xl font-extrabold text-[#102A43] dark:text-white">{{ $p['label'] }}</p>
                    </div>
                    @if ($p['is_locked'])
                        <span class="inline-flex items-center gap-1 rounded-full bg-rose-100 dark:bg-rose-950/60 px-2.5 py-0.5 text-[11px] font-bold text-rose-700 dark:text-rose-300">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Terkunci
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 dark:bg-emerald-950/60 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 dark:text-emerald-300">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                            Terbuka
                        </span>
                    @endif
                </div>

                <div class="mt-3 space-y-0.5 text-[11px] text-[#486581] dark:text-slate-400">
                    @if ($p['is_locked'] && $p['locked_at'])
                        <p>Dikunci oleh: <span class="font-semibold text-[#102A43] dark:text-slate-200">{{ $p['locked_by'] ?? '-' }}</span></p>
                        <p>Waktu: {{ $p['locked_at']->format('d/m/Y H:i') }}</p>
                    @else
                        <p>Periode terbuka untuk entri data operator bidang.</p>
                    @endif
                </div>

                @canMutate('period.lock')
                    <button wire:click="toggleLock({{ $p['triwulan'] }})"
                        wire:confirm="{{ $p['is_locked'] ? 'Buka kunci triwulan ini?' : 'Kunci triwulan ini? Operator tidak dapat lagi mengubah data.' }}"
                        wire:loading.attr="disabled"
                        class="mt-4 w-full rounded-lg px-3 py-2 text-xs font-bold transition disabled:opacity-60 cursor-pointer
                        {{ $p['is_locked']
                            ? 'border border-[#4ADECB] text-[#0F766E] dark:text-[#4ADECB] hover:bg-[#82E8E6]/20'
                            : 'bg-[#DC2626] text-white hover:bg-rose-700 shadow-2xs' }}">
                        <span wire:loading.remove="{{ 'lock-' . $p['triwulan'] }}">
                            {{ $p['is_locked'] ? 'Buka Kunci' : 'Kunci Triwulan' }}
                        </span>
                        <span wire:loading="{{ 'lock-' . $p['triwulan'] }}">Memproses...</span>
                    </button>
                @endcanMutate
            </div>
        @endforeach
    </div>
</div>

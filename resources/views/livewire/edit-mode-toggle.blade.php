<button type="button" wire:click="toggle" wire:loading.attr="disabled" aria-label="Toggle Mode Edit" title="{{ $editMode ? 'Mode Edit aktif — klik untuk kembali ke Mode Lihat' : 'Mode Lihat aktif — klik untuk mengaktifkan Mode Edit' }}" class="flex h-9 items-center justify-center gap-1.5 rounded-xl border px-2.5 text-[11px] font-bold transition disabled:opacity-60 {{ $editMode ? 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300' : 'border-slate-200 bg-white text-slate-500 hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300' }}">
    @if ($editMode)
        <span class="material-symbols-outlined text-[17px]">edit_note</span>
        <span class="hidden sm:inline">Edit</span>
    @else
        <span class="material-symbols-outlined text-[17px]">visibility</span>
        <span class="hidden sm:inline">Lihat</span>
    @endif
</button>

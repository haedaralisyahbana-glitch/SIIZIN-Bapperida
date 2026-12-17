<div class="flex items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-2.5 py-2 transition hover:border-teal-200 hover:bg-white dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-800">
    <span class="material-symbols-outlined text-[17px] text-teal-600 dark:text-teal-300">calendar_month</span>
    <select wire:model.live="tahunSelected" aria-label="Pilih Tahun Anggaran" class="bg-transparent text-xs font-extrabold text-slate-700 outline-none dark:text-slate-200">
        @foreach ($daftarTahun as $t)
            <option value="{{ $t->tahun }}" class="bg-white text-slate-700 dark:bg-slate-900 dark:text-slate-200">TA {{ $t->tahun }}</option>
        @endforeach
    </select>
</div>

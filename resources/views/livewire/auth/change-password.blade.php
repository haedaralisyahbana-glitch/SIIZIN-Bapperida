    <div class="mx-auto w-full max-w-md">
        <div class="rounded-2xl border border-[#4ADECB]/25 bg-white p-6 shadow-sm dark:border-[#4ADECB]/20 dark:bg-slate-900">
            <div class="mb-5">
                <h2 class="font-headline text-lg font-extrabold text-[#002B66] dark:text-white">Ganti Kata Sandi</h2>
                <p class="text-xs text-[#486581] dark:text-[#82E8E6]">
                    Anda wajib mengganti kata sandi sebelum melanjutkan.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-4 rounded-lg border border-[#9AE6B4] bg-[#C6F6D5] px-4 py-2.5 text-sm text-[#22543D]">
                    {{ session('status') }}
                </div>
            @endif

            <form wire:submit="update" class="space-y-4">
                <div>
                    <label for="current_password" class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Kata Sandi Saat Ini</label>
                    <input id="current_password" type="password" wire:model="current_password" autocomplete="current-password" required
                        class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none transition-all focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    @error('current_password') <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Kata Sandi Baru</label>
                    <input id="password" type="password" wire:model="password" autocomplete="new-password" required
                        class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none transition-all focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    @error('password') <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" wire:model="password_confirmation" autocomplete="new-password" required
                        class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none transition-all focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <button type="submit" wire:loading.attr="disabled"
                    class="flex w-full items-center justify-center gap-2 rounded-lg border-b-2 border-[#F98800] bg-[#4ADECB] py-2.5 text-sm font-bold text-[#0F172A] shadow-md transition-all hover:bg-[#3ac8b7] disabled:opacity-60 cursor-pointer">
                    <span wire:loading.remove wire:target="update">Simpan Kata Sandi</span>
                    <span wire:loading wire:target="update">Menyimpan...</span>
                </button>
            </form>
        </div>
    </div>

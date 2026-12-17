    <div class="mx-auto w-full max-w-[420px]">
        <div class="relative flex flex-col justify-center overflow-hidden rounded-2xl border border-[#4ADECB]/25 bg-white shadow-2xl aspect-square max-sm:aspect-auto dark:border-[#4ADECB]/20 dark:bg-slate-900">
            <div class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r from-[#4ADECB] via-[#82E8E6] to-[#F98800]"></div>

            <div class="px-7 py-7 sm:px-9">
                <div class="flex flex-col items-center text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-gradient-to-br from-[#4ADECB]/20 to-[#82E8E6]/10 ring-2 ring-[#4ADECB]/40">
                        <img src="{{ asset('images/logo_2.png') }}" alt="Logo BAPPERIDA Kabupaten Tegal" class="h-12 w-12 object-contain">
                    </div>
                    <h1 class="mt-3 font-headline text-xl font-extrabold uppercase tracking-tight text-[#002B66] dark:text-white">
                        MOCI BAPPERIDA
                    </h1>
                </div>

                <form wire:submit="login" x-data="{ showPassword: false }" class="mt-6 space-y-3.5">
                    <div>
                        <label for="username" class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Nama Bidang / Username</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-[#0F766E] dark:text-[#4ADECB]">domain</span>
                            <select id="username" wire:model="username" required
                                class="w-full appearance-none rounded-lg border border-[#c4c6d3]/80 bg-slate-50/60 p-2.5 pl-11 pr-9 text-sm text-[#0F172A] shadow-xs outline-none transition-all focus:border-[#4ADECB] focus:bg-white focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:focus:bg-slate-800">
                                <option value="">Pilih nama bidang / akun</option>
                                @foreach ($this->loginOptions as $option)
                                    <option value="{{ $option['value'] }}">{{ $option['label'] }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-lg text-[#747782] dark:text-slate-400">expand_more</span>
                        </div>
                        @error('username') <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Kata Sandi</label>
                        <div class="relative">
                            <span class="material-symbols-outlined pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-lg text-[#0F766E] dark:text-[#4ADECB]">lock</span>
                            <input id="password" :type="showPassword ? 'text' : 'password'" wire:model="password" autocomplete="current-password" required
                                class="w-full rounded-lg border border-[#c4c6d3]/80 bg-slate-50/60 p-2.5 pl-11 pr-11 text-sm text-[#0F172A] shadow-xs outline-none transition-all focus:border-[#4ADECB] focus:bg-white focus:ring-2 focus:ring-[#4ADECB]/30 placeholder:text-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:bg-slate-800"
                                placeholder="Masukkan kata sandi">
                            <button type="button" aria-label="Tampilkan kata sandi" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 p-1 text-slate-400 transition-colors hover:text-[#0F766E] cursor-pointer">
                                <span class="material-symbols-outlined text-xl" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-xs font-medium text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center pt-0.5">
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="checkbox" wire:model="remember" class="h-4 w-4 rounded border-[#c4c6d3] text-[#F98800] focus:ring-0 cursor-pointer dark:border-slate-600">
                            <span class="text-xs font-medium text-[#434651] dark:text-slate-300">Ingat sesi masuk saya</span>
                        </label>
                    </div>

                    <button type="submit" wire:loading.attr="disabled"
                        class="mt-1 flex w-full items-center justify-center gap-2 rounded-lg border-b-2 border-[#F98800] bg-[#4ADECB] py-2.5 text-sm font-bold text-[#0F172A] shadow-md transition-all hover:bg-[#3ac8b7] active:scale-[0.99] disabled:opacity-60 cursor-pointer">
                        <span wire:loading.remove wire:target="login">Masuk ke MOCI</span>
                        <span wire:loading wire:target="login">Memproses...</span>
                        <span wire:loading.remove wire:target="login" class="material-symbols-outlined text-lg">arrow_forward</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

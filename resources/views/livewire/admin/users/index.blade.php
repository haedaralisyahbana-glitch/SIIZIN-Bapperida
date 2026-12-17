    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-headline text-lg font-extrabold text-[#002B66] dark:text-white">Kelola Pengguna</h2>
                <p class="text-xs text-[#486581] dark:text-[#82E8E6]">Tambah, ubah, reset password, dan nonaktifkan akun.</p>
            </div>
            <button type="button" wire:click="startCreate"
                class="rounded-lg border-b-2 border-[#F98800] bg-[#4ADECB] px-4 py-2 text-sm font-bold text-[#0F172A] shadow-sm transition hover:bg-[#3ac8b7] cursor-pointer">
                Tambah Pengguna
            </button>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-[#9AE6B4] bg-[#C6F6D5] px-4 py-2.5 text-sm text-[#22543D]">
                {{ session('status') }}
            </div>
        @endif

        @if ($generatedPassword)
            <div class="rounded-lg border border-[#F6C177] bg-[#FEEBC8] px-4 py-2.5 text-sm text-[#744210]">
                Kata sandi baru: <span class="font-mono font-bold">{{ $generatedPassword }}</span> — sampaikan ke pengguna dan jangan simpan permanen.
            </div>
        @endif

        @if ($formOpen)
            <form wire:submit="save" class="space-y-4 rounded-2xl border border-[#4ADECB]/25 bg-white p-5 dark:border-[#4ADECB]/20 dark:bg-slate-900">
                <h3 class="text-sm font-bold text-[#002B66] dark:text-white">{{ $editingUserId ? 'Ubah Pengguna' : 'Tambah Pengguna' }}</h3>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Nama</label>
                        <input type="text" wire:model="formName"
                            class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @error('formName') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Username</label>
                        <input type="text" wire:model="formUsername"
                            class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @error('formUsername') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Kata Sandi {{ $editingUserId ? '(kosongkan jika tetap)' : '' }}</label>
                        <input type="text" wire:model="formPassword"
                            class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                        @error('formPassword') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Role</label>
                        <select wire:model="formRole"
                            class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            @foreach ($this->roleOptions as $role)
                                <option value="{{ $role }}">{{ $role }}</option>
                            @endforeach
                        </select>
                        @error('formRole') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-semibold text-[#0F172A] dark:text-slate-200">Bidang</label>
                        <select wire:model="formBidangId"
                            class="w-full rounded-lg border border-[#c4c6d3]/80 bg-white px-3.5 py-2.5 text-sm text-[#0F172A] outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                            <option value="">— Tanpa bidang (admin) —</option>
                            @foreach ($this->bidangOptions as $bidang)
                                <option value="{{ $bidang->id }}">{{ $bidang->nama }}</option>
                            @endforeach
                        </select>
                        @error('formBidangId') <p class="mt-1 text-xs text-[#DC2626]">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="checkbox" wire:model="formIsActive" class="h-4 w-4 rounded border-[#c4c6d3] text-[#F98800] focus:ring-0 cursor-pointer">
                            <span class="text-sm font-medium text-[#0F172A] dark:text-slate-200">Akun aktif</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" wire:click="cancel" class="rounded-lg border border-[#c4c6d3] px-4 py-2 text-sm font-semibold text-[#486581] transition hover:bg-[#F4F7FB] dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" wire:loading.attr="disabled"
                        class="rounded-lg border-b-2 border-[#F98800] bg-[#4ADECB] px-4 py-2 text-sm font-bold text-[#0F172A] shadow-sm transition hover:bg-[#3ac8b7] disabled:opacity-60 cursor-pointer">
                        Simpan
                    </button>
                </div>
            </form>
        @endif

        <div class="overflow-x-auto rounded-2xl border border-[#D9E2EC] bg-white dark:border-slate-800 dark:bg-slate-900">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-[#D9E2EC] bg-[#F4F7FB] text-xs uppercase text-[#486581] dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400">
                    <tr>
                        <th class="px-4 py-2.5 font-semibold">Nama</th>
                        <th class="px-4 py-2.5 font-semibold">Username</th>
                        <th class="px-4 py-2.5 font-semibold">Bidang</th>
                        <th class="px-4 py-2.5 font-semibold">Role</th>
                        <th class="px-4 py-2.5 font-semibold">Status</th>
                        <th class="px-4 py-2.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9E2EC] dark:divide-slate-800">
                    @forelse ($this->users as $user)
                        <tr>
                            <td class="px-4 py-2.5 font-medium text-[#0F172A] dark:text-slate-100">{{ $user->name }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs text-[#486581] dark:text-slate-300">{{ $user->username }}</td>
                            <td class="px-4 py-2.5 text-[#486581] dark:text-slate-300">{{ $user->bidang?->nama ?? '—' }}</td>
                            <td class="px-4 py-2.5 text-[#486581] dark:text-slate-300">{{ $user->getRoleNames()->first() ?? '—' }}</td>
                            <td class="px-4 py-2.5">
                                @if ($user->is_active)
                                    <span class="rounded-full bg-[#C6F6D5] px-2 py-0.5 text-[11px] font-semibold text-[#22543D]">Aktif</span>
                                @else
                                    <span class="rounded-full bg-[#FED7D7] px-2 py-0.5 text-[11px] font-semibold text-[#742A2A]">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-2.5">
                                <div class="flex justify-end gap-1.5">
                                    <button type="button" wire:click="edit({{ $user->id }})" class="rounded-md border border-[#c4c6d3] px-2 py-1 text-[11px] font-medium text-[#486581] hover:bg-[#F4F7FB] dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800 cursor-pointer">Ubah</button>
                                    <button type="button" wire:click="resetPassword({{ $user->id }})" wire:confirm="Reset kata sandi akun ini?" class="rounded-md border border-[#0E7C3A] px-2 py-1 text-[11px] font-medium text-[#0E7C3A] hover:bg-[#C6F6D5] dark:text-emerald-400 cursor-pointer">Reset Password</button>
                                    <button type="button" wire:click="toggleActive({{ $user->id }})" class="rounded-md border border-[#B98900] px-2 py-1 text-[11px] font-medium text-[#744210] hover:bg-[#FEEBC8] cursor-pointer">{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-[#486581] dark:text-slate-400">Belum ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@props(['pageTitle' => null, 'breadcrumbs' => null])

<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($pageTitle) ? $pageTitle.' | ' : '' }}{{ config('moci.sistem', 'Monitoring & Otomatisasi Capaian Indikator') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_2.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700|plus-jakarta-sans:600,700,800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    <script>
        (function() {
            var theme = localStorage.getItem('theme');
            if (theme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
                if (!theme) {
                    localStorage.setItem('theme', 'light');
                }
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
        .tabular { font-variant-numeric: tabular-nums; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; }
    </style>
</head>
<body class="min-h-screen bg-[#F6F8FB] font-sans text-slate-800 antialiased transition-colors duration-200 dark:bg-[#0B1220] dark:text-slate-100" x-data='{
    sidebarOpen: false,
    sidebarCollapsed: localStorage.getItem("sidebarCollapsed") === "1",
    isDark: document.documentElement.classList.contains("dark"),
    toggleTheme() {
        this.isDark = !this.isDark;
        document.documentElement.classList.toggle("dark", this.isDark);
        localStorage.setItem("theme", this.isDark ? "dark" : "light");
    },
    toggleSidebar() {
        if (window.innerWidth < 1024) {
            this.sidebarOpen = !this.sidebarOpen;
        } else {
            this.sidebarCollapsed = !this.sidebarCollapsed;
            localStorage.setItem("sidebarCollapsed", this.sidebarCollapsed ? "1" : "0");
        }
    },
    idleTimer: null,
    resetIdleTimer() {
        clearTimeout(this.idleTimer);
        this.idleTimer = setTimeout(() => document.getElementById("logout-form")?.submit(), 3600000);
    },
    init() {
        ["mousemove", "mousedown", "keydown", "scroll", "touchstart", "click"].forEach((event) => {
            window.addEventListener(event, () => this.resetIdleTimer(), { passive: true });
        });
        this.resetIdleTimer();
    }
}'>
    <div class="min-h-screen lg:flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-950/40 backdrop-blur-sm lg:hidden"></div>

        <aside :class="{ 'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen, 'lg:w-[76px]': sidebarCollapsed, 'lg:w-[252px]': !sidebarCollapsed }" class="fixed inset-y-0 left-0 z-40 flex w-[252px] -translate-x-full flex-col border-r border-slate-200 bg-white transition-all duration-200 dark:border-slate-800 dark:bg-slate-950 lg:translate-x-0">
            <div class="flex h-[72px] shrink-0 items-center gap-3 border-b border-slate-100 px-4 dark:border-slate-800" :class="sidebarCollapsed ? 'lg:justify-center lg:px-2' : ''">
                <img src="{{ asset('images/logo_2.png') }}" alt="Logo {{ config('moci.instansi.nama', 'BAPPERIDA Kabupaten Tegal') }}" class="h-9 w-auto max-w-[38px] shrink-0 object-contain">
                <div x-show="!sidebarCollapsed" class="min-w-0 leading-tight">
                    <p class="truncate text-[12px] font-extrabold tracking-tight text-slate-800 dark:text-white">BAPPERIDA</p>
                    <p class="truncate text-[10px] font-semibold text-teal-700 dark:text-teal-300">KABUPATEN TEGAL</p>
                </div>
                <button type="button" @click="sidebarOpen = false" x-show="sidebarOpen" class="ml-auto flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-white lg:hidden" aria-label="Tutup sidebar"><span class="material-symbols-outlined text-lg">close</span></button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi utama">
                <p x-show="!sidebarCollapsed" class="mb-2 px-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Workspace</p>
                @php
                    $navItems = [
                        ['label' => 'Dashboard', 'route' => 'dashboard', 'perm' => null, 'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z'],
                        ['label' => 'Pohon Kinerja', 'route' => 'pohon-kinerja.index', 'perm' => 'pohon-kinerja.view', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.984 1.984 0 013 12V7a4 4 0 014-4z'],
                        ['label' => 'Rencana Aksi', 'route' => 'rencana-aksi.index', 'perm' => 'rencana-aksi.view', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['label' => 'Rencana Aksi Perubahan', 'route' => 'rencana-aksi-perubahan.index', 'perm' => 'rencana-aksi-perubahan.view', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                        ['label' => 'Metadata', 'route' => 'metadata.index', 'perm' => null, 'role' => 'Admin Perencana', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
                        ['label' => 'Monev Triwulanan', 'route' => 'monev.index', 'perm' => 'monev.view', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                        ['label' => 'Laporan LAKIP/LKJIP', 'route' => 'laporan.index', 'perm' => 'laporan.export', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    @php
                        $show = (is_null($item['perm']) || auth()->user()->can($item['perm'])) && (! isset($item['role']) || auth()->user()->hasRole($item['role']));
                        $isActive = request()->routeIs($item['route']);
                    @endphp
                    @if ($show)
                        <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}" :class="sidebarCollapsed ? 'lg:justify-center lg:px-0' : ''" class="group mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] font-semibold transition {{ $isActive ? 'bg-teal-50 text-teal-800 shadow-sm dark:bg-teal-950/50 dark:text-teal-300' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-slate-100' }}">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $isActive ? 'bg-white text-teal-700 shadow-sm dark:bg-slate-900 dark:text-teal-300' : 'bg-slate-50 text-slate-400 group-hover:bg-white dark:bg-slate-900 dark:text-slate-500' }}">
                                <svg class="h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                            </span>
                            <span x-show="!sidebarCollapsed" class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                            <span x-show="!sidebarCollapsed && {{ $isActive ? 'true' : 'false' }}" class="h-1.5 w-1.5 shrink-0 rounded-full bg-teal-600"></span>
                        </a>
                    @endif
                @endforeach
            </nav>

            <div x-show="!sidebarCollapsed" class="border-t border-slate-100 p-4 dark:border-slate-800">
                <div class="rounded-xl bg-slate-50 p-3 dark:bg-slate-900">
                    <div class="flex items-center justify-between text-[10px] font-bold text-slate-500 dark:text-slate-400"><span>MOCI</span><span class="rounded-md bg-white px-1.5 py-0.5 text-teal-700 shadow-sm dark:bg-slate-800 dark:text-teal-300">v1.0</span></div>
                    <p class="mt-2 text-[10px] leading-relaxed text-slate-400">Copyright © 2026<br>BAPPERIDA Kabupaten Tegal</p>
                </div>
            </div>
        </aside>

        <div :class="sidebarCollapsed ? 'lg:pl-[76px]' : 'lg:pl-[252px]'" class="min-w-0 flex-1 transition-[padding] duration-200">
            <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/90 px-4 py-3 backdrop-blur-xl transition-colors duration-200 dark:border-slate-800 dark:bg-slate-950/90 sm:px-6 lg:px-8">
                <div class="flex min-h-[48px] flex-wrap items-center gap-3">
                    <button type="button" @click="toggleSidebar()" class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-teal-200 hover:bg-teal-50 hover:text-teal-700 dark:border-slate-700 dark:text-slate-400 dark:hover:border-teal-800 dark:hover:bg-teal-950/40 dark:hover:text-teal-300" aria-label="Buka atau tutup sidebar">
                        <span class="material-symbols-outlined text-xl">menu</span>
                    </button>
                    <div class="hidden items-center gap-2 lg:flex">
                        <button type="button" @click="toggleSidebar()" class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-teal-700 dark:hover:bg-slate-900 dark:hover:text-teal-300" aria-label="Ciutkan sidebar"><span class="material-symbols-outlined text-lg">left_panel_close</span></button>
                    </div>
                    <label class="order-3 flex w-full min-w-0 items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 transition focus-within:border-teal-400 focus-within:bg-white focus-within:ring-2 focus-within:ring-teal-500/10 dark:border-slate-800 dark:bg-slate-900 dark:focus-within:bg-slate-900 lg:order-none lg:mx-auto lg:max-w-md lg:flex-1">
                        <span class="material-symbols-outlined text-[19px] text-slate-400">search</span>
                        <span class="sr-only">Pencarian global</span>
                        <input type="search" @if(request()->routeIs('monev.index')) wire:model.live.debounce.300ms="search" @endif placeholder="Cari data, menu, atau indikator..." class="min-w-0 flex-1 bg-transparent text-xs font-medium text-slate-700 outline-none placeholder:text-slate-400 dark:text-slate-200">
                        <kbd class="hidden rounded-md border border-slate-200 bg-white px-1.5 py-0.5 text-[9px] font-bold text-slate-400 dark:border-slate-700 dark:bg-slate-800 sm:inline">⌘ K</kbd>
                    </label>
                    <div class="ml-auto flex items-center gap-1.5 sm:gap-2">
                        <livewire:tahun-selector />
                        @if (auth()->user()->isAffectedByEditMode())
                            <livewire:edit-mode-toggle />
                        @endif
                        <button type="button" @click="toggleTheme()" aria-label="Ganti tema" class="relative flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-amber-500 dark:text-slate-500 dark:hover:bg-slate-900 dark:hover:text-amber-300">
                            <span x-show="!isDark" class="material-symbols-outlined text-xl">light_mode</span>
                            <span x-show="isDark" x-cloak class="material-symbols-outlined text-xl">dark_mode</span>
                        </button>
                        <button type="button" aria-label="Notifikasi" class="relative flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-teal-700 dark:text-slate-500 dark:hover:bg-slate-900 dark:hover:text-teal-300"><span class="material-symbols-outlined text-xl">notifications</span><span class="absolute right-2 top-1.5 h-1.5 w-1.5 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-950"></span></button>
                        <div x-data="{ settingsOpen: false }" @click.outside="settingsOpen = false" @keydown.escape.window="settingsOpen = false" class="relative">
                            <button type="button" @click="settingsOpen = !settingsOpen" :aria-expanded="settingsOpen" aria-label="Pengaturan" class="flex h-9 w-9 items-center justify-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-teal-700 dark:text-slate-500 dark:hover:bg-slate-900 dark:hover:text-teal-300"><span class="material-symbols-outlined text-xl">settings</span></button>
                            <div x-show="settingsOpen" x-cloak x-transition.origin.top.right class="absolute right-0 top-11 z-50 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white p-1.5 shadow-xl dark:border-slate-700 dark:bg-slate-900">
                                <a href="{{ route('password.edit') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800"><span class="material-symbols-outlined text-[17px] text-slate-400">key</span>Ubah Sandi</a>
                                @if (auth()->user()->hasRole('Admin Perencana'))
                                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-xs font-semibold text-slate-600 transition hover:bg-slate-50 dark:text-slate-300 dark:hover:bg-slate-800"><span class="material-symbols-outlined text-[17px] text-slate-400">group</span>Kelola Pengguna</a>
                                @endif
                                <div class="my-1 h-px bg-slate-100 dark:bg-slate-800"></div>
                                <form id="logout-form" method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-xs font-bold text-rose-600 transition hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-950/30"><span class="material-symbols-outlined text-[17px]">logout</span>Keluar</button>
                                </form>
                            </div>
                        </div>
                        <div class="hidden items-center gap-2 border-l border-slate-200 pl-2.5 dark:border-slate-800 sm:flex">
                            <div class="text-right leading-tight">
                                <p class="max-w-[120px] truncate text-xs font-extrabold text-slate-800 dark:text-slate-100">{{ auth()->user()->name }}</p>
                                <p class="max-w-[120px] truncate text-[10px] font-semibold text-teal-700 dark:text-teal-300">{{ auth()->user()->roles->pluck('name')->implode(', ') }}</p>
                            </div>
                            <div class="flex h-9 w-9 items-center justify-center rounded-full bg-teal-600 text-xs font-extrabold text-white shadow-sm ring-4 ring-teal-50 dark:ring-teal-950/50">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="min-h-[calc(100vh-72px)] bg-[#F6F8FB] transition-colors duration-200 dark:bg-[#0B1220]">
                <div class="mx-auto max-w-[1600px] px-4 py-5 sm:px-6 lg:px-8 lg:py-7">
                    @if (auth()->user()->isAffectedByEditMode() && session('edit_mode', false))
                        <div x-data="{ editMode: true }" x-on:edit-mode-toggled.window="editMode = $event.detail.editMode" x-show="editMode" x-cloak class="mb-5 flex items-center gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs font-semibold text-amber-800 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-300"><span class="material-symbols-outlined text-lg">edit_note</span><span>Mode Edit aktif — perubahan data diizinkan. Matikan melalui tombol pensil di bilah atas untuk kembali ke Mode Lihat.</span></div>
                    @endif
                    <div x-data="{ show: false, msg: '', type: 'success' }" x-on:notify.window="msg = $event.detail.message; type = $event.detail.type ?? 'success'; show = true; setTimeout(() => show = false, 4000)" x-show="show" x-cloak class="fixed right-4 top-20 z-50 rounded-xl border px-4 py-3 text-xs shadow-xl" :class="type === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950/50 dark:text-emerald-200' : 'border-rose-200 bg-rose-50 text-rose-800 dark:border-rose-800 dark:bg-rose-950/50 dark:text-rose-200'"><span x-text="msg"></span></div>
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
    @livewireScripts
</body>
</html>

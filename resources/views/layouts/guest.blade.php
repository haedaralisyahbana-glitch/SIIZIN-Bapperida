<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | {{ config('moci.instansi.nama', 'BAPPERIDA Kabupaten Tegal') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo_2.png') }}">
    
    {{-- Dark Mode Early Initialization Script to prevent FOUC --}}
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    {{-- Typography: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    
    {{-- Material Symbols --}}
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
        .font-headline { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
    <body class="bg-gradient-to-b from-[#f0f4fc] via-[#f8f9ff] to-[#e6eeff] dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 font-sans text-[#0d1c2e] dark:text-slate-100 antialiased min-h-screen flex items-center justify-center transition-colors duration-200">
    <main class="flex w-full items-center justify-center p-4 sm:p-6 md:p-8">
        <div class="flex w-full flex-col items-center py-4 sm:py-8">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>
</html>

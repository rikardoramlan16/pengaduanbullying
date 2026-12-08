<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ $appSettings['school_name'] ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-full bg-slate-50 font-sans">
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-slate-900/50 backdrop-blur-sm lg:hidden"></div>

    @include('layouts.partials.sidebar')

    <div class="min-h-screen lg:pl-72">
        @include('layouts.partials.navbar')

        <main class="mx-auto w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @include('layouts.partials.flash')

            @yield('content')

            <footer class="mt-10 flex flex-col items-center justify-between gap-2 border-t border-slate-200 pt-5 text-xs text-slate-400 sm:flex-row">
                <p>&copy; {{ now()->year }} {{ $appSettings['school_name'] ?? config('app.name') }}. Sistem Pengaduan Bullying.</p>
                <p class="flex items-center gap-1.5"><i data-lucide="shield-check" class="h-3.5 w-3.5"></i> Data pengaduan bersifat rahasia.</p>
            </footer>
        </main>
    </div>

    @include('layouts.partials.confirm-modal')

    <div id="toast-container" class="pointer-events-none fixed right-4 top-4 z-[80] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2"></div>

    @stack('modals')
    @stack('scripts')
</body>
</html>

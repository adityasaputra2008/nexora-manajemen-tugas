<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'NEXORA' }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png?v=2') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/nexora-logo.png?v=2') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
            <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @endif
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-50">
        <div class="min-h-screen flex flex-col sm:justify-center items-center px-4 pt-6 sm:pt-0">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-11 w-auto object-contain">
            </a>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-white shadow-xl shadow-slate-200/70 border border-slate-200/80 overflow-hidden rounded-2xl" data-anim="hero-item">
                {{ $slot }}
            </div>
        </div>
        <x-nexora-motion />
    </body>
</html>

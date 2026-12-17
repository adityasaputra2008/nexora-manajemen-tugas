<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50 scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'NEXORA' }} - @yield('title', 'Task & Workflow Management Platform')</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png?v=2') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/nexora-logo.png?v=2') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @endif
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="h-full font-sans antialiased text-slate-800 bg-[#F5F6F8]">
    <div class="min-h-full flex flex-col">
        <x-nexora-flash />
        @yield('content')
    </div>
    <x-nexora-motion />
</body>
</html>

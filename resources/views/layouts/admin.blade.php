<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'NEXORA' }} - @yield('title', 'Admin Operations')</title>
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
    <div x-data="{ 
        collapsed: localStorage.getItem('admin_sidebar_collapsed') === 'true',
        mobileOpen: false,
        toggleSidebar() {
            if (window.innerWidth < 1024) {
                this.mobileOpen = !this.mobileOpen;
            } else {
                this.collapsed = !this.collapsed;
                localStorage.setItem('admin_sidebar_collapsed', this.collapsed);
            }
        }
    }" class="min-h-screen flex bg-[#F5F6F8]">
        
        <x-nexora-flash />

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="mobileOpen" x-cloak @click="mobileOpen = false"
             x-transition.opacity
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- ADMIN SIDEBAR (Navy Dark #111827) -->
        <aside :class="[
                    collapsed ? 'lg:w-20' : 'lg:w-64',
                    mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'
                ]"
               class="fixed lg:sticky top-0 left-0 h-screen w-64 bg-[#111827] text-slate-300 flex flex-col justify-between shrink-0 transition-all duration-300 ease-in-out z-50 lg:z-40">
            <div class="overflow-y-auto flex-1">
                <!-- Sidebar Header / Logo -->
                <div class="h-20 border-b border-slate-800 transition-all flex items-center" :class="collapsed ? 'lg:px-3 lg:justify-center px-5 justify-between' : 'px-5 justify-between'">
                    <div class="flex items-center gap-3 overflow-hidden cursor-pointer" @click="toggleSidebar()" :title="collapsed ? 'Klik untuk membuka sidebar' : ''">
                        <img src="{{ asset('images/nexora-logo.png?v=2') }}" alt="NEXORA" class="w-10 h-10 object-contain shrink-0 drop-shadow-sm">
                        <div x-show="!collapsed || mobileOpen" class="overflow-hidden whitespace-nowrap">
                            <div class="flex items-center gap-1.5">
                                <span class="font-extrabold text-white text-base tracking-tight">NEXORA</span>
                                <span class="text-[9px] font-bold bg-blue-500/20 text-blue-400 px-1 py-0.5 rounded border border-blue-500/30">Admin</span>
                            </div>
                            <span class="text-[10px] text-slate-500 font-medium tracking-wider block">ENTERPRISE OPS</span>
                        </div>
                    </div>

                    <!-- Sidebar Toggle / Mobile Close Button -->
                    <button x-show="!collapsed || mobileOpen" type="button" @click="toggleSidebar()" title="Tutup Sidebar"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links -->
                <nav class="p-3 space-y-1.5 text-xs font-semibold">
                    @php
                        $pendingCount = \App\Models\User::where('status', 'pending')->count();
                    @endphp

                    <!-- 1. Ringkasan Statistik -->
                    <a href="{{ route('admin.dashboard') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Ringkasan Statistik</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Ringkasan Statistik
                        </div>
                    </a>

                    <!-- 2. Manajemen Pengguna -->
                    <a href="{{ route('admin.users.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.users.index') && request('status') !== 'pending' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Manajemen Pengguna</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Manajemen Pengguna
                        </div>
                    </a>

                    <!-- 3. Departemen & Kelompok -->
                    <a href="{{ route('admin.departments.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.departments.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Departemen &amp; Kelompok</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Departemen &amp; Kelompok
                        </div>
                    </a>

                    <!-- 4. Permintaan Akun -->
                    <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" @click="mobileOpen = false"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.users.index') && request('status') === 'pending' ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                            <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Permintaan Akun</span>
                        </div>
                        @if ($pendingCount > 0)
                            <span x-show="!collapsed || mobileOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30">
                                {{ $pendingCount }}
                            </span>
                            <span x-show="collapsed && !mobileOpen" class="hidden lg:block absolute top-1 right-2 w-2.5 h-2.5 rounded-full bg-amber-400 ring-2 ring-slate-900"></span>
                        @endif
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:flex absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700 items-center gap-2">
                            <span>Permintaan Akun</span>
                            @if ($pendingCount > 0)
                                <span class="px-1.5 py-0.5 rounded text-[10px] bg-amber-500 text-slate-950 font-bold">{{ $pendingCount }}</span>
                            @endif
                        </div>
                    </a>

                    <!-- 5. Seluruh Tugas & Setoran -->
                    <a href="{{ route('admin.assignments.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.assignments.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Seluruh Tugas &amp; Setoran</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Seluruh Tugas &amp; Setoran
                        </div>
                    </a>

                    <!-- 6. Activity Log & Audit -->
                    <a href="{{ route('admin.logs.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.logs.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Activity Log &amp; Audit</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Activity Log &amp; Audit
                        </div>
                    </a>

                    <!-- 7. Pengaturan Sistem -->
                    <a href="{{ route('admin.settings.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('admin.settings.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Pengaturan Sistem</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Pengaturan Sistem
                        </div>
                    </a>

                    <!-- 8. Pengaturan Profil -->
                    <a href="{{ route('profile.edit') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Profil Saya</span>
                        <div x-show="collapsed && !mobileOpen" class="hidden lg:block absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-lg opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity z-50 whitespace-nowrap border border-slate-700">
                            Profil Saya
                        </div>
                    </a>
                </nav>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-slate-800 space-y-1.5 text-xs">
                <a href="{{ route('public.guide') }}" class="flex items-center gap-2 px-3 py-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800/60 transition group relative"
                    :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Help &amp; Support</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-xl transition font-medium group relative"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Keluar Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-20 bg-white border-b border-slate-200/90 px-4 sm:px-8 flex items-center justify-between gap-3 sticky top-0 z-30">
                <div class="flex items-center gap-3 sm:gap-5 flex-1 max-w-2xl">
                    <button type="button" @click="toggleSidebar()" class="p-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition shrink-0" title="Buka/Tutup Sidebar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/></svg>
                    </button>

                    <div class="text-xs font-semibold text-slate-500 hidden md:flex items-center gap-2 shrink-0">
                        <span class="text-slate-900 font-bold">NEXORA</span>
                        <span>/</span>
                        <span>Admin</span>
                        <span>/</span>
                        <span class="text-blue-600 font-bold">@yield('breadcrumb', 'Dashboard')</span>
                    </div>

                    <form action="{{ route('admin.users.index') }}" method="GET" class="relative flex-1 max-w-md">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengguna, NIP, email..."
                            class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    </form>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" class="relative p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition" title="Antrean Permintaan Akun">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if ($pendingCount > 0)
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-rose-500"></span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-3 border-l border-slate-200 hover:opacity-80 transition" title="Pengaturan Profil">
                        <x-user-avatar :user="auth()->user()" size="md" bg="bg-slate-900" />
                        <div class="hidden sm:block text-left">
                            <div class="text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-500 font-medium">Administrator</div>
                        </div>
                    </a>
                </div>
            </header>

            <!-- Page Body -->
            <main class="p-4 sm:p-8 flex-1">
                @yield('content')
            </main>
        </div>
    </div>
    <x-nexora-motion />
</body>
</html>

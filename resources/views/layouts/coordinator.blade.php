<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') && config('app.name') !== 'Laravel' ? config('app.name') : 'NEXORA' }} - @yield('title', 'Koordinator Operations')</title>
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
        collapsed: localStorage.getItem('coord_sidebar_collapsed') === 'true',
        mobileOpen: false,
        toggleSidebar() {
            if (window.innerWidth < 1024) {
                this.mobileOpen = !this.mobileOpen;
            } else {
                this.collapsed = !this.collapsed;
                localStorage.setItem('coord_sidebar_collapsed', this.collapsed);
            }
        }
    }" class="min-h-screen flex bg-[#F5F6F8]">
        
        <x-nexora-flash />

        <!-- Mobile Sidebar Backdrop -->
        <div x-show="mobileOpen" x-cloak @click="mobileOpen = false"
             x-transition.opacity
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 lg:hidden"></div>

        <!-- KOORDINATOR SIDEBAR (Navy Dark #111827) -->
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
                                <span class="text-[9px] font-bold bg-blue-500/20 text-blue-400 px-1 py-0.5 rounded border border-blue-500/30">Koordinator</span>
                            </div>
                            <span class="text-[10px] text-slate-500 font-medium tracking-wider block">Enterprise Operations</span>
                        </div>
                    </div>

                    <button x-show="!collapsed || mobileOpen" type="button" @click="toggleSidebar()" title="Tutup Sidebar"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                    </button>
                </div>

                <!-- Action Button -->
                <div class="p-3">
                    <a href="{{ route('coordinator.tasks.create') }}" @click="mobileOpen = false"
                        class="w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/25 transition group relative"
                        :class="collapsed && !mobileOpen ? 'lg:px-0' : 'px-4'">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Buat Penugasan</span>
                    </a>
                </div>

                <!-- Navigation Links (Each link = 1 distinct dedicated page, zero overlap) -->
                <nav class="px-3 space-y-1.5 text-xs font-semibold">
                    @php
                        $coordUser = auth()->user();
                        $scopedDeptId = $coordUser->isAdmin() ? null : $coordUser->department_id;
                        $sidebarPendingReview = \App\Models\Submission::where('status', 'pending_review')
                            ->when($scopedDeptId, fn ($q) => $q->whereHas('assignment', fn ($a) => $a->where('department_id', $scopedDeptId)))
                            ->count();
                    @endphp

                    <!-- 1. Antrean Pemeriksaan -->
                    <a href="{{ route('coordinator.dashboard') }}" @click="mobileOpen = false"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('coordinator.dashboard') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                            <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Antrean Pemeriksaan</span>
                        </div>
                        @if ($sidebarPendingReview > 0)
                            <span x-show="!collapsed || mobileOpen" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-slate-950">
                                {{ $sidebarPendingReview }}
                            </span>
                            <span x-show="collapsed && !mobileOpen" class="hidden lg:block absolute top-1 right-2 w-2.5 h-2.5 rounded-full bg-amber-400 ring-2 ring-slate-900"></span>
                        @endif
                    </a>

                    <!-- 2. Daftar Tugas -->
                    <a href="{{ route('coordinator.tasks.index') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('coordinator.tasks.index', 'coordinator.tasks.show') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Daftar Tugas</span>
                    </a>

                    <!-- 3. Buat Tugas Baru -->
                    <a href="{{ route('coordinator.tasks.create') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('coordinator.tasks.create') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Buat Tugas Baru</span>
                    </a>

                    <!-- 4. Profil Saya -->
                    <a href="{{ route('profile.edit') }}" @click="mobileOpen = false"
                        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition group relative {{ request()->routeIs('profile.*') ? 'bg-blue-600 text-white font-bold shadow-sm' : 'text-slate-400 hover:text-white hover:bg-slate-800/60' }}"
                        :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Profil Saya</span>
                    </a>

                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" @click="mobileOpen = false"
                            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-blue-400 hover:text-white hover:bg-slate-800/60 transition group relative"
                            :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
                            <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Kembali ke Admin</span>
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-slate-800 space-y-1.5 text-xs">
                <a href="{{ route('public.guide') }}" class="flex items-center gap-2 px-3 py-2 text-slate-400 hover:text-white rounded-xl hover:bg-slate-800/60 transition"
                    :class="collapsed && !mobileOpen ? 'lg:justify-center lg:px-0' : ''">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="!collapsed || mobileOpen" class="whitespace-nowrap">Panduan Koordinator</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-rose-400 hover:text-rose-300 hover:bg-rose-500/10 rounded-xl transition font-medium"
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
                        <span>Koordinator</span>
                        <span>/</span>
                        <span class="text-blue-600 font-bold">@yield('breadcrumb', 'Dashboard')</span>
                    </div>

                    <form action="{{ route('coordinator.dashboard') }}" method="GET" class="relative flex-1 max-w-md">
                        <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari tugas, nama anggota..."
                            class="w-full pl-9 pr-4 py-2 text-xs bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    </form>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden xl:flex items-center gap-2 px-3 py-1.5 bg-slate-100 rounded-xl text-xs font-semibold text-slate-700">
                        <span>{{ auth()->user()->department?->name ?? 'Semua Departemen' }}</span>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 pl-3 border-l border-slate-200 hover:opacity-80 transition" title="Pengaturan Profil">
                        <x-user-avatar :user="auth()->user()" size="md" bg="bg-blue-700" />
                        <div class="hidden sm:block text-left">
                            <div class="text-xs font-bold text-slate-900 leading-tight">{{ auth()->user()->name }}</div>
                            <div class="text-[10px] text-slate-500 font-medium">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Koordinator' }}</div>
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

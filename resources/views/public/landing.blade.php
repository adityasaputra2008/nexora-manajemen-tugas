@extends('layouts.nexora')

@section('title', 'Platform Manajemen Tugas & Alur Kerja Sekolah')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-slate-50 selection:bg-blue-600 selection:text-white" 
     x-data="{ 
         authModal: {{ ($errors->any() || session('open_auth_modal')) ? 'true' : 'false' }}, 
         mobileNav: false,
         tab: '{{ (session('open_auth_modal') === 'register' || $errors->hasAny(['name', 'nip', 'email', 'department_id']) || old('name')) ? 'register' : 'login' }}', 
         showPass: false 
     }">

    <!-- ========================================================================= -->
    <!-- 1. STICKY NAVBAR -->
    <!-- ========================================================================= -->
    <header class="w-full border-b border-slate-200/80 bg-white/90 backdrop-blur sticky top-0 z-40 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-10">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center group">
                    <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-9 sm:h-10 w-auto object-contain group-hover:opacity-90 transition-opacity shrink-0">
                </a>

                <!-- One-Page Anchor Navigation Links -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                    <a href="#fitur" class="hover:text-blue-600 transition-colors">Fitur</a>
                    <a href="#cara-kerja" class="hover:text-blue-600 transition-colors">Cara Kerja</a>
                    <a href="#tentang" class="hover:text-blue-600 transition-colors">Tentang</a>
                </nav>
            </div>

            <!-- Header Action Buttons -->
            <div class="flex items-center gap-2 sm:gap-4">
                <a href="{{ route('registration.status') }}" class="hidden lg:inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100 transition shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                    Status Pendaftaran
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 text-white shadow-sm hover:bg-blue-700 transition">
                        Buka Dashboard
                    </a>
                @else
                    <button type="button" @click="authModal = true; tab = 'login'" class="text-sm font-semibold text-slate-700 hover:text-blue-600 px-2.5 sm:px-3 py-2 transition-colors">
                        Masuk
                    </button>
                    <button type="button" @click="authModal = true; tab = 'register'" class="inline-flex items-center justify-center px-3.5 sm:px-4 py-2 rounded-xl text-sm font-semibold bg-blue-600 text-white shadow-sm shadow-blue-600/20 hover:bg-blue-700 transition">
                        Daftar
                    </button>
                @endauth

                <!-- Mobile Hamburger Button -->
                <button type="button" @click="mobileNav = !mobileNav" class="md:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 transition" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileNav" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileNav" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Navigation -->
        <div x-show="mobileNav" x-cloak x-transition class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-2 text-sm font-semibold text-slate-700 shadow-lg">
            <a href="#fitur" @click="mobileNav = false" class="block px-3 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600">Fitur</a>
            <a href="#cara-kerja" @click="mobileNav = false" class="block px-3 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600">Cara Kerja</a>
            <a href="#tentang" @click="mobileNav = false" class="block px-3 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600">Tentang</a>
            <a href="{{ route('registration.status') }}" class="block px-3 py-2 rounded-xl text-blue-700 bg-blue-50">Cek Status Pendaftaran</a>
        </div>
    </header>

    <!-- ========================================================================= -->
    <!-- 2. HERO SECTION + MOCKUP DASHBOARD PREVIEW -->
    <!-- ========================================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Hero Text Content -->
            <div class="lg:col-span-6 space-y-8">
                <!-- Pill Badge -->
                <div data-anim="hero-item" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200/80 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                    <span>PLATFORM MANAJEMEN TUGAS &amp; ALUR KERJA SEKOLAH</span>
                </div>

                <!-- Headline -->
                <div data-anim="hero-item" class="space-y-3">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.12]">
                        Manage Tasks.<br>
                        <span class="text-blue-600">Achieve More.</span>
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl pt-2">
                        Solusi sentralisasi manajemen tugas dan alur kerja akademik lengkap untuk sekolah. Memudahkan guru mendistribusikan penugasan dan membantu siswa menyelesaikan karya secara kolaboratif, tepat waktu, dan terukur.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div data-anim="hero-item" class="flex flex-wrap items-center gap-4 pt-1">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-7 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-500/25 transition">
                            Menuju Ruang Kerja
                        </a>
                    @else
                        <button type="button" @click="authModal = true; tab = 'register'" class="px-7 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-500/25 hover:shadow-blue-500/35 transition">
                            Daftar Sekarang
                        </button>
                        <button type="button" @click="authModal = true; tab = 'login'" class="px-7 py-3.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold text-sm shadow-sm transition">
                            Masuk
                        </button>
                    @endauth
                </div>

                <!-- Metrics Counter Bar -->
                <div data-anim="hero-item" class="grid grid-cols-3 gap-6 pt-6 border-t border-slate-200">
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">100%</div>
                        <div class="text-xs font-semibold text-slate-500 mt-1">Tugas Terorganisir</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Real-time</div>
                        <div class="text-xs font-semibold text-slate-500 mt-1">Pemantauan Progres</div>
                    </div>
                    <div>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">98.4%</div>
                        <div class="text-xs font-semibold text-slate-500 mt-1">Ketepatan Pengumpulan</div>
                    </div>
                </div>
            </div>

            <!-- Right Hero: Realistic Dashboard Mockup Preview -->
            <div class="lg:col-span-6">
                <div data-anim="hero-mockup" class="relative mx-auto max-w-lg lg:max-w-none">
                    <!-- Subtle Glow Effect Behind Mockup -->
                    <div class="absolute -inset-1.5 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl blur opacity-20 transform -rotate-1"></div>

                    <!-- Main Mockup Container -->
                    <div class="relative bg-slate-900/5 rounded-3xl p-3 border border-slate-200/90 shadow-2xl backdrop-blur">
                        <div class="bg-white rounded-2xl overflow-hidden border border-slate-200/80 shadow-inner flex flex-col sm:flex-row min-h-[420px]">
                            
                            <!-- Mockup Dark Sidebar -->
                            <div class="bg-[#0F172A] text-slate-300 p-4 sm:w-44 shrink-0 flex flex-col justify-between border-b sm:border-b-0 sm:border-r border-slate-800">
                                <div>
                                    <!-- Mini Brand -->
                                    <div class="flex items-center gap-2 mb-6">
                                        <img src="{{ asset('images/nexora-logo.png?v=2') }}" alt="NEXORA" class="w-6 h-6 object-contain shrink-0">
                                        <span class="font-bold text-white text-xs tracking-wide">NEXORA</span>
                                    </div>

                                    <!-- Mini Menu List -->
                                    <div class="space-y-1.5 text-xs font-medium">
                                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-blue-600 text-white font-semibold shadow-sm">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                                            <span>Dashboard</span>
                                        </div>
                                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                            <span>Daftar Tugas</span>
                                        </div>
                                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                            <span>Kelompok</span>
                                        </div>
                                        <div class="flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-slate-400 hover:text-white transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                            <span>Laporan</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Profile Badge -->
                                <div class="pt-4 border-t border-slate-800 flex items-center gap-2">
                                    <div class="relative">
                                        <div class="w-7 h-7 rounded-full bg-slate-700 flex items-center justify-center font-bold text-white text-[11px]">
                                            IF
                                        </div>
                                        <span class="absolute bottom-0 right-0 w-2 h-2 rounded-full bg-emerald-500 border border-[#0F172A]"></span>
                                    </div>
                                    <div class="overflow-hidden">
                                        <div class="text-[11px] font-bold text-white truncate">Ibnu Fathi</div>
                                        <div class="text-[9px] text-slate-400 truncate">Guru RPL</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mockup Main Content Area -->
                            <div class="p-5 flex-1 flex flex-col justify-between bg-white">
                                <div>
                                    <!-- Panel Header -->
                                    <div class="flex items-center justify-between pb-3.5 border-b border-slate-100">
                                        <div>
                                            <h4 class="text-xs font-bold text-slate-900">Ikhtisar Penugasan</h4>
                                            <p class="text-[10px] text-slate-400">Semester Genap 2024/2025</p>
                                        </div>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Aktif: 12 Tugas
                                        </span>
                                    </div>

                                    <!-- Task Cards -->
                                    <div class="space-y-2.5 mt-3.5">
                                        <!-- Task 1: Sedang Dikerjakan -->
                                        <div class="p-3 rounded-xl border border-slate-200/90 bg-slate-50/50 hover:bg-slate-50 transition">
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                    Sedang Dikerjakan
                                                </span>
                                                <span class="text-[10px] text-slate-400">Batas: Besok, 23:59</span>
                                            </div>
                                            <h5 class="text-xs font-bold text-slate-900">Implementasi REST API Pesona Siswa</h5>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Rekayasa Web 1 &bull; 4 Anggota Tim</p>
                                        </div>

                                        <!-- Task 2: Menunggu Pemeriksaan -->
                                        <div class="p-3 rounded-xl border border-slate-200/90 bg-slate-50/50 hover:bg-slate-50 transition">
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                                                    Menunggu Pemeriksaan
                                                </span>
                                                <span class="text-[10px] text-slate-400">Terkumpul 3 berkas</span>
                                            </div>
                                            <h5 class="text-xs font-bold text-slate-900">Desain Antarmuka Figma Profil Guru</h5>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Basis Data MySQL &bull; Tugas Individu</p>
                                        </div>

                                        <!-- Task 3: Selesai -->
                                        <div class="p-3 rounded-xl border border-slate-200/90 bg-slate-50/50 hover:bg-slate-50 transition">
                                            <div class="flex items-center justify-between mb-1">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    Selesai
                                                </span>
                                                <span class="text-[10px] font-bold text-emerald-600">Nilai: 95/100</span>
                                            </div>
                                            <h5 class="text-xs font-bold text-slate-900">Modul Dokumentasi Basis Data MySQL</h5>
                                            <p class="text-[10px] text-slate-500 mt-0.5">Diverifikasi &bull; Diterima Guru Pengampu</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bottom Status Bar -->
                                <div class="pt-3 border-t border-slate-100 flex items-center justify-center gap-1.5 text-[11px] font-medium text-slate-500">
                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    <span>Semua workflow terpusat &amp; tervalidasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. SECTION: FITUR UNGGULAN (#fitur) -->
    <!-- ========================================================================= -->
    <section id="fitur" class="py-16 lg:py-24 bg-white border-t border-slate-200/80 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div data-anim="fade-up" class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-blue-50 text-blue-700 border border-blue-200/80 shadow-sm">
                    FITUR UNGGULAN
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Semua Kebutuhan Penugasan Sekolah dalam Satu Tempat
                </h2>
                <p class="text-base text-slate-600 leading-relaxed">
                    Didesain secara khusus untuk memenuhi standar alur kerja kurikulum modern, menyederhanakan interaksi antara guru, siswa, dan penilai.
                </p>
            </div>

            <!-- 6 Features Grid (3 Columns x 2 Rows) -->
            <div data-anim="stagger-group" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Feature 1: Tugas Terpusat -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Tugas Terpusat</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Distribusi materi, instruksi, tenggat waktu, serta lampiran file penugasan dalam satu tempat terpusat tanpa tercecer.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-blue-600 flex items-center gap-1.5">
                        <span>Satu dasbor untuk semua mapel</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 2: Individu & Kelompok -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Individu &amp; Kelompok</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mendukung fleksibilitas jenis penugasan mandiri maupun proyek kelompok dengan alur kerja tim dan pembagian peran anggota yang transparan.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-indigo-600 flex items-center gap-1.5">
                        <span>Manajemen anggota &amp; peran tim</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 3: Pantau Progres -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-cyan-100 flex items-center justify-center text-cyan-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Pantau Progres</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pelacakan status visual secara real-time dengan status badge terstandardisasi untuk mengetahui progres pengerjaan setiap siswa secara akurat.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-cyan-600 flex items-center gap-1.5">
                        <span>Status badge otomatis &amp; live tracker</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 4: Kumpul File & Tautan -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 flex items-center justify-center text-sky-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Kumpul File &amp; Tautan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pengumpulan multi-format yang mudah, mulai dari upload berkas dokumen, PDF, source code ZIP, hingga tautan GitHub atau Google Drive.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-sky-600 flex items-center gap-1.5">
                        <span>Dukungan file besar &amp; link eksternal</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 5: Pemeriksaan & Revisi -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center text-amber-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Pemeriksaan &amp; Revisi</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Guru dapat langsung memberikan feedback kontekstual, nilai, atau meminta revisi perbaikan tanpa perlu berpindah aplikasi.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-amber-600 flex items-center gap-1.5">
                        <span>Umpan balik langsung &amp; riwayat revisi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

                <!-- Feature 6: Laporan Ringkas -->
                <div data-anim="stagger-item" class="bg-slate-50/70 border border-slate-200/90 rounded-2xl p-6 sm:p-7 hover:shadow-lg hover:border-blue-200 transition-all flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900">Laporan Ringkas</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Rekapitulasi nilai dan metrik kedisiplinan otomatis yang dapat diekspor langsung ke format penilaian resmi sekolah.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 text-xs font-semibold text-emerald-600 flex items-center gap-1.5">
                        <span>Ekspor nilai instan &amp; format resmi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. SECTION: ALUR PENUGASAN (#cara-kerja) -->
    <!-- ========================================================================= -->
    <section id="cara-kerja" class="py-16 lg:py-24 bg-slate-50/70 border-t border-slate-200/80 scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div data-anim="fade-up" class="text-center max-w-3xl mx-auto space-y-3 mb-16">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold tracking-wider uppercase bg-blue-50 text-blue-700 border border-blue-200/80 shadow-sm">
                    ALUR PENUGASAN
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Cara Kerja Sederhana dalam 4 Langkah
                </h2>
                <p class="text-base text-slate-600 leading-relaxed">
                    Proses alur kerja terstruktur yang memastikan setiap tugas terpantau dari saat diberikan hingga dinilai.
                </p>
            </div>

            <!-- 4 Step Cards Grid -->
            <div data-anim="stagger-group" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <!-- Step 1 -->
                <div data-anim="stagger-item" class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                            <span>01</span>
                            <span>LANGKAH 1</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900">Terima Tugas</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Siswa menerima notifikasi tugas baru lengkap dengan instruksi, rubrik penilaian, lampiran, dan batas pengumpulan.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-700">
                            Status: Belum Dikerjakan
                        </span>
                    </div>
                </div>

                <!-- Step 2 -->
                <div data-anim="stagger-item" class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200">
                            <span>02</span>
                            <span>LANGKAH 2</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900">Kerjakan</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Pengerjaan secara mandiri atau kolaborasi bersama tim kelompok, mencatat progres milestone secara berkala digital.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-sky-50 text-sky-700 border border-sky-200">
                            Status: Sedang Dikerjakan
                        </span>
                    </div>
                </div>

                <!-- Step 3 -->
                <div data-anim="stagger-item" class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                            <span>03</span>
                            <span>LANGKAH 3</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900">Kumpulkan</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Unggah dokumen, file proyek, atau tautan repositori kerja sebelum tenggat waktu berakhir dengan validasi digital.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                            Status: Menunggu Pemeriksaan
                        </span>
                    </div>
                </div>

                <!-- Step 4 -->
                <div data-anim="stagger-item" class="bg-white rounded-2xl p-6 border border-slate-200/90 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                    <div class="space-y-4">
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span>04</span>
                            <span>LANGKAH 4</span>
                        </div>
                        <h4 class="text-lg font-bold text-slate-900">Diperiksa &amp; Selesai</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Guru memeriksa berkas, memberikan nilai akhir atau catatan revisi jika dibutuhkan, dan tugas tercatat selesai.
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-100">
                        <span class="inline-block px-2.5 py-1 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Status: Selesai
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. SECTION: TENTANG NEXORA (#tentang) -->
    <!-- ========================================================================= -->
    <section id="tentang" class="py-16 lg:py-20 bg-white border-t border-slate-200/80 scroll-mt-20">
        <div data-anim="fade-up" class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
            <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Tentang NEXORA
            </h3>
            <p class="text-base sm:text-lg text-slate-600 leading-relaxed">
                NEXORA dibangun dengan visi menciptakan ekosistem pembelajaran dan manajemen penugasan yang bebas dari kekacauan arsip dan komunikasi terputus. Dengan antarmuka yang bersih, cepat, dan mudah dioperasikan, setiap guru dan siswa dapat fokus menghasilkan karya terbaik.
            </p>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. SECTION: CALL TO ACTION (DARK NAVY BANNER) -->
    <!-- ========================================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 w-full">
        <div data-anim="fade-up" class="bg-[#0B132B] rounded-3xl p-8 sm:p-14 text-center text-white relative overflow-hidden shadow-2xl border border-slate-800">
            <!-- Subtle Radial Gradient Background -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/30 via-transparent to-cyan-900/20 pointer-events-none"></div>

            <div class="relative z-10 max-w-3xl mx-auto space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-blue-300 border border-white/10 backdrop-blur">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-400 animate-pulse"></span>
                    <span>MULAI TRANSFORMASI MANAJEMEN TUGAS SEKOLAH</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    Siap Mewujudkan Manajemen Tugas yang Lebih Efektif?
                </h2>

                <p class="text-sm sm:text-base text-slate-300 max-w-xl mx-auto leading-relaxed">
                    Tingkatkan keteraturan, transparansi alur kerja, dan produktivitas akademik bersama NEXORA sekarang.
                </p>

                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-7 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
                            Buka Dashboard Sekarang
                        </a>
                    @else
                        <button type="button" @click="authModal = true; tab = 'register'" class="px-7 py-3.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
                            Daftar Sekarang
                        </button>
                        <button type="button" @click="authModal = true; tab = 'login'" class="px-7 py-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-semibold text-sm backdrop-blur transition">
                            Masuk ke Akun
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. QUICK STATUS CHECK STRIP (PRESERVED FEATURE) -->
    <!-- ========================================================================= -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full my-6">
        <div data-anim="fade-up" class="bg-blue-50/80 border border-blue-200/90 rounded-2xl p-4 sm:p-5 flex flex-col md:flex-row items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-slate-900">Pengecekan Cepat Status Registrasi NIP / Anggota</h4>
                    <p class="text-xs text-slate-500">Lacak proses review akun Anda oleh tim Koordinator / Administrator unit kerja.</p>
                </div>
            </div>

            <form action="{{ route('registration.status') }}" method="GET" class="w-full md:w-auto flex items-center gap-2">
                <input type="text" name="identifier" required placeholder="Masukkan NIP / Email..."
                    class="w-full md:w-64 px-3.5 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-sm transition shrink-0">
                    Cek Status
                </button>
            </form>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 8. FOOTER -->
    <!-- ========================================================================= -->
    <footer class="border-t border-slate-200 bg-white py-12 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Logo & Brand Info -->
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-8 sm:h-9 w-auto object-contain shrink-0">
                </a>

                <!-- Developer Attribution -->
                <div class="text-xs font-medium text-slate-500">
                    {{ $siteSettings['credit'] ?? 'Designed & Developed by Aditya Saputra' }}
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <div>
                    &copy; {{ date('Y') }} NEXORA. Hak Cipta Dilindungi Undang-undang.
                </div>
                <div class="flex items-center gap-4">
                    <a href="#tentang" class="hover:text-slate-600 transition">Kebijakan Privasi</a>
                    <span>&bull;</span>
                    <a href="#tentang" class="hover:text-slate-600 transition">Ketentuan Layanan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ========================================================================= -->
    <!-- 9. INTERACTIVE AUTH POP-UP MODAL (LOGIN & REGISTER TABS) -->
    <!-- ========================================================================= -->
    <div x-show="authModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">
        
        <!-- Backdrop Blur -->
        <div x-show="authModal" 
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="authModal = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>

        <!-- Modal Dialog Box -->
        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div x-show="authModal"
                 x-transition:enter="ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 @keydown.escape.window="authModal = false"
                 class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200 p-6 sm:p-8">
                
                <!-- Close Button -->
                <button type="button" @click="authModal = false" class="absolute top-5 right-5 text-slate-400 hover:text-slate-600 p-1 rounded-lg hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="mb-5">
                    <h3 class="text-xl font-bold text-slate-900">Akses Portal NEXORA</h3>
                    <p class="text-xs text-slate-500 mt-1">Tunjukkan identitas untuk melanjutkan ke ruang kerja Anda.</p>
                </div>

                <!-- Tabs Switcher -->
                <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-xl mb-5">
                    <button type="button" @click="tab = 'login'" :class="tab === 'login' ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'" class="py-2 text-xs rounded-lg transition text-center">
                        Masuk ke Sistem
                    </button>
                    <button type="button" @click="tab = 'register'" :class="tab === 'register' ? 'bg-white text-slate-900 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-medium'" class="py-2 text-xs rounded-lg transition text-center">
                        Daftar Member Baru
                    </button>
                </div>

                <!-- Inline Validation Errors -->
                @if ($errors->any())
                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 mb-4 text-xs text-rose-800 space-y-1">
                        <div class="font-bold">Gagal memproses permintaan:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Notice Banner -->
                <div class="p-3 rounded-xl bg-blue-50 border border-blue-200 mb-5 flex items-start gap-2.5 text-xs text-blue-900">
                    <svg class="w-4 h-4 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <span>Pendaftaran akun member memerlukan persetujuan Koordinator / Administrator.</span>
                        <a href="{{ route('registration.status') }}" class="font-bold underline ml-1 hover:text-blue-700">Cek Status &rarr;</a>
                    </div>
                </div>

                <!-- FORM 1: LOGIN -->
                <div x-show="tab === 'login'" x-transition>
                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        <div>
                            <label for="modal_login" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                NIP atau Alamat Email
                            </label>
                            <input type="text" name="login" id="modal_login" required autofocus placeholder="NIP atau email..." value="{{ old('login') }}"
                                class="block w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="modal_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Kata Sandi
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:underline font-semibold">Lupa kata sandi?</a>
                                @endif
                            </div>
                            <div class="relative">
                                <input :type="showPass ? 'text' : 'password'" name="password" id="modal_password" required placeholder="••••••••••••"
                                    class="block w-full pl-3.5 pr-10 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                                <button type="button" @click="showPass = !showPass" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <input type="checkbox" name="remember" id="modal_remember" class="w-4 h-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500">
                            <label for="modal_remember" class="ml-2 block text-xs text-slate-600 font-medium">Ingatkan saya di perangkat ini</label>
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/25 flex items-center justify-center gap-2 transition">
                            <span>Otentikasi Masuk</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </form>
                </div>

                <!-- FORM 2: REGISTER -->
                <div x-show="tab === 'register'" x-transition style="display: none;">
                    <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
                        @csrf
                        <div>
                            <label for="modal_reg_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" id="modal_reg_name" required placeholder="Nama lengkap..." value="{{ old('name') }}"
                                class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="modal_reg_nip" class="block text-xs font-bold text-slate-700 mb-1">NIP / ID Anggota</label>
                                <input type="text" name="nip" id="modal_reg_nip" required placeholder="NIP/NISN..." value="{{ old('nip') }}"
                                    class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                            </div>
                            <div>
                                <label for="modal_reg_email" class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                                <input type="email" name="email" id="modal_reg_email" required placeholder="email@sekolah..." value="{{ old('email') }}"
                                    class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                            </div>
                        </div>

                        <div>
                            <label for="modal_reg_dept" class="block text-xs font-bold text-slate-700 mb-1">Departemen / Jurusan</label>
                            <select name="department_id" id="modal_reg_dept" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                                <option value="">Pilih Departemen Unit Kerja...</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="modal_reg_password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
                                <input type="password" name="password" id="modal_reg_password" required placeholder="Min 8 karakter"
                                    class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                            </div>
                            <div>
                                <label for="modal_reg_password_confirmation" class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi</label>
                                <input type="password" name="password_confirmation" id="modal_reg_password_confirmation" required placeholder="Ulangi sandi"
                                    class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md transition mt-2">
                            Kirim Permohonan Akun
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection

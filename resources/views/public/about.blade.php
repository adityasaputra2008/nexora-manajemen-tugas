@extends('layouts.nexora')

@section('title', 'Tentang NEXORA - Platform Manajemen Tugas Terpadu')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-[#F5F6F8]">
    <!-- Navbar -->
    <header class="w-full border-b border-slate-200/80 bg-white/90 backdrop-blur sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-9 sm:h-10 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="{{ route('public.about') }}" class="text-blue-600 font-bold">Tentang NEXORA</a>
                    <a href="{{ route('public.solutions') }}" class="hover:text-blue-600 transition">Solusi</a>
                    <a href="{{ route('public.features') }}" class="hover:text-blue-600 transition">Fitur</a>
                    <a href="{{ route('public.guide') }}" class="hover:text-blue-600 transition">Panduan</a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('registration.status') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    Status Pendaftaran
                </a>
                <a href="{{ route('home') }}" class="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-sm hover:bg-blue-700 transition">
                    Akses Portal
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-12 flex-grow w-full space-y-12">
        <!-- Hero Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                <span>Visi &amp; Arsitektur Sistem</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Mengenal Lebih Dekat <span class="text-blue-600">NEXORA</span>
            </h1>
            <p class="text-base text-slate-600 leading-relaxed">
                Platform manajemen alur kerja dan penugasan modern yang dirancang untuk mewujudkan tata kelola organisasi yang transparan, terukur, dan berstandar korporasi.
            </p>
        </div>

        <!-- Vision & Mission Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">Visi Pengalaman Pengguna</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Satu tempat terpusat untuk mengetahui penugasan apa yang harus dikerjakan, siapa yang bertanggung jawab, kapan tenggatnya, bagaimana progresnya, serta apa tindak lanjut evaluasi berikutnya.
                </p>
            </div>

            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-extrabold text-slate-900">Tujuan Strategis</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Menghilangkan silo komunikasi, mencegah hilangnya instruksi tugas, menata riwayat revisi berkas secara kronologis, dan menyediakan pemantauan metrik kelulusan secara real-time.
                </p>
            </div>
        </div>

        <!-- 6 Core Principles (Blueprint Bab 1.1) -->
        <div class="space-y-6">
            <div class="text-center">
                <h2 class="text-2xl font-extrabold text-slate-900">Prinsip Fundamental Produk</h2>
                <p class="text-xs text-slate-500 mt-1">Standar desain sistem yang melandasi setiap alur pengerjaan pada NEXORA</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">1. Terpusat</span>
                    <p class="text-xs text-slate-600">Seluruh instruksi, berkas lampiran, dan hasil evaluasi berada dalam satu basis data tunggal yang aman.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">2. Transparan</span>
                    <p class="text-xs text-slate-600">Penerima tugas dapat melihat tenggat waktu, status review, dan umpan balik koordinator secara gamblang.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">3. Terukur</span>
                    <p class="text-xs text-slate-600">Metrik penyelesaian tugas, skor evaluasi kelayakan (0-100), dan persentase kelulusan tersaji akurat.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">4. Kolaboratif</span>
                    <p class="text-xs text-slate-600">Mendukung struktur penugasan individu maupun kelompok kerja tim dengan penanggung jawab utama.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">5. Efisiensi Kerja</span>
                    <p class="text-xs text-slate-600">Antarmuka disesuaikan secara khusus untuk setiap peran pengguna demi meminimalkan beban kognitif.</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <span class="text-blue-600 font-extrabold text-lg block mb-1">6. Keamanan Siber</span>
                    <p class="text-xs text-slate-600">Penerapan Zero-Trust RBAC, enkripsi kredensial, proteksi file upload berbahaya, dan audit trail.</p>
                </div>
            </div>
        </div>

        <!-- Creator & Architecture Box -->
        <div class="bg-slate-900 text-white rounded-3xl p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl">
            <div class="space-y-2 text-center md:text-left">
                <span class="text-xs uppercase tracking-wider text-blue-400 font-bold block">Developer &amp; System Architect</span>
                <h3 class="text-2xl font-extrabold">Aditya Saputra</h3>
                <p class="text-xs text-slate-400 max-w-lg leading-relaxed">
                    Dirancang dan dibangun dengan mengintegrasikan Clean Architecture Laravel modern, Tailwind CSS enterprise UI design, serta protokol keamanan OWASP Top 10.
                </p>
            </div>

            <div class="shrink-0 text-center">
                <div class="px-5 py-3 rounded-2xl bg-slate-800 border border-slate-700 text-xs font-mono font-bold text-slate-300">
                    NEXORA v1.0.0 Enterprise
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} NEXORA Enterprise &bull; Designed &amp; Developed by Aditya Saputra
    </footer>
</div>
@endsection

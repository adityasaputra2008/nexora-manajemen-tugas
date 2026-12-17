@extends('layouts.nexora')

@section('title', 'Fitur Unggulan Sistem - NEXORA')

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
                    <a href="{{ route('public.about') }}" class="hover:text-blue-600 transition">Tentang NEXORA</a>
                    <a href="{{ route('public.solutions') }}" class="hover:text-blue-600 transition">Solusi</a>
                    <a href="{{ route('public.features') }}" class="text-blue-600 font-bold">Fitur</a>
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
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                <span>Kapabilitas Arsitektur v1.0.0</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Fitur Komprehensif <span class="text-blue-600">NEXORA</span>
            </h1>
            <p class="text-base text-slate-600 leading-relaxed">
                Dirancang dari awal untuk memberikan keandalan operasional, automasi alur penugasan, dan pengawasan kualitas berkas.
            </p>
        </div>

        <!-- 8 Detailed Feature Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Feature 1 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">1. Persetujuan Bertingkat Otomatis</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Setiap hasil tugas yang dikumpulkan anggota langsung masuk ke antrean verifikasi Koordinator unit kerja. Sistem melarang perubahan status mandiri oleh peserta tanpa validasi resmi evaluator.
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 004 11a7.962 7.962 0 001.328 4.385"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">2. Validasi Identitas &amp; NIP Terintegrasi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Setiap pendaftaran member baru berstatus PENDING secara default. Administrator memverifikasi keabsahan NIP dan unit kerja sebelum akun diaktifkan, mencegah akses tanpa izin.
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">3. Matriks Kolaborasi Antar Kelompok Kerja</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Mendukung penugasan fleksibel: individu atau kelompok. Untuk tugas kelompok, ketua kelompok dan seluruh anggota memiliki sinkronisasi data real-time atas progres tugas.
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">4. Drawer Evaluasi Berkas &amp; Skoring Terpadu</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Panel evaluasi samping terintegrasi dengan formulir skoring angka (0-100), checklist kriteria kelayakan dokumen, serta kolom catatan review yang langsung dapat dilihat oleh pengumpul.
                </p>
            </div>

            <!-- Feature 5 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">5. Audit Trail &amp; Activity Log Real-Time</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Setiap tindakan penting (pendaftaran, persetujuan akun, pembuatan tugas, penyerahan laporan, hingga permintaan revisi) dicatat lengkap dengan identitas aktor, IP address, dan timestamp.
                </p>
            </div>

            <!-- Feature 6 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">6. Pelacakan Registrasi Publik</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Calon anggota dapat memeriksa status antrean akun secara langsung menggunakan NIP atau Email tanpa perlu login terlebih dahulu, memberikan kepastian transparansi proses.
                </p>
            </div>

            <!-- Feature 7 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">7. Riwayat Versi &amp; Siklus Revisi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Ketika koordinator meminta revisi, versi berkas lama tidak ditimpa melainkan disimpan sebagai riwayat versi (v1, v2, v3), sehingga perkembangan perbaikan tugas dapat ditelusuri.
                </p>
            </div>

            <!-- Feature 8 -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">8. Pengamanan Berkas &amp; Isolasi Dokumen</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Setiap berkas unggahan divalidasi MIME type di level server dan hanya dapat diunduh oleh pengguna yang sah (mencegah IDOR / kebocoran dokumen antar departemen).
                </p>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} NEXORA Enterprise &bull; Designed &amp; Developed by Aditya Saputra
    </footer>
</div>
@endsection

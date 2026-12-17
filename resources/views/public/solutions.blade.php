@extends('layouts.nexora')

@section('title', 'Solusi Alur Kerja Terpadu - NEXORA')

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
                    <a href="{{ route('public.solutions') }}" class="text-blue-600 font-bold">Solusi</a>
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
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                <span>Solusi Berbasis Peran &amp; Kebutuhan Organisasi</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Dirancang untuk Setiap Tingkat <span class="text-blue-600">Tanggung Jawab</span>
            </h1>
            <p class="text-base text-slate-600 leading-relaxed">
                NEXORA menjawab kebutuhan spesifik setiap pemangku kepentingan dalam struktur organisasi instansi dengan alur kerja yang terstandar.
            </p>
        </div>

        <!-- 3 Role-based Solutions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Administrator Solution -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-purple-600 block">Pimpinan &amp; Administrator</span>
                    <h3 class="text-xl font-bold text-slate-900">Tata Kelola &amp; Integritas Data</h3>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Visibilitas metrik seluruh penugasan lintas departemen secara instan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Otorisasi approval pendaftaran akun baru mencegah akun ilegal.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Audit trail aktivitas lengkap untuk kepatuhan SOP instansi.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Koordinator Solution -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600 block">Koordinator &amp; Pembimbing</span>
                    <h3 class="text-xl font-bold text-slate-900">Kendali Mutu &amp; Evaluasi Tugas</h3>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Pembuatan tugas individu atau kelompok dengan tenggat jelas.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Drawer review berkas laporan terintegrasi tanpa perlu aplikasi luar.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Checklist kelayakan kriteria &amp; skoring objektif (0-100).</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Member Solution -->
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 block">Anggota &amp; Peserta Tugas</span>
                    <h3 class="text-xl font-bold text-slate-900">Kejelasan Eksekusi &amp; Revisi</h3>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Pengingat deadline otomatis (&lt; 48 jam) mencegah keterlambatan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Kemudahan unggah dokumen hasil atau tautan pengerjaan.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-emerald-500 font-bold">&check;</span>
                            <span>Riwayat komentar dan catatan revisi terdokumentasi teratur.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Use Cases in Education & Corporate -->
        <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200 shadow-sm space-y-6">
            <h2 class="text-2xl font-extrabold text-slate-900">Contoh Penerapan Nyata</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-slate-600 leading-relaxed">
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <h4 class="font-bold text-slate-900 text-sm">PPLG / Rekayasa Perangkat Lunak</h4>
                    <p>Koordinator memberikan penugasan sprint proyek aplikasi, penugasan audit database, dan implementasi CI/CD runner kepada kelompok kerja siswa dengan evaluasi kode dan rubrik terstandar.</p>
                </div>
                <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <h4 class="font-bold text-slate-900 text-sm">Operasional &amp; Rekonsiliasi Keuangan</h4>
                    <p>Pemberian instruksi audit laporan pembukuan bulanan dengan validasi lampiran PDF dan proteksi privasi dokumen sensitif berbasis otorisasi ketat.</p>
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

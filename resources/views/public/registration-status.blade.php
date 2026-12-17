@extends('layouts.nexora')

@section('title', 'Cek Status Pendaftaran Akun Member')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-[#F5F6F8]">
    <!-- Navbar -->
    <header class="w-full border-b border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center">
                <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-9 sm:h-10 w-auto object-contain">
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-sm font-semibold text-slate-600 hover:text-blue-600">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto px-4 py-12 flex-grow w-full">
        <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-xl shadow-slate-200/80 border border-slate-200">
            <div class="text-center max-w-lg mx-auto mb-8">
                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h2 class="text-2xl font-extrabold text-slate-900">Pengecekan Status Registrasi</h2>
                <p class="text-sm text-slate-500 mt-1">Lacak status verifikasi akun NIP atau alamat email perusahaan Anda</p>
            </div>

            <!-- Search Form -->
            <form action="{{ route('registration.status') }}" method="GET" class="flex gap-2 max-w-xl mx-auto mb-8">
                <input type="text" name="identifier" value="{{ $identifier ?? '' }}" required placeholder="Masukkan NIP atau Email..."
                    class="block w-full px-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition shrink-0">
                    Periksa
                </button>
            </form>

            @if ($searched)
                @if ($searchedUser)
                    <div class="border rounded-2xl p-6 bg-slate-50/50 space-y-6">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                            <div>
                                <span class="text-xs uppercase tracking-wider text-slate-400 font-bold">Identitas Pemohon</span>
                                <h3 class="text-lg font-bold text-slate-900">{{ $searchedUser->name }}</h3>
                                <p class="text-xs text-slate-500 font-mono mt-0.5">NIP: {{ $maskedNip ?? '-' }} &bull; {{ $maskedEmail ?? '-' }}</p>
                            </div>

                            <div>
                                @if ($searchedUser->status === 'pending')
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                        Menunggu Verifikasi (Pending)
                                    </span>
                                @elseif ($searchedUser->status === 'approved')
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                        Disetujui (Approved)
                                    </span>
                                @elseif ($searchedUser->status === 'rejected')
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-300">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                        Ditolak (Rejected)
                                    </span>
                                @elseif ($searchedUser->status === 'inactive')
                                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700 border border-slate-300">
                                        Nonaktif (Inactive)
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block font-medium">Departemen Unit Kerja:</span>
                                <span class="font-bold text-slate-800">{{ $searchedUser->department?->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block font-medium">Waktu Pengajuan:</span>
                                <span class="font-bold text-slate-800">{{ $searchedUser->created_at->isoFormat('D MMMM Y, HH:mm') }} WIB</span>
                            </div>
                        </div>

                        @if ($searchedUser->status === 'pending')
                            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 leading-relaxed">
                                <strong>Catatan:</strong> Berkas permohonan pendaftaran akun Anda telah masuk ke dalam antrean validasi Administrator instansi. Anda akan dapat masuk ke sistem setelah disetujui.
                            </div>
                        @elseif ($searchedUser->status === 'approved')
                            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 leading-relaxed flex items-center justify-between">
                                <div>
                                    <strong>Selamat!</strong> Akun Anda telah disetujui dan aktif. Silakan masuk menggunakan kata sandi yang Anda daftarkan.
                                </div>
                                <a href="{{ route('home') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg shrink-0 ml-4">
                                    Masuk Sekarang &rarr;
                                </a>
                            </div>
                        @elseif ($searchedUser->status === 'rejected')
                            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 leading-relaxed">
                                <strong>Alasan Penolakan:</strong> {{ $searchedUser->rejection_reason ?: 'NIP/Identitas tidak terdaftar pada unit kerja terkait.' }}
                            </div>
                        @elseif ($searchedUser->status === 'inactive')
                            <div class="p-4 rounded-xl bg-slate-100 border border-slate-300 text-xs text-slate-700 leading-relaxed">
                                <strong>Status Nonaktif:</strong> Akun Anda saat ini sedang dinonaktifkan oleh Administrator. Silakan hubungi tim admin untuk aktivasi kembali.
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center py-10 bg-slate-50 border border-slate-200 rounded-2xl">
                        <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <h4 class="text-sm font-bold text-slate-700">Data Tidak Ditemukan</h4>
                        <p class="text-xs text-slate-400 mt-1">Tidak ada catatan permohonan registrasi dengan identifier "{{ $identifier }}".</p>
                    </div>
                @endif
            @endif
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} NEXORA Enterprise &bull; Designed &amp; Developed by Aditya Saputra
    </footer>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Ringkasan Statistik Admin')
@section('breadcrumb', 'Ringkasan Statistik')

@section('content')
<div class="space-y-8">
    <!-- Clean Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Ringkasan Statistik</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Gambaran singkat kondisi akun, departemen, dan tugas saat ini. Buka menu di bawah untuk mengelola detail tiap bagian.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.reports.export') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-white text-slate-700 border border-slate-200 shadow-sm hover:bg-slate-50 transition">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span>Unduh Laporan CSV</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md shadow-blue-500/20 hover:bg-blue-700 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    <!-- 4 Clickable KPI Stat Cards (Each leads directly to its dedicated page) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <a href="{{ route('admin.users.index', ['status' => 'approved']) }}" class="group bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm hover:border-blue-300 hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Pengguna Aktif</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalActiveUsers) }}</div>
                <div class="text-xs text-blue-600 font-semibold mt-2 group-hover:underline">Lihat semua pengguna &rarr;</div>
            </div>
        </a>

        <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" class="group bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm hover:border-amber-300 hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Permintaan Akun Baru</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:bg-amber-500 group-hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($pendingAccountsCount) }}</div>
                <div class="text-xs text-amber-600 font-semibold mt-2 group-hover:underline">
                    {{ $pendingAccountsCount > 0 ? 'Buka antrean persetujuan →' : 'Semua sudah diproses →' }}
                </div>
            </div>
        </a>

        <a href="{{ route('admin.assignments.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm hover:border-indigo-300 hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Tugas Berjalan</span>
                <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($activeAssignmentsCount) }}</div>
                <div class="text-xs text-indigo-600 font-semibold mt-2 group-hover:underline">Di {{ $departmentsCount }} departemen &rarr;</div>
            </div>
        </a>

        <a href="{{ route('admin.assignments.index') }}" class="group bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm hover:border-emerald-300 hover:shadow-md transition flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Tingkat Persetujuan</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ $submissionRate }}%</div>
                <div class="text-xs text-emerald-600 font-semibold mt-2">{{ $approvedSubmissions }} dari {{ $totalSubmissions }} setoran disetujui</div>
            </div>
        </a>
    </div>

    <!-- Clean 2-Column Visual Summary (Unique Analytics Only — Zero Duplicated Tables!) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Card A: Komposisi Peran Pengguna -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Komposisi Pengguna Aktif</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Sebaran akun berdasarkan hak akses saat ini.</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Kelola &rarr;</a>
            </div>

            @php
                $safeUsers = max(1, $totalActiveUsers);
                $adminPct = round(($adminCount / $safeUsers) * 100);
                $coordPct = round(($coordinatorCount / $safeUsers) * 100);
                $memberPct = round(($memberCount / $safeUsers) * 100);
            @endphp

            <div class="space-y-4 text-xs">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Administrator</span>
                        <span class="text-purple-700">{{ $adminCount }} akun ({{ $adminPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-600 rounded-full" style="width: {{ $adminPct }}%"></div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Koordinator / Pengawas</span>
                        <span class="text-blue-700">{{ $coordinatorCount }} akun ({{ $coordPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-600 rounded-full" style="width: {{ $coordPct }}%"></div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Anggota (Member)</span>
                        <span class="text-emerald-700">{{ $memberCount }} akun ({{ $memberPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ $memberPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card B: Status Pengumpulan Tugas -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Ringkasan Status Setoran Tugas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rekap total hasil kerja yang dikirim seluruh anggota.</p>
                </div>
                <a href="{{ route('admin.assignments.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Tugas &rarr;</a>
            </div>

            @php
                $safeSubs = max(1, $totalSubmissions);
                $pendSubPct = round(($pendingSubmissions / $safeSubs) * 100);
                $revSubPct = round(($revisionSubmissions / $safeSubs) * 100);
                $appSubPct = round(($approvedSubmissions / $safeSubs) * 100);
            @endphp

            <div class="space-y-4 text-xs">
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Menunggu Diperiksa</span>
                        <span class="text-amber-700">{{ $pendingSubmissions }} setoran ({{ $pendSubPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-amber-500 rounded-full" style="width: {{ $pendSubPct }}%"></div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Perlu Revisi</span>
                        <span class="text-rose-700">{{ $revisionSubmissions }} setoran ({{ $revSubPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-rose-500 rounded-full" style="width: {{ $revSubPct }}%"></div>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center justify-between font-bold">
                        <span class="text-slate-700">Sudah Disetujui</span>
                        <span class="text-emerald-700">{{ $approvedSubmissions }} setoran ({{ $appSubPct }}%)</span>
                    </div>
                    <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-600 rounded-full" style="width: {{ $appSubPct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Clean Quick Navigation Hub (Guides Any User Clearly to Each Dedicated Page) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">Menu Pengelolaan Utama</h2>
            <p class="text-xs text-slate-500 mt-0.5">Setiap fitur memiliki halamannya sendiri agar lebih rapi dan mudah digunakan.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('admin.users.index', ['status' => 'pending']) }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-amber-50/70 border border-slate-200/80 hover:border-amber-200 transition space-y-1.5">
                <div class="text-xs font-extrabold text-slate-900 flex items-center justify-between">
                    <span>Persetujuan Akun</span>
                    @if ($pendingAccountsCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-100 text-amber-800">{{ $pendingAccountsCount }}</span>
                    @endif
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Setujui atau tolak pendaftaran akun baru.</p>
            </a>

            <a href="{{ route('admin.departments.index') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-blue-50/70 border border-slate-200/80 hover:border-blue-200 transition space-y-1.5">
                <div class="text-xs font-extrabold text-slate-900 flex items-center justify-between">
                    <span>Departemen &amp; Kelompok</span>
                    <span class="text-[10px] text-slate-400 font-bold">{{ $departmentsCount }} / {{ $groupsCount }}</span>
                </div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Atur unit kerja, kelompok tim, dan ketua tim.</p>
            </a>

            <a href="{{ route('admin.logs.index') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-purple-50/70 border border-slate-200/80 hover:border-purple-200 transition space-y-1.5">
                <div class="text-xs font-extrabold text-slate-900">Riwayat Aktivitas</div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Pantau catatan login, persetujuan, dan tugas.</p>
            </a>

            <a href="{{ route('admin.settings.index') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-emerald-50/70 border border-slate-200/80 hover:border-emerald-200 transition space-y-1.5">
                <div class="text-xs font-extrabold text-slate-900">Pengaturan Sistem</div>
                <p class="text-[11px] text-slate-500 leading-relaxed">Ubah nama platform, tagline, dan warna utama.</p>
            </a>
        </div>
    </div>
</div>
@endsection

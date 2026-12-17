@extends('layouts.admin')

@section('title', 'Seluruh Penugasan & Setoran Operasional')
@section('breadcrumb', 'Seluruh Tugas & Setoran')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1 mb-1.5">
                &larr; Kembali ke Ringkasan Statistik
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Seluruh Penugasan &amp; Checklist</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Klik kartu tugas untuk menambahkan, memantau, atau mengecek poin pengerjaan seluruh departemen.</p>
        </div>

        <a href="{{ route('coordinator.tasks.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md shadow-blue-500/20 hover:bg-blue-700 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Tugas Baru</span>
        </a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.assignments.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau tag tugas..."
                class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition w-full sm:w-72">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl hover:bg-blue-700 transition">Cari</button>
            @if (request()->filled('search'))
                <a href="{{ route('admin.assignments.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 font-semibold">Reset</a>
            @endif
        </form>
    </div>

    <!-- Full-Width Big Task Cards (Page 1 -> Click to open Page 2 Detail & To-Do) -->
    <x-task-list-cards :assignments="$assignments" detail-route="admin.assignments.show" />
</div>
@endsection

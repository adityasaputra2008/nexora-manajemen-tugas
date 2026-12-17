@extends('layouts.coordinator')

@section('title', 'Daftar Tugas')
@section('breadcrumb', 'Daftar Tugas')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Tugas</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Klik salah satu kartu tugas untuk masuk ke halaman detail, mengelola checklist To-Do, dan memantau progres pengerjaan anggota.</p>
        </div>

        <a href="{{ route('coordinator.tasks.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md shadow-blue-500/20 hover:bg-blue-700 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Tugas Baru</span>
        </a>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('coordinator.tasks.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul atau deskripsi tugas..."
                class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition w-full sm:w-72">

            <select name="priority" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600">
                <option value="">Semua Prioritas</option>
                <option value="high" {{ $priority === 'high' ? 'selected' : '' }}>Prioritas Tinggi</option>
                <option value="medium" {{ $priority === 'medium' ? 'selected' : '' }}>Prioritas Sedang</option>
                <option value="low" {{ $priority === 'low' ? 'selected' : '' }}>Prioritas Rendah</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl hover:bg-blue-700 transition">Filter</button>
            @if ($search !== '' || $priority !== '')
                <a href="{{ route('coordinator.tasks.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 font-semibold">Reset</a>
            @endif
        </form>
    </div>

    <!-- Full-Width Big Task Cards (Page 1 -> Click to open Page 2 Detail & To-Do) -->
    <x-task-list-cards :assignments="$assignments" detail-route="coordinator.tasks.show" />
</div>
@endsection

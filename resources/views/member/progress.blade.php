@extends('layouts.member')

@section('title', 'Progres & Kelompok Kerja')
@section('breadcrumb', 'Progres & Kelompok')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Progres &amp; Kelompok Kerja</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Lihat capaian penyelesaian tugas, riwayat nilai evaluasi, dan daftar kelompok kerja Anda.</p>
        </div>

        <a href="{{ route('member.dashboard') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md shadow-blue-500/20 hover:bg-blue-700 transition shrink-0">
            <span>Buka Daftar Tugas</span>
            <span>&rarr;</span>
        </a>
    </div>

    <!-- 4 Progress Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <span class="text-xs font-bold text-slate-500">Total Tugas Diterima</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $totalTasksCount }}</div>
            <div class="text-xs text-slate-400 mt-1">Individu &amp; kelompok</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <span class="text-xs font-bold text-slate-500">Tugas Selesai</span>
            <div class="text-3xl font-extrabold text-emerald-600 mt-3">{{ $completedCount }}</div>
            <div class="text-xs text-emerald-600 font-semibold mt-1">{{ $completionPercent }}% terselesaikan</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <span class="text-xs font-bold text-slate-500">Sedang Berjalan</span>
            <div class="text-3xl font-extrabold text-blue-600 mt-3">{{ $inProgressCount }}</div>
            <div class="text-xs text-slate-400 mt-1">Termasuk menunggu review</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm">
            <span class="text-xs font-bold text-slate-500">Rata-rata Skor</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-3">{{ $averageScore !== null ? $averageScore : '-' }}</div>
            <div class="text-xs text-slate-400 mt-1">Dari tugas yang dinilai</div>
        </div>
    </div>

    <!-- Overall Completion Progress Bar -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-3">
        <div class="flex items-center justify-between text-xs font-bold">
            <span class="text-slate-800">Persentase Penyelesaian Keseluruhan</span>
            <span class="text-blue-600">{{ $completedCount }} dari {{ $totalTasksCount }} tugas ({{ $completionPercent }}%)</span>
        </div>
        <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full bg-blue-600 rounded-full transition-all duration-500" style="width: {{ $completionPercent }}%"></div>
        </div>
    </div>

    <!-- Balanced 2-Column Content: Score History + Work Groups -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:items-stretch">
        <!-- Left (7 cols): Riwayat Nilai & Evaluasi -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-base font-extrabold text-slate-900">Riwayat Nilai &amp; Evaluasi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar hasil pemeriksaan terbaru dari Koordinator.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($evaluatedSubmissions as $sub)
                    <div class="py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                        <div class="min-w-0 space-y-1">
                            <span class="font-bold text-slate-900 block truncate">{{ $sub->assignment?->title ?? '-' }}</span>
                            <div class="text-[11px] text-slate-500">
                                Versi v{{ $sub->version }} &bull; Diperiksa oleh <strong class="text-slate-700">{{ $sub->reviewer?->name ?? 'Koordinator' }}</strong>
                                @if ($sub->reviewed_at)
                                    &bull; {{ $sub->reviewed_at->format('d M Y') }}
                                @endif
                            </div>
                            @if ($sub->review_notes)
                                <p class="text-[11px] text-slate-500 italic line-clamp-2">"{{ $sub->review_notes }}"</p>
                            @endif
                        </div>

                        <div class="shrink-0 flex items-center gap-2">
                            @if ($sub->status === 'approved')
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px]">
                                    Disetujui{{ $sub->score !== null ? ' • ' . (int) $sub->score : '' }}
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-bold text-[11px]">
                                    Perlu Revisi
                                </span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-slate-400">
                        Belum ada hasil evaluasi atau nilai yang masuk.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right (5 cols): Kelompok Kerja Saya -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
            <div class="pb-4 border-b border-slate-100">
                <h2 class="text-base font-extrabold text-slate-900">Kelompok Kerja Saya</h2>
                <p class="text-xs text-slate-500 mt-0.5">Tim kolaborasi tempat Anda terdaftar saat ini.</p>
            </div>

            <div class="space-y-4">
                @forelse ($userGroups as $grp)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3 text-xs">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm">{{ $grp->name }}</h3>
                                <span class="text-[11px] text-slate-500 block mt-0.5">{{ $grp->department?->name ?? 'Unit Kerja' }}</span>
                            </div>
                            <span class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 text-[10px] font-bold text-slate-600 shrink-0">
                                {{ $grp->members->count() }} Anggota
                            </span>
                        </div>

                        @if ($grp->leader)
                            <div class="text-[11px] text-amber-800 bg-amber-50 border border-amber-200 px-2.5 py-1 rounded-lg font-semibold inline-block">
                                Ketua Tim: {{ $grp->leader->name }}
                            </div>
                        @endif

                        @if ($grp->members->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach ($grp->members as $m)
                                    <span class="px-2 py-0.5 rounded-md text-[11px] font-medium {{ $m->id === auth()->id() ? 'bg-blue-600 text-white font-bold' : 'bg-white text-slate-700 border border-slate-200' }}">
                                        {{ $m->name }}{{ $m->id === auth()->id() ? ' (Anda)' : '' }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-slate-400">
                        Anda belum tergabung dalam kelompok kerja khusus.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

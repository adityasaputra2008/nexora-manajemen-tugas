@extends('layouts.admin')

@section('title', 'Log Aktivitas Sistem & Audit Trail')
@section('breadcrumb', 'Activity Log')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-2">
                &larr; Kembali ke Ringkasan Statistik
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Activity Log &amp; Audit Trail</h1>
            <p class="text-xs text-slate-500 mt-1">Jejak rekaman seluruh aktivitas operasional, approval, dan perubahan data sistem secara real-time.</p>
        </div>

        <!-- Category Filter Pills -->
        <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
            @php $activeCat = request('category', ''); @endphp
            <a href="{{ route('admin.logs.index') }}" class="px-3 py-1.5 rounded-xl transition {{ $activeCat === '' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Semua</a>
            <a href="{{ route('admin.logs.index', ['category' => 'auth']) }}" class="px-3 py-1.5 rounded-xl transition {{ $activeCat === 'auth' ? 'bg-blue-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Auth</a>
            <a href="{{ route('admin.logs.index', ['category' => 'task']) }}" class="px-3 py-1.5 rounded-xl transition {{ $activeCat === 'task' ? 'bg-amber-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Task</a>
            <a href="{{ route('admin.logs.index', ['category' => 'review']) }}" class="px-3 py-1.5 rounded-xl transition {{ $activeCat === 'review' ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Review</a>
            <a href="{{ route('admin.logs.index', ['category' => 'system']) }}" class="px-3 py-1.5 rounded-xl transition {{ $activeCat === 'system' ? 'bg-purple-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">System</a>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4">
        <div class="divide-y divide-slate-100">
            @forelse ($logs as $log)
                @php
                    $badgeColor = match($log->category) {
                        'auth' => 'bg-blue-100 text-blue-700',
                        'task' => 'bg-amber-100 text-amber-700',
                        'review' => 'bg-emerald-100 text-emerald-700',
                        'system' => 'bg-purple-100 text-purple-700',
                        default => 'bg-slate-100 text-slate-700',
                    };
                @endphp
                <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $badgeColor }}">
                                {{ $log->category }}
                            </span>
                            <span class="text-slate-400 font-mono text-[11px]">{{ $log->action }}</span>
                        </div>
                        <p class="text-sm font-semibold text-slate-900 leading-snug">{{ $log->description }}</p>
                        <span class="text-[11px] text-slate-400">
                            Aktor: <strong class="text-slate-700">{{ $log->user?->name ?? 'Sistem / Anonim' }}</strong> &bull; IP: {{ $log->ip_address ?? '-' }}
                        </span>
                    </div>

                    <div class="sm:text-right text-[11px] text-slate-400 font-medium shrink-0">
                        <div>{{ $log->created_at->isoFormat('D MMMM Y, HH:mm:ss') }}</div>
                        <span class="text-slate-500 font-bold">({{ $log->created_at->diffForHumans() }})</span>
                    </div>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400 text-xs">
                    Belum ada catatan log aktivitas pada kategori ini.
                </div>
            @endforelse
        </div>

        @if ($logs->hasPages())
            <div class="pt-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.member')

@section('title', 'Member Workspace - Tugas Saya')
@section('breadcrumb', 'Tugas Saya')

@section('content')
<div class="space-y-6">
    @if ($search !== '')
        <div class="flex items-center justify-between px-4 py-3 rounded-2xl bg-blue-50 border border-blue-200 text-xs text-blue-900">
            <span>Menampilkan hasil pencarian untuk <strong>"{{ $search }}"</strong> ({{ $recipients->count() }} tugas)</span>
            <a href="{{ route('member.dashboard', ['tab' => $tab]) }}" class="font-bold text-blue-700 hover:underline">Reset Pencarian</a>
        </div>
    @endif

    <!-- Full-Width Big Card: Daftar Tugas Aktif (Halaman 1) -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-6">
        <!-- Header & Quick Info -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Tugas Aktif</h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Kelola dan pantau progres penugasan operasional Anda. Klik salah satu kartu tugas untuk membuka <strong>Checklist To-Do</strong> &amp; pengumpulan hasil.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl text-xs font-bold shrink-0 {{ $dueSoonCount > 0 ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-emerald-50 text-emerald-800 border border-emerald-200' }}">
                <span class="w-2 h-2 rounded-full {{ $dueSoonCount > 0 ? 'bg-amber-500 animate-pulse' : 'bg-emerald-500' }}"></span>
                <span>{{ $dueSoonCount > 0 ? ($dueSoonCount . ' Tugas Mendekati Tenggat (< 48 Jam)') : 'Jadwal Tugas Terkendali' }}</span>
            </div>
        </div>

        <!-- Filter Tabs (Clean Pill Row) -->
        <div class="flex flex-wrap items-center gap-2">
            @php
                $tabs = [
                    'all' => ['label' => 'Semua', 'count' => $totalTasksCount],
                    'new' => ['label' => 'Baru', 'count' => $newTaskCount],
                    'in_progress' => ['label' => 'Dikerjakan', 'count' => $inProgressCount],
                    'due_soon' => ['label' => '< 48 Jam', 'count' => $dueSoonCount],
                    'revision' => ['label' => 'Revisi', 'count' => $revisionCount],
                    'completed' => ['label' => 'Selesai', 'count' => $completedCount],
                ];
            @endphp

            @foreach ($tabs as $key => $info)
                @php
                    $isActive = $tab === $key;
                    $tabClasses = $isActive
                        ? 'bg-blue-600 text-white shadow-sm shadow-blue-500/25'
                        : ($key === 'revision' && $info['count'] > 0
                            ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200'
                            : 'bg-slate-100/80 text-slate-600 hover:bg-slate-200/70 hover:text-slate-900');
                @endphp
                <a href="{{ route('member.dashboard', array_filter(['tab' => $key, 'search' => $search])) }}"
                   class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $tabClasses }}">
                    {{ $info['label'] }} ({{ $info['count'] }})
                </a>
            @endforeach
        </div>

        <!-- Big Spacious Task Cards Grid -->
        @if ($recipients->isEmpty())
            <div class="py-16 px-6 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70 space-y-2">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <p class="text-sm font-bold text-slate-700">Belum ada tugas pada kategori ini.</p>
                <p class="text-xs text-slate-500">Pilih tab lain di atas atau tunggu penugasan baru dari Koordinator Anda.</p>
            </div>
        @else
            <div class="grid grid-cols-1 xl:grid-cols-2 gap-5" id="task-list">
                @foreach ($recipients as $item)
                    @php
                        $task = $item->assignment;
                        $totalChecks = $task->checklists->count();
                        $doneChecks = $task->checklists->where('is_completed', true)->count();
                        $checkPercent = $totalChecks > 0 ? (int) round(($doneChecks / $totalChecks) * 100) : 0;
                        $allDone = $item->status === 'completed' || ($totalChecks > 0 && $doneChecks === $totalChecks);
                        $latestSub = $item->submissions->sortByDesc('created_at')->first();

                        $statusConfig = match ($item->status) {
                            'completed' => ['label' => 'Selesai & Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                            'submitted' => ['label' => 'Menunggu Pemeriksaan', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                            'revision_required' => ['label' => 'Perlu Revisi', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
                            'in_progress' => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
                            default => ['label' => 'Tugas Baru (To Do)', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
                        };

                        $priorityConfig = match ($task->priority) {
                            'high' => ['label' => 'Prioritas Tinggi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                            'medium' => ['label' => 'Prioritas Sedang', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                            default => ['label' => 'Prioritas Rendah', 'class' => 'bg-slate-50 text-slate-600 border-slate-200'],
                        };

                        $ctaLabel = match ($item->status) {
                            'completed' => 'Lihat Hasil & Checklist',
                            'revision_required' => 'Perbaiki Revisi',
                            'submitted' => 'Pantau Status & Checklist',
                            default => 'Buka Tugas & To-Do',
                        };
                    @endphp

                    <a href="{{ route('member.tasks.show', $item) }}"
                       class="group flex flex-col justify-between p-6 rounded-2xl border transition-all duration-200 shadow-sm hover:shadow-md {{ $item->status === 'completed' ? 'bg-emerald-50/50 border-emerald-200 hover:border-emerald-400' : ($item->status === 'revision_required' ? 'bg-rose-50/40 border-rose-200 hover:border-rose-400' : 'bg-white border-slate-200/90 hover:border-blue-400') }}">
                        <div class="space-y-3.5">
                            <!-- Top Badges -->
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $statusConfig['class'] }}">
                                    {{ $statusConfig['label'] }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600">
                                    {{ $task->scope_tag ?: ($task->department?->name ?? 'Operasional') }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $priorityConfig['class'] }}">
                                    {{ $priorityConfig['label'] }}
                                </span>
                            </div>

                            <!-- Due Date -->
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Tenggat: <strong class="text-slate-700">{{ $task->due_date ? $task->due_date->format('d M Y, H:i') : 'Tanpa batas waktu' }}</strong></span>
                            </div>

                            <!-- Title & Description -->
                            <div class="space-y-1.5">
                                <h2 class="text-lg font-extrabold text-slate-900 group-hover:text-blue-700 transition leading-snug">
                                    {{ $task->title }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-500 line-clamp-2 leading-relaxed">
                                    {{ $task->description }}
                                </p>
                            </div>

                            <!-- Interactive Checklist Progress Summary -->
                            <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70 space-y-2">
                                <div class="flex items-center justify-between text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-bold {{ $allDone && $totalChecks > 0 ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            <span>{{ $doneChecks }}/{{ $totalChecks }} Checklist</span>
                                        </span>

                                        @if ($task->attachment_path)
                                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                <span>Lampiran</span>
                                            </span>
                                        @endif
                                    </div>
                                    <span class="font-extrabold {{ $checkPercent === 100 && $totalChecks > 0 ? 'text-emerald-600' : 'text-slate-600' }}">{{ $checkPercent }}%</span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $checkPercent === 100 && $totalChecks > 0 ? 'bg-emerald-500' : 'bg-blue-600' }}"
                                         style="width: {{ $checkPercent }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="flex items-center justify-between gap-3 pt-5 mt-5 border-t border-slate-100">
                            <div class="flex items-center gap-2 text-xs text-slate-500 font-semibold min-w-0">
                                <span class="truncate">
                                    {{ $item->recipient_type === 'group' ? ('Kelompok: ' . ($item->group?->name ?? '-')) : 'Tugas Mandiri' }}
                                </span>
                                @if ($item->status === 'completed' && $latestSub?->score !== null)
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[11px] font-extrabold shrink-0">
                                        Skor {{ (int) $latestSub->score }}
                                    </span>
                                @endif
                            </div>

                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold shrink-0 transition {{ $item->status === 'revision_required' ? 'bg-rose-600 text-white group-hover:bg-rose-700' : ($item->status === 'completed' ? 'bg-emerald-600 text-white group-hover:bg-emerald-700' : 'bg-blue-600 text-white group-hover:bg-blue-700 shadow-sm shadow-blue-500/20') }}">
                                <span>{{ $ctaLabel }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

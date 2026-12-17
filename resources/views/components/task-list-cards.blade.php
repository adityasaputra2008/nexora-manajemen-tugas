@props(['assignments', 'detailRoute', 'emptyMessage' => 'Belum ada penugasan yang ditemukan.'])

@php
    $mappedTasks = $assignments->map(function ($task) use ($detailRoute) {
        $recipient = $task->recipients->first();
        $rawStatus = $recipient?->status ?? 'pending';

        $bucket = match ($rawStatus) {
            'completed' => 'done',
            'in_progress', 'revision_required', 'submitted' => 'doing',
            default => 'todo',
        };

        $totalChecks = $task->checklists->count();
        $doneChecks = $task->checklists->where('is_completed', true)->count();

        return [
            'task' => $task,
            'recipient' => $recipient,
            'rawStatus' => $rawStatus,
            'bucket' => $bucket,
            'totalChecks' => $totalChecks,
            'doneChecks' => $doneChecks,
            'percent' => $totalChecks > 0 ? (int) round(($doneChecks / $totalChecks) * 100) : 0,
            'detailUrl' => route($detailRoute, $task),
        ];
    });

    $counts = [
        'all' => $mappedTasks->count(),
        'todo' => $mappedTasks->where('bucket', 'todo')->count(),
        'doing' => $mappedTasks->where('bucket', 'doing')->count(),
        'done' => $mappedTasks->where('bucket', 'done')->count(),
    ];
@endphp

<div x-data="{ filter: 'all' }" class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-6">
    <!-- Filter Pills -->
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="filter = 'all'"
                    :class="filter === 'all' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Semua ({{ $counts['all'] }})
            </button>
            <button type="button" @click="filter = 'todo'"
                    :class="filter === 'todo' ? 'bg-slate-800 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                To Do ({{ $counts['todo'] }})
            </button>
            <button type="button" @click="filter = 'doing'"
                    :class="filter === 'doing' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Sedang Dikerjakan / Review ({{ $counts['doing'] }})
            </button>
            <button type="button" @click="filter = 'done'"
                    :class="filter === 'done' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition">
                Selesai ({{ $counts['done'] }})
            </button>
        </div>

        <p class="text-xs text-slate-400 font-medium">Klik kartu untuk membuka detail tugas &amp; mengelola checklist To-Do</p>
    </div>

    @if ($mappedTasks->isEmpty())
        <div class="py-16 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/70">
            <p class="text-sm font-bold text-slate-700">{{ $emptyMessage }}</p>
            <p class="text-xs text-slate-500 mt-1">Gunakan tombol "Buat Tugas Baru" untuk menambahkan penugasan dan checklist pengerjaan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">
            @foreach ($mappedTasks as $row)
                @php
                    $task = $row['task'];
                    $recipient = $row['recipient'];
                    $rawStatus = $row['rawStatus'];
                    $allDone = $rawStatus === 'completed' || ($row['totalChecks'] > 0 && $row['doneChecks'] === $row['totalChecks']);

                    $assigneeName = $task->target_type === 'group'
                        ? ('Kelompok: ' . ($recipient?->group?->name ?? '-'))
                        : ($recipient?->user?->name ?? 'Anggota');

                    $assigneeInitials = $task->target_type === 'group'
                        ? strtoupper(mb_substr($recipient?->group?->name ?? 'KL', 0, 2))
                        : ($recipient?->user?->initials() ?? 'AG');

                    $statusConfig = match ($rawStatus) {
                        'completed' => ['label' => 'Selesai & Disetujui', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                        'submitted' => ['label' => 'Menunggu Review', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                        'revision_required' => ['label' => 'Perlu Revisi', 'class' => 'bg-rose-100 text-rose-800 border-rose-200'],
                        'in_progress' => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
                        default => ['label' => 'To Do', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
                    };

                    $priorityConfig = match ($task->priority) {
                        'high' => ['label' => 'Prioritas Tinggi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
                        'medium' => ['label' => 'Prioritas Sedang', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
                        default => ['label' => 'Prioritas Rendah', 'class' => 'bg-slate-50 text-slate-600 border-slate-200'],
                    };
                @endphp

                <a href="{{ $row['detailUrl'] }}"
                   x-show="filter === 'all' || filter === '{{ $row['bucket'] }}'"
                   class="group flex flex-col justify-between p-6 rounded-2xl border transition-all duration-200 shadow-sm hover:shadow-md {{ $rawStatus === 'completed' ? 'bg-emerald-50/50 border-emerald-200 hover:border-emerald-400' : 'bg-white border-slate-200/90 hover:border-blue-400' }}">
                    <div class="space-y-3.5">
                        <!-- Badges -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $statusConfig['class'] }}">
                                {{ $statusConfig['label'] }}
                            </span>
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600">
                                {{ $task->department?->name ?? 'Semua Departemen' }}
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

                        <!-- Checklist Progress Strip -->
                        <div class="p-3.5 rounded-xl bg-slate-50/90 border border-slate-200/70 space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md font-bold {{ $allDone && $row['totalChecks'] > 0 ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $row['doneChecks'] }}/{{ $row['totalChecks'] }} Checklist</span>
                                    </span>

                                    @if ($task->attachment_path)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                            <span>Lampiran</span>
                                        </span>
                                    @endif
                                </div>
                                <span class="font-extrabold {{ $row['percent'] === 100 && $row['totalChecks'] > 0 ? 'text-emerald-600' : 'text-slate-600' }}">{{ $row['percent'] }}%</span>
                            </div>
                            <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-300 {{ $row['percent'] === 100 && $row['totalChecks'] > 0 ? 'bg-emerald-500' : 'bg-blue-600' }}"
                                     style="width: {{ $row['percent'] }}%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="flex items-center justify-between gap-3 pt-5 mt-5 border-t border-slate-100">
                        <div class="flex items-center gap-2.5 min-w-0">
                            @if ($task->target_type === 'individual' && $recipient?->user)
                                <x-user-avatar :user="$recipient->user" size="xs" rounded="rounded-full" bg="bg-blue-600" />
                            @else
                                <div class="w-7 h-7 rounded-full bg-blue-600 text-white font-bold text-[10px] flex items-center justify-center shrink-0">
                                    {{ $assigneeInitials }}
                                </div>
                            @endif
                            <span class="text-xs text-slate-600 font-semibold truncate">{{ $assigneeName }}</span>
                        </div>

                        <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-blue-600 text-white group-hover:bg-blue-700 text-xs font-bold shrink-0 shadow-sm shadow-blue-500/20 transition">
                            <span>Kelola To-Do</span>
                            <span aria-hidden="true">&rarr;</span>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>

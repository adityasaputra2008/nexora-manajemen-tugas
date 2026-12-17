@extends('layouts.member')

@section('title', $recipient->assignment->title . ' - Detail Tugas')
@section('breadcrumb', 'Detail Tugas & To-Do')

@section('content')
@php
    $task = $recipient->assignment;
    $latestSub = $recipient->submissions->sortByDesc('created_at')->first();
    $latestFile = $latestSub?->files?->first();
    $csrfToken = csrf_token();

    $checklistsData = $task->checklists->map(fn ($c) => [
        'id' => $c->id,
        'title' => $c->title,
        'is_completed' => (bool) $c->is_completed,
        'completed_by_name' => $c->completedBy?->name,
        'completed_at_human' => $c->completed_at?->diffForHumans(),
        'toggle_url' => route('checklists.toggle', $c),
    ])->values()->all();

    $statusLabels = [
        'pending' => 'Tugas Baru (To Do)',
        'in_progress' => 'Sedang Dikerjakan',
        'submitted' => 'Menunggu Pemeriksaan',
        'revision_required' => 'Perlu Revisi',
        'completed' => 'Selesai & Disetujui',
    ];

    $priorityConfig = match ($task->priority) {
        'high' => ['label' => 'Prioritas Tinggi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
        'medium' => ['label' => 'Prioritas Sedang', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
        default => ['label' => 'Prioritas Rendah', 'class' => 'bg-slate-50 text-slate-600 border-slate-200'],
    };

    $latestFileSize = null;
    if ($latestFile) {
        $latestFileSize = $latestFile->file_size >= 1048576
            ? round($latestFile->file_size / 1048576, 2) . ' MB'
            : max(1, round($latestFile->file_size / 1024, 1)) . ' KB';
    }
@endphp

<div class="space-y-6"
     x-data="{
         items: {{ \Illuminate\Support\Js::from($checklistsData) }},
         checkFilter: 'all',
         rawStatus: {{ \Illuminate\Support\Js::from($recipient->status) }},
         csrf: {{ \Illuminate\Support\Js::from($csrfToken) }},
         fileName: '',

         get totalCount() { return this.items.length; },
         get doneCount() { return this.items.filter(i => i.is_completed).length; },
         get todoCount() { return this.totalCount - this.doneCount; },
         get percent() {
             if (!this.totalCount) return 0;
             return Math.round((this.doneCount / this.totalCount) * 100);
         },
         get filteredItems() {
             if (this.checkFilter === 'todo') return this.items.filter(i => !i.is_completed);
             if (this.checkFilter === 'done') return this.items.filter(i => i.is_completed);
             return this.items;
         },
         get statusLabel() {
             const map = {{ \Illuminate\Support\Js::from($statusLabels) }};
             return map[this.rawStatus] || 'Tugas Baru (To Do)';
         },
         async toggleItem(item) {
             const prev = item.is_completed;
             item.is_completed = !prev;
             try {
                 const res = await fetch(item.toggle_url, {
                     method: 'PATCH',
                     headers: {
                         'X-CSRF-TOKEN': this.csrf,
                         'Accept': 'application/json',
                         'X-Requested-With': 'XMLHttpRequest',
                     },
                 });
                 if (!res.ok) throw new Error('Gagal memperbarui checklist');
                 const data = await res.json();
                 item.is_completed = data.is_completed;
                 item.completed_by_name = data.completed_by_name;
                 item.completed_at_human = data.completed_at_human;
                 if (data.is_completed && this.rawStatus === 'pending') {
                     this.rawStatus = 'in_progress';
                 }
             } catch (e) {
                 item.is_completed = prev;
             }
         }
     }">

    <!-- Top Action Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('member.dashboard') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-blue-300 hover:text-blue-700 text-xs font-bold text-slate-700 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali ke Daftar Tugas</span>
        </a>

        <div class="flex flex-wrap items-center gap-2.5">
            <span :class="{
                      'bg-emerald-100 text-emerald-800 border-emerald-200': rawStatus === 'completed',
                      'bg-amber-100 text-amber-800 border-amber-200': rawStatus === 'submitted',
                      'bg-rose-100 text-rose-800 border-rose-200': rawStatus === 'revision_required',
                      'bg-blue-100 text-blue-800 border-blue-200': rawStatus === 'in_progress',
                      'bg-slate-100 text-slate-700 border-slate-200': rawStatus === 'pending',
                  }"
                  class="px-3 py-1.5 rounded-xl text-xs font-bold border"
                  x-text="statusLabel"></span>

            <template x-if="rawStatus === 'pending'">
                <form action="{{ route('member.tasks.start', $recipient) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm shadow-blue-500/20 transition">
                        Mulai Kerjakan
                    </button>
                </form>
            </template>
        </div>
    </div>

    <!-- Main 2-Column Workspace (Left: Task Card + Interactive To-Do | Right: Submission & Discussion) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT COLUMN (7 cols): Task Detail Card + Interactive To-Do Checklist -->
        <div class="lg:col-span-7 space-y-6">

            <!-- 1. Kartu Detail & Instruksi Tugas -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">
                        TUGAS TERPILIH
                    </span>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600">
                        {{ $task->scope_tag ?: ($task->department?->name ?? 'Operasional') }}
                    </span>
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $priorityConfig['class'] }}">
                        {{ $priorityConfig['label'] }}
                    </span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $task->title }}</h1>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500 mt-2.5">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Tenggat: <strong class="text-slate-800">{{ $task->due_date ? $task->due_date->format('d F Y, H:i') : 'Tanpa batas waktu' }}</strong>
                        </span>
                        <span>&bull;</span>
                        <span>Pemberi: <strong class="text-slate-800">{{ $task->creator?->name ?? 'Koordinator' }}</strong></span>
                        <span>&bull;</span>
                        <span>{{ $recipient->recipient_type === 'group' ? ('Kelompok: ' . ($recipient->group?->name ?? '-')) : 'Tugas Mandiri' }}</span>
                    </div>
                </div>

                <!-- Attachment Card (SOP / Panduan) -->
                @if ($task->attachment_path)
                    @php
                        $attName = $task->attachment_name ?? basename($task->attachment_path);
                        $attExt = strtoupper(pathinfo($attName, PATHINFO_EXTENSION) ?: 'FILE');
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                {{ $attExt }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-sm font-bold text-slate-900 block truncate">{{ $attName }}</span>
                                <span class="text-[11px] text-slate-500">{{ $attExt }} &bull; Lampiran Panduan / SOP Tugas</span>
                            </div>
                        </div>
                        <a href="{{ route('assignments.attachment.download', $task) }}"
                           class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-blue-700 hover:bg-blue-50 transition shrink-0">
                            Unduh Berkas
                        </a>
                    </div>
                @endif

                <!-- Instruksi & Deskripsi -->
                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-2">
                    <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Instruksi &amp; Deskripsi Tugas</h2>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $task->description }}</p>
                </div>

                <!-- Catatan Koordinator Evaluator -->
                @if ($latestSub?->review_notes)
                    <div class="p-4 rounded-2xl border {{ $recipient->status === 'revision_required' ? 'bg-rose-50 border-rose-200 text-rose-900' : 'bg-amber-50/80 border-amber-200 text-amber-950' }} space-y-1.5">
                        <div class="flex items-center gap-2 text-xs font-extrabold">
                            <span>{{ $recipient->status === 'revision_required' ? '⚠ Catatan Revisi Koordinator:' : 'Catatan Koordinator Evaluator:' }}</span>
                        </div>
                        <p class="text-xs sm:text-sm italic leading-relaxed">"{{ $latestSub->review_notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- 2. Papan To-Do / Checklist Pengerjaan Interaktif (Matching Prilude Checklist) -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-500/25 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Checklist &amp; To-Do Pengerjaan</h2>
                            <p class="text-xs text-slate-500">Centang setiap poin pekerjaan yang sudah Anda selesaikan.</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <span :class="(totalCount > 0 && doneCount === totalCount) ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700'"
                              class="px-3 py-1 rounded-xl text-xs font-extrabold"
                              x-text="doneCount + '/' + totalCount + ' Selesai'"></span>
                    </div>
                </div>

                <!-- Live Progress Bar -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-500">Progres Checklist</span>
                        <span :class="percent === 100 && totalCount > 0 ? 'text-emerald-600' : 'text-blue-700'" x-text="percent + '%'"></span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="percent === 100 && totalCount > 0 ? 'bg-emerald-500' : 'bg-blue-600'"
                             :style="'width: ' + percent + '%'"></div>
                    </div>
                </div>

                <!-- Quick Filter Tabs: Semua / To Do / Selesai -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" @click="checkFilter = 'all'"
                            :class="checkFilter === 'all' ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                            class="px-3 py-1.5 rounded-lg text-[11px] font-bold transition"
                            x-text="'Semua (' + totalCount + ')'"></button>
                    <button type="button" @click="checkFilter = 'todo'"
                            :class="checkFilter === 'todo' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                            class="px-3 py-1.5 rounded-lg text-[11px] font-bold transition"
                            x-text="'To Do (' + todoCount + ')'"></button>
                    <button type="button" @click="checkFilter = 'done'"
                            :class="checkFilter === 'done' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                            class="px-3 py-1.5 rounded-lg text-[11px] font-bold transition"
                            x-text="'Selesai (' + doneCount + ')'"></button>
                </div>

                <!-- Checklist Items -->
                <div class="space-y-2.5">
                    <template x-for="item in filteredItems" :key="item.id">
                        <button type="button" @click="toggleItem(item)"
                                :class="item.is_completed ? 'bg-emerald-50/70 border-emerald-200 hover:border-emerald-300' : 'bg-slate-50/80 border-slate-200/90 hover:border-blue-300 hover:bg-white'"
                                class="w-full flex items-start gap-3.5 p-4 rounded-2xl border text-left transition group">
                            <span :class="item.is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 group-hover:border-blue-500'"
                                  class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0 mt-0.5 transition">
                                <svg x-show="item.is_completed" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <span class="text-xs sm:text-sm font-semibold block leading-relaxed"
                                      :class="item.is_completed ? 'line-through text-slate-400' : 'text-slate-800'"
                                      x-text="item.title"></span>
                                <template x-if="item.is_completed && item.completed_by_name">
                                    <span class="text-[11px] text-emerald-700 font-medium block mt-1"
                                          x-text="'✓ Selesai oleh ' + item.completed_by_name + (item.completed_at_human ? ' • ' + item.completed_at_human : '')"></span>
                                </template>
                            </div>
                        </button>
                    </template>

                    <template x-if="items.length === 0">
                        <div class="py-8 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-500">
                            Belum ada daftar checklist dari Koordinator/Admin untuk tugas ini.
                        </div>
                    </template>

                    <template x-if="items.length > 0 && filteredItems.length === 0">
                        <div class="py-6 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-500">
                            Tidak ada item checklist pada filter ini.
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (5 cols): Submission Panel + Activity & Discussion -->
        <div class="lg:col-span-5 space-y-6">

            <!-- 1. Panel Pengumpulan Hasil Kerja -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-5" id="submission-panel">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Pengumpulan Hasil Kerja</h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">Unggah berkas laporan atau tautan hasil pekerjaan Anda.</p>
                    </div>
                    @if ($latestSub)
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-[11px] font-bold">
                            Versi {{ $latestSub->version }}
                        </span>
                    @endif
                </div>

                <!-- Score Banner when Completed -->
                @if ($recipient->status === 'completed')
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-4">
                        <div>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 block">Tugas Selesai &amp; Disetujui</span>
                            <p class="text-xs text-emerald-800 mt-0.5">Penugasan ini telah diperiksa dan dinilai oleh Koordinator.</p>
                        </div>
                        @if ($latestSub?->score !== null)
                            <div class="text-center px-4 py-2 rounded-2xl bg-white border border-emerald-200 shadow-sm shrink-0">
                                <span class="text-[10px] font-bold text-emerald-600 uppercase block">Skor</span>
                                <span class="text-2xl font-extrabold text-emerald-700">{{ (int) $latestSub->score }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Latest Submitted File / Link -->
                @if ($latestSub)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2.5">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="font-extrabold uppercase tracking-wider text-slate-500">Kiriman Terakhir (V{{ $latestSub->version }})</span>
                            <span class="px-2 py-0.5 rounded-md font-bold bg-emerald-100 text-emerald-700">Tersimpan</span>
                        </div>

                        @if ($latestFile)
                            <div class="flex items-center justify-between gap-3 bg-white p-3 rounded-xl border border-slate-200">
                                <div class="min-w-0">
                                    <span class="text-xs font-bold text-slate-900 block truncate">{{ $latestFile->file_name }}</span>
                                    <span class="text-[11px] text-slate-400">{{ $latestFileSize }}</span>
                                </div>
                                <a href="{{ route('submissions.files.download', $latestFile) }}"
                                   class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 hover:bg-blue-100 text-xs font-bold shrink-0 transition">
                                    Unduh
                                </a>
                            </div>
                        @endif

                        @if ($latestSub->link_url)
                            <a href="{{ $latestSub->link_url }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center gap-2 text-xs font-bold text-blue-600 hover:underline break-all bg-white p-3 rounded-xl border border-slate-200">
                                <span>🔗 {{ $latestSub->link_url }}</span>
                            </a>
                        @endif

                        @if ($latestSub->notes)
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $latestSub->notes }}</p>
                        @endif
                    </div>
                @endif

                <!-- Upload / Resubmit Form (hidden if already approved) -->
                @if ($recipient->status !== 'completed')
                    <form action="{{ route('member.tasks.submit', $recipient) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Unggah Berkas Laporan (PDF, DOCX, ZIP, PNG, JPG)</label>
                            <label class="flex flex-col items-center justify-center p-4 rounded-2xl border-2 border-dashed border-slate-300 hover:border-blue-500 bg-slate-50/70 hover:bg-blue-50/30 cursor-pointer transition text-center">
                                <svg class="w-6 h-6 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <span class="text-xs font-bold text-slate-700" x-text="fileName || 'Klik untuk memilih berkas (maks. 20 MB)'"></span>
                                <input type="file" name="file" class="hidden" @change="fileName = $event.target.files[0]?.name || ''">
                            </label>
                            @error('file')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Atau Tautan Hasil Kerja (Opsional)</label>
                            <input type="url" name="link_url" value="{{ old('link_url') }}" placeholder="https://github.com/... atau https://drive.google.com/..."
                                   class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">
                            @error('link_url')
                                <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan Pengumpulan</label>
                            <textarea name="notes" rows="3" placeholder="Tuliskan ringkasan hasil pengerjaan atau penjelasan revisi..."
                                      class="w-full px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition">
                            {{ $latestSub ? 'Kirim Ulang Hasil Kerja (Versi Baru)' : 'Kirim Hasil Kerja ke Koordinator' }}
                        </button>
                    </form>
                @endif
            </div>

            <!-- 2. Panel Activity & Diskusi -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900">Activity &amp; Diskusi</h2>

                <!-- Initial Activity Event -->
                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1">
                    <p class="text-slate-700 leading-relaxed">
                        <strong class="text-slate-900">{{ $task->creator?->name ?? 'Koordinator' }}</strong> membuat tugas <strong>"{{ $task->title }}"</strong>
                    </p>
                    <span class="text-[11px] text-slate-400 block">{{ $task->created_at?->format('d M Y, H:i') }}</span>
                </div>

                <!-- Discussion Thread -->
                <div class="space-y-3 max-h-72 overflow-y-auto pr-1" data-lenis-prevent>
                    @forelse ($task->comments->sortBy('created_at') as $comment)
                        @php $isMe = (int) $comment->user_id === (int) auth()->id(); @endphp
                        <div class="p-3.5 rounded-2xl border text-xs space-y-1 {{ $isMe ? 'bg-blue-50/70 border-blue-200/80' : 'bg-slate-50 border-slate-200/80' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $isMe ? 'Anda' : ($comment->user?->name ?? 'Pengguna') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $comment->message }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-3">Belum ada komentar diskusi pada tugas ini.</p>
                    @endforelse
                </div>

                <!-- Comment Form -->
                <form action="{{ route('member.assignments.comment', $task) }}" method="POST" class="flex items-center gap-2 pt-2 border-t border-slate-100">
                    @csrf
                    <input type="text" name="message" required placeholder="Tulis pertanyaan atau progres diskusi..."
                           class="flex-1 px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shrink-0">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

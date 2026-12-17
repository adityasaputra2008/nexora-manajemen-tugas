@props(['assignment', 'backUrl', 'backLabel' => 'Kembali ke Daftar Tugas'])

@php
    $csrfToken = csrf_token();

    $checklistsData = $assignment->checklists->map(fn ($c) => [
        'id' => $c->id,
        'title' => $c->title,
        'is_completed' => (bool) $c->is_completed,
        'completed_by_name' => $c->completedBy?->name,
        'completed_at_human' => $c->completed_at?->diffForHumans(),
        'toggle_url' => route('checklists.toggle', $c),
        'delete_url' => route('checklists.destroy', $c),
    ])->values()->all();

    $priorityConfig = match ($assignment->priority) {
        'high' => ['label' => 'Prioritas Tinggi', 'class' => 'bg-rose-50 text-rose-700 border-rose-200'],
        'medium' => ['label' => 'Prioritas Sedang', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'],
        default => ['label' => 'Prioritas Rendah', 'class' => 'bg-slate-50 text-slate-600 border-slate-200'],
    };
@endphp

<div class="space-y-6"
     x-data="{
         items: {{ \Illuminate\Support\Js::from($checklistsData) }},
         checkFilter: 'all',
         newItemTitle: '',
         isSubmitting: false,
         addUrl: {{ \Illuminate\Support\Js::from(route('assignments.checklists.store', $assignment)) }},
         csrf: {{ \Illuminate\Support\Js::from($csrfToken) }},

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
         async addItem() {
             const title = this.newItemTitle.trim();
             if (!title || this.isSubmitting) return;
             this.isSubmitting = true;
             try {
                 const res = await fetch(this.addUrl, {
                     method: 'POST',
                     headers: {
                         'Content-Type': 'application/json',
                         'X-CSRF-TOKEN': this.csrf,
                         'Accept': 'application/json',
                         'X-Requested-With': 'XMLHttpRequest',
                     },
                     body: JSON.stringify({ title }),
                 });
                 if (!res.ok) throw new Error('Gagal menambah checklist');
                 const data = await res.json();
                 this.items.push(data.item);
                 this.newItemTitle = '';
             } finally {
                 this.isSubmitting = false;
             }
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
             } catch (e) {
                 item.is_completed = prev;
             }
         },
         async deleteItem(item) {
             try {
                 const res = await fetch(item.delete_url, {
                     method: 'DELETE',
                     headers: {
                         'X-CSRF-TOKEN': this.csrf,
                         'Accept': 'application/json',
                         'X-Requested-With': 'XMLHttpRequest',
                     },
                 });
                 if (!res.ok) throw new Error('Gagal menghapus');
                 this.items = this.items.filter(i => i.id !== item.id);
             } catch (e) {}
         }
     }">

    <!-- Top Navigation Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ $backUrl }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 hover:border-blue-300 hover:text-blue-700 text-xs font-bold text-slate-700 shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>{{ $backLabel }}</span>
        </a>

        @if ($assignment->submissions->isNotEmpty())
            <a href="{{ route('coordinator.dashboard', ['status' => 'all', 'search' => $assignment->title]) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-sm shadow-blue-500/20 transition">
                <span>Buka di Antrean Pemeriksaan ({{ $assignment->submissions->count() }})</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        @endif
    </div>

    <!-- Main 2-Column Workspace -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT COLUMN (7 cols): Task Card + Interactive Checklist Manager -->
        <div class="lg:col-span-7 space-y-6">

            <!-- 1. Kartu Detail & Instruksi Tugas -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200/70">
                        {{ $assignment->department?->name ?? 'Semua Departemen' }}
                    </span>
                    @if ($assignment->scope_tag)
                        <span class="px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-slate-100 text-slate-600">
                            {{ $assignment->scope_tag }}
                        </span>
                    @endif
                    <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold border {{ $priorityConfig['class'] }}">
                        {{ $priorityConfig['label'] }}
                    </span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $assignment->title }}</h1>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-500 mt-2.5">
                        <span>Tenggat: <strong class="text-slate-800">{{ $assignment->due_date ? $assignment->due_date->format('d F Y, H:i') : 'Tanpa batas waktu' }}</strong></span>
                        <span>&bull;</span>
                        <span>Dibuat oleh: <strong class="text-slate-800">{{ $assignment->creator?->name ?? 'Administrator' }}</strong></span>
                    </div>
                </div>

                @if ($assignment->attachment_path)
                    @php
                        $attName = $assignment->attachment_name ?? basename($assignment->attachment_path);
                        $attExt = strtoupper(pathinfo($attName, PATHINFO_EXTENSION) ?: 'FILE');
                    @endphp
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 font-extrabold text-xs flex items-center justify-center shrink-0">
                                {{ $attExt }}
                            </div>
                            <div class="min-w-0">
                                <span class="text-sm font-bold text-slate-900 block truncate">{{ $attName }}</span>
                                <span class="text-[11px] text-slate-500">{{ $attExt }} &bull; Lampiran Panduan / SOP</span>
                            </div>
                        </div>
                        <a href="{{ route('assignments.attachment.download', $assignment) }}"
                           class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-bold text-blue-700 hover:bg-blue-50 transition shrink-0">
                            Unduh
                        </a>
                    </div>
                @endif

                <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/80 border border-slate-200/80 space-y-2">
                    <h2 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Instruksi &amp; Deskripsi Tugas</h2>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $assignment->description }}</p>
                </div>
            </div>

            <!-- 2. Papan To-Do / Checklist Pengerjaan (Admin & Koordinator dapat Menambah & Menghapus) -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center shadow-sm shadow-indigo-500/25 shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Checklist &amp; To-Do Pengerjaan</h2>
                            <p class="text-xs text-slate-500">Tambahkan daftar poin yang harus dikerjakan anggota dan pantau progresnya.</p>
                        </div>
                    </div>

                    <span :class="(totalCount > 0 && doneCount === totalCount) ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700'"
                          class="px-3 py-1 rounded-xl text-xs font-extrabold self-start sm:self-auto"
                          x-text="doneCount + '/' + totalCount + ' Selesai'"></span>
                </div>

                <!-- Live Progress Bar -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs font-bold">
                        <span class="text-slate-500">Progres Penyelesaian</span>
                        <span :class="percent === 100 && totalCount > 0 ? 'text-emerald-600' : 'text-blue-700'" x-text="percent + '%'"></span>
                    </div>
                    <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="percent === 100 && totalCount > 0 ? 'bg-emerald-500' : 'bg-blue-600'"
                             :style="'width: ' + percent + '%'"></div>
                    </div>
                </div>

                <!-- Filter Pills -->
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
                        <div :class="item.is_completed ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50/80 border-slate-200/90'"
                             class="flex items-start justify-between gap-3 p-4 rounded-2xl border transition">
                            <button type="button" @click="toggleItem(item)" class="flex items-start gap-3.5 text-left flex-1 min-w-0 group">
                                <span :class="item.is_completed ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 group-hover:border-blue-500'"
                                      class="w-6 h-6 rounded-full border-2 flex items-center justify-center shrink-0 mt-0.5 transition">
                                    <svg x-show="item.is_completed" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <span class="text-xs sm:text-sm font-semibold block leading-relaxed"
                                          :class="item.is_completed ? 'line-through text-slate-400' : 'text-slate-800'"
                                          x-text="item.title"></span>
                                    <template x-if="item.is_completed && item.completed_by_name">
                                        <span class="text-[11px] text-emerald-700 font-medium block mt-1"
                                              x-text="'✓ Selesai oleh ' + item.completed_by_name + (item.completed_at_human ? ' • ' + item.completed_at_human : '')"></span>
                                    </template>
                                </div>
                            </button>

                            <button type="button" @click="deleteItem(item)" title="Hapus poin checklist"
                                    class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>

                    <template x-if="items.length === 0">
                        <div class="py-8 text-center rounded-2xl border border-dashed border-slate-200 bg-slate-50/60 text-xs text-slate-500">
                            Belum ada poin checklist. Tambahkan poin pengerjaan pertama melalui kolom di bawah.
                        </div>
                    </template>
                </div>

                <!-- Add New Checklist Item Inline Form -->
                <form @submit.prevent="addItem()" class="flex items-center gap-2 pt-3 border-t border-slate-100">
                    <input type="text" x-model="newItemTitle" placeholder="Tambah poin to-do yang perlu dikerjakan anggota..."
                           class="flex-1 px-4 py-2.5 text-xs sm:text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <button type="submit" :disabled="isSubmitting || !newItemTitle.trim()"
                            class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold text-xs shadow-sm transition shrink-0">
                        + Tambah
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT COLUMN (5 cols): Recipients & Submissions + Activity & Discussion -->
        <div class="lg:col-span-5 space-y-6">

            <!-- 1. Penerima & Status Pengerjaan -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900">Penerima &amp; Status Pengerjaan</h2>

                <div class="space-y-3">
                    @forelse ($assignment->recipients as $rec)
                        @php
                            $recStatus = match ($rec->status) {
                                'completed' => ['label' => 'Selesai & Disetujui', 'class' => 'bg-emerald-100 text-emerald-800'],
                                'submitted' => ['label' => 'Menunggu Review', 'class' => 'bg-amber-100 text-amber-800'],
                                'revision_required' => ['label' => 'Perlu Revisi', 'class' => 'bg-rose-100 text-rose-800'],
                                'in_progress' => ['label' => 'Sedang Dikerjakan', 'class' => 'bg-blue-100 text-blue-800'],
                                default => ['label' => 'To Do', 'class' => 'bg-slate-100 text-slate-700'],
                            };
                            $recName = $rec->recipient_type === 'group'
                                ? ('Kelompok: ' . ($rec->group?->name ?? '-'))
                                : ($rec->user?->name ?? 'Anggota');
                        @endphp
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $recName }}</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $rec->started_at ? ('Mulai ' . $rec->started_at->diffForHumans()) : 'Belum dimulai' }}
                                </p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold shrink-0 {{ $recStatus['class'] }}">
                                {{ $recStatus['label'] }}
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">Belum ada penerima terdaftar.</p>
                    @endforelse
                </div>

                @if ($assignment->submissions->isNotEmpty())
                    <div class="pt-3 border-t border-slate-100 space-y-2.5">
                        <h3 class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Riwayat Pengumpulan ({{ $assignment->submissions->count() }})</h3>
                        @foreach ($assignment->submissions->sortByDesc('created_at')->take(3) as $sub)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-bold text-slate-900">V{{ $sub->version }} &bull; {{ $sub->submitter?->name ?? 'Anggota' }}</span>
                                    @if ($sub->score !== null)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">Skor {{ (int) $sub->score }}</span>
                                    @endif
                                </div>
                                @if ($sub->notes)
                                    <p class="text-slate-600 line-clamp-2">{{ $sub->notes }}</p>
                                @endif
                                @if ($sub->files->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5 pt-1">
                                        @foreach ($sub->files as $sf)
                                            <a href="{{ route('submissions.files.download', $sf) }}"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-blue-700 hover:bg-blue-50 transition">
                                                <span>📎 {{ $sf->file_name }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 2. Activity & Diskusi -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900">Activity &amp; Diskusi</h2>

                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-1">
                    <p class="text-slate-700 leading-relaxed">
                        <strong class="text-slate-900">{{ $assignment->creator?->name ?? 'Administrator' }}</strong> membuat tugas <strong>"{{ $assignment->title }}"</strong>
                    </p>
                    <span class="text-[11px] text-slate-400 block">{{ $assignment->created_at?->format('d M Y, H:i') }}</span>
                </div>

                <div class="space-y-3 max-h-72 overflow-y-auto pr-1" data-lenis-prevent>
                    @forelse ($assignment->comments->sortBy('created_at') as $comment)
                        @php $isMe = (int) $comment->user_id === (int) auth()->id(); @endphp
                        <div class="p-3.5 rounded-2xl border text-xs space-y-1 {{ $isMe ? 'bg-blue-50/70 border-blue-200/80' : 'bg-slate-50 border-slate-200/80' }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-bold text-slate-900">{{ $isMe ? 'Anda' : ($comment->user?->name ?? 'Pengguna') }}</span>
                                <span class="text-[10px] text-slate-400">{{ $comment->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $comment->message }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-3">Belum ada komentar diskusi.</p>
                    @endforelse
                </div>

                <form action="{{ route('coordinator.assignments.comment', $assignment) }}" method="POST" class="flex items-center gap-2 pt-2 border-t border-slate-100">
                    @csrf
                    <input type="text" name="message" required placeholder="Tulis arahan atau balasan untuk anggota..."
                           class="flex-1 px-3.5 py-2.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shrink-0">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

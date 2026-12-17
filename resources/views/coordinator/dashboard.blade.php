@extends('layouts.coordinator')

@section('title', 'Koordinator Dashboard - Manajemen & Pemeriksaan Tugas Cakupan')
@section('breadcrumb', 'Antrean Pemeriksaan & Tugas')

@section('content')
<div class="space-y-8">
    <!-- Header Title and Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Antrean Pemeriksaan Tugas</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih kiriman tugas di sebelah kiri, lalu berikan nilai, catatan, dan keputusan di panel kanan.</p>
        </div>

        <a href="{{ route('coordinator.tasks.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-blue-600 text-white shadow-md shadow-blue-500/20 hover:bg-blue-700 transition shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Buat Tugas Baru</span>
        </a>
    </div>

    <!-- 4 Real Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Tugas Dalam Cakupan</span>
                <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalScopeTasks) }} <span class="text-sm font-semibold text-slate-500">Tugas</span></div>
                <div class="text-xs text-blue-600 font-bold mt-2">
                    <span>Unit kerja cakupan Anda</span>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Menunggu Review</span>
                <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($pendingReviewCount) }} <span class="text-sm font-semibold text-slate-500">Pengumpulan</span></div>
                <div class="text-xs text-amber-600 font-bold mt-2">
                    <span>Prioritas verifikasi hari ini</span>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Memerlukan Revisi</span>
                <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($revisionCount) }} <span class="text-sm font-semibold text-slate-500">Setoran</span></div>
                <div class="text-xs text-rose-600 font-bold mt-2">
                    <span>Menunggu perbaikan anggota</span>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between text-xs font-bold text-slate-500">
                <span>Tugas Selesai</span>
                <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($approvedCount) }} <span class="text-sm font-semibold text-slate-500">Disetujui</span></div>
                <div class="text-xs text-emerald-600 font-bold mt-2">
                    <span>{{ $approvalRate }}% tingkat kelulusan review</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Equal-Height Columns (Submissions Queue Left + Review Panel Right — Zero Void, Zero Duplication) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 lg:items-stretch">
        
        <!-- Left Column (7 cols): Submissions Queue -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
            <!-- Filters Tab -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
                <div class="flex flex-wrap items-center gap-1.5 text-xs font-bold">
                    <a href="{{ route('coordinator.dashboard', array_filter(['status' => 'all', 'search' => $search])) }}" class="px-3 py-1.5 rounded-lg transition {{ $statusFilter === 'all' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        Semua
                    </a>
                    <a href="{{ route('coordinator.dashboard', array_filter(['status' => 'pending_review', 'search' => $search])) }}" class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition {{ $statusFilter === 'pending_review' ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>Menunggu Pemeriksaan</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'pending_review' ? 'bg-white/20 text-white' : 'bg-amber-100 text-amber-800' }}">{{ $pendingReviewCount }}</span>
                    </a>
                    <a href="{{ route('coordinator.dashboard', array_filter(['status' => 'revision_required', 'search' => $search])) }}" class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition {{ $statusFilter === 'revision_required' ? 'bg-rose-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>Perlu Revisi</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'revision_required' ? 'bg-white/20 text-white' : 'bg-rose-100 text-rose-800' }}">{{ $revisionCount }}</span>
                    </a>
                    <a href="{{ route('coordinator.dashboard', array_filter(['status' => 'approved', 'search' => $search])) }}" class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition {{ $statusFilter === 'approved' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100' }}">
                        <span>Disetujui</span>
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'approved' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $approvedCount }}</span>
                    </a>
                </div>

                @if ($search !== '')
                    <div class="text-xs text-slate-500 flex items-center gap-2">
                        <span>Pencarian: <strong class="text-slate-800">"{{ $search }}"</strong></span>
                        <a href="{{ route('coordinator.dashboard', ['status' => $statusFilter]) }}" class="text-blue-600 hover:underline font-semibold">Reset</a>
                    </div>
                @endif
            </div>

            <!-- Submissions Table -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <th class="py-3 px-2">Judul Tugas</th>
                            <th class="py-3 px-2">Anggota / Kelompok</th>
                            <th class="py-3 px-2">Tgl Pengumpulan</th>
                            <th class="py-3 px-2">Lampiran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse ($submissions as $sub)
                            @php
                                $isSelected = $selectedSubmission && $selectedSubmission->id === $sub->id;
                            @endphp
                            <tr onclick="window.location='{{ route('coordinator.dashboard', array_filter(['status' => $statusFilter, 'search' => $search, 'selected_id' => $sub->id])) }}'"
                                class="cursor-pointer transition {{ $isSelected ? 'bg-blue-50/70 border-l-4 border-blue-600' : 'hover:bg-slate-50' }}">
                                
                                <td class="py-3.5 px-2">
                                    <span class="font-bold text-slate-900 block leading-tight">{{ $sub->assignment?->title ?? '-' }}</span>
                                    <div class="flex items-center gap-1.5 mt-1">
                                        @if ($sub->assignment?->scope_tag)
                                            <span class="text-[10px] text-slate-400">{{ $sub->assignment?->scope_tag }}</span>
                                        @endif
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-mono text-[9px] font-bold">v{{ $sub->version }}</span>
                                    </div>
                                </td>

                                <td class="py-3.5 px-2">
                                    <div class="flex items-center gap-2">
                                        <div class="w-6 h-6 rounded-md bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-[10px] shrink-0">
                                            {{ $sub->submitter?->initials() ?? '??' }}
                                        </div>
                                        <div>
                                            <span class="font-bold text-slate-800 block">
                                                {{ $sub->recipient?->group ? $sub->recipient->group->name : ($sub->submitter?->name ?? '-') }}
                                            </span>
                                            <span class="text-[10px] text-slate-400 block">
                                                {{ $sub->recipient?->group ? ($sub->submitter?->name . ' (Lead)') : 'Tugas Individu' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-2 text-slate-500 font-medium whitespace-nowrap">
                                    {{ $sub->submitted_at ? $sub->submitted_at->format('d M Y, H:i') : '-' }}
                                </td>

                                <td class="py-3.5 px-2">
                                    @if ($sub->files->isNotEmpty())
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 max-w-[140px] truncate" title="{{ $sub->files->first()->file_name }}">
                                            📄 {{ $sub->files->first()->file_name }}
                                        </span>
                                    @elseif ($sub->link_url)
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            🔗 Tautan Eksternal
                                        </span>
                                    @else
                                        <span class="text-slate-400 italic text-[11px]">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-400">
                                    Tidak ada pengumpulan tugas yang cocok dengan filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            </div>

            <!-- Pagination -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-slate-400">
                <span>Menampilkan {{ $submissions->firstItem() ?? 0 }} - {{ $submissions->lastItem() ?? 0 }} dari {{ $submissions->total() }} pengumpulan</span>
                <div>{{ $submissions->links() }}</div>
            </div>
        </div>

        <!-- Right Review Panel (5 cols, aligned height) -->
        <div class="lg:col-span-5 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm relative">
            @if ($selectedSubmission)
                @php
                    $defaultCriteria = [
                        'Format sesuai template operasional',
                        'Lampiran log verifikasi teknis lengkap',
                        'Metrik performa dan kelengkapan telah diuji',
                    ];
                    $savedChecklist = collect($selectedSubmission->criteria_checklist ?? [])->keyBy('label');
                    $initialDecision = old('decision', $selectedSubmission->status === 'revision_required' ? 'revision' : 'approve');
                @endphp
                <form action="{{ route('coordinator.submissions.review', $selectedSubmission) }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <!-- Drawer Title Header -->
                    <div class="pb-4 border-b border-slate-100">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 text-xs font-bold text-amber-600">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>DRAWER PEMERIKSAAN (v{{ $selectedSubmission->version }})</span>
                            </div>
                            @if ($selectedSubmission->status === 'approved')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @elseif ($selectedSubmission->status === 'revision_required')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Perlu Revisi</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Menunggu Review</span>
                            @endif
                        </div>
                        <h3 class="text-base font-extrabold text-slate-900 mt-1.5 leading-snug">
                            {{ $selectedSubmission->assignment?->title ?? '-' }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $selectedSubmission->recipient?->group ? $selectedSubmission->recipient->group->name . ' • ' : '' }}{{ $selectedSubmission->submitter?->name ?? '-' }}
                        </p>
                    </div>

                    <!-- Member Submission Notes -->
                    @if ($selectedSubmission->notes)
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs text-slate-700 space-y-1">
                            <span class="font-bold text-[10px] uppercase tracking-wider text-slate-500 block">Catatan Pengumpulan Anggota</span>
                            <p class="leading-relaxed">{{ $selectedSubmission->notes }}</p>
                        </div>
                    @endif

                    <!-- File Attachment Cards -->
                    @if ($selectedSubmission->files->isNotEmpty())
                        <div class="space-y-2">
                            @foreach ($selectedSubmission->files as $file)
                                @php
                                    $ext = strtoupper(pathinfo($file->file_name, PATHINFO_EXTENSION) ?: 'FILE');
                                    $sizeLabel = $file->file_size >= 1048576
                                        ? round($file->file_size / 1048576, 2) . ' MB'
                                        : max(1, round($file->file_size / 1024, 1)) . ' KB';
                                @endphp
                                <div class="p-3.5 rounded-2xl bg-rose-50/60 border border-rose-200/80 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center font-bold text-[11px] shrink-0">
                                            {{ $ext }}
                                        </div>
                                        <div class="min-w-0">
                                            <span class="text-xs font-bold text-slate-900 block truncate">{{ $file->file_name }}</span>
                                            <span class="text-[10px] text-slate-400 block">{{ $sizeLabel }} &bull; Diunggah {{ $selectedSubmission->submitted_at ? $selectedSubmission->submitted_at->format('d M, H:i') : '-' }}</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('submissions.files.download', $file) }}" class="p-2 text-rose-600 hover:bg-rose-100 rounded-lg transition shrink-0" title="Unduh Berkas">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- External Link Card -->
                    @if ($selectedSubmission->link_url)
                        <div class="p-3.5 rounded-2xl bg-blue-50/60 border border-blue-200/80 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 block">Tautan Hasil Pekerjaan</span>
                                <a href="{{ $selectedSubmission->link_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-blue-600 hover:underline block truncate mt-0.5">
                                    {{ $selectedSubmission->link_url }}
                                </a>
                            </div>
                            <a href="{{ $selectedSubmission->link_url }}" target="_blank" rel="noopener noreferrer" class="px-2.5 py-1.5 rounded-lg bg-blue-600 text-white text-[11px] font-bold hover:bg-blue-700 transition shrink-0">
                                Buka &nearr;
                            </a>
                        </div>
                    @endif

                    <!-- Checklist Kriteria Kelayakan Cakupan -->
                    <div class="space-y-2.5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kriteria Kelayakan Cakupan
                        </label>
                        <div class="space-y-2 text-xs text-slate-700">
                            @foreach ($defaultCriteria as $idx => $label)
                                @php
                                    $isChecked = $savedChecklist->has($label)
                                        ? (bool) $savedChecklist->get($label)['checked']
                                        : false;
                                @endphp
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input type="checkbox" name="criteria[{{ $idx }}][checked]" value="1" {{ $isChecked ? 'checked' : '' }} class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                    <input type="hidden" name="criteria[{{ $idx }}][label]" value="{{ $label }}">
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Skor Evaluasi (0 - 100) -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="score" class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Skor Evaluasi (0 - 100)
                            </label>
                            <span class="text-[10px] text-slate-400">Standar kelulusan: 75</span>
                        </div>
                        <input type="number" name="score" id="score" min="0" max="100" step="1"
                            value="{{ old('score', $selectedSubmission->score !== null ? (int) $selectedSubmission->score : '') }}"
                            placeholder="Contoh: 90"
                            class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl font-bold focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    </div>

                    <!-- Catatan Review & Umpan Balik -->
                    <div>
                        <label for="review_notes" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Catatan Review &amp; Umpan Balik
                        </label>
                        <textarea name="review_notes" id="review_notes" rows="3" placeholder="Tuliskan umpan balik evaluasi atau alasan revisi (wajib jika meminta revisi)..."
                            class="w-full p-3 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition leading-relaxed">{{ old('review_notes', $selectedSubmission->review_notes ?? '') }}</textarea>
                        @error('review_notes') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Keputusan Verifikasi Radio (Setujui vs Minta Revisi) -->
                    <div class="space-y-2" x-data="{ dec: {{ \Illuminate\Support\Js::from($initialDecision) }} }">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Keputusan Verifikasi
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <label :class="dec === 'approve' ? 'border-emerald-500 bg-emerald-50/50 text-emerald-800' : 'border-slate-200 text-slate-600'"
                                class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 font-bold text-xs cursor-pointer transition">
                                <input type="radio" name="decision" value="approve" x-model="dec" class="text-emerald-600 focus:ring-emerald-500">
                                <span>&check; Setujui</span>
                            </label>

                            <label :class="dec === 'revision' ? 'border-rose-500 bg-rose-50/50 text-rose-800' : 'border-slate-200 text-slate-600'"
                                class="flex items-center justify-center gap-2 p-3 rounded-xl border-2 font-bold text-xs cursor-pointer transition">
                                <input type="radio" name="decision" value="revision" x-model="dec" class="text-rose-600 focus:ring-rose-500">
                                <span>&times; Minta Revisi</span>
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/25 flex items-center justify-center gap-2 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        <span>Kirim Hasil Pemeriksaan</span>
                    </button>

                    <!-- Footer note -->
                    <div class="text-center text-[10px] text-slate-400">
                        Pemeriksa: <span class="font-bold text-slate-700">{{ auth()->user()->name }}</span>
                    </div>
                </form>
            @else
                <div class="text-center py-16 text-slate-400 text-xs">
                    Pilih salah satu penugasan di sebelah kiri untuk melihat rincian dan melakukan verifikasi hasil.
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

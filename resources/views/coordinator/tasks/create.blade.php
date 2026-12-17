@extends('layouts.coordinator')

@section('title', 'Buat Penugasan Baru')
@section('breadcrumb', 'Buat Tugas Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('coordinator.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-2">
                &larr; Kembali ke Dashboard Koordinator
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Buat Penugasan Baru</h1>
            <p class="text-xs text-slate-500 mt-1">Distribusikan tugas operasional kepada anggota individu atau kelompok kerja dalam cakupan Anda.</p>
        </div>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200">
        <form action="{{ route('coordinator.tasks.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
              x-data="{ targetType: {{ \Illuminate\Support\Js::from(old('target_type', 'individual')) }} }">
            @csrf

            <!-- Judul Tugas & Scope Tag -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="title" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Judul Penugasan <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" required placeholder="Contoh: Audit Keamanan Gateway & Endpoints" value="{{ old('title') }}"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="scope_tag" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Cakupan / Tag Modul
                    </label>
                    <input type="text" name="scope_tag" id="scope_tag" placeholder="Contoh: Sprint Q3 - Cakupan D-4" value="{{ old('scope_tag') }}"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                </div>
            </div>

            <!-- Deskripsi & Petunjuk -->
            <div>
                <label for="description" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Deskripsi &amp; Instruksi Pengerjaan <span class="text-rose-500">*</span>
                </label>
                <textarea name="description" id="description" rows="4" required placeholder="Jelaskan kriteria hasil, langkah teknis, dan standar penyelesaian..."
                    class="w-full p-3.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition leading-relaxed">{{ old('description') }}</textarea>
                @error('description') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Interactive Checklist Builder (To-Do Subtasks) -->
            <div class="p-5 rounded-2xl bg-slate-50/90 border border-slate-200/90 space-y-3"
                 x-data="{
                     items: {{ \Illuminate\Support\Js::from(array_values(array_filter((array) old('checklists', [''])))) }}.length
                         ? {{ \Illuminate\Support\Js::from(array_values(array_filter((array) old('checklists', [''])))) }}
                         : [''],
                     addItem() { this.items.push(''); this.$nextTick(() => { const inputs = this.$el.querySelectorAll('input[name=\'checklists[]\']'); inputs[inputs.length - 1]?.focus(); }); },
                     removeItem(i) { if (this.items.length > 1) { this.items.splice(i, 1); } else { this.items[0] = ''; } }
                 }">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-indigo-100 text-indigo-600 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <label class="block text-xs font-extrabold text-slate-800 uppercase tracking-wider">
                                Daftar Checklist Pengerjaan (To-Do)
                            </label>
                            <p class="text-[11px] text-slate-500">Tambahkan poin-poin yang wajib dikerjakan dan bisa diceklis oleh penerima tugas.</p>
                        </div>
                    </div>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-[11px] transition shrink-0">
                        + Tambah Poin
                    </button>
                </div>

                <div class="space-y-2">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-full border-2 border-slate-300 shrink-0 flex items-center justify-center text-[10px] font-bold text-slate-400" x-text="index + 1"></span>
                            <input type="text" name="checklists[]" x-model="items[index]"
                                   @keydown.enter.prevent="addItem()"
                                   placeholder="Contoh: Ambil data dari branch development / Lengkapi tabel laporan..."
                                   class="flex-1 px-3.5 py-2 text-xs bg-white border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                            <button type="button" @click="removeItem(index)" title="Hapus poin"
                                    class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Departemen & Prioritas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="department_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Departemen Unit Kerja <span class="text-rose-500">*</span>
                    </label>
                    <select name="department_id" id="department_id" required class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                        @foreach ($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', auth()->user()->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="priority" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Tingkat Prioritas
                    </label>
                    <select name="priority" id="priority" class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Rendah (Low)</option>
                        <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Sedang (Medium)</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>Tinggi (High / Urgent)</option>
                    </select>
                </div>
            </div>

            <!-- Target Type: Individu vs Kelompok -->
            <div class="space-y-3">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                    Tipe Penerima Tugas <span class="text-rose-500">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label :class="targetType === 'individual' ? 'border-blue-600 bg-blue-50/50 text-blue-900 ring-2 ring-blue-500/20' : 'border-slate-200 text-slate-700'"
                        class="p-4 rounded-2xl border-2 flex items-center gap-3 cursor-pointer transition">
                        <input type="radio" name="target_type" value="individual" x-model="targetType" class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="text-xs font-bold block">Tugas Individu</span>
                            <span class="text-[11px] text-slate-500">Diberikan langsung kepada satu anggota</span>
                        </div>
                    </label>

                    <label :class="targetType === 'group' ? 'border-blue-600 bg-blue-50/50 text-blue-900 ring-2 ring-blue-500/20' : 'border-slate-200 text-slate-700'"
                        class="p-4 rounded-2xl border-2 flex items-center gap-3 cursor-pointer transition">
                        <input type="radio" name="target_type" value="group" x-model="targetType" class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="text-xs font-bold block">Tugas Kelompok</span>
                            <span class="text-[11px] text-slate-500">Diberikan ke tim kelompok kerja</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Recipient Selector Dropdown (mutually disabled so hidden select never overwrites submission) -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Pilih Target Penerima <span class="text-rose-500">*</span>
                </label>
                
                <div x-show="targetType === 'individual'">
                    <select name="recipient_id" :disabled="targetType !== 'individual'" required class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                        @forelse ($members as $m)
                            <option value="{{ $m->id }}" {{ old('recipient_id') == $m->id ? 'selected' : '' }}>{{ $m->name }} (NIP: {{ $m->nip ?? '-' }})</option>
                        @empty
                            <option value="" disabled selected>Belum ada anggota aktif di departemen ini</option>
                        @endforelse
                    </select>
                </div>

                <div x-show="targetType === 'group'" x-cloak>
                    <select name="recipient_id" :disabled="targetType !== 'group'" required class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                        @forelse ($groups as $g)
                            <option value="{{ $g->id }}" {{ old('recipient_id') == $g->id ? 'selected' : '' }}>{{ $g->name }} (Lead: {{ $g->leader?->name ?? 'Belum ada lead' }})</option>
                        @empty
                            <option value="" disabled selected>Belum ada kelompok kerja di departemen ini</option>
                        @endforelse
                    </select>
                </div>
                @error('recipient_id') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Tenggat Waktu & Berkas Panduan Opsional -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="due_date" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Batas Waktu / Tenggat
                    </label>
                    <input type="datetime-local" name="due_date" id="due_date" value="{{ old('due_date') }}"
                        class="w-full px-4 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                </div>

                <div>
                    <label for="attachment" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Lampiran Panduan / SOP (Opsional, Maks 20MB)
                    </label>
                    <input type="file" name="attachment" id="attachment" accept=".pdf,.docx,.zip,.png,.jpg,.jpeg"
                        class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                    @error('attachment') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('coordinator.dashboard') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-700 font-bold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/25 transition">
                    Distribusikan Penugasan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Departemen & Kelompok Kerja')
@section('breadcrumb', 'Departemen & Kelompok')

@section('content')
<div class="space-y-8" x-data="{ activeGroupTab: null }">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-2">
            &larr; Kembali ke Ringkasan Statistik
        </a>
        <h1 class="text-2xl font-extrabold text-slate-900">Departemen &amp; Kelompok Kerja</h1>
        <p class="text-xs text-slate-500 mt-1">Struktur organisasi instansi, unit kerja, dan tim kolaborasi lintas divisi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-start">
        <!-- Left: Departemen List & Form (sticky alongside tall group lists) -->
        <div class="lg:sticky lg:top-24 bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Daftar Departemen</h3>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                    {{ $departments->count() }} Unit Kerja
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($departments as $dept)
                    <div class="py-3 flex items-center justify-between text-xs">
                        <div>
                            <span class="font-bold text-slate-900 block">{{ $dept->name }}</span>
                            <span class="text-[11px] text-slate-400 font-mono">Kode: {{ $dept->code }} &bull; {{ $dept->users_count }} Anggota</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                            {{ $dept->assignments_count }} Tugas
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Add Department Form -->
            <form action="{{ route('admin.departments.store') }}" method="POST" class="pt-4 border-t border-slate-100 space-y-3">
                @csrf
                <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider">+ Tambah Departemen Baru</span>
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" name="name" required placeholder="Nama Departemen..." class="col-span-2 px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl">
                    <input type="text" name="code" required placeholder="Kode (e.g. IT-SEC)" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl">
                </div>
                <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition">
                    Simpan Departemen
                </button>
            </form>
        </div>

        <!-- Right: Kelompok Kerja List & Form & Member Management -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Kelompok Kerja (Teams)</h3>
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700">
                    {{ $groups->count() }} Kelompok
                </span>
            </div>

            <div class="divide-y divide-slate-100">
                @foreach ($groups as $group)
                    <div class="py-4 space-y-3">
                        <div class="flex items-start justify-between text-xs">
                            <div>
                                <span class="font-bold text-slate-900 block text-sm">{{ $group->name }}</span>
                                <span class="text-[11px] text-slate-400">
                                    Departemen: <strong class="text-slate-700">{{ $group->department->name }}</strong>
                                </span>
                                @if($group->leader)
                                    <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full bg-amber-50 text-amber-800 text-[10px] font-bold border border-amber-200">
                                        ⭐ Ketua / Lead: {{ $group->leader->name }}
                                    </span>
                                @else
                                    <span class="inline-block mt-1 text-[10px] text-slate-400 italic">Belum ada ketua</span>
                                @endif
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600">
                                {{ $group->members->count() }} Anggota
                            </span>
                        </div>

                        <!-- Members list badges -->
                        @if($group->members->isNotEmpty())
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @foreach($group->members as $member)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-medium {{ $group->leader_id === $member->id ? 'bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $member->name }}
                                        <form action="{{ route('admin.groups.members.destroy', [$group, $member]) }}" method="POST" class="inline" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Keluarkan ' . $member->name . ' dari kelompok?') }})">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-slate-400 hover:text-rose-600 font-bold ml-1 text-xs">&times;</button>
                                        </form>
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Add Member to Group Form -->
                        <form action="{{ route('admin.groups.members.store', $group) }}" method="POST" class="flex flex-wrap items-center gap-2 pt-2">
                            @csrf
                            <select name="user_id" required class="flex-1 min-w-[180px] px-2.5 py-1.5 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-1 focus:ring-indigo-500">
                                <option value="">+ Tambah Anggota...</option>
                                @foreach($availableUsers as $avail)
                                    @if(!$group->members->contains($avail->id))
                                        <option value="{{ $avail->id }}">{{ $avail->name }} ({{ $avail->nip ?? $avail->email }})</option>
                                    @endif
                                @endforeach
                            </select>
                            <label class="inline-flex items-center gap-1 text-[11px] text-slate-600">
                                <input type="checkbox" name="is_leader" value="1" class="rounded text-indigo-600 focus:ring-indigo-500 text-xs">
                                <span>Sebagai Ketua</span>
                            </label>
                            <button type="submit" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs rounded-xl transition">
                                Tambah
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            <!-- Add Group Form -->
            <form action="{{ route('admin.groups.store') }}" method="POST" class="pt-4 border-t border-slate-100 space-y-3">
                @csrf
                <span class="block text-xs font-bold text-slate-700 uppercase tracking-wider">+ Buat Kelompok Baru</span>
                <input type="text" name="name" required placeholder="Nama Kelompok Kerja (e.g. Kelompok Delta DevOps)" class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl">
                <select name="department_id" required class="w-full px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl">
                    <option value="">Pilih Departemen Naungan...</option>
                    @foreach ($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl transition">
                    Bentuk Kelompok Kerja
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

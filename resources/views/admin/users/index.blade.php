@extends('layouts.admin')

@section('title', 'Manajemen Pengguna & Otorisasi')
@section('breadcrumb', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6" x-data="{ showCreateModal: {{ $errors->hasAny(['name', 'email', 'nip', 'role', 'password']) ? 'true' : 'false' }}, rejectModal: false, rejectUrl: '', rejectName: '' }">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mb-2">
                &larr; Kembali ke Ringkasan Statistik
            </a>
            <h1 class="text-2xl font-extrabold text-slate-900">Manajemen Pengguna &amp; Otorisasi</h1>
            <p class="text-xs text-slate-500 mt-1">Daftar seluruh akun, validasi pendaftaran baru, dan pengaturan hak akses peran.</p>
        </div>
        <div>
            <button type="button" @click="showCreateModal = true" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm shadow-blue-500/20 flex items-center gap-2 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>Tambah Akun Baru</span>
            </button>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIP, email..."
                class="px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition w-full sm:w-64">
            
            <select name="status" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved (Aktif)</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif (Inactive)</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
            </select>

            <select name="role" class="px-3 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600">
                <option value="">Semua Peran</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="coordinator" {{ request('role') === 'coordinator' ? 'selected' : '' }}>Koordinator</option>
                <option value="member" {{ request('role') === 'member' ? 'selected' : '' }}>Member</option>
            </select>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl hover:bg-blue-700 transition">
                Filter
            </button>
            @if(request()->hasAny(['search', 'status', 'role']))
                <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 font-semibold">Reset</a>
            @endif
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="py-3 px-3">Pengguna</th>
                    <th class="py-3 px-3">NIP / ID</th>
                    <th class="py-3 px-3">Departemen</th>
                    <th class="py-3 px-3">Peran (Role)</th>
                    <th class="py-3 px-3">Status Akun</th>
                    <th class="py-3 px-3 text-right">Tindakan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $u)
                    <tr class="hover:bg-slate-50/70 transition">
                        <td class="py-3.5 px-3">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs shrink-0">
                                    {{ $u->initials() }}
                                </div>
                                <div>
                                    <span class="font-bold text-slate-900 block leading-tight">{{ $u->name }}</span>
                                    <span class="text-[11px] text-slate-400 block mt-0.5">{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-3 font-mono text-slate-700 whitespace-nowrap">
                            {{ $u->nip ?? '-' }}
                        </td>
                        <td class="py-3.5 px-3 text-slate-600">
                            {{ $u->department?->name ?? 'Semua Departemen' }}
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-700' : ($u->role === 'coordinator' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-700') }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="py-3.5 px-3 whitespace-nowrap">
                            @if ($u->status === 'approved')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                            @elseif ($u->status === 'pending')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Pending</span>
                            @elseif ($u->status === 'inactive')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-300">Nonaktif</span>
                            @elseif ($u->status === 'rejected')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Ditolak</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-3 text-right whitespace-nowrap">
                            @if ($u->status === 'pending')
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('admin.users.approve', $u) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[11px] transition">
                                            Setujui
                                        </button>
                                    </form>
                                    <button type="button"
                                        @click="rejectModal = true; rejectUrl = {{ \Illuminate\Support\Js::from(route('admin.users.reject', $u)) }}; rejectName = {{ \Illuminate\Support\Js::from($u->name) }}"
                                        class="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold text-[11px] transition">
                                        Tolak
                                    </button>
                                </div>
                            @elseif ($u->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle-status', $u) }}" method="POST" class="inline-block"
                                      onsubmit="return confirm({{ \Illuminate\Support\Js::from('Apakah Anda yakin ingin ' . ($u->status === 'approved' ? 'menonaktifkan' : 'mengaktifkan kembali') . ' akun ' . $u->name . '?') }})">
                                    @csrf
                                    @if ($u->status === 'approved')
                                        <button type="submit" class="px-2.5 py-1 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 border border-slate-200 hover:border-rose-200 rounded-lg font-bold text-[11px] transition">
                                            Nonaktifkan
                                        </button>
                                    @elseif ($u->status === 'inactive' || $u->status === 'rejected')
                                        <button type="submit" class="px-2.5 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 rounded-lg font-bold text-[11px] transition">
                                            Aktifkan
                                        </button>
                                    @endif
                                </form>
                            @else
                                <span class="text-slate-400 font-mono text-[11px]">(Akun Anda)</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-slate-400">
                            Tidak ada data pengguna yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if ($users->hasPages())
            <div class="pt-4 mt-4 border-t border-slate-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Create User Modal -->
    <div x-show="showCreateModal" x-cloak @keydown.escape.window="showCreateModal = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="showCreateModal = false" class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Buat Akun Baru</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Tambah Administrator, Koordinator, atau Member baru secara langsung.</p>
                </div>
                <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap..." class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    @error('name') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="user@nexora.co.id" class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                        @error('email') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">NIP / Nomor Induk</label>
                        <input type="text" name="nip" value="{{ old('nip') }}" placeholder="19900101-001" class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                        @error('nip') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Peran (Role) *</label>
                        <select name="role" required class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                            <option value="member" {{ old('role') === 'member' ? 'selected' : '' }}>Member (Anggota)</option>
                            <option value="coordinator" {{ old('role') === 'coordinator' ? 'selected' : '' }}>Koordinator (Pengawas/Guru)</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Pimpinan)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Departemen / Unit Kerja</label>
                        <select name="department_id" class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 transition">
                            <option value="">-- Tanpa Departemen Khusus --</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }} ({{ $dept->code }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Default *</label>
                    <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter..." class="w-full px-3.5 py-2 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-blue-600 focus:outline-none transition">
                    @error('password') <p class="text-[11px] text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showCreateModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">Simpan &amp; Aktifkan Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reject Reason Modal -->
    <div x-show="rejectModal" x-cloak @keydown.escape.window="rejectModal = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tolak Permohonan Akun</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pemohon: <strong class="text-slate-800" x-text="rejectName"></strong></p>
                </div>
                <button type="button" @click="rejectModal = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>
            <form :action="rejectUrl" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Penolakan *</label>
                    <textarea name="rejection_reason" rows="3" required maxlength="255"
                        class="w-full p-3 text-xs bg-slate-50 border border-slate-300 rounded-xl focus:bg-white focus:ring-2 focus:ring-rose-500 focus:outline-none transition">Data tidak sesuai kriteria instansi.</textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-sm transition">Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

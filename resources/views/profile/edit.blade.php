@php
    $user = auth()->user();
    $roleLayout = $user->isAdmin()
        ? 'layouts.admin'
        : ($user->isCoordinator() ? 'layouts.coordinator' : 'layouts.member');

    $roleLabel = $user->isAdmin()
        ? 'Administrator'
        : ($user->isCoordinator() ? 'Koordinator' : 'Anggota (Member)');

    $roleBadgeClass = $user->isAdmin()
        ? 'bg-purple-500/20 text-purple-200 border-purple-400/30'
        : ($user->isCoordinator() ? 'bg-blue-500/20 text-blue-200 border-blue-400/30' : 'bg-sky-500/20 text-sky-200 border-sky-400/30');

    $dashboardRoute = $user->isAdmin()
        ? route('admin.dashboard')
        : ($user->isCoordinator() ? route('coordinator.dashboard') : route('member.dashboard'));

    $currentAvatarUrl = $user->avatarUrl();
@endphp

@extends($roleLayout)

@section('title', 'Pengaturan Profil Akun')
@section('breadcrumb', 'Pengaturan Profil')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ $dashboardRoute }}" class="text-xs font-bold text-blue-600 hover:underline inline-flex items-center gap-1 mb-1.5">
                &larr; Kembali ke Dashboard {{ $roleLabel }}
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Pengaturan Profil &amp; Keamanan Akun</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Kelola foto profil, informasi identitas, kata sandi, dan keamanan akun NEXORA Anda.</p>
        </div>
    </div>

    <!-- Balanced 2-Column Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <!-- Left Column: Sticky Profile Identity & Photo Manager Card (4 cols) -->
        <div class="lg:col-span-4 lg:sticky lg:top-24 bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden"
             x-data="{
                 previewUrl: {{ \Illuminate\Support\Js::from($currentAvatarUrl) }},
                 hasNewFile: false,
                 fileName: '',
                 onFileChange(e) {
                     const file = e.target.files[0];
                     if (!file) return;
                     this.fileName = file.name;
                     this.hasNewFile = true;
                     this.previewUrl = URL.createObjectURL(file);
                 },
                 cancelPreview() {
                     this.hasNewFile = false;
                     this.fileName = '';
                     this.previewUrl = {{ \Illuminate\Support\Js::from($currentAvatarUrl) }};
                     if (this.$refs.avatarInput) this.$refs.avatarInput.value = '';
                 }
             }">
            <!-- Dark Navy Header Banner -->
            <div class="bg-gradient-to-br from-[#0F172A] via-slate-900 to-blue-950 p-6 text-white relative">
                <div class="flex items-center gap-4">
                    <!-- Avatar Display / Live Preview -->
                    <div class="relative shrink-0 group">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="{{ $user->name }}"
                                 class="w-20 h-20 rounded-2xl object-cover shadow-lg shadow-slate-950/40 ring-4 ring-white/15 bg-slate-800">
                        </template>
                        <template x-if="!previewUrl">
                            <div class="w-20 h-20 rounded-2xl bg-blue-600 text-white font-extrabold text-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 ring-4 ring-white/15">
                                {{ $user->initials() }}
                            </div>
                        </template>

                        <!-- Quick Camera Badge -->
                        <button type="button" @click="$refs.avatarInput.click()" title="Pilih foto profil baru"
                                class="absolute -bottom-1.5 -right-1.5 w-7 h-7 rounded-xl bg-blue-600 hover:bg-blue-500 text-white flex items-center justify-center shadow-md ring-2 ring-slate-900 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </button>
                    </div>

                    <div class="min-w-0">
                        <h2 class="text-base font-extrabold text-white truncate">{{ $user->name }}</h2>
                        <p class="text-xs text-slate-300 truncate mt-0.5">{{ $user->email }}</p>
                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $roleBadgeClass }}">
                                {{ $roleLabel }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Photo Upload & Delete Controls -->
            <div class="px-6 pt-5 pb-4 bg-slate-50/70 border-b border-slate-100 space-y-3">
                <form action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="space-y-2.5">
                    @csrf
                    <input type="file" name="avatar" x-ref="avatarInput" accept="image/jpeg,image/png,image/webp" class="hidden" @change="onFileChange($event)">

                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" @click="$refs.avatarInput.click()"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-white hover:bg-blue-50 text-slate-800 hover:text-blue-700 border border-slate-200 hover:border-blue-300 font-bold text-xs shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>{{ $currentAvatarUrl ? 'Ubah Foto' : 'Unggah Foto' }}</span>
                        </button>

                        @if ($currentAvatarUrl)
                            <button type="button"
                                    @click="if (confirm('Hapus foto profil Anda dan kembali ke inisial?')) $refs.deleteAvatarForm.submit()"
                                    class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Hapus</span>
                            </button>
                        @endif
                    </div>

                    <!-- Confirmation bar when new photo selected -->
                    <div x-show="hasNewFile" x-cloak class="p-3 rounded-xl bg-blue-50 border border-blue-200 space-y-2">
                        <p class="text-[11px] font-semibold text-blue-900 truncate" x-text="'Foto dipilih: ' + fileName"></p>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="flex-1 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition">
                                Simpan Foto Profil
                            </button>
                            <button type="button" @click="cancelPreview()" class="px-3 py-2 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-slate-900 font-bold text-xs transition">
                                Batal
                            </button>
                        </div>
                    </div>

                    @error('avatar')
                        <p class="text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror

                    <p class="text-[11px] text-slate-400">Format JPG, PNG, atau WEBP &bull; Maksimal 2 MB.</p>
                </form>

                @if ($currentAvatarUrl)
                    <form x-ref="deleteAvatarForm" action="{{ route('profile.avatar.destroy') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif
            </div>

            <!-- Identity Details List -->
            <div class="p-6 space-y-4 text-xs">
                <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                    <span class="text-slate-400 font-semibold">NIP / ID Anggota</span>
                    <span class="font-mono font-bold text-slate-800">{{ $user->nip ?? '-' }}</span>
                </div>

                <div class="flex items-center justify-between py-2.5 border-b border-slate-100 gap-3">
                    <span class="text-slate-400 font-semibold shrink-0">Unit / Departemen</span>
                    <span class="font-bold text-slate-800 text-right">{{ $user->department?->name ?? ($user->isAdmin() ? 'Seluruh Instansi' : '-') }}</span>
                </div>

                <div class="flex items-center justify-between py-2.5 border-b border-slate-100">
                    <span class="text-slate-400 font-semibold">No. Telepon</span>
                    <span class="font-bold text-slate-800">{{ $user->phone ?: 'Belum diisi' }}</span>
                </div>

                <div class="flex items-center justify-between py-2.5">
                    <span class="text-slate-400 font-semibold">Terdaftar Sejak</span>
                    <span class="font-bold text-slate-800">{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</span>
                </div>

                <div class="p-3.5 rounded-2xl bg-blue-50/70 border border-blue-200/80 text-[11px] text-blue-900 leading-relaxed">
                    <strong class="block text-blue-800 mb-0.5">Catatan Keamanan</strong>
                    Perubahan NIP, peran akun, atau perpindahan departemen hanya dapat dilakukan melalui Administrator sistem.
                </div>
            </div>
        </div>

        <!-- Right Column: Profile Forms Stack (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200/90 shadow-sm">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-slate-200/90 shadow-sm">
                @include('profile.partials.update-password-form')
            </div>

            <div class="p-6 sm:p-8 bg-white rounded-3xl border border-rose-200/80 shadow-sm">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</div>
@endsection

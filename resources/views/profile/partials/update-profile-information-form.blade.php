<section>
    <header class="pb-5 border-b border-slate-100">
        <h2 class="text-base font-extrabold text-slate-900">
            Informasi Profil
        </h2>
        <p class="mt-1 text-xs text-slate-500">
            Perbarui nama lengkap, alamat email, dan nomor telepon yang terhubung dengan akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <x-text-input id="name" name="name" type="text" class="block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
            </div>

            <div>
                <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <x-text-input id="email" name="email" type="email" class="block w-full" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-1.5" :messages="$errors->get('email')" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Nomor Telepon / WhatsApp
                </label>
                <x-text-input id="phone" name="phone" type="text" class="block w-full" :value="old('phone', $user->phone)" placeholder="Contoh: 081234567890" autocomplete="tel" />
                <x-input-error class="mt-1.5" :messages="$errors->get('phone')" />
            </div>

            <div>
                <label for="nip_readonly" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    NIP / Nomor Induk (Terkunci)
                </label>
                <x-text-input id="nip_readonly" type="text" class="block w-full font-mono" :value="$user->nip ?? '-'" disabled />
            </div>
        </div>

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                <p>
                    Alamat email Anda belum diverifikasi.
                    <button form="send-verification" class="underline font-bold text-amber-800 hover:text-amber-950 ml-1">
                        Kirim ulang tautan verifikasi
                    </button>
                </p>

                @if (session('status') === 'verification-link-sent')
                    <p class="mt-1.5 font-semibold text-emerald-700">
                        Tautan verifikasi baru telah dikirim ke alamat email Anda.
                    </p>
                @endif
            </div>
        @endif

        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <div>
                @if (session('status') === 'profile-updated')
                    <span
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg"
                    >
                        &check; Perubahan profil berhasil disimpan.
                    </span>
                @endif
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-500/20 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</section>

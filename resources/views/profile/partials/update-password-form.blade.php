<section x-data="{ showPwd: false }">
    <header class="pb-5 border-b border-slate-100 flex items-start justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-slate-900">
                Perbarui Kata Sandi
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Gunakan kombinasi kata sandi minimal 8 karakter yang unik dan sulit ditebak untuk menjaga keamanan akun Anda.
            </p>
        </div>
        <button type="button" @click="showPwd = !showPwd" class="text-[11px] font-bold text-blue-600 hover:text-blue-700 shrink-0 px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 transition">
            <span x-text="showPwd ? 'Sembunyikan' : 'Tampilkan Sandi'"></span>
        </button>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
            </label>
            <input id="update_password_current_password" name="current_password" :type="showPwd ? 'text' : 'password'" autocomplete="current-password" placeholder="Masukkan kata sandi lama..."
                class="block w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none transition shadow-sm" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label for="update_password_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <input id="update_password_password" name="password" :type="showPwd ? 'text' : 'password'" autocomplete="new-password" placeholder="Minimal 8 karakter..."
                    class="block w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none transition shadow-sm" />
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
            </div>

            <div>
                <label for="update_password_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                    Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
                </label>
                <input id="update_password_password_confirmation" name="password_confirmation" :type="showPwd ? 'text' : 'password'" autocomplete="new-password" placeholder="Ulangi kata sandi baru..."
                    class="block w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-xl text-slate-900 focus:bg-white focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20 focus:outline-none transition shadow-sm" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
            </div>
        </div>

        <div class="flex items-center justify-between pt-4 border-t border-slate-100">
            <div>
                @if (session('status') === 'password-updated')
                    <span
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 3000)"
                        class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-lg"
                    >
                        &check; Kata sandi berhasil diperbarui.
                    </span>
                @endif
            </div>

            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition">
                Perbarui Kata Sandi
            </button>
        </div>
    </form>
</section>

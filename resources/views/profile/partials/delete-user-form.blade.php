<section class="space-y-5" x-data="{ confirmDelete: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header class="pb-4 border-b border-rose-100">
        <h2 class="text-base font-extrabold text-rose-700">
            Hapus Akun
        </h2>
        <p class="mt-1 text-xs text-slate-600 leading-relaxed">
            Setelah akun Anda dihapus, akses Anda ke sistem NEXORA akan segera dinonaktifkan. Pastikan Anda telah mencadangkan data penting sebelum melanjutkan.
        </p>
    </header>

    <div class="flex items-center justify-end">
        <button type="button" @click="confirmDelete = true"
            class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm shadow-rose-500/20 transition">
            Hapus Akun Saya
        </button>
    </div>

    <!-- Confirmation Modal -->
    <div x-show="confirmDelete" x-cloak @keydown.escape.window="confirmDelete = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div @click.away="confirmDelete = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Konfirmasi Penghapusan Akun</h3>
                <button type="button" @click="confirmDelete = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">&times;</button>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <p class="text-xs text-slate-600 leading-relaxed">
                    Apakah Anda yakin ingin menghapus akun ini? Masukkan kata sandi Anda saat ini untuk mengonfirmasi penghapusan akun secara permanen.
                </p>

                <div>
                    <label for="delete_account_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Kata Sandi Konfirmasi <span class="text-rose-500">*</span>
                    </label>
                    <x-text-input
                        id="delete_account_password"
                        name="password"
                        type="password"
                        class="block w-full"
                        placeholder="Masukkan kata sandi Anda..."
                        required
                    />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="confirmDelete = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs shadow-sm transition">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

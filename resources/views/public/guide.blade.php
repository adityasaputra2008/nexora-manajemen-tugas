@extends('layouts.nexora')

@section('title', 'Panduan Penggunaan Sistem - NEXORA')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-[#F5F6F8]" x-data="{ roleGuide: 'member' }">
    <!-- Navbar -->
    <header class="w-full border-b border-slate-200/80 bg-white/90 backdrop-blur sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="{{ asset('images/nexora-wordmark.png?v=2') }}" alt="NEXORA - Manage Tasks. Achieve More." class="h-9 sm:h-10 w-auto object-contain">
                </a>

                <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                    <a href="{{ route('public.about') }}" class="hover:text-blue-600 transition">Tentang NEXORA</a>
                    <a href="{{ route('public.solutions') }}" class="hover:text-blue-600 transition">Solusi</a>
                    <a href="{{ route('public.features') }}" class="hover:text-blue-600 transition">Fitur</a>
                    <a href="{{ route('public.guide') }}" class="text-blue-600 font-bold">Panduan</a>
                </nav>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('registration.status') }}" class="hidden sm:inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    Status Pendaftaran
                </a>
                <a href="{{ route('home') }}" class="px-4 py-2 bg-blue-600 text-white font-bold text-xs rounded-xl shadow-sm hover:bg-blue-700 transition">
                    Akses Portal
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-12 flex-grow w-full space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                <span>Standard Operating Procedure (SOP)</span>
            </div>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight">
                Panduan Operasional <span class="text-blue-600">NEXORA</span>
            </h1>
            <p class="text-base text-slate-600 leading-relaxed">
                Panduan langkah-demi-langkah bagi Anggota, Koordinator, dan Administrator untuk memaksimalkan efisiensi kerja sistem.
            </p>
        </div>

        <!-- Role Selector Tab -->
        <div class="flex justify-center">
            <div class="p-1.5 bg-slate-200/80 rounded-2xl flex items-center gap-1 text-xs font-bold shadow-inner">
                <button type="button" @click="roleGuide = 'member'" :class="roleGuide === 'member' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-6 py-2.5 rounded-xl transition">
                    Panduan Anggota / Member
                </button>
                <button type="button" @click="roleGuide = 'coordinator'" :class="roleGuide === 'coordinator' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-6 py-2.5 rounded-xl transition">
                    Panduan Koordinator
                </button>
                <button type="button" @click="roleGuide = 'admin'" :class="roleGuide === 'admin' ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900'" class="px-6 py-2.5 rounded-xl transition">
                    Panduan Administrator
                </button>
            </div>
        </div>

        <!-- GUIDE 1: MEMBER -->
        <div x-show="roleGuide === 'member'" x-transition class="space-y-6">
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs">
                        MB
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Alur Kerja Anggota (Member Workspace)</h3>
                        <p class="text-xs text-slate-500">Mulai dari pendaftaran akun, pengerjaan, hingga penyelesaian revisi</p>
                    </div>
                </div>

                <div class="space-y-6 text-xs text-slate-600">
                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">1</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Registrasi &amp; Approval Akun</h4>
                            <p class="mt-1 leading-relaxed">Buka halaman beranda, pilih tab <em>Daftar Member Baru</em>, isi NIP dan unit kerja Anda. Setelah mendaftar, akun Anda berstatus <code>PENDING</code> menunggu verifikasi Administrator. Anda dapat melacak status verifikasi melalui fitur <em>Pengecekan Cepat Status Registrasi NIP</em>.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">2</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Melihat Penugasan Aktif</h4>
                            <p class="mt-1 leading-relaxed">Setelah login, buka dashboard Member. Perhatikan banner peringatan tenggat waktu jika ada tugas dengan tenggat kurang dari 48 jam. Klik tombol <em>Mulai Pengerjaan</em> pada kartu tugas baru untuk memperbarui status pengerjaan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">3</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Mengunggah Laporan / Berkas Tugas</h4>
                            <p class="mt-1 leading-relaxed">Pilih tugas yang ingin disetorkan. Pada panel sebelah kanan, seret berkas laporan (.pdf, .docx, atau .zip dengan ukuran maksimal 20MB), tuliskan ringkasan hasil pada kolom catatan, lalu klik <em>Kirim Pengumpulan Tugas</em>.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">4</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Menanggapi Permintaan Revisi</h4>
                            <p class="mt-1 leading-relaxed">Jika koordinator meminta perbaikan, kartu tugas akan berlabel <code>Perlu Revisi</code> disertai catatan evaluasi. Perbaiki berkas sesuai catatan, lalu unggah versi baru pada panel pengumpulan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GUIDE 2: COORDINATOR -->
        <div x-show="roleGuide === 'coordinator'" x-transition style="display: none;" class="space-y-6">
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 font-bold flex items-center justify-center text-xs">
                        KD
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Alur Kerja Koordinator (Operations Lead)</h3>
                        <p class="text-xs text-slate-500">Mulai dari pembuatan instruksi tugas, evaluasi berkas, hingga pemberian skor</p>
                    </div>
                </div>

                <div class="space-y-6 text-xs text-slate-600">
                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">1</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Membuat Penugasan Baru</h4>
                            <p class="mt-1 leading-relaxed">Klik tombol <em>+ Buat Tugas Baru</em> pada dashboard. Tentukan judul tugas, cakupan/tag, deskripsi instruksi, tipe penerima (Individu atau Kelompok), target anggota, dan batas tenggat waktu.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">2</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Memeriksa Setoran pada Antrean</h4>
                            <p class="mt-1 leading-relaxed">Buka menu <em>Antrean Pemeriksaan</em>. Klik salah satu pengumpulan tugas pada tabel untuk membuka <strong>Drawer Pemeriksaan</strong> di sebelah kanan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">3</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Melakukan Verifikasi &amp; Skoring</h4>
                            <p class="mt-1 leading-relaxed">Periksa lampiran dokumen, centang checklist kriteria kelayakan cakupan, masukkan skor evaluasi (0-100), dan ketikkan umpan balik evaluasi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">4</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Keputusan [Setujui] vs [Minta Revisi]</h4>
                            <p class="mt-1 leading-relaxed">Pilih radio button <em>Setujui</em> bila hasil telah memenuhi standar kelulusan (status tugas menjadi Selesai), atau pilih <em>Minta Revisi</em> bila berkas memerlukan perbaikan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- GUIDE 3: ADMIN -->
        <div x-show="roleGuide === 'admin'" x-transition style="display: none;" class="space-y-6">
            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-6">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 font-bold flex items-center justify-center text-xs">
                        AD
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Alur Kerja Administrator (System Admin)</h3>
                        <p class="text-xs text-slate-500">Tata kelola pengguna, verifikasi permohonan akun, dan struktur organisasi</p>
                    </div>
                </div>

                <div class="space-y-6 text-xs text-slate-600">
                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">1</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Memproses Permohonan Akun Member</h4>
                            <p class="mt-1 leading-relaxed">Pada dashboard Administrator, lihat tabel <em>Antrean Permintaan Akun Member</em>. Verifikasi kesesuaian NIP calon pendaftar, lalu klik tombol hijau (✓ Setujui) untuk mengaktifkan akun, atau tombol merah (✕ Tolak) dengan catatan alasan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">2</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Mengelola Departemen &amp; Kelompok</h4>
                            <p class="mt-1 leading-relaxed">Buka menu <em>Departemen &amp; Kelompok</em> untuk menambahkan unit kerja baru atau membentuk kelompok kerja tim kolaborasi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">3</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Memantau Audit Trail &amp; Activity Log</h4>
                            <p class="mt-1 leading-relaxed">Buka menu <em>Activity Log</em> untuk mengamati jejak kronologis aktivitas seluruh pengguna secara real-time demi kepatuhan operasional instansi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 font-bold flex items-center justify-center shrink-0 mt-0.5">4</div>
                        <div>
                            <h4 class="font-bold text-slate-900 text-sm">Konfigurasi Identitas Brand</h4>
                            <p class="mt-1 leading-relaxed">Buka menu <em>Pengaturan Sistem</em> untuk memperbarui nama produk, tagline, deskripsi, dan tema warna utama antarmuka.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-xl font-bold text-slate-900">Pertanyaan yang Sering Diajukan (FAQ)</h3>
            <div class="divide-y divide-slate-100 text-xs text-slate-600">
                <div class="py-3">
                    <span class="font-bold text-slate-900 block mb-1">Berapa ukuran maksimal file yang dapat diunggah?</span>
                    <p>Sistem membatasi unggahan berkas maksimal 20MB dengan format yang diizinkan meliputi PDF, DOCX, dan ZIP.</p>
                </div>
                <div class="py-3">
                    <span class="font-bold text-slate-900 block mb-1">Apakah anggota dapat mengubah status tugas menjadi selesai sendiri?</span>
                    <p>Tidak. Sesuai prinsip ketat tata kelola, status Selesai hanya dapat ditetapkan setelah berkas dievaluasi dan disetujui oleh Koordinator.</p>
                </div>
                <div class="py-3">
                    <span class="font-bold text-slate-900 block mb-1">Bagaimana bila saya lupa kata sandi atau NIP?</span>
                    <p>Hubungi Administrator instansi Anda atau kirimkan permohonan reset kredensial ke tim IT support melalui kontak yang tersedia.</p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="w-full border-t border-slate-200 bg-white py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} NEXORA Enterprise &bull; Designed &amp; Developed by Aditya Saputra
    </footer>
</div>
@endsection

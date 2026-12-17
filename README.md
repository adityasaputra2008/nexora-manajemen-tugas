# NEXORA - Sistem Manajemen Tugas & Kolaborasi Terpadu

> **Sistem Manajemen Tugas dan Alur Kerja berbasis web untuk mengelola pemberian tugas, pengumpulan hasil pekerjaan, pemantauan progres, dan pemeriksaan tugas dengan hak akses Admin, Koordinator, dan Anggota.**
>
> *Designed & Developed by Aditya Saputra*

---

## 🌟 Fitur Utama

- **Persetujuan Bertingkat Otomatis**: Hierarki validasi tugas dan dokumen langsung terhubung ke Koordinator unit kerja.
- **Validasi Identitas & NIP Terintegrasi**: Menjamin kepemilikan akun operasional terverifikasi dengan audit trail berstandar korporasi.
- **Matriks Kolaborasi Antar Kelompok Kerja**: Ruang kerja modul dengan pemantauan kapasitas dan timeline penugasan real-time.
- **Sidebar Dinamis & Collapsible**: Sidebar responsif dengan mode ringkas (icon-only), tooltip nama menu, dan status persisten (`localStorage`).
- **Audit Trail & Activity Log**: Pencatatan riwayat autentikasi, tugas, evaluasi, dan aksi sistem.

---

## 👥 Hak Akses (Multi-Role)

1. **Administrator**:
   - Ringkasan Statistik & Operasional Sistem
   - Manajemen Pengguna & Otorisasi Akun
   - Manajemen Departemen & Kelompok Kerja
   - Seluruh Penugasan & Setoran Lintas Divisi
   - Activity Log & Audit Trail
   - Pengaturan Konfigurasi Platform & Identitas

2. **Koordinator**:
   - Overview Cakupan & Matriks Tugas
   - Buat Penugasan Baru (Individu / Kelompok Kerja)
   - Antrean Pemeriksaan & Verifikasi Dokumen Laporan
   - Penilaian Skor (0 - 100), Checklist Kriteria & Form Catatan Umpan Balik / Revisi

3. **Anggota (Member)**:
   - Dashboard Tugas Saya & Filter Status (Baru, Dikerjakan, < 48 Jam, Perlu Revisi)
   - Unggah Berkas Laporan (.pdf, .docx, .zip)
   - Riwayat Diskusi & Komentar Tugas Interaktif

---

## Akun Demo (Lokal)

> **Catatan:** Akun berikut merupakan data demonstrasi untuk pengujian lokal. Password demo tidak boleh digunakan pada lingkungan produksi.
| Role | Nama | Email | NIP | Password |
| --- | --- | --- | --- | --- |
| Admin | Alexander Vance | `admin@nexora.co.id` | `19850101-001` | `password` |
| Coordinator | Sarah Jenita | `koordinator@nexora.co.id` | `19900315-045` | `password` |
| Member | Rian Pratama | `member@nexora.co.id` | `19940212 201801 1 002` | `password` |

| Nama | Email | NIP |
| --- | --- | --- |
| Dimas Arifin | `dimas.arifin@nexora.co.id` | `19930412-101` |
| Bima Setiawan | `bima.setiawan@nexora.co.id` | `19950711-303` |
| Anita Rahmawati | `anita.rahmawati@nexora.co.id` | `19960520-210` |
| Denny Kurnia | `denny.kurnia@nexora.co.id` | `19941118-512` |
| Taufiq Hidayat | `taufiq.hidayat@nexora.co.id` | `19930909-411` |


## 🚀 Panduan Instalasi Lokal
 PHP, Composer, Node.js, dan MySQL sudah tersedia. Buat database terlebih dahulu, kemudian sesuaikan konfigurasi database pada file .env.

```bash
# 1. Clone repositori
git clone https://github.com/adityasaputra2008/nexora-manajemen-tugas.git
cd nexora-manajement-tugas

# 2. Salin environment & instal dependensi
cp .env.example .env
composer install
npm install
npm run build

# 3. Generate key & migrasi database
php artisan key:generate
php artisan migrate --seed

# 4. Jalankan aplikasi
php artisan serve
```

---

## 🛡️ Keamanan & Lisensi
- File `.env` dan rahasia aplikasi dijaga secara ketat melalui `.gitignore`.
- Repositori ini belum menyertakan file lisensi. Status Public pada GitHub tidak otomatis memberikan izin penggunaan ulang atau distribusi kode.

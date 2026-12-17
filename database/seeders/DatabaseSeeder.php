<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\AssignmentChecklist;
use App\Models\AssignmentRecipient;
use App\Models\Comment;
use App\Models\Department;
use App\Models\Group;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with NEXORA blueprint data.
     */
    public function run(): void
    {
        // 1. Site Settings
        $settings = [
            'site_name' => 'NEXORA',
            'site_tagline' => 'Manage Tasks. Achieve More.',
            'site_description' => 'Task & Workflow Management Platform',
            'creator_credit' => 'Designed & Developed by Aditya Saputra',
            'primary_color' => '#4169E1',
            'dark_color' => '#111827',
            'require_approval' => '1',
            'system_version' => 'v1.0.0 Enterprise',
        ];

        foreach ($settings as $key => $val) {
            SiteSetting::set($key, $val);
        }

        // 2. Departments
        $deptIT = Department::create([
            'name' => 'Dept. Operasional & IT',
            'code' => 'OPS-IT',
            'description' => 'Operasional infrastruktur, rekayasa perangkat lunak, dan keamanan sistem.',
        ]);

        $deptKeuangan = Department::create([
            'name' => 'Keuangan & Payroll',
            'code' => 'FIN-PAY',
            'description' => 'Pengelolaan anggaran, pembukuan, dan verifikasi payroll korporat.',
        ]);

        $deptLogistik = Department::create([
            'name' => 'Logistik & Aset',
            'code' => 'LOG-AST',
            'description' => 'Pengelolaan inventaris, aset operasional, dan pengadaan logistik.',
        ]);

        $deptOperasional = Department::create([
            'name' => 'Operasional Korporat',
            'code' => 'OPS-CORP',
            'description' => 'Manajemen proses bisnis harian dan kepatuhan standar korporasi.',
        ]);

        // 3. Core Users
        // 3.1 Superadmin / Administrator (Alexander Vance)
        $admin = User::create([
            'name' => 'Alexander Vance',
            'email' => 'admin@nexora.co.id',
            'nip' => '19850101-001',
            'role' => 'admin',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'phone' => '081234567890',
            'password' => Hash::make('password'),
            'approved_at' => now(),
        ]);

        // 3.2 Koordinator (Sarah Jenita)
        $coordinator = User::create([
            'name' => 'Sarah Jenita',
            'email' => 'koordinator@nexora.co.id',
            'nip' => '19900315-045',
            'role' => 'coordinator',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'phone' => '081234567891',
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        // 3.3 Active Member (Rian Pratama - Data Analyst / DevOps)
        $memberRian = User::create([
            'name' => 'Rian Pratama',
            'email' => 'member@nexora.co.id',
            'nip' => '19940212 201801 1 002',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'phone' => '081234567892',
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        // Additional active members
        $dimasLead = User::create([
            'name' => 'Dimas Arifin',
            'email' => 'dimas.arifin@nexora.co.id',
            'nip' => '19930412-101',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        $bima = User::create([
            'name' => 'Bima Setiawan',
            'email' => 'bima.setiawan@nexora.co.id',
            'nip' => '19950711-303',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        $anita = User::create([
            'name' => 'Anita Rahmawati',
            'email' => 'anita.rahmawati@nexora.co.id',
            'nip' => '19960520-210',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        $denny = User::create([
            'name' => 'Denny Kurnia',
            'email' => 'denny.kurnia@nexora.co.id',
            'nip' => '19941118-512',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        $taufiq = User::create([
            'name' => 'Taufiq Hidayat',
            'email' => 'taufiq.hidayat@nexora.co.id',
            'nip' => '19930909-411',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $deptIT->id,
            'password' => Hash::make('password'),
            'approved_at' => now(),
            'approved_by' => $admin->id,
        ]);

        // 3.4 Pending Registration Members (from Image 1 table)
        $pendingUsers = [
            [
                'name' => 'Dimas Rekardian',
                'email' => 'dimas.rek@nexora.co.id',
                'nip' => '19940812-202',
                'department_id' => $deptIT->id,
                'created_at' => now()->subHours(6),
            ],
            [
                'name' => 'Eki Wulandari',
                'email' => 'eki.w@nexora.co.id',
                'nip' => '19970210-118',
                'department_id' => $deptOperasional->id,
                'created_at' => now()->subHours(5),
            ],
            [
                'name' => 'Agus Pratama',
                'email' => 'agus.p@nexora.co.id',
                'nip' => '19950824-092',
                'department_id' => $deptLogistik->id,
                'created_at' => now()->subHours(4),
            ],
            [
                'name' => 'Farah Nabila',
                'email' => 'farah.n@nexora.co.id',
                'nip' => '19961201-221',
                'department_id' => $deptKeuangan->id,
                'created_at' => now()->subHours(3),
            ],
            [
                'name' => 'Rian Kusuma',
                'email' => 'rian.k@nexora.co.id',
                'nip' => '19920401-447',
                'department_id' => $deptIT->id,
                'created_at' => now()->subHours(2),
            ],
            [
                'name' => 'Siti Maulida',
                'email' => 'siti.m@nexora.co.id',
                'nip' => '19980115-319',
                'department_id' => $deptOperasional->id,
                'created_at' => now()->subHours(1),
            ],
            [
                'name' => 'Reza Pahlevi',
                'email' => 'reza.p@nexora.co.id',
                'nip' => '19950330-804',
                'department_id' => $deptIT->id,
                'created_at' => now()->subMinutes(30),
            ],
        ];

        foreach ($pendingUsers as $pu) {
            User::create([
                'name' => $pu['name'],
                'email' => $pu['email'],
                'nip' => $pu['nip'],
                'role' => 'member',
                'status' => 'pending',
                'department_id' => $pu['department_id'],
                'password' => Hash::make('password'),
                'created_at' => $pu['created_at'],
            ]);
        }

        // 4. Groups
        $groupAlpha = Group::create([
            'name' => 'Kelompok Alpha DevOps',
            'department_id' => $deptIT->id,
            'leader_id' => $dimasLead->id,
            'description' => 'Tim pemeliharaan infrastruktur cloud & database cluster.',
        ]);
        $groupAlpha->members()->attach([
            $dimasLead->id => ['role_in_group' => 'leader'],
            $memberRian->id => ['role_in_group' => 'member'],
        ]);

        $groupGamma = Group::create([
            'name' => 'Kelompok Gamma Pipeline',
            'department_id' => $deptIT->id,
            'leader_id' => $denny->id,
            'description' => 'Tim automasi CI/CD dan deployment pipeline.',
        ]);
        $groupGamma->members()->attach([
            $denny->id => ['role_in_group' => 'leader'],
            $bima->id => ['role_in_group' => 'member'],
        ]);

        $groupBeta = Group::create([
            'name' => 'Kelompok Beta DevOps',
            'department_id' => $deptIT->id,
            'leader_id' => $taufiq->id,
            'description' => 'Tim keamanan jaringan, vulnerability patching, dan compliance.',
        ]);
        $groupBeta->members()->attach([
            $taufiq->id => ['role_in_group' => 'leader'],
            $anita->id => ['role_in_group' => 'member'],
        ]);

        // 5. Assignments (from Image 2 and Image 3)
        // Task 1: Audit Redis Cluster (Group Alpha)
        $taskRedis = Assignment::create([
            'title' => 'Audit Infrastruktur Database Redis Cluster',
            'scope_tag' => 'Sprint Q3 - Cakupan D-4',
            'description' => 'Lakukan evaluasi arsitektur failover cluster Redis, verifikasi latency node, konfigurasi sentinel, dan persistensi snapshot RDB/AOF.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'group',
            'priority' => 'high',
            'due_date' => now()->addDays(2),
            'status' => 'active',
            'attachment_name' => 'Panduan_Audit_Redis_v2.pdf',
        ]);
        $recipientGroupAlpha = AssignmentRecipient::create([
            'assignment_id' => $taskRedis->id,
            'recipient_type' => 'group',
            'group_id' => $groupAlpha->id,
            'status' => 'submitted',
            'started_at' => now()->subDays(2),
        ]);

        // Submission for Task 1 (Currently in Review Drawer - Image 2)
        $subRedis = Submission::create([
            'assignment_id' => $taskRedis->id,
            'assignment_recipient_id' => $recipientGroupAlpha->id,
            'submitted_by' => $dimasLead->id,
            'version' => 1,
            'notes' => 'Berikut berkas audit failover cluster node Redis. Pengujian failover otomatis telah lolos verifikasi.',
            'submitted_at' => now()->subHours(3),
            'status' => 'pending_review',
            'score' => 88.00,
            'review_notes' => 'Arsitektur failover cluster sudah sesuai ketentuan. Perlu penambahan alokasi timeout di node ke-3.',
            'criteria_checklist' => [
                ['label' => 'Format sesuai template operasional', 'checked' => true],
                ['label' => 'Lampiran log verifikasi teknis lengkap', 'checked' => true],
                ['label' => 'Metrik performa diuji pada staging', 'checked' => false],
            ],
        ]);
        SubmissionFile::create([
            'submission_id' => $subRedis->id,
            'file_name' => 'Laporan.pdf',
            'file_path' => 'submissions/sample_laporan.pdf',
            'file_size' => 4404019, // 4.2 MB
            'file_mime' => 'application/pdf',
        ]);

        // Task 2: Standardisasi TLS (Individual - Bima)
        $taskTls = Assignment::create([
            'title' => 'Standardisasi Enkripsi TLS 1.3 Endpoint Gateway',
            'scope_tag' => 'Keamanan Jaringan & SSL',
            'description' => 'Penonaktifan cipher suite legacy TLS 1.0/1.1 dan migrasi sertifikat wildcards ke TLS 1.3 mTLS.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'individual',
            'priority' => 'medium',
            'due_date' => now()->addDays(3),
            'status' => 'active',
        ]);
        $recTls = AssignmentRecipient::create([
            'assignment_id' => $taskTls->id,
            'recipient_type' => 'user',
            'user_id' => $bima->id,
            'status' => 'submitted',
            'started_at' => now()->subDays(1),
        ]);
        $subTls = Submission::create([
            'assignment_id' => $taskTls->id,
            'assignment_recipient_id' => $recTls->id,
            'submitted_by' => $bima->id,
            'version' => 1,
            'notes' => 'Konfigurasi TLS gateway telah disinkronkan ke staging environment.',
            'submitted_at' => now()->subHours(2),
            'status' => 'pending_review',
        ]);
        SubmissionFile::create([
            'submission_id' => $subTls->id,
            'file_name' => 'Config_TLS.zip',
            'file_path' => 'submissions/sample_config.zip',
            'file_size' => 1258291,
            'file_mime' => 'application/zip',
        ]);

        // Task 3: Laporan Evaluasi Cloud Q3 (Individual - Rian Pratama - Perlu Revisi - Image 3)
        $taskCloud = Assignment::create([
            'title' => 'Laporan Evaluasi Infrastruktur Cloud Q3',
            'scope_tag' => 'Infrastruktur & Cloud',
            'description' => 'Analisis beban komputasi multi-region AWS & Azure, perbandingan alokasi container cluster, serta identifikasi pemborosan resource pada node staging.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'individual',
            'priority' => 'high',
            'due_date' => now()->addHours(18),
            'status' => 'active',
        ]);
        $recCloud = AssignmentRecipient::create([
            'assignment_id' => $taskCloud->id,
            'recipient_type' => 'user',
            'user_id' => $memberRian->id,
            'status' => 'revision_required',
            'started_at' => now()->subDays(3),
        ]);
        $subCloud1 = Submission::create([
            'assignment_id' => $taskCloud->id,
            'assignment_recipient_id' => $recCloud->id,
            'submitted_by' => $memberRian->id,
            'version' => 1,
            'notes' => 'Pengumpulan draf awal analisis komputasi multi-region.',
            'submitted_at' => now()->subDay(),
            'status' => 'revision_required',
            'reviewer_id' => $coordinator->id,
            'reviewed_at' => now()->subHours(12),
            'review_notes' => 'Mohon sertakan rincian estimasi biaya lebih detil pada Bab 3 sebelum diajukan kembali.',
        ]);
        SubmissionFile::create([
            'submission_id' => $subCloud1->id,
            'file_name' => 'Laporan_Cloud_Q3_Draf.pdf',
            'file_path' => 'submissions/sample_cloud_draf.pdf',
            'file_size' => 4404019,
            'file_mime' => 'application/pdf',
        ]);

        Comment::create([
            'assignment_id' => $taskCloud->id,
            'submission_id' => $subCloud1->id,
            'user_id' => $coordinator->id,
            'message' => 'Status dokumen ini Perlu Revisi. Silakan lengkapi tabel breakdown pengeluaran bulanan sesuai laporan Devin ops.',
        ]);
        Comment::create([
            'assignment_id' => $taskCloud->id,
            'submission_id' => $subCloud1->id,
            'user_id' => $memberRian->id,
            'message' => 'Baik, sedang saya susun tabel biaya aktualnya dan akan saya unggah ulang hari ini.',
        ]);

        // Task 4: Skema ETL Data Warehouse (Individual - Rian Pratama - Mendekati Tenggat < 48 Jam)
        $taskEtl = Assignment::create([
            'title' => 'Penyusunan Skema ETL Data Warehouse Customer Metrics',
            'scope_tag' => 'Data Pipeline',
            'description' => 'Pembersihan dataset transaksional dari PostgreSQL ke ClickHouse staging, penyesuaian deduplikasi record real-time.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'individual',
            'priority' => 'medium',
            'due_date' => now()->addHours(36),
            'status' => 'active',
        ]);
        AssignmentRecipient::create([
            'assignment_id' => $taskEtl->id,
            'recipient_type' => 'user',
            'user_id' => $memberRian->id,
            'status' => 'in_progress',
            'started_at' => now()->subHours(10),
        ]);

        // Task 5: Dashboard Churn Rate (Individual - Rian Pratama - Sedang Dikerjakan)
        $taskChurn = Assignment::create([
            'title' => 'Dashboard Visualisasi Churn Rate Mitra Semester 2',
            'scope_tag' => 'Business Intelligence',
            'description' => 'Pembuatan skema dashboard Metabase, penarikan query agregasi bulanan, dan perumusan matriks retensi merchant.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'individual',
            'priority' => 'medium',
            'due_date' => now()->addDays(5),
            'status' => 'active',
        ]);
        AssignmentRecipient::create([
            'assignment_id' => $taskChurn->id,
            'recipient_type' => 'user',
            'user_id' => $memberRian->id,
            'status' => 'in_progress',
            'started_at' => now()->subDay(),
        ]);

        // Task 6: Audit Kepatuhan Keamanan Data PII (Individual - Rian Pratama - Tugas Baru)
        $taskPii = Assignment::create([
            'title' => 'Audit Kepatuhan Keamanan Data PII Tim Riset',
            'scope_tag' => 'Governance',
            'description' => 'Checklist audit sanitasi logging informasi resident terpribadi sesuai standar regulasi privasi perusahaan.',
            'created_by' => $coordinator->id,
            'department_id' => $deptIT->id,
            'target_type' => 'individual',
            'priority' => 'low',
            'due_date' => now()->addDays(8),
            'status' => 'active',
        ]);
        AssignmentRecipient::create([
            'assignment_id' => $taskPii->id,
            'recipient_type' => 'user',
            'user_id' => $memberRian->id,
            'status' => 'pending',
        ]);

        // 5.1 Sample Checklists for Kanban Task Cards
        $seedChecklists = [
            $taskRedis->id => [
                ['title' => 'Ambil konfigurasi cluster terbaru dari branch production', 'is_completed' => true, 'completed_by' => $dimasLead->id],
                ['title' => 'Uji failover otomatis Sentinel pada 3 node utama', 'is_completed' => true, 'completed_by' => $memberRian->id],
                ['title' => 'Verifikasi snapshot RDB dan log persistensi AOF', 'is_completed' => true, 'completed_by' => $dimasLead->id],
            ],
            $taskTls->id => [
                ['title' => 'Nonaktifkan protokol legacy TLS 1.0 dan TLS 1.1', 'is_completed' => true, 'completed_by' => $bima->id],
                ['title' => 'Migrasi sertifikat wildcard gateway ke TLS 1.3 mTLS', 'is_completed' => true, 'completed_by' => $bima->id],
            ],
            $taskCloud->id => [
                ['title' => 'Kumpulkan metrik utilisasi CPU & RAM multi-region AWS/Azure', 'is_completed' => true, 'completed_by' => $memberRian->id],
                ['title' => 'Bandingkan alokasi container cluster staging vs produksi', 'is_completed' => true, 'completed_by' => $memberRian->id],
                ['title' => 'Lengkapi tabel rincian estimasi biaya bulanan pada Bab 3', 'is_completed' => false, 'completed_by' => null],
                ['title' => 'Unggah ulang berkas revisi PDF dan konfirmasi ke Koordinator', 'is_completed' => false, 'completed_by' => null],
            ],
            $taskEtl->id => [
                ['title' => 'Tarik skema tabel transaksi dari database PostgreSQL', 'is_completed' => true, 'completed_by' => $memberRian->id],
                ['title' => 'Buat aturan deduplikasi record real-time pada ClickHouse staging', 'is_completed' => false, 'completed_by' => null],
                ['title' => 'Validasi konsistensi row count setelah sinkronisasi', 'is_completed' => false, 'completed_by' => null],
            ],
            $taskChurn->id => [
                ['title' => 'Susun query agregasi churn rate bulanan di Metabase', 'is_completed' => true, 'completed_by' => $memberRian->id],
                ['title' => 'Buat grafik tren retensi merchant per kuartal', 'is_completed' => false, 'completed_by' => null],
            ],
            $taskPii->id => [
                ['title' => 'Audit seluruh log aplikasi terkait masking NIK, email, dan nomor telepon', 'is_completed' => false, 'completed_by' => null],
                ['title' => 'Pastikan retensi log sensitif sesuai standar regulasi privasi', 'is_completed' => false, 'completed_by' => null],
                ['title' => 'Susun ringkasan temuan audit untuk tim Governance', 'is_completed' => false, 'completed_by' => null],
            ],
        ];

        foreach ($seedChecklists as $assignmentId => $items) {
            foreach ($items as $idx => $item) {
                AssignmentChecklist::create([
                    'assignment_id' => $assignmentId,
                    'title' => $item['title'],
                    'is_completed' => $item['is_completed'],
                    'completed_by' => $item['completed_by'],
                    'completed_at' => $item['is_completed'] ? now()->subHours(4) : null,
                    'sort_order' => $idx + 1,
                ]);
            }
        }

        // 6. Activity Logs (Matching Image 1)
        ActivityLog::create([
            'user_id' => $coordinator->id,
            'action' => 'submission_reviewed',
            'description' => 'Koordinator IT menyetujui pengumpulan tugas #PT-309',
            'category' => 'review',
            'created_at' => now()->subMinutes(18),
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'user_approved',
            'description' => 'Akun baru Budi Santoso telah disetujui oleh Administrator',
            'category' => 'auth',
            'created_at' => now()->subMinutes(24),
        ]);

        ActivityLog::create([
            'user_id' => $memberRian->id,
            'action' => 'submission_uploaded',
            'description' => 'Departemen Keuangan mengunggah berkas rekonsiliasi akhir kuartal #REC-901',
            'category' => 'task',
            'created_at' => now()->subHour(),
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'user_rejected',
            'description' => 'Penolakan pendaftaran akun permohonan Hendri Gunawan (NIP tidak valid)',
            'category' => 'auth',
            'created_at' => now()->subHours(2),
        ]);

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'group_updated',
            'description' => 'Pembaruan hak akses grup: 4 pengguna ditambahkan ke kelompok Auditor Internal',
            'category' => 'system',
            'created_at' => now()->subHours(4),
        ]);
    }
}

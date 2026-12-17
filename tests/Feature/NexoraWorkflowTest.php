<?php

namespace Tests\Feature;

use App\Models\Assignment;
use App\Models\AssignmentChecklist;
use App\Models\AssignmentRecipient;
use App\Models\Department;
use App\Models\Group;
use App\Models\Submission;
use App\Models\SubmissionFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NexoraWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected Department $department;

    protected User $admin;

    protected User $coordinator;

    protected User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::create([
            'name' => 'Dept. Operasional & IT',
            'code' => 'OPS-IT',
        ]);

        $this->admin = User::create([
            'name' => 'Alexander Vance',
            'email' => 'admin@nexora.co.id',
            'nip' => '19850101-001',
            'role' => 'admin',
            'status' => 'approved',
            'password' => Hash::make('password'),
        ]);

        $this->coordinator = User::create([
            'name' => 'Sarah Jenita',
            'email' => 'koordinator@nexora.co.id',
            'nip' => '19900315-045',
            'role' => 'coordinator',
            'status' => 'approved',
            'department_id' => $this->department->id,
            'password' => Hash::make('password'),
        ]);

        $this->member = User::create([
            'name' => 'Rian Pratama',
            'email' => 'member@nexora.co.id',
            'nip' => '19940212 201801 1 002',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $this->department->id,
            'password' => Hash::make('password'),
        ]);
    }

    public function test_public_landing_page_loads_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_public_navbar_pages_load_successfully(): void
    {
        $this->get(route('public.about'))->assertStatus(200);
        $this->get(route('public.solutions'))->assertStatus(200);
        $this->get(route('public.features'))->assertStatus(200);
        $this->get(route('public.guide'))->assertStatus(200);
    }

    public function test_tc01_member_registration_creates_pending_account_without_auto_login(): void
    {
        $response = $this->post('/register', [
            'name' => 'Calon Member Baru',
            'email' => 'calon@nexora.co.id',
            'nip' => '19980101-999',
            'department_id' => $this->department->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'calon@nexora.co.id',
            'role' => 'member',
            'status' => 'pending',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('registration.status', ['identifier' => '19980101-999']));
    }

    public function test_tc02_pending_member_cannot_login(): void
    {
        $pendingUser = User::create([
            'name' => 'Pending User',
            'email' => 'pending@nexora.co.id',
            'nip' => '19980101-888',
            'role' => 'member',
            'status' => 'pending',
            'department_id' => $this->department->id,
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'login' => 'pending@nexora.co.id',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('login');
    }

    public function test_tc03_admin_can_approve_pending_member(): void
    {
        $pendingUser = User::create([
            'name' => 'Dimas Rekardian',
            'email' => 'dimas.rek@nexora.co.id',
            'nip' => '19940812-202',
            'role' => 'member',
            'status' => 'pending',
            'department_id' => $this->department->id,
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.users.approve', $pendingUser));

        $response->assertSessionHas('success');
        $this->assertEquals('approved', $pendingUser->fresh()->status);
        $this->assertEquals($this->admin->id, $pendingUser->fresh()->approved_by);
    }

    public function test_admin_can_create_coordinator_and_member_directly(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Budi Koordinator Baru',
            'email' => 'budi.coord@nexora.co.id',
            'nip' => '19920101-555',
            'role' => 'coordinator',
            'department_id' => $this->department->id,
            'password' => 'secretPassword123',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'email' => 'budi.coord@nexora.co.id',
            'role' => 'coordinator',
            'status' => 'approved',
            'department_id' => $this->department->id,
        ]);
    }

    public function test_admin_can_toggle_user_status_and_inactive_user_cannot_login(): void
    {
        // Toggle from approved to inactive
        $response = $this->actingAs($this->admin)->post(route('admin.users.toggle-status', $this->member));
        $response->assertSessionHas('success');
        $this->assertEquals('inactive', $this->member->fresh()->status);

        // Logout admin before testing member login
        Auth::logout();

        // Inactive member tries to login
        $loginResponse = $this->post('/login', [
            'login' => $this->member->email,
            'password' => 'password',
        ]);
        $this->assertGuest();
        $loginResponse->assertSessionHasErrors('login');

        // Toggle back from inactive to approved by admin
        $toggleBack = $this->actingAs($this->admin)->post(route('admin.users.toggle-status', $this->member));
        $toggleBack->assertSessionHas('success');
        $this->assertEquals('approved', $this->member->fresh()->status);
    }

    public function test_tc04_member_cannot_access_admin_dashboard(): void
    {
        $response = $this->actingAs($this->member)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    public function test_tc05_coordinator_can_create_assignment(): void
    {
        $response = $this->actingAs($this->coordinator)->post(route('coordinator.tasks.store'), [
            'title' => 'Audit Keamanan Gateway',
            'scope_tag' => 'Security Sprint',
            'description' => 'Evaluasi konfigurasi SSL/TLS',
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'recipient_id' => $this->member->id,
            'priority' => 'high',
            'due_date' => now()->addDays(3)->toDateTimeString(),
        ]);

        $response->assertRedirect(route('coordinator.dashboard'));
        $this->assertDatabaseHas('assignments', [
            'title' => 'Audit Keamanan Gateway',
            'priority' => 'high',
        ]);

        $this->assertDatabaseHas('assignment_recipients', [
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'pending',
        ]);
    }

    public function test_tc06_member_cannot_view_or_access_other_member_task(): void
    {
        $otherMember = User::create([
            'name' => 'Farhan Anggota Lain',
            'email' => 'farhan@nexora.co.id',
            'nip' => '19950505-777',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $this->department->id,
            'password' => Hash::make('password'),
        ]);

        $assignment = Assignment::create([
            'title' => 'Tugas Khusus Farhan',
            'description' => 'Rahasia Farhan',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'medium',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $otherMember->id,
            'status' => 'pending',
        ]);

        // Member tries to start Farhan's task -> 403
        $response = $this->actingAs($this->member)->post(route('member.tasks.start', $recipient));
        $response->assertStatus(403);

        // Member tries to submit to Farhan's task -> 403
        $submitResponse = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'notes' => 'Mencoba submit tugas orang lain',
        ]);
        $submitResponse->assertStatus(403);
    }

    public function test_tc07_member_can_submit_assignment_document(): void
    {
        Storage::fake('public');

        $assignment = Assignment::create([
            'title' => 'Laporan Cloud',
            'description' => 'Evaluasi utilisasi server',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'in_progress',
        ]);

        $file = UploadedFile::fake()->create('laporan.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'notes' => 'Berikut draf laporan kami',
            'file' => $file,
        ]);

        $response->assertRedirect();
        $this->assertEquals('submitted', $recipient->fresh()->status);
        $this->assertDatabaseHas('submissions', [
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => $this->member->id,
            'status' => 'pending_review',
            'version' => 1,
        ]);
    }

    public function test_tc08_disallowed_file_type_is_rejected(): void
    {
        $assignment = Assignment::create([
            'title' => 'Tugas Uji Format File',
            'description' => 'Desc',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'low',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'in_progress',
        ]);

        // Disallowed executable/script file (.exe)
        $badFile = UploadedFile::fake()->create('malware.exe', 500, 'application/x-msdownload');

        $response = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'file' => $badFile,
        ]);

        $response->assertSessionHasErrors('file');
        $this->assertEquals('in_progress', $recipient->fresh()->status);
    }

    public function test_tc09_coordinator_can_request_revision(): void
    {
        $assignment = Assignment::create([
            'title' => 'Audit Docker Cluster',
            'description' => 'Review konfigurasi node',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'submitted',
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => $this->member->id,
            'version' => 1,
            'status' => 'pending_review',
        ]);

        $response = $this->actingAs($this->coordinator)->post(route('coordinator.submissions.review', $submission), [
            'decision' => 'revision',
            'review_notes' => 'Tolong lampirkan bukti konfigurasi TLS di bab 3.',
        ]);

        $response->assertRedirect();
        $this->assertEquals('revision_required', $submission->fresh()->status);
        $this->assertEquals('revision_required', $recipient->fresh()->status);
        $this->assertEquals('Tolong lampirkan bukti konfigurasi TLS di bab 3.', $submission->fresh()->review_notes);
    }

    public function test_tc10_member_can_resubmit_revision_as_new_version(): void
    {
        Storage::fake('public');

        $assignment = Assignment::create([
            'title' => 'Audit Kubernetes Ingress',
            'description' => 'Desc',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'revision_required',
        ]);

        Submission::create([
            'assignment_id' => $assignment->id,
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => $this->member->id,
            'version' => 1,
            'status' => 'revision_required',
        ]);

        $revisedFile = UploadedFile::fake()->create('revisi_v2.pdf', 2048, 'application/pdf');

        $response = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'notes' => 'Berikut perbaikan dokumen sesuai catatan.',
            'file' => $revisedFile,
        ]);

        $response->assertRedirect();
        $this->assertEquals('submitted', $recipient->fresh()->status);
        $this->assertDatabaseHas('submissions', [
            'assignment_recipient_id' => $recipient->id,
            'version' => 2,
            'status' => 'pending_review',
        ]);
    }

    public function test_tc11_coordinator_can_review_and_approve_submission(): void
    {
        $assignment = Assignment::create([
            'title' => 'Audit Redis Cluster',
            'description' => 'Review konfigurasi node',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'submitted',
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => $this->member->id,
            'version' => 1,
            'status' => 'pending_review',
        ]);

        $response = $this->actingAs($this->coordinator)->post(route('coordinator.submissions.review', $submission), [
            'decision' => 'approve',
            'score' => 95,
            'review_notes' => 'Sangat rapi dan komprehensif.',
        ]);

        $response->assertRedirect();
        $this->assertEquals('approved', $submission->fresh()->status);
        $this->assertEquals(95, $submission->fresh()->score);
        $this->assertEquals('completed', $recipient->fresh()->status);
    }

    public function test_tc12_admin_can_update_site_settings(): void
    {
        $response = $this->actingAs($this->admin)->put(route('admin.settings.update'), [
            'site_name' => 'NEXORA EDU PRO',
            'site_tagline' => 'Task Management Revolution',
            'site_description' => 'Platform Resmi Penugasan',
            'primary_color' => '#10B981',
        ]);

        $response->assertSessionHas('success');
        $this->get(route('admin.settings.index'))->assertSee('NEXORA EDU PRO');
    }

    public function test_tc13_coordinator_cannot_create_task_outside_department_scope(): void
    {
        $otherDept = Department::create([
            'name' => 'Dept. Keuangan & Akuntansi',
            'code' => 'FIN-ACC',
        ]);

        $response = $this->actingAs($this->coordinator)->post(route('coordinator.tasks.store'), [
            'title' => 'Tugas Ilegal Lintas Dept',
            'description' => 'Mencoba membuat tugas untuk departemen lain',
            'department_id' => $otherDept->id,
            'target_type' => 'individual',
            'recipient_id' => $this->member->id,
            'priority' => 'low',
        ]);

        $response->assertStatus(403);
    }

    public function test_tc14_logged_out_user_is_redirected_to_login_when_accessing_dashboard(): void
    {
        Auth::logout();
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_departments_and_logs(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.departments.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->get(route('admin.logs.index'));
        $response->assertStatus(200);

        $response = $this->actingAs($this->admin)->get(route('admin.assignments.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_assign_member_and_leader_to_group(): void
    {
        $group = Group::create([
            'name' => 'Tim Backend Core',
            'department_id' => $this->department->id,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.groups.members.store', $group), [
            'user_id' => $this->member->id,
            'is_leader' => 1,
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue($group->fresh()->members->contains($this->member->id));
        $this->assertEquals($this->member->id, $group->fresh()->leader_id);

        // Remove member from group
        $removeResponse = $this->actingAs($this->admin)->delete(route('admin.groups.members.destroy', [$group, $this->member]));
        $removeResponse->assertSessionHas('success');
        $this->assertFalse($group->fresh()->members->contains($this->member->id));
        $this->assertNull($group->fresh()->leader_id);
    }

    public function test_submission_file_download_authorization(): void
    {
        $assignment = Assignment::create([
            'title' => 'Test File Download',
            'description' => 'Desc',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'low',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
        ]);

        $submission = Submission::create([
            'assignment_id' => $assignment->id,
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => $this->member->id,
        ]);

        $file = SubmissionFile::create([
            'submission_id' => $submission->id,
            'file_name' => 'Dokumen_Test.pdf',
            'file_path' => 'submissions/test.pdf',
            'file_size' => 1024,
            'file_mime' => 'application/pdf',
        ]);

        // Authorized: Member submitter can download
        $response = $this->actingAs($this->member)->get(route('submissions.files.download', $file));
        $response->assertStatus(200);

        // Authorized: Coordinator can download
        $response = $this->actingAs($this->coordinator)->get(route('submissions.files.download', $file));
        $response->assertStatus(200);

        // Unauthorized: another random member cannot download
        $otherMember = User::create([
            'name' => 'Other Member',
            'email' => 'other@nexora.co.id',
            'nip' => '99999999',
            'role' => 'member',
            'status' => 'approved',
            'password' => Hash::make('password'),
        ]);

        $response = $this->actingAs($otherMember)->get(route('submissions.files.download', $file));
        $response->assertStatus(403);
    }

    public function test_all_admin_pages_render_with_sidebar_and_layout(): void
    {
        $pages = [
            route('admin.dashboard'),
            route('admin.users.index'),
            route('admin.users.index', ['status' => 'pending']),
            route('admin.departments.index'),
            route('admin.logs.index'),
            route('admin.assignments.index'),
            route('admin.settings.index'),
        ];

        foreach ($pages as $url) {
            $response = $this->actingAs($this->admin)->get($url);
            $response->assertStatus(200);
            $response->assertSee('ENTERPRISE OPS');
            $response->assertSee('Ringkasan Statistik');
            $response->assertSee('Manajemen Pengguna');
        }
    }

    public function test_coordinator_and_member_pages_render_with_sidebar(): void
    {
        $response = $this->actingAs($this->coordinator)->get(route('coordinator.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Antrean Pemeriksaan');

        $response = $this->actingAs($this->coordinator)->get(route('coordinator.tasks.index'));
        $response->assertStatus(200);
        $response->assertSee('Daftar Tugas');

        $response = $this->actingAs($this->coordinator)->get(route('coordinator.tasks.create'));
        $response->assertStatus(200);
        $response->assertSee('Buat Penugasan Baru');

        $response = $this->actingAs($this->member)->get(route('member.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Tugas Saya');

        $response = $this->actingAs($this->member)->get(route('member.progress'));
        $response->assertStatus(200);
        $response->assertSee('Progres &amp; Kelompok Kerja', false);
    }

    public function test_security_headers_are_present_on_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_coordinator_cannot_review_or_download_other_department_submission(): void
    {
        $otherDept = Department::create([
            'name' => 'Dept. Keuangan',
            'code' => 'FIN-01',
        ]);

        $otherMember = User::create([
            'name' => 'Anggota Keuangan',
            'email' => 'fin.member@nexora.co.id',
            'nip' => '19990001-01',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $otherDept->id,
            'password' => Hash::make('password'),
        ]);

        $otherAssignment = Assignment::create([
            'title' => 'Laporan Keuangan Rahasia',
            'description' => 'Khusus Keuangan',
            'created_by' => $this->admin->id,
            'department_id' => $otherDept->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $otherRecipient = AssignmentRecipient::create([
            'assignment_id' => $otherAssignment->id,
            'recipient_type' => 'user',
            'user_id' => $otherMember->id,
            'status' => 'submitted',
        ]);

        $otherSubmission = Submission::create([
            'assignment_id' => $otherAssignment->id,
            'assignment_recipient_id' => $otherRecipient->id,
            'submitted_by' => $otherMember->id,
            'version' => 1,
            'status' => 'pending_review',
        ]);

        $otherFile = SubmissionFile::create([
            'submission_id' => $otherSubmission->id,
            'file_name' => 'payroll.pdf',
            'file_path' => 'submissions/payroll.pdf',
            'file_size' => 1024,
            'file_mime' => 'application/pdf',
        ]);

        // Cross-department review blocked -> 403
        $reviewResp = $this->actingAs($this->coordinator)->post(route('coordinator.submissions.review', $otherSubmission), [
            'decision' => 'approve',
            'score' => 100,
        ]);
        $reviewResp->assertStatus(403);

        // Cross-department file download blocked -> 403
        $dlResp = $this->actingAs($this->coordinator)->get(route('submissions.files.download', $otherFile));
        $dlResp->assertStatus(403);
    }

    public function test_coordinator_cannot_assign_group_outside_department_scope(): void
    {
        $otherDept = Department::create([
            'name' => 'Dept. Logistik',
            'code' => 'LOG-01',
        ]);

        $otherGroup = Group::create([
            'name' => 'Tim Logistik Luar',
            'department_id' => $otherDept->id,
        ]);

        $response = $this->actingAs($this->coordinator)->post(route('coordinator.tasks.store'), [
            'title' => 'Tugas Grup Lintas Dept',
            'description' => 'Harus ditolak',
            'department_id' => $this->department->id,
            'target_type' => 'group',
            'recipient_id' => $otherGroup->id,
            'priority' => 'medium',
        ]);

        $response->assertStatus(403);
    }

    public function test_member_submission_rejects_javascript_xss_url(): void
    {
        $assignment = Assignment::create([
            'title' => 'Tugas URL Check',
            'description' => 'Cek URL aman',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'low',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'in_progress',
        ]);

        $response = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'link_url' => 'javascript:alert(1)',
        ]);

        $response->assertSessionHasErrors('link_url');
    }

    public function test_admin_can_export_csv_report_and_public_status_hides_admin(): void
    {
        $csvResponse = $this->actingAs($this->admin)->get(route('admin.reports.export'));
        $csvResponse->assertStatus(200);
        $csvResponse->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        // Public status lookup must NOT expose admin accounts
        $statusResponse = $this->get(route('registration.status', ['identifier' => $this->admin->email]));
        $statusResponse->assertStatus(200);
        $statusResponse->assertSee('Data Tidak Ditemukan');
    }

    public function test_coordinator_can_create_task_with_checklists_and_manage_items(): void
    {
        $response = $this->actingAs($this->coordinator)->post(route('coordinator.tasks.store'), [
            'title' => 'Konsumen - JB Ride',
            'description' => 'Selesaikan modul pemesanan konsumen',
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'recipient_id' => $this->member->id,
            'priority' => 'high',
            'checklists' => [
                'Jangan lupa untuk ambil data dulu dari branch DEVELOPMENT',
                'Order JB Ride arahkan ke halaman detail order',
                '   ', // blank item should be ignored
            ],
        ]);

        $response->assertRedirect(route('coordinator.dashboard'));

        $assignment = Assignment::where('title', 'Konsumen - JB Ride')->firstOrFail();
        $this->assertCount(2, $assignment->checklists);
        $this->assertEquals('Jangan lupa untuk ambil data dulu dari branch DEVELOPMENT', $assignment->checklists[0]->title);

        // Coordinator can add an extra checklist item via JSON endpoint
        $addResponse = $this->actingAs($this->coordinator)->postJson(route('assignments.checklists.store', $assignment), [
            'title' => 'Verifikasi respons API map',
        ]);
        $addResponse->assertCreated()->assertJsonPath('item.title', 'Verifikasi respons API map');
        $this->assertCount(3, $assignment->fresh()->checklists);

        // Admin can delete a checklist item
        $itemToDelete = $assignment->fresh()->checklists->last();
        $delResponse = $this->actingAs($this->admin)->deleteJson(route('checklists.destroy', $itemToDelete));
        $delResponse->assertOk()->assertJsonPath('deleted_id', $itemToDelete->id);
        $this->assertCount(2, $assignment->fresh()->checklists);

        // Member cannot add or delete checklist items -> 403
        $this->actingAs($this->member)
            ->postJson(route('assignments.checklists.store', $assignment), ['title' => 'Unauthorized'])
            ->assertStatus(403);
        $this->actingAs($this->member)
            ->deleteJson(route('checklists.destroy', $assignment->checklists->first()))
            ->assertStatus(403);
    }

    public function test_assigned_member_can_toggle_checklist_and_moves_task_to_in_progress(): void
    {
        $assignment = Assignment::create([
            'title' => 'Tugas Checklist Interaktif',
            'description' => 'Ceklist tiap langkah pengerjaan',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'medium',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'pending',
        ]);

        $item1 = AssignmentChecklist::create([
            'assignment_id' => $assignment->id,
            'title' => 'Langkah 1',
            'sort_order' => 1,
        ]);
        AssignmentChecklist::create([
            'assignment_id' => $assignment->id,
            'title' => 'Langkah 2',
            'sort_order' => 2,
        ]);

        // Member checks item 1 -> JSON ok, completed, and recipient auto-moves pending -> in_progress
        $toggleResp = $this->actingAs($this->member)->patchJson(route('checklists.toggle', $item1));
        $toggleResp->assertOk()
            ->assertJsonPath('is_completed', true)
            ->assertJsonPath('stats.completed', 1)
            ->assertJsonPath('stats.total', 2)
            ->assertJsonPath('stats.percent', 50);

        $this->assertTrue($item1->fresh()->is_completed);
        $this->assertEquals($this->member->id, $item1->fresh()->completed_by);
        $this->assertEquals('in_progress', $recipient->fresh()->status);

        // Unauthorized other member cannot toggle -> 403
        $otherMember = User::create([
            'name' => 'Member Lain',
            'email' => 'lain@nexora.co.id',
            'nip' => '88887777',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $this->department->id,
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($otherMember)
            ->patchJson(route('checklists.toggle', $item1))
            ->assertStatus(403);

        // Cross-department coordinator cannot manage checklist -> 403
        $otherDept = Department::create(['name' => 'Dept. Lain', 'code' => 'OTH-01']);
        $otherCoordinator = User::create([
            'name' => 'Koordinator Luar',
            'email' => 'koor.luar@nexora.co.id',
            'nip' => '77776666',
            'role' => 'coordinator',
            'status' => 'approved',
            'department_id' => $otherDept->id,
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($otherCoordinator)
            ->postJson(route('assignments.checklists.store', $assignment), ['title' => 'Cross dept'])
            ->assertStatus(403);
        $this->actingAs($otherCoordinator)
            ->patchJson(route('checklists.toggle', $item1))
            ->assertStatus(403);
    }

    public function test_two_page_task_list_and_dedicated_task_detail_pages_with_authorization(): void
    {
        $assignment = Assignment::create([
            'title' => 'Redesign Dashboard UI/UX',
            'scope_tag' => 'UI/UX Sprint',
            'description' => 'Buat desain 2 halaman tugas yang bersih',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'high',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'in_progress',
        ]);

        AssignmentChecklist::create([
            'assignment_id' => $assignment->id,
            'title' => 'Buat wireframe halaman daftar tugas',
            'sort_order' => 1,
        ]);

        // Page 1 (Member): shows big card linking to Page 2
        $this->actingAs($this->member)
            ->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee('Daftar Tugas Aktif')
            ->assertSee('Redesign Dashboard UI/UX')
            ->assertSee(route('member.tasks.show', $recipient));

        // Page 2 (Member): renders task details + interactive checklist
        $this->actingAs($this->member)
            ->get(route('member.tasks.show', $recipient))
            ->assertOk()
            ->assertSee('Redesign Dashboard UI/UX')
            ->assertSee('Checklist &amp; To-Do Pengerjaan', false)
            ->assertSee('Buat wireframe halaman daftar tugas');

        // Another member cannot access this Member Page 2 -> 403
        $otherMember = User::create([
            'name' => 'Anggota Tidak Terkait',
            'email' => 'unrelated@nexora.co.id',
            'nip' => '55556666',
            'role' => 'member',
            'status' => 'approved',
            'department_id' => $this->department->id,
            'password' => Hash::make('password'),
        ]);
        $this->actingAs($otherMember)
            ->get(route('member.tasks.show', $recipient))
            ->assertStatus(403);

        // Page 2 (Coordinator & Admin) + comment posting
        $this->actingAs($this->coordinator)
            ->get(route('coordinator.tasks.show', $assignment))
            ->assertOk()
            ->assertSee('Redesign Dashboard UI/UX')
            ->assertSee('Checklist &amp; To-Do Pengerjaan', false);

        $this->actingAs($this->coordinator)
            ->post(route('coordinator.assignments.comment', $assignment), ['message' => 'Pastikan spacing rapi.'])
            ->assertRedirect();
        $this->assertDatabaseHas('comments', [
            'assignment_id' => $assignment->id,
            'user_id' => $this->coordinator->id,
            'message' => 'Pastikan spacing rapi.',
        ]);

        $this->actingAs($this->admin)
            ->get(route('admin.assignments.show', $assignment))
            ->assertOk()
            ->assertSee('Redesign Dashboard UI/UX');

        // Cross-department coordinator blocked from Page 2 -> 403
        $otherDept = Department::create(['name' => 'Dept. HR', 'code' => 'HR-01']);
        $otherCoord = User::create([
            'name' => 'Koordinator HR',
            'email' => 'hr.coord@nexora.co.id',
            'nip' => '44443333',
            'role' => 'coordinator',
            'status' => 'approved',
            'department_id' => $otherDept->id,
            'password' => Hash::make('password'),
        ]);
        $this->actingAs($otherCoord)
            ->get(route('coordinator.tasks.show', $assignment))
            ->assertStatus(403);
    }

    public function test_all_roles_can_upload_replace_view_and_delete_profile_avatar(): void
    {
        Storage::fake('public');

        foreach ([$this->admin, $this->coordinator, $this->member] as $actor) {
            // Upload valid PNG avatar (1x1 transparent PNG bytes so GD is not required)
            $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=');
            $firstPhoto = UploadedFile::fake()->createWithContent('avatar1.png', $pngBytes);

            $uploadResp = $this->actingAs($actor)->post(route('profile.avatar.update'), [
                'avatar' => $firstPhoto,
            ]);
            $uploadResp->assertRedirect(route('profile.edit'));

            $actor->refresh();
            $this->assertNotNull($actor->avatar);
            $firstPath = $actor->avatar;
            Storage::disk('public')->assertExists($firstPath);

            // Avatar endpoint streams the uploaded image (200 OK)
            $this->actingAs($actor)
                ->get(route('users.avatar', $actor))
                ->assertOk();

            // Replace avatar -> old file deleted, new file stored
            $secondPhoto = UploadedFile::fake()->createWithContent('avatar2.png', $pngBytes);
            $this->actingAs($actor)->post(route('profile.avatar.update'), [
                'avatar' => $secondPhoto,
            ])->assertRedirect(route('profile.edit'));

            $actor->refresh();
            $this->assertNotEquals($firstPath, $actor->avatar);
            Storage::disk('public')->assertMissing($firstPath);
            Storage::disk('public')->assertExists($actor->avatar);
            $secondPath = $actor->avatar;

            // Reject non-image upload
            $badFile = UploadedFile::fake()->create('script.php', 10, 'text/x-php');
            $this->actingAs($actor)
                ->post(route('profile.avatar.update'), ['avatar' => $badFile])
                ->assertSessionHasErrors('avatar');

            // Delete avatar -> file removed and DB column reset to null
            $this->actingAs($actor)
                ->delete(route('profile.avatar.destroy'))
                ->assertRedirect(route('profile.edit'));

            $actor->refresh();
            $this->assertNull($actor->avatar);
            Storage::disk('public')->assertMissing($secondPath);

            // Deleted avatar returns 404
            $this->actingAs($actor)
                ->get(route('users.avatar', $actor))
                ->assertStatus(404);
        }
    }

    public function test_production_readiness_public_pages_case_insensitive_login_and_long_submission_url(): void
    {
        // All public portal pages return 200 OK
        foreach (['/', '/tentang', '/solusi', '/fitur', '/panduan', '/registration-status'] as $publicUrl) {
            $this->get($publicUrl)->assertOk();
        }

        // Health endpoint works
        $this->get('/up')->assertOk();

        // Case-insensitive email login works (e.g. mobile keyboard capitalizing first letter)
        $loginResp = $this->post('/login', [
            'login' => 'MEMBER@NEXORA.CO.ID',
            'password' => 'password',
        ]);
        $this->assertAuthenticatedAs($this->member);
        $loginResp->assertRedirect(route('member.dashboard'));

        // Long link_url (> 255 chars, up to 500 chars) submits cleanly without column overflow
        $assignment = Assignment::create([
            'title' => 'Tugas URL Panjang',
            'description' => 'Tes link URL panjang',
            'created_by' => $this->coordinator->id,
            'department_id' => $this->department->id,
            'target_type' => 'individual',
            'priority' => 'low',
        ]);

        $recipient = AssignmentRecipient::create([
            'assignment_id' => $assignment->id,
            'recipient_type' => 'user',
            'user_id' => $this->member->id,
            'status' => 'in_progress',
        ]);

        $longUrl = 'https://drive.google.com/file/d/'.str_repeat('a', 300).'/view?usp=sharing';
        $submitResp = $this->actingAs($this->member)->post(route('member.tasks.submit', $recipient), [
            'link_url' => $longUrl,
            'notes' => 'Link laporan lengkap',
        ]);
        $submitResp->assertRedirect();
        $this->assertDatabaseHas('submissions', [
            'assignment_recipient_id' => $recipient->id,
            'link_url' => $longUrl,
        ]);

        // Soft-deleting an assignment does not crash member dashboard or show page
        $assignment->delete();
        $this->actingAs($this->member)->get(route('member.dashboard'))->assertOk();
        $this->actingAs($this->member)->get(route('member.tasks.show', $recipient))->assertStatus(404);
    }
}

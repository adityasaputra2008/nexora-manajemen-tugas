<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\Department;
use App\Models\Group;
use App\Models\SiteSetting;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    /**
     * Admin Dashboard: Clean Executive Overview (no duplicated tables from dedicated pages).
     */
    public function dashboard(): View
    {
        $totalActiveUsers = User::where('status', 'approved')->count();
        $pendingAccountsCount = User::where('status', 'pending')->count();
        $activeAssignmentsCount = Assignment::where('status', 'active')->count();
        $departmentsCount = Department::where('is_active', true)->count();
        $groupsCount = Group::count();

        // Role composition breakdown (unique summary data, not a duplicate table)
        $adminCount = User::where('status', 'approved')->where('role', 'admin')->count();
        $coordinatorCount = User::where('status', 'approved')->where('role', 'coordinator')->count();
        $memberCount = User::where('status', 'approved')->where('role', 'member')->count();

        // Submission status summary
        $totalSubmissions = Submission::count();
        $pendingSubmissions = Submission::where('status', 'pending_review')->count();
        $revisionSubmissions = Submission::where('status', 'revision_required')->count();
        $approvedSubmissions = Submission::where('status', 'approved')->count();
        $submissionRate = $totalSubmissions > 0 ? round(($approvedSubmissions / $totalSubmissions) * 100, 1) : 0.0;

        return view('admin.dashboard', compact(
            'totalActiveUsers',
            'pendingAccountsCount',
            'activeAssignmentsCount',
            'departmentsCount',
            'groupsCount',
            'adminCount',
            'coordinatorCount',
            'memberCount',
            'totalSubmissions',
            'pendingSubmissions',
            'revisionSubmissions',
            'approvedSubmissions',
            'submissionRate'
        ));
    }

    /**
     * Export operational summary report as CSV (with CSV formula-injection protection).
     */
    public function exportReport(): StreamedResponse
    {
        $filename = 'nexora-laporan-operasional-'.now()->format('Ymd-His').'.csv';

        ActivityLog::log(
            action: 'report_exported',
            description: 'Laporan operasional CSV diekspor oleh '.auth()->user()->name,
            category: 'system',
            userId: auth()->id()
        );

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Judul Tugas', 'Tag Cakupan', 'Departemen', 'Pembuat', 'Tipe', 'Prioritas', 'Tenggat', 'Jumlah Setoran', 'Disetujui']);

            $assignments = Assignment::with(['department', 'creator', 'submissions'])->latest()->get();

            foreach ($assignments as $task) {
                fputcsv($out, [
                    $this->escapeCsvCell($task->title),
                    $this->escapeCsvCell($task->scope_tag ?? '-'),
                    $this->escapeCsvCell($task->department?->name ?? 'Semua Dept'),
                    $this->escapeCsvCell($task->creator?->name ?? '-'),
                    $task->target_type,
                    $task->priority,
                    $task->due_date ? $task->due_date->format('Y-m-d H:i') : '-',
                    $task->submissions->count(),
                    $task->submissions->where('status', 'approved')->count(),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Approve a pending member account.
     */
    public function approveUser(User $user): RedirectResponse
    {
        $user->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejection_reason' => null,
        ]);

        ActivityLog::log(
            action: 'account_approved',
            description: "Akun baru {$user->name} ({$user->nip}) telah disetujui oleh ".auth()->user()->name,
            category: 'auth',
            subject: $user,
            userId: auth()->id()
        );

        return back()->with('success', "Akun {$user->name} berhasil disetujui.");
    }

    /**
     * Reject a pending member account.
     */
    public function rejectUser(Request $request, User $user): RedirectResponse
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('warning', 'Anda tidak dapat menolak akun Anda sendiri.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:255'],
        ]);

        $user->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        ActivityLog::log(
            action: 'account_rejected',
            description: "Penolakan pendaftaran akun permohonan {$user->name} ({$validated['rejection_reason']})",
            category: 'auth',
            subject: $user,
            userId: auth()->id()
        );

        return back()->with('warning', "Permohonan akun {$user->name} telah ditolak.");
    }

    /**
     * Create a new user account directly by Admin (Admin, Coordinator, or Member).
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'nip' => ['nullable', 'string', 'max:50', 'unique:users,nip'],
            'role' => ['required', 'in:admin,coordinator,member'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nip' => $validated['nip'] ?: null,
            'role' => $validated['role'],
            'department_id' => $validated['department_id'] ?: null,
            'password' => Hash::make($validated['password']),
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);

        ActivityLog::log(
            action: 'account_created_by_admin',
            description: "Akun baru {$user->name} ({$user->role}) dibuat langsung oleh ".auth()->user()->name,
            category: 'auth',
            subject: $user,
            userId: auth()->id()
        );

        return back()->with('success', "Akun {$user->name} ({$user->role}) berhasil dibuat.");
    }

    /**
     * Toggle active/inactive status of an account.
     */
    public function toggleUserStatus(User $user): RedirectResponse
    {
        if ((int) $user->id === (int) auth()->id()) {
            return back()->with('warning', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $user->status === 'approved' ? 'inactive' : 'approved';
        $user->update([
            'status' => $newStatus,
            'approved_at' => $newStatus === 'approved' ? ($user->approved_at ?: now()) : $user->approved_at,
            'approved_by' => $newStatus === 'approved' ? ($user->approved_by ?: auth()->id()) : $user->approved_by,
        ]);

        $statusLabel = $newStatus === 'approved' ? 'diaktifkan kembali' : 'dinonaktifkan';

        ActivityLog::log(
            action: 'account_status_toggled',
            description: "Status akun {$user->name} {$statusLabel} oleh ".auth()->user()->name,
            category: 'auth',
            subject: $user,
            userId: auth()->id()
        );

        return back()->with('success', "Akun {$user->name} berhasil {$statusLabel}.");
    }

    /**
     * Manage all system users.
     */
    public function users(Request $request): View
    {
        $query = User::with('department')->orderBy('created_at', 'desc');

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $departments = Department::where('is_active', true)->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'departments'));
    }

    /**
     * System & Site Settings management.
     */
    public function settings(): View
    {
        $settings = [
            'site_name' => SiteSetting::get('site_name', 'NEXORA'),
            'site_tagline' => SiteSetting::get('site_tagline', 'Manage Tasks. Achieve More.'),
            'site_description' => SiteSetting::get('site_description', 'Task & Workflow Management Platform'),
            'creator_credit' => SiteSetting::get('creator_credit', 'Designed & Developed by Aditya Saputra'),
            'primary_color' => SiteSetting::get('primary_color', '#4169E1'),
            'system_version' => SiteSetting::get('system_version', 'v1.0.0 Enterprise'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update Site Settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:255'],
            'site_description' => ['required', 'string', 'max:1000'],
            'primary_color' => ['required', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
        ]);

        foreach ($validated as $key => $val) {
            SiteSetting::set($key, $val);
        }

        ActivityLog::log(
            action: 'settings_updated',
            description: 'Pengaturan identitas sistem diperbarui oleh '.auth()->user()->name,
            category: 'system',
            userId: auth()->id()
        );

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }

    /**
     * Manage Departments & Groups.
     */
    public function departments(): View
    {
        $departments = Department::withCount(['users', 'groups', 'assignments'])->orderBy('name')->get();
        $groups = Group::with(['department', 'leader', 'members'])->orderBy('name')->get();
        $availableUsers = User::where('status', 'approved')->where('role', 'member')->orderBy('name')->get();

        return view('admin.departments.index', compact('departments', 'groups', 'availableUsers'));
    }

    /**
     * Store new department.
     */
    public function storeDepartment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:30', 'unique:departments,code'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $dept = Department::create($validated);

        ActivityLog::log(
            action: 'department_created',
            description: "Departemen baru '{$dept->name}' ({$dept->code}) dibuat.",
            category: 'system',
            subject: $dept,
            userId: auth()->id()
        );

        return back()->with('success', "Departemen {$dept->name} berhasil ditambahkan.");
    }

    /**
     * Store new group.
     */
    public function storeGroup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'department_id' => ['required', 'exists:departments,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $group = Group::create($validated);

        ActivityLog::log(
            action: 'group_created',
            description: "Kelompok kerja baru '{$group->name}' dibentuk.",
            category: 'system',
            subject: $group,
            userId: auth()->id()
        );

        return back()->with('success', "Kelompok kerja {$group->name} berhasil dibentuk.");
    }

    /**
     * Assign a member to a work group, optionally setting as group leader.
     */
    public function assignGroupMember(Request $request, Group $group): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'is_leader' => ['nullable', 'boolean'],
        ]);

        $user = User::findOrFail($validated['user_id']);
        $isLeader = ! empty($validated['is_leader']);

        $group->members()->syncWithoutDetaching([
            $user->id => ['role_in_group' => $isLeader ? 'leader' : 'member'],
        ]);

        if ($isLeader) {
            $group->update(['leader_id' => $user->id]);
        }

        ActivityLog::log(
            action: 'group_member_assigned',
            description: "Anggota {$user->name} ditambahkan ke kelompok {$group->name}".($isLeader ? ' sebagai Ketua/Pengumpul Utama' : ''),
            category: 'system',
            subject: $group,
            userId: auth()->id()
        );

        return back()->with('success', "Anggota {$user->name} berhasil ditambahkan ke kelompok {$group->name}.");
    }

    /**
     * Remove a member from a work group.
     */
    public function removeGroupMember(Group $group, User $user): RedirectResponse
    {
        $group->members()->detach($user->id);

        if ((int) $group->leader_id === (int) $user->id) {
            $group->update(['leader_id' => null]);
        }

        ActivityLog::log(
            action: 'group_member_removed',
            description: "Anggota {$user->name} dikeluarkan dari kelompok {$group->name}",
            category: 'system',
            subject: $group,
            userId: auth()->id()
        );

        return back()->with('success', "Anggota {$user->name} telah dikeluarkan dari kelompok {$group->name}.");
    }

    /**
     * Full Activity Logs & Audit Trail page.
     */
    public function logs(Request $request): View
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('admin.logs.index', compact('logs'));
    }

    /**
     * Master overview of all assignments and submissions (Board + Checklist Management).
     */
    public function assignments(Request $request): View
    {
        $query = Assignment::with([
            'creator',
            'department',
            'recipients.user',
            'recipients.group',
            'submissions',
            'checklists.completedBy',
        ])->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('scope_tag', 'like', "%{$search}%");
            });
        }

        $assignments = $query->get();

        return view('admin.assignments.index', compact('assignments'));
    }

    /**
     * Page 2 (Admin): Dedicated Task Detail & Interactive To-Do Checklist management.
     */
    public function showAssignment(Assignment $assignment): View
    {
        $assignment->load([
            'creator',
            'department',
            'recipients.user',
            'recipients.group.members',
            'submissions.files',
            'submissions.submitter',
            'submissions.reviewer',
            'checklists.completedBy',
            'comments.user',
        ]);

        return view('admin.assignments.show', compact('assignment'));
    }

    /**
     * Guard against spreadsheet CSV formula injection (=, +, -, @).
     */
    private function escapeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}

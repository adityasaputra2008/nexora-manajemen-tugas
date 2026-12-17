<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\AssignmentChecklist;
use App\Models\AssignmentRecipient;
use App\Models\Comment;
use App\Models\Department;
use App\Models\Group;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoordinatorController extends Controller
{
    /**
     * Coordinator Dashboard: Scope task management and submission review queue.
     */
    public function dashboard(Request $request): View
    {
        $user = auth()->user();
        $scopedDeptId = $user->isAdmin() ? null : $user->department_id;

        // Scope-aware metric counts (prevents cross-department data leakage)
        $totalScopeTasks = Assignment::when($scopedDeptId, fn ($q) => $q->where('department_id', $scopedDeptId))->count();

        $baseSubmissions = Submission::whereHas('assignment', function ($a) use ($scopedDeptId) {
            if ($scopedDeptId) {
                $a->where('department_id', $scopedDeptId);
            }
        });

        $pendingReviewCount = (clone $baseSubmissions)->where('status', 'pending_review')->count();
        $revisionCount = (clone $baseSubmissions)->where('status', 'revision_required')->count();
        $approvedCount = (clone $baseSubmissions)->where('status', 'approved')->count();
        $totalReviewed = $approvedCount + $revisionCount;
        $approvalRate = $totalReviewed > 0 ? round(($approvedCount / $totalReviewed) * 100, 1) : 0.0;

        // Filter status & search
        $statusFilter = $request->query('status', 'pending_review');
        $search = trim((string) $request->query('search', ''));

        $submissionsQuery = (clone $baseSubmissions)->with([
            'assignment.department',
            'submitter.department',
            'recipient.group',
            'files',
        ])->orderBy('submitted_at', 'desc');

        if ($statusFilter !== 'all' && in_array($statusFilter, ['pending_review', 'revision_required', 'approved'], true)) {
            $submissionsQuery->where('status', $statusFilter);
        }

        if ($search !== '') {
            $submissionsQuery->where(function ($q) use ($search) {
                $q->whereHas('assignment', function ($a) use ($search) {
                    $a->where('title', 'like', "%{$search}%")
                        ->orWhere('scope_tag', 'like', "%{$search}%");
                })->orWhereHas('submitter', function ($s) use ($search) {
                    $s->where('name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                })->orWhereHas('recipient.group', function ($g) use ($search) {
                    $g->where('name', 'like', "%{$search}%");
                });
            });
        }

        $submissions = $submissionsQuery->paginate(10)->withQueryString();

        // Selected submission for the right side review drawer (with strict department scope guard)
        $selectedSubmissionId = $request->query('selected_id');
        $selectedSubmission = null;

        if ($selectedSubmissionId) {
            $selectedSubmission = (clone $baseSubmissions)
                ->with(['assignment', 'submitter.department', 'recipient.group', 'files', 'comments.user'])
                ->find($selectedSubmissionId);
        }

        if (! $selectedSubmission && $submissions->isNotEmpty()) {
            $selectedSubmission = Submission::with(['assignment', 'submitter.department', 'recipient.group', 'files', 'comments.user'])
                ->find($submissions->first()->id);
        }

        return view('coordinator.dashboard', compact(
            'totalScopeTasks',
            'pendingReviewCount',
            'revisionCount',
            'approvedCount',
            'approvalRate',
            'statusFilter',
            'search',
            'submissions',
            'selectedSubmission'
        ));
    }

    /**
     * Dedicated page: List all assignments created in coordinator's department scope.
     */
    public function tasks(Request $request): View
    {
        $user = auth()->user();
        $scopedDeptId = $user->isAdmin() ? null : $user->department_id;
        $search = trim((string) $request->query('search', ''));
        $priority = $request->query('priority', '');

        $query = Assignment::with([
            'department',
            'creator',
            'recipients.user',
            'recipients.group',
            'checklists.completedBy',
        ])
            ->withCount('submissions')
            ->when($scopedDeptId, fn ($q) => $q->where('department_id', $scopedDeptId))
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('scope_tag', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($priority, ['low', 'medium', 'high'], true)) {
            $query->where('priority', $priority);
        }

        $assignments = $query->get();

        return view('coordinator.tasks.index', compact('assignments', 'search', 'priority'));
    }

    /**
     * Page 2 (Coordinator): Dedicated Task Detail & Interactive To-Do Checklist management.
     */
    public function showTask(Assignment $assignment): View
    {
        $user = auth()->user();

        if (! $user->isAdmin() && $user->department_id && (int) $assignment->department_id !== (int) $user->department_id) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang melihat tugas dari departemen lain.');
        }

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

        return view('coordinator.tasks.show', compact('assignment'));
    }

    /**
     * Post a discussion comment on an assignment (Coordinator or Admin).
     */
    public function postComment(Request $request, Assignment $assignment): RedirectResponse
    {
        $user = auth()->user();

        if (! $user->isAdmin() && $user->department_id && (int) $assignment->department_id !== (int) $user->department_id) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang mengomentari tugas departemen lain.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Comment::create([
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'message' => trim($validated['message']),
        ]);

        return back()->with('success', 'Pesan diskusi berhasil dikirim.');
    }

    /**
     * Display task creation form.
     */
    public function createTask(): View
    {
        $user = auth()->user();
        $scopedDeptId = $user->isAdmin() ? null : $user->department_id;

        $departments = $scopedDeptId
            ? Department::where('id', $scopedDeptId)->where('is_active', true)->get()
            : Department::where('is_active', true)->orderBy('name')->get();

        $groups = Group::with('leader')
            ->when($scopedDeptId, fn ($q) => $q->where('department_id', $scopedDeptId))
            ->orderBy('name')
            ->get();

        $members = User::where('role', 'member')
            ->where('status', 'approved')
            ->when($scopedDeptId, fn ($q) => $q->where('department_id', $scopedDeptId))
            ->orderBy('name')
            ->get();

        return view('coordinator.tasks.create', compact('departments', 'groups', 'members'));
    }

    /**
     * Store newly created assignment with strict department & recipient validation.
     */
    public function storeTask(Request $request): RedirectResponse
    {
        $user = auth()->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'scope_tag' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
            'department_id' => ['required', 'exists:departments,id'],
            'target_type' => ['required', 'in:individual,group'],
            'recipient_id' => ['required', 'integer'],
            'priority' => ['required', 'in:low,medium,high'],
            'due_date' => ['nullable', 'date'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,docx,zip,png,jpg', 'max:20480'],
            'checklists' => ['nullable', 'array', 'max:30'],
            'checklists.*' => ['nullable', 'string', 'max:255'],
        ]);

        // Scope Enforcement for Coordinator (department)
        if (! $user->isAdmin() && $user->department_id && (int) $validated['department_id'] !== (int) $user->department_id) {
            abort(403, 'Akses Ditolak: Anda hanya berwenang membuat penugasan pada unit/departemen Anda sendiri.');
        }

        // Validate recipient existence & department scope
        if ($validated['target_type'] === 'individual') {
            $targetUser = User::where('id', $validated['recipient_id'])
                ->where('role', 'member')
                ->where('status', 'approved')
                ->first();

            if (! $targetUser) {
                return back()->withInput()->withErrors([
                    'recipient_id' => 'Anggota penerima yang dipilih tidak ditemukan atau belum aktif.',
                ]);
            }

            if (! $user->isAdmin() && $user->department_id && $targetUser->department_id && (int) $targetUser->department_id !== (int) $user->department_id) {
                abort(403, 'Akses Ditolak: Penerima penugasan berada di luar cakupan departemen Anda.');
            }
        } else {
            $targetGroup = Group::find($validated['recipient_id']);

            if (! $targetGroup) {
                return back()->withInput()->withErrors([
                    'recipient_id' => 'Kelompok kerja yang dipilih tidak ditemukan.',
                ]);
            }

            if (! $user->isAdmin() && $user->department_id && (int) $targetGroup->department_id !== (int) $user->department_id) {
                abort(403, 'Akses Ditolak: Kelompok kerja penerima berada di luar cakupan departemen Anda.');
            }
        }

        $attachmentPath = null;
        $attachmentName = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentName = basename($file->getClientOriginalName());
            $attachmentPath = $file->store('assignments', 'local');
        }

        $assignment = Assignment::create([
            'title' => $validated['title'],
            'scope_tag' => $validated['scope_tag'] ?? null,
            'description' => $validated['description'],
            'created_by' => auth()->id(),
            'department_id' => $validated['department_id'],
            'target_type' => $validated['target_type'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'] ?? null,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'status' => 'active',
        ]);

        // Attach recipient
        if ($validated['target_type'] === 'individual') {
            AssignmentRecipient::create([
                'assignment_id' => $assignment->id,
                'recipient_type' => 'user',
                'user_id' => $validated['recipient_id'],
                'status' => 'pending',
            ]);
        } else {
            AssignmentRecipient::create([
                'assignment_id' => $assignment->id,
                'recipient_type' => 'group',
                'group_id' => $validated['recipient_id'],
                'status' => 'pending',
            ]);
        }

        // Save initial checklist items if provided by Coordinator/Admin
        if (! empty($validated['checklists'])) {
            $order = 1;
            foreach ($validated['checklists'] as $itemTitle) {
                $cleanTitle = trim((string) $itemTitle);
                if ($cleanTitle !== '') {
                    AssignmentChecklist::create([
                        'assignment_id' => $assignment->id,
                        'title' => $cleanTitle,
                        'is_completed' => false,
                        'sort_order' => $order++,
                    ]);
                }
            }
        }

        ActivityLog::log(
            action: 'task_created',
            description: "Tugas baru '{$assignment->title}' dibuat oleh ".auth()->user()->name,
            category: 'task',
            subject: $assignment,
            userId: auth()->id()
        );

        return redirect()->route('coordinator.dashboard')
            ->with('success', "Penugasan '{$assignment->title}' berhasil didistribusikan.");
    }

    /**
     * Submit review decision (Approve or Request Revision) with strict department scope check.
     */
    public function reviewSubmission(Request $request, Submission $submission): RedirectResponse
    {
        $user = auth()->user();
        $submission->loadMissing('assignment');

        if (! $submission->assignment) {
            abort(404, 'Penugasan terkait tidak ditemukan.');
        }

        // Prevent cross-department IDOR review
        if (! $user->isAdmin() && $user->department_id && (int) $submission->assignment->department_id !== (int) $user->department_id) {
            abort(403, 'Akses Ditolak: Anda tidak berwenang memeriksa pengumpulan dari departemen lain.');
        }

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,revision'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'review_notes' => ['required_if:decision,revision', 'nullable', 'string', 'max:2000'],
            'criteria' => ['nullable', 'array'],
            'criteria.*.label' => ['nullable', 'string', 'max:255'],
        ], [
            'review_notes.required_if' => 'Catatan review wajib diisi saat meminta revisi kepada anggota.',
        ]);

        $isApproved = $validated['decision'] === 'approve';
        $checklist = [];

        if (! empty($validated['criteria'])) {
            foreach ($validated['criteria'] as $item) {
                $checklist[] = [
                    'label' => trim((string) ($item['label'] ?? '')),
                    'checked' => isset($item['checked']) && (string) $item['checked'] === '1',
                ];
            }
        }

        $submission->update([
            'status' => $isApproved ? 'approved' : 'revision_required',
            'reviewer_id' => auth()->id(),
            'reviewed_at' => now(),
            'score' => $validated['score'] ?? null,
            'review_notes' => $validated['review_notes'] ?? null,
            'criteria_checklist' => $checklist,
        ]);

        // Update parent recipient status
        $recipient = $submission->recipient;
        if ($recipient) {
            $recipient->update([
                'status' => $isApproved ? 'completed' : 'revision_required',
                'completed_at' => $isApproved ? now() : null,
            ]);
        }

        // Add auto comment if review notes provided
        if (! empty($validated['review_notes'])) {
            Comment::create([
                'assignment_id' => $submission->assignment_id,
                'submission_id' => $submission->id,
                'user_id' => auth()->id(),
                'message' => ($isApproved ? '✅ [Disetujui] ' : '⚠️ [Perlu Revisi] ').$validated['review_notes'],
            ]);
        }

        ActivityLog::log(
            action: 'submission_reviewed',
            description: auth()->user()->name.($isApproved ? ' menyetujui' : ' meminta revisi')." pengumpulan tugas '{$submission->assignment->title}'",
            category: 'review',
            subject: $submission,
            userId: auth()->id()
        );

        $msg = $isApproved ? 'Pengumpulan tugas berhasil disetujui.' : 'Permintaan revisi berhasil dikirim ke anggota.';

        return redirect()->route('coordinator.dashboard', [
            'status' => $isApproved ? 'approved' : 'revision_required',
            'selected_id' => $submission->id,
        ])->with('success', $msg);
    }
}

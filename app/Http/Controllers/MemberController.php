<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\AssignmentRecipient;
use App\Models\Comment;
use App\Models\Submission;
use App\Models\SubmissionFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    /**
     * Member Dashboard: Active task lists, metrics, submission form, and comments history.
     */
    public function dashboard(Request $request): View
    {
        $user = auth()->user();
        $userGroupIds = $user->groups()->pluck('groups.id')->toArray();

        // Base query for assignments assigned to this user or their groups (eager-load checklists & comments to prevent N+1)
        $baseQuery = AssignmentRecipient::with([
            'assignment.department',
            'assignment.creator',
            'assignment.checklists.completedBy',
            'assignment.comments.user',
            'group',
            'submissions.files',
            'submissions.reviewer',
        ])
            ->whereHas('assignment')
            ->where(function ($q) use ($user, $userGroupIds) {
                $q->where(function ($sub) use ($user) {
                    $sub->where('recipient_type', 'user')->where('user_id', $user->id);
                })->orWhere(function ($sub) use ($userGroupIds) {
                    $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds);
                });
            });

        // Metrics calculation
        $allRecipients = (clone $baseQuery)->get();
        $totalTasksCount = $allRecipients->count();
        $newTaskCount = $allRecipients->where('status', 'pending')->count();
        $inProgressCount = $allRecipients->whereIn('status', ['in_progress', 'submitted'])->count();
        $completedCount = $allRecipients->where('status', 'completed')->count();
        $revisionCount = $allRecipients->where('status', 'revision_required')->count();

        $dueSoonCount = $allRecipients->filter(function ($item) {
            return $item->status !== 'completed' &&
                   $item->assignment?->due_date &&
                   $item->assignment->due_date->isFuture() &&
                   $item->assignment->due_date->diffInHours(now()) <= 48;
        })->count();

        // Filter tabs: 'all', 'new', 'in_progress', 'due_soon', 'revision', 'completed'
        $tab = $request->query('tab', 'all');
        $search = trim((string) $request->query('search', ''));
        $filteredRecipients = (clone $baseQuery);

        if ($tab === 'new') {
            $filteredRecipients->where('status', 'pending');
        } elseif ($tab === 'in_progress') {
            $filteredRecipients->whereIn('status', ['in_progress', 'submitted']);
        } elseif ($tab === 'revision') {
            $filteredRecipients->where('status', 'revision_required');
        } elseif ($tab === 'completed') {
            $filteredRecipients->where('status', 'completed');
        } elseif ($tab === 'due_soon') {
            $filteredRecipients->where('status', '!=', 'completed')
                ->whereHas('assignment', function ($q) {
                    $q->whereNotNull('due_date')
                        ->where('due_date', '>=', now())
                        ->where('due_date', '<=', now()->addHours(48));
                });
        }

        if ($search !== '') {
            $filteredRecipients->whereHas('assignment', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('scope_tag', 'like', "%{$search}%");
            });
        }

        $recipients = $filteredRecipients->latest()->get();

        return view('member.dashboard', compact(
            'totalTasksCount',
            'newTaskCount',
            'inProgressCount',
            'completedCount',
            'dueSoonCount',
            'revisionCount',
            'tab',
            'search',
            'recipients'
        ));
    }

    /**
     * Page 2: Dedicated Task Detail, Interactive To-Do Checklist, Submission & Discussion.
     */
    public function showTask(AssignmentRecipient $recipient): View
    {
        $this->authorizeRecipient($recipient);

        $recipient->load([
            'assignment.department',
            'assignment.creator',
            'assignment.checklists.completedBy',
            'assignment.comments.user',
            'group.members',
            'submissions.files',
            'submissions.reviewer',
        ]);

        if (! $recipient->assignment) {
            abort(404, 'Penugasan tidak ditemukan.');
        }

        return view('member.tasks.show', compact('recipient'));
    }

    /**
     * Dedicated page: Member progress summary, score history, and work groups.
     */
    public function progress(): View
    {
        $user = auth()->user();
        $userGroupIds = $user->groups()->pluck('groups.id')->toArray();

        $allRecipients = AssignmentRecipient::with(['assignment.department', 'group', 'submissions.reviewer'])
            ->whereHas('assignment')
            ->where(function ($q) use ($user, $userGroupIds) {
                $q->where(fn ($sub) => $sub->where('recipient_type', 'user')->where('user_id', $user->id))
                    ->orWhere(fn ($sub) => $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds));
            })
            ->latest()
            ->get();

        $totalTasksCount = $allRecipients->count();
        $completedCount = $allRecipients->where('status', 'completed')->count();
        $inProgressCount = $allRecipients->whereIn('status', ['pending', 'in_progress', 'submitted'])->count();
        $revisionCount = $allRecipients->where('status', 'revision_required')->count();
        $completionPercent = $totalTasksCount > 0 ? (int) round(($completedCount / $totalTasksCount) * 100) : 0;

        $evaluatedSubmissions = $allRecipients
            ->flatMap->submissions
            ->whereIn('status', ['approved', 'revision_required'])
            ->sortByDesc('reviewed_at');

        $scoredSubmissions = $evaluatedSubmissions->whereNotNull('score');
        $averageScore = $scoredSubmissions->isNotEmpty() ? round((float) $scoredSubmissions->avg('score'), 1) : null;

        $userGroups = $user->groups()->with(['department', 'leader', 'members'])->get();

        return view('member.progress', compact(
            'totalTasksCount',
            'completedCount',
            'inProgressCount',
            'revisionCount',
            'completionPercent',
            'averageScore',
            'evaluatedSubmissions',
            'userGroups'
        ));
    }

    /**
     * Start working on an assignment (changes status from pending to in_progress).
     */
    public function startTask(AssignmentRecipient $recipient): RedirectResponse
    {
        $this->authorizeRecipient($recipient);

        if ($recipient->status === 'pending') {
            $recipient->update([
                'status' => 'in_progress',
                'started_at' => now(),
            ]);

            ActivityLog::log(
                action: 'task_started',
                description: auth()->user()->name." mulai mengerjakan tugas '{$recipient->assignment->title}'",
                category: 'task',
                subject: $recipient->assignment,
                userId: auth()->id()
            );
        }

        return back()->with('success', 'Status pengerjaan tugas diperbarui ke Sedang Dikerjakan.');
    }

    /**
     * Submit an assignment (upload document or safe http/https link).
     */
    public function submitTask(Request $request, AssignmentRecipient $recipient): RedirectResponse
    {
        $this->authorizeRecipient($recipient);

        if ($recipient->status === 'completed') {
            return back()->with('warning', 'Tugas ini sudah selesai dan disetujui oleh Koordinator.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
            'link_url' => ['nullable', 'url:http,https', 'max:500'],
            'file' => ['required_without:link_url', 'nullable', 'file', 'mimes:pdf,docx,zip,png,jpg', 'max:20480'],
        ], [
            'link_url.url' => 'Tautan harus berupa URL valid yang diawali http:// atau https://.',
            'file.required_without' => 'Harap unggah berkas laporan atau masukkan tautan hasil pekerjaan.',
        ]);

        $currentVersion = Submission::where('assignment_recipient_id', $recipient->id)->count() + 1;

        $submission = Submission::create([
            'assignment_id' => $recipient->assignment_id,
            'assignment_recipient_id' => $recipient->id,
            'submitted_by' => auth()->id(),
            'version' => $currentVersion,
            'notes' => $validated['notes'] ?? null,
            'link_url' => $validated['link_url'] ?? null,
            'submitted_at' => now(),
            'status' => 'pending_review',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $originalName = basename($file->getClientOriginalName());
            $path = $file->store('submissions', 'local');

            SubmissionFile::create([
                'submission_id' => $submission->id,
                'file_name' => $originalName,
                'file_path' => $path,
                'file_size' => $file->getSize(),
                'file_mime' => $file->getMimeType(),
            ]);
        }

        $recipient->update([
            'status' => 'submitted',
        ]);

        ActivityLog::log(
            action: 'submission_uploaded',
            description: auth()->user()->name." mengunggah hasil tugas (v{$currentVersion}) untuk '{$recipient->assignment->title}'",
            category: 'task',
            subject: $submission,
            userId: auth()->id()
        );

        return redirect()->route('member.dashboard', ['recipient_id' => $recipient->id])
            ->with('success', 'Hasil penugasan berhasil dikirim untuk diperiksa oleh Koordinator.');
    }

    /**
     * Post a discussion comment on an assignment.
     */
    public function postComment(Request $request, Assignment $assignment): RedirectResponse
    {
        $user = auth()->user();

        // Ensure user is authorized to comment on this assignment
        if (! $user->isAdmin() && ! $user->isCoordinator()) {
            $userGroupIds = $user->groups()->pluck('groups.id')->toArray();
            $hasAccess = $assignment->recipients()
                ->where(function ($q) use ($user, $userGroupIds) {
                    $q->where(function ($sub) use ($user) {
                        $sub->where('recipient_type', 'user')->where('user_id', $user->id);
                    })->orWhere(function ($sub) use ($userGroupIds) {
                        $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds);
                    });
                })->exists();

            if (! $hasAccess) {
                abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses pada penugasan ini.');
            }
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'submission_id' => ['nullable', 'integer'],
        ]);

        $submissionId = null;
        if (! empty($validated['submission_id'])) {
            $submission = Submission::where('id', $validated['submission_id'])
                ->where('assignment_id', $assignment->id)
                ->first();
            $submissionId = $submission?->id;
        }

        Comment::create([
            'assignment_id' => $assignment->id,
            'submission_id' => $submissionId,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }

    /**
     * Security authorization guard for recipient actions.
     */
    private function authorizeRecipient(AssignmentRecipient $recipient): void
    {
        $user = auth()->user();

        if ($recipient->recipient_type === 'user' && (int) $recipient->user_id === (int) $user->id) {
            return;
        }

        if ($recipient->recipient_type === 'group' && $user->groups()->where('groups.id', $recipient->group_id)->exists()) {
            return;
        }

        abort(403, 'Anda tidak memiliki hak akses untuk mengelola penugasan ini.');
    }
}

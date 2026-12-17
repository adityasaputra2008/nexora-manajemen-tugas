<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Assignment;
use App\Models\AssignmentChecklist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChecklistController extends Controller
{
    /**
     * Add a new checklist item to an assignment (Admin or scoped Coordinator only).
     */
    public function store(Request $request, Assignment $assignment): JsonResponse|RedirectResponse
    {
        $this->authorizeManage($assignment);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
        ]);

        $nextOrder = ((int) $assignment->checklists()->max('sort_order')) + 1;

        $item = AssignmentChecklist::create([
            'assignment_id' => $assignment->id,
            'title' => trim($validated['title']),
            'is_completed' => false,
            'sort_order' => $nextOrder,
        ]);

        ActivityLog::log(
            action: 'checklist_added',
            description: auth()->user()->name." menambahkan poin checklist pada tugas '{$assignment->title}'",
            category: 'task',
            subject: $assignment,
            userId: auth()->id()
        );

        if ($request->expectsJson()) {
            return response()->json([
                'item' => [
                    'id' => $item->id,
                    'title' => $item->title,
                    'is_completed' => false,
                    'completed_by_name' => null,
                    'completed_at_human' => null,
                    'toggle_url' => route('checklists.toggle', $item),
                    'delete_url' => route('checklists.destroy', $item),
                ],
                'stats' => $this->buildStats($assignment),
            ], 201);
        }

        return back()->with('success', 'Poin checklist berhasil ditambahkan.');
    }

    /**
     * Toggle completion state of a checklist item (Admin, scoped Coordinator, or assigned Member/Group Member).
     */
    public function toggle(Request $request, AssignmentChecklist $checklist): JsonResponse|RedirectResponse
    {
        $assignment = $checklist->assignment;

        if (! $assignment) {
            abort(404, 'Tugas tidak ditemukan.');
        }

        $this->authorizeToggle($assignment);

        $newState = ! $checklist->is_completed;
        $checklist->update([
            'is_completed' => $newState,
            'completed_by' => $newState ? auth()->id() : null,
            'completed_at' => $newState ? now() : null,
        ]);

        // If a pending member checks off their first item, automatically move recipient to in_progress
        $user = auth()->user();
        if ($newState && $user->isMember()) {
            $userGroupIds = $user->groups()->pluck('groups.id')->toArray();
            $assignment->recipients()
                ->where('status', 'pending')
                ->where(function ($q) use ($user, $userGroupIds) {
                    $q->where(fn ($sub) => $sub->where('recipient_type', 'user')->where('user_id', $user->id))
                        ->orWhere(fn ($sub) => $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds));
                })
                ->update([
                    'status' => 'in_progress',
                    'started_at' => now(),
                ]);
        }

        $checklist->load('completedBy');

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $checklist->id,
                'is_completed' => $checklist->is_completed,
                'completed_by_name' => $checklist->completedBy?->name,
                'completed_at_human' => $checklist->completed_at?->diffForHumans(),
                'stats' => $this->buildStats($assignment),
            ]);
        }

        return back()->with('success', $newState ? 'Poin checklist ditandai selesai.' : 'Poin checklist dibuka kembali.');
    }

    /**
     * Delete a checklist item (Admin or scoped Coordinator only).
     */
    public function destroy(Request $request, AssignmentChecklist $checklist): JsonResponse|RedirectResponse
    {
        $assignment = $checklist->assignment;

        if (! $assignment) {
            abort(404, 'Tugas tidak ditemukan.');
        }

        $this->authorizeManage($assignment);

        $checklist->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'deleted_id' => $checklist->id,
                'stats' => $this->buildStats($assignment),
            ]);
        }

        return back()->with('success', 'Poin checklist berhasil dihapus.');
    }

    /**
     * Admin or scoped Coordinator can add/remove checklist items.
     */
    private function authorizeManage(Assignment $assignment): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isCoordinator() && (! $user->department_id || (int) $assignment->department_id === (int) $user->department_id)) {
            return;
        }

        abort(403, 'Akses Ditolak: Hanya Admin atau Koordinator departemen terkait yang dapat mengubah daftar checklist.');
    }

    /**
     * Admin, scoped Coordinator, or assigned Member/Group Member can toggle checklist completion.
     */
    private function authorizeToggle(Assignment $assignment): void
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return;
        }

        if ($user->isCoordinator() && (! $user->department_id || (int) $assignment->department_id === (int) $user->department_id)) {
            return;
        }

        $userGroupIds = $user->groups()->pluck('groups.id')->toArray();
        $hasAccess = $assignment->recipients()
            ->where(function ($q) use ($user, $userGroupIds) {
                $q->where(fn ($sub) => $sub->where('recipient_type', 'user')->where('user_id', $user->id))
                    ->orWhere(fn ($sub) => $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds));
            })->exists();

        if (! $hasAccess) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki hak akses pada checklist tugas ini.');
        }
    }

    /**
     * @return array{completed: int, total: int, percent: int}
     */
    private function buildStats(Assignment $assignment): array
    {
        $total = $assignment->checklists()->count();
        $completed = $assignment->checklists()->where('is_completed', true)->count();
        $percent = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        return [
            'completed' => $completed,
            'total' => $total,
            'percent' => $percent,
        ];
    }
}

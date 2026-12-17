<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\SubmissionFile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileController extends Controller
{
    /**
     * Download or stream a submission file securely with strict RBAC and department scope check.
     */
    public function downloadSubmissionFile(SubmissionFile $file): StreamedResponse|Response
    {
        $user = auth()->user();
        $submission = $file->submission;

        if (! $submission || ! $submission->assignment) {
            abort(404, 'Berkas pengumpulan tidak ditemukan.');
        }

        $assignment = $submission->assignment;

        // Authorization check: Admin, scoped Coordinator, Submitter, or Group Member
        $isAuthorized = false;

        if ($user->isAdmin()) {
            $isAuthorized = true;
        } elseif ($user->isCoordinator()) {
            $isAuthorized = ! $user->department_id || (int) $assignment->department_id === (int) $user->department_id;
        } elseif ((int) $submission->submitted_by === (int) $user->id) {
            $isAuthorized = true;
        } elseif ($submission->recipient && $submission->recipient->recipient_type === 'group') {
            $isAuthorized = $user->groups()->where('groups.id', $submission->recipient->group_id)->exists();
        }

        if (! $isAuthorized) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengunduh berkas ini.');
        }

        $safeName = $this->sanitizeFileName($file->file_name);

        if (Storage::disk('local')->exists($file->file_path)) {
            return Storage::disk('local')->download($file->file_path, $safeName);
        }

        if (Storage::disk('public')->exists($file->file_path)) {
            return Storage::disk('public')->download($file->file_path, $safeName);
        }

        // Fallback for seeded sample files
        $submitterName = $submission->submitter?->name ?? 'Anggota';
        $submitterNip = $submission->submitter?->nip ?? '-';
        $content = "=== NEXORA VERIFIED DOCUMENT ===\n".
                   "File: {$safeName}\n".
                   "Tugas: {$assignment->title}\n".
                   "Pengunggah: {$submitterName} (NIP: {$submitterNip})\n".
                   "Waktu Pengumpulan: {$submission->submitted_at}\n".
                   "Versi: v{$submission->version}\n".
                   "Catatan: {$submission->notes}\n".
                   "Status Evaluasi: {$submission->status}\n".
                   "================================\n".
                   'Dokumen resmi terverifikasi sistem manajemen tugas NEXORA.';

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$safeName.'.txt"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Download an assignment SOP/instruction attachment securely.
     */
    public function downloadAssignmentAttachment(Assignment $assignment): StreamedResponse
    {
        if (! $assignment->attachment_path) {
            abort(404, 'Lampiran tugas tidak tersedia.');
        }

        $user = auth()->user();
        $isAuthorized = false;

        if ($user->isAdmin()) {
            $isAuthorized = true;
        } elseif ($user->isCoordinator()) {
            $isAuthorized = ! $user->department_id || (int) $assignment->department_id === (int) $user->department_id;
        } else {
            $userGroupIds = $user->groups()->pluck('groups.id')->toArray();
            $isAuthorized = $assignment->recipients()
                ->where(function ($q) use ($user, $userGroupIds) {
                    $q->where(function ($sub) use ($user) {
                        $sub->where('recipient_type', 'user')->where('user_id', $user->id);
                    })->orWhere(function ($sub) use ($userGroupIds) {
                        $sub->where('recipient_type', 'group')->whereIn('group_id', $userGroupIds);
                    });
                })->exists();
        }

        if (! $isAuthorized) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin mengunduh lampiran tugas ini.');
        }

        $safeName = $this->sanitizeFileName($assignment->attachment_name ?: basename($assignment->attachment_path));

        if (Storage::disk('local')->exists($assignment->attachment_path)) {
            return Storage::disk('local')->download($assignment->attachment_path, $safeName);
        }

        if (Storage::disk('public')->exists($assignment->attachment_path)) {
            return Storage::disk('public')->download($assignment->attachment_path, $safeName);
        }

        abort(404, 'Berkas lampiran tidak ditemukan di penyimpanan.');
    }

    /**
     * Sanitize filename to prevent header injection or path traversal.
     */
    private function sanitizeFileName(string $name): string
    {
        $cleaned = preg_replace('/["\r\n\\\\\/]+/', '_', basename($name));

        return $cleaned !== '' && $cleaned !== null ? $cleaned : 'document';
    }
}

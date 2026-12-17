<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\CoordinatorController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - NEXORA System Platform
|--------------------------------------------------------------------------
*/

// Public landing & Registration status check
Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/tentang', [PublicPortalController::class, 'about'])->name('public.about');
Route::get('/solusi', [PublicPortalController::class, 'solutions'])->name('public.solutions');
Route::get('/fitur', [PublicPortalController::class, 'features'])->name('public.features');
Route::get('/panduan', [PublicPortalController::class, 'guide'])->name('public.guide');
Route::get('/registration-status', [PublicPortalController::class, 'checkStatus'])
    ->middleware('throttle:20,1')
    ->name('registration.status');

// Central authenticated dashboard dispatcher
Route::get('/dashboard', [PublicPortalController::class, 'dashboardRedirect'])
    ->middleware(['auth', 'approved'])
    ->name('dashboard');

// Secure file downloads
Route::get('/submissions/files/{file}/download', [FileController::class, 'downloadSubmissionFile'])
    ->middleware(['auth', 'approved'])
    ->name('submissions.files.download');
Route::get('/assignments/{assignment}/attachment', [FileController::class, 'downloadAssignmentAttachment'])
    ->middleware(['auth', 'approved'])
    ->name('assignments.attachment.download');

// Interactive Task Checklists (RBAC enforced in ChecklistController)
Route::middleware(['auth', 'approved'])->group(function () {
    Route::post('/assignments/{assignment}/checklists', [ChecklistController::class, 'store'])
        ->middleware('role:admin,coordinator')
        ->name('assignments.checklists.store');
    Route::patch('/checklists/{checklist}/toggle', [ChecklistController::class, 'toggle'])
        ->name('checklists.toggle');
    Route::delete('/checklists/{checklist}', [ChecklistController::class, 'destroy'])
        ->middleware('role:admin,coordinator')
        ->name('checklists.destroy');
});

// Profile routes for all authenticated & approved users
Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::get('/users/{user}/avatar', [ProfileController::class, 'showAvatar'])->name('users.avatar');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Domain (Protected by role:admin)
Route::middleware(['auth', 'approved', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/users/{user}/approve', [AdminController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/reject', [AdminController::class, 'rejectUser'])->name('users.reject');
    Route::post('/users/{user}/toggle-status', [AdminController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::get('/departments', [AdminController::class, 'departments'])->name('departments.index');
    Route::post('/departments', [AdminController::class, 'storeDepartment'])->name('departments.store');
    Route::post('/groups', [AdminController::class, 'storeGroup'])->name('groups.store');
    Route::post('/groups/{group}/members', [AdminController::class, 'assignGroupMember'])->name('groups.members.store');
    Route::delete('/groups/{group}/members/{user}', [AdminController::class, 'removeGroupMember'])->name('groups.members.destroy');
    Route::get('/logs', [AdminController::class, 'logs'])->name('logs.index');
    Route::get('/assignments', [AdminController::class, 'assignments'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [AdminController::class, 'showAssignment'])->name('assignments.show');
    Route::get('/reports/export', [AdminController::class, 'exportReport'])->name('reports.export');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings.index');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

// Coordinator Domain (Protected by role:coordinator,admin)
Route::middleware(['auth', 'approved', 'role:coordinator,admin'])->prefix('coordinator')->name('coordinator.')->group(function () {
    Route::get('/dashboard', [CoordinatorController::class, 'dashboard'])->name('dashboard');
    Route::get('/tasks', [CoordinatorController::class, 'tasks'])->name('tasks.index');
    Route::get('/tasks/create', [CoordinatorController::class, 'createTask'])->name('tasks.create');
    Route::post('/tasks', [CoordinatorController::class, 'storeTask'])->name('tasks.store');
    Route::get('/tasks/{assignment}', [CoordinatorController::class, 'showTask'])->name('tasks.show');
    Route::post('/assignments/{assignment}/comment', [CoordinatorController::class, 'postComment'])->name('assignments.comment');
    Route::post('/submissions/{submission}/review', [CoordinatorController::class, 'reviewSubmission'])->name('submissions.review');
});

// Member Domain (Protected by role:member)
Route::middleware(['auth', 'approved', 'role:member'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/tasks/{recipient}', [MemberController::class, 'showTask'])->name('tasks.show');
    Route::get('/progress', [MemberController::class, 'progress'])->name('progress');
    Route::post('/tasks/{recipient}/start', [MemberController::class, 'startTask'])->name('tasks.start');
    Route::post('/tasks/{recipient}/submit', [MemberController::class, 'submitTask'])->name('tasks.submit');
    Route::post('/assignments/{assignment}/comment', [MemberController::class, 'postComment'])->name('assignments.comment');
});

require __DIR__.'/auth.php';

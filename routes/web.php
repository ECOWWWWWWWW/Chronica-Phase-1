<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchoolHeadTeacherController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});

Route::middleware(['auth', 'teacher'])->group(function () {

    Route::get('/dashboard', [LessonController::class, 'index'])->name('teacher.dashboard');

    Route::get('/lesson', [LessonController::class, 'create'])->name('lesson.create-lesson');

    Route::post('/lesson/create-from-template', [LessonController::class, 'createFromTemplate'])
        ->name('lesson.create-from-template');

    Route::post('/lesson/template-upload', [LessonController::class, 'uploadTemplate'])->name('lesson.template-upload');

    Route::get('/lesson-draft', [LessonController::class, 'draft'])->name('lesson.draft');

    Route::get('/lesson-dll', [LessonController::class, 'dll'])->name('lesson.dll');

    Route::get('/lesson-approved', [LessonController::class, 'approved'])->name('lesson.approved');

    Route::post('/lesson/{lesson}/reuse', [LessonController::class, 'reuseLesson'])
        ->name('lesson.reuse');

    Route::get('/lesson-archive', [LessonController::class, 'archive'])->name('lesson.archive');

    Route::patch('/lesson/{lesson}/archive', [LessonController::class, 'archiveLesson'])
        ->name('lesson.archive-lesson');

    Route::patch('/lesson/{lesson}/restore', [LessonController::class, 'restoreArchivedLesson'])
        ->name('lesson.restore');

    Route::patch('/lesson/{lesson}/submit', [LessonController::class, 'submitLesson'])
        ->name('lesson.submit');

    Route::patch('/lesson/{lesson}/cancel-resubmission', [LessonController::class, 'cancelResubmission'])
        ->name('lesson.cancel-resubmission');

    Route::patch('/lesson/{lesson}/move-to-draft', [LessonController::class, 'moveToDraft'])
        ->name('lesson.move-to-draft');

    Route::post('/lesson/save', [LessonController::class, 'store'])->name('lesson.store');

    Route::get('/lesson/{lesson}/edit', [LessonController::class, 'edit'])->name('lesson.edit');

    Route::get('/lesson/{lesson}/view', [LessonController::class, 'viewOnly'])
        ->name('lesson.view');

    Route::patch('/lesson/{lesson}/rename', [LessonController::class, 'rename'])
        ->name('lesson.rename');

    Route::patch('/lesson/{lesson}', [LessonController::class, 'update'])->name('lesson.update');

    Route::delete('/lesson/{lesson}', [LessonController::class, 'destroy'])
        ->name('lesson.destroy');

    Route::get('/notifications', [LessonController::class, 'notifications'])->name('notifications.index');

    Route::get('/settings', [LessonController::class, 'settings'])->name('settings');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin_profile/{id}', [AdminController::class, 'showProfile'])->name('admin_profile');

    Route::get('/melc/', [AdminController::class, 'melc'])->name('admin.melc');

    Route::get('/template/', [AdminController::class, 'template'])->name('admin.template');
    Route::get('/admin/settings/', [AdminController::class, 'settings'])->name('admin.settings');

    Route::get('/user_management', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::post('/user_management', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::put('/admin_profile/{id}', [AdminController::class, 'updateProfile'])->name('update.admin_profile');
    Route::delete('/admin_profile', [AdminController::class, 'deleteProfile'])->name('delete.admin_profile');
    Route::delete('/admin_profile/{id}', [AdminController::class, 'deleteUser'])->name('delete.user');
});


//School Head
Route::middleware(['auth', 'school_head'])->group(function () {

    Route::get('/school-head/dashboard', [AdminController::class, 'head'])->name('head.dashboard');

    Route::get('/school-head/reports', [LessonController::class, 'reports'])
        ->name('school-head.reports');

    Route::get('/school-head/teacher-monitoring', [LessonController::class, 'teacherMonitoring'])
        ->name('school-head.monitoring');

    Route::get('/school-head/dashboard', [AdminController::class, 'head'])->name('head.dashboard');

    Route::get('/school-head/settings', [ProfileController::class, 'headSettings'])->name('head.settings');

    Route::get('/school-head/queue', [LessonController::class, 'approvalQueue'])->name('head.approve');

    Route::get('/school-head/review/{lesson}', [LessonController::class, 'reviewLesson'])
        ->name('school-head.review');

    Route::post('/school-head/review/{lesson}/action', [LessonController::class, 'reviewAction'])
        ->name('school-head.review.action');

    Route::get('/school-head/submitted-lessons', [LessonController::class, 'schoolHeadSubmittedLessons'])
        ->name('school-head.submitted-lessons');

    Route::get('/school-head/lesson/{lesson}/view', [LessonController::class, 'schoolHeadViewLesson'])
        ->name('school-head.lesson.view');

    Route::patch('/school-head/lesson/{lesson}/approve', [LessonController::class, 'approveLesson'])
        ->name('school-head.lesson.approve');

    Route::patch('/school-head/lesson/{lesson}/return', [LessonController::class, 'returnLesson'])
        ->name('school-head.lesson.return');

    Route::get('/school-head/notifications', [LessonController::class, 'notifications'])
        ->name('school-head.notifications.index');

    Route::get('/school-head/teachers', [SchoolHeadTeacherController::class, 'index'])
        ->name('school-head.teachers');

    Route::post('/school-head/teachers', [SchoolHeadTeacherController::class, 'store'])
        ->name('school-head.teachers.store');
});

Route::middleware(['auth'])->group(function () {
    Route::patch('/notifications/{notification}/dismiss', [LessonController::class, 'dismissNotification'])
        ->name('notifications.dismiss');

    Route::patch('/notifications/{notification}/open', [LessonController::class, 'openNotification'])
        ->name('notifications.open');

    Route::get('/notifications/unread-count', [LessonController::class, 'unreadNotificationCount'])
        ->name('notifications.unread-count');

    Route::get('/lesson-search', [LessonController::class, 'searchLessons'])
        ->name('lesson.search');
});

Route::post('/lesson/{lesson}/onlyoffice/callback', [LessonController::class, 'onlyOfficeCallback'])
    ->name('lesson.onlyoffice.callback');
require __DIR__ . '/auth.php';

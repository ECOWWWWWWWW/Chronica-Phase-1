<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchoolHeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});



Route::middleware(['auth', 'teacher'])->group(function () {
    Route::get('/dashboard', [LessonController::class, 'index'])
        ->name('teacher.dashboard');

    Route::get('/lesson', [LessonController::class, 'create'])
        ->name('lesson.create-lesson');

    Route::post('/lesson/create-from-template', [LessonController::class, 'createFromTemplate'])
        ->name('lesson.create-from-template');

    Route::post('/lesson/template-upload', [LessonController::class, 'uploadTemplate'])
        ->name('lesson.template-upload');

    Route::get('/lesson-draft', [LessonController::class, 'draft'])
        ->name('lesson.draft');

    Route::get('/lesson-dll', [LessonController::class, 'dll'])
        ->name('lesson.dll');

    Route::get('/lesson-approved', [LessonController::class, 'approved'])
        ->name('lesson.approved');

    Route::get('/lesson-archive', [LessonController::class, 'archive'])
        ->name('lesson.archive');

    Route::post('/lesson/save', [LessonController::class, 'store'])
        ->name('lesson.store');

    Route::post('/lesson/{lesson}/reuse', [LessonController::class, 'reuseLesson'])
        ->name('lesson.reuse');

    Route::get('/lesson/{lesson}/edit', [LessonController::class, 'edit'])
        ->name('lesson.edit');

    Route::get('/lesson/{lesson}/view', [LessonController::class, 'viewOnly'])
        ->name('lesson.view');

    Route::patch('/lesson/{lesson}', [LessonController::class, 'update'])
        ->name('lesson.update');

    Route::patch('/lesson/{lesson}/rename', [LessonController::class, 'rename'])
        ->name('lesson.rename');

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

    Route::delete('/lesson/{lesson}', [LessonController::class, 'destroy'])
        ->name('lesson.destroy');

    Route::get('/notifications', [LessonController::class, 'notifications'])
        ->name('notifications.index');

    Route::get('/settings', [LessonController::class, 'settings'])
        ->name('settings');

    Route::patch('/settings/password', [LessonController::class, 'updateTeacherPassword'])
        ->name('teacher.settings.password');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});



Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/admin_profile/{id}', [AdminController::class, 'showProfile'])
        ->name('admin_profile');

    Route::put('/admin_profile/{id}', [AdminController::class, 'updateProfile'])
        ->name('update.admin_profile');

    Route::delete('/admin_profile', [AdminController::class, 'deleteProfile'])
        ->name('delete.admin_profile');

    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])
        ->name('admin.users.delete');

    Route::get('/melc', [AdminController::class, 'melc'])
        ->name('admin.melc');

    Route::get('/template', [AdminController::class, 'template'])
        ->name('admin.template');

    Route::post('/template', [AdminController::class, 'storeTemplate'])
        ->name('admin.template.store');

    Route::patch('/template/{template}/default', [AdminController::class, 'setDefaultTemplate'])
        ->name('admin.template.default');

    Route::delete('/template/{template}', [AdminController::class, 'deleteTemplate'])
        ->name('admin.template.delete');

    Route::get('/admin/settings', [AdminController::class, 'settings'])
        ->name('admin.settings');

    Route::patch('/admin/settings', [AdminController::class, 'updateSettings'])
        ->name('admin.settings.update');

    Route::patch('/admin/settings/password', [AdminController::class, 'updatePassword'])
        ->name('admin.settings.password');

    Route::get('/user_management', [AdminController::class, 'users'])
        ->name('admin.users');

    Route::post('/user_management', [AdminController::class, 'storeUser'])
        ->name('admin.users.store');

    Route::patch('/admin/users/{user}', [AdminController::class, 'updateUser'])
        ->name('admin.users.update');
});



Route::middleware(['auth', 'school_head'])->group(function () {
    Route::get('/school-head/dashboard', [SchoolHeadController::class, 'dashboard'])
        ->name('head.dashboard');

    Route::get('/school-head/reports', [SchoolHeadController::class, 'reports'])
        ->name('school-head.reports');

    Route::get('/school-head/teacher-monitoring', [SchoolHeadController::class, 'teacherMonitoring'])
        ->name('school-head.monitoring');
        
    Route::get('/school-head/settings', [SchoolHeadController::class, 'settings'])
        ->name('school-head.settings');

    Route::patch('/school-head/settings/password', [SchoolHeadController::class, 'updatePassword'])
        ->name('school-head.settings.password');

    Route::get('/school-head/queue', [SchoolHeadController::class, 'approvalQueue'])
        ->name('head.approve');

    Route::get('/school-head/review/{lesson}', [SchoolHeadController::class, 'reviewLesson'])
        ->name('school-head.review');

    Route::post('/school-head/review/{lesson}/action', [SchoolHeadController::class, 'reviewAction'])
        ->name('school-head.review.action');

    Route::get('/school-head/teachers', [SchoolHeadController::class, 'teachers'])
        ->name('school-head.teachers');

    Route::post('/school-head/teachers', [SchoolHeadController::class, 'store'])
        ->name('school-head.teachers.store');

    Route::get('/school-head/notifications', [LessonController::class, 'notifications'])
        ->name('school-head.notifications.index');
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

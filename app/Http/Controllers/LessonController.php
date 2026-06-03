<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\AppNotification;
use App\Models\LessonTemplate;
use Illuminate\Support\Facades\Storage;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
        ]);

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Lesson saved successfully.',
            'lesson' => $lesson,
            'update_url' => route('lesson.update', $lesson),
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if (! in_array($lesson->status, ['draft', 'returned'], true)) {
            return response()->json([
                'message' => 'Only draft or returned lessons can be edited.',
            ], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? $lesson->subject,
            'grade_level' => $validated['grade_level'] ?? $lesson->grade_level,
        ]);

        return response()->json([
            'message' => 'Lesson updated successfully.',
            'lesson' => $lesson,
            'update_url' => route('lesson.update', $lesson),
        ]);
    }

    public function edit(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if (! in_array($lesson->status, ['draft', 'returned'])) {
            return redirect()
                ->route('lesson.view', $lesson)
                ->with('error', 'This lesson is already submitted and can only be viewed.');
        }

        if (!$lesson->file_path) {
            return view('teacher.create-lesson', [
                'lesson' => $lesson,
            ]);
        }

        $laravelUrl = rtrim(env('ONLYOFFICE_LARAVEL_URL', config('app.url')), '/');

        $fileUrl = $laravelUrl . '/storage/' . $lesson->file_path;
        $callbackUrl = $laravelUrl . route('lesson.onlyoffice.callback', $lesson, false);

        Log::info('ONLYOFFICE editor config generated', [
            'lesson_id' => $lesson->id,
            'laravelUrl' => $laravelUrl,
            'fileUrl' => $fileUrl,
            'callbackUrl' => $callbackUrl,
        ]);

        $canEditDocument = in_array($lesson->status, ['draft', 'returned']);

        if ($lesson->status === 'returned' && ! $lesson->has_revision_changes) {
            $lesson->update([
                'has_revision_changes' => true,
            ]);
        }

        $config = [
            'document' => [
                'fileType' => 'docx',
                'key' => $lesson->document_key,
                'title' => $lesson->file_name ?? $lesson->title . '.docx',
                'url' => $fileUrl,

                'permissions' => [
                    'edit' => $canEditDocument,
                    'download' => true,
                    'print' => true,
                    'comment' => true,
                    'review' => true,
                    'copy' => true,
                    'fillForms' => $canEditDocument,
                    'modifyContentControl' => $canEditDocument,
                ],
            ],

            'editorConfig' => [
                'mode' => $canEditDocument ? 'edit' : 'view',

                'callbackUrl' => $callbackUrl,

                'user' => [
                    'id' => (string) auth()->id(),
                    'name' => trim((auth()->user()->fname ?? '') . ' ' . (auth()->user()->lname ?? '')) ?: 'Teacher',
                ],

                'customization' => [
                    'forcesave' => true,
                ],
            ],
        ];

        return view('teacher.create-lesson', [
            'lesson' => $lesson,
            'config' => $config,
        ]);
    }

    public function viewOnly(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if (! $lesson->file_path) {
            return back()->with('error', 'This lesson has no document file.');
        }

        $laravelUrl = rtrim(env('ONLYOFFICE_LARAVEL_URL', config('app.url')), '/');

        $fileUrl = $laravelUrl . '/storage/' . $lesson->file_path;

        $config = [
            'document' => [
                'fileType' => $lesson->file_type ?? 'docx',
                'key' => $lesson->document_key,
                'title' => $lesson->file_name ?? $lesson->title . '.docx',
                'url' => $fileUrl,
            ],
            'documentType' => 'word',
            'editorConfig' => [
                'mode' => 'view',
                'user' => [
                    'id' => (string) Auth::id(),
                    'name' => trim((Auth::user()->fname ?? '') . ' ' . (Auth::user()->lname ?? '')) ?: 'Teacher',
                ],
            ],
            'height' => '100%',
            'width' => '100%',
        ];

        return view('teacher.view-lesson', [
            'lesson' => $lesson,
            'config' => $config,
        ]);
    }

    public function destroy(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if (! in_array($lesson->status, ['draft', 'archived'], true)) {
            return back()->with('error', 'Only draft or archived lessons can be deleted.');
        }

        $previousStatus = $lesson->status;

        if ($lesson->file_path) {
            $filePath = storage_path('app/public/' . $lesson->file_path);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $lesson->delete();

        if ($previousStatus === 'archived') {
            return redirect()
                ->route('lesson.archive')
                ->with('success', 'Archived lesson deleted successfully.');
        }

        return redirect()
            ->route('lesson.draft')
            ->with('success', 'Draft deleted successfully.');
    }

    public function rename(Request $request, Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
            'section' => ['nullable', 'string', 'max:255'],
            'term' => ['nullable', 'string', 'max:255'],
        ]);

        $title = $this->generateUniqueLessonTitle(trim($validated['title']), Auth::id(), $lesson->id);

        $lesson->update([
            'title' => $title,
            'file_name' => $title . '.docx',
            'subject' => $validated['subject'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'section' => $validated['section'] ?? null,
            'term' => $validated['term'] ?? null,
        ]);

        return response()->json([
            'message' => 'Lesson details updated successfully.',
            'lesson' => $lesson,
        ]);
    }

    public function onlyOfficeCallback(Request $request, Lesson $lesson)
    {
        if (! $this->isValidOnlyOfficeCallback($request)) {
            Log::warning('ONLYOFFICE callback denied', [
                'lesson_id' => $lesson->id,
                'ip' => $request->ip(),
            ]);

            return response()->json(['error' => 1], 403);
        }

        Log::info('ONLYOFFICE callback received', [
            'lesson_id' => $lesson->id,
            'data' => $request->all(),
        ]);

        $data = $request->all();

        try {
            if (! $lesson->file_path) {
                return response()->json(['error' => 0]);
            }

            if (! in_array($lesson->status, ['draft', 'returned'], true)) {
                Log::warning('ONLYOFFICE callback ignored for view-only lesson', [
                    'lesson_id' => $lesson->id,
                    'status' => $lesson->status,
                ]);

                return response()->json(['error' => 0]);
            }

            if (in_array(($data['status'] ?? null), [2, 6], true) && isset($data['url'])) {
                Log::info('ONLYOFFICE trying to download edited file', [
                    'url' => $data['url'],
                ]);

                $response = Http::timeout(60)->get($data['url']);

                if (!$response->successful()) {
                    Log::error('ONLYOFFICE download failed', [
                        'url' => $data['url'],
                        'status' => $response->status(),
                        'body' => $response->body(),
                    ]);

                    return response()->json(['error' => 1]);
                }

                Storage::disk('public')->put($lesson->file_path, $response->body());

                if ($lesson->status === 'returned') {
                    $lesson->update([
                        'has_revision_changes' => true,
                    ]);
                }

                Log::info('ONLYOFFICE document saved successfully', [
                    'lesson_id' => $lesson->id,
                    'file_path' => $lesson->file_path,
                ]);
            }

            return response()->json(['error' => 0]);
        } catch (\Throwable $e) {
            Log::error('ONLYOFFICE callback error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json(['error' => 1]);
        }
    }


    public function index()
    {
        $teacherId = Auth::id();

        $settings = $this->getSystemSettings();

        $timezone = 'Asia/Manila';

        $now = now($timezone);

        $startOfWeek = $now->copy()->startOfWeek();

        $endOfWeek = $now->copy()->endOfWeek();

        $currentWeekDeadline = $this->getCurrentWeekDeadline($settings);

        $deadlineHasPassed = $now->greaterThan($currentWeekDeadline);

        $firstSubmissionThisWeek = Lesson::where('teacher_id', $teacherId)
            ->whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$startOfWeek, $endOfWeek])
            ->orderBy('submitted_at')
            ->first();

        if ($firstSubmissionThisWeek) {
            $submittedAt = $firstSubmissionThisWeek->submitted_at->timezone('Asia/Manila');

            if ($submittedAt->lessThanOrEqualTo($currentWeekDeadline)) {
                $weeklyComplianceStatus = 'On Time';
                $weeklyComplianceColor = 'green';
            } else {
                $weeklyComplianceStatus = 'Late';
                $weeklyComplianceColor = 'red';
            }
        } else {
            if ($deadlineHasPassed) {
                $weeklyComplianceStatus = 'Missing';
                $weeklyComplianceColor = 'red';
            } else {
                $weeklyComplianceStatus = 'Pending Submission';
                $weeklyComplianceColor = 'amber';
            }
        }

        $firstSubmittedThisWeek = $firstSubmissionThisWeek?->submitted_at
            ? $firstSubmissionThisWeek->submitted_at->timezone('Asia/Manila')->format('M d, h:i A')
            : null;

        $pendingCount = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'pending')
            ->count();

        $draftCount = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'draft')
            ->count();

        $approvedCount = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'approved')
            ->count();

        $revisionCount = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'returned')
            ->count();

        $submittedThisWeek = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'pending')
            ->whereBetween('submitted_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $createdThisMonth = Lesson::where('teacher_id', $teacherId)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $approvedThisWeek = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'approved')
            ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $reviewedCount = Lesson::where('teacher_id', $teacherId)
            ->whereIn('status', ['approved', 'returned'])
            ->count();

        $approvalRate = $reviewedCount > 0
            ? round(($approvedCount / $reviewedCount) * 100)
            : 0;

        $recentLessons = Lesson::where('teacher_id', $teacherId)
            ->latest('updated_at')
            ->take(5)
            ->get();

        $draftsThisWeek = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'draft')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

        $reviewedLessons = Lesson::where('teacher_id', $teacherId)
            ->whereNotNull('submitted_at')
            ->whereNotNull('approved_at')
            ->where('status', 'approved')
            ->get();

        $averageReviewTime = $reviewedLessons->count() > 0
            ? round($reviewedLessons->avg(function ($lesson) {
                return $lesson->submitted_at->diffInHours($lesson->approved_at);
            }), 1)
            : 0;

        return view('teacher.index', compact(
            'pendingCount',
            'draftCount',
            'approvedCount',
            'revisionCount',
            'submittedThisWeek',
            'createdThisMonth',
            'approvedThisWeek',
            'approvalRate',
            'recentLessons',
            'draftsThisWeek',
            'averageReviewTime',
            'settings',
            'weeklyComplianceStatus',
            'weeklyComplianceColor',
            'firstSubmittedThisWeek',
            'currentWeekDeadline',
            'deadlineHasPassed',
        ));
    }

    public function draft()
    {
        $lessons = Lesson::where('teacher_id', Auth::id())
            ->where('status', 'draft')
            ->orderByDesc('updated_at')
            ->get();

        return view('teacher.draft', compact('lessons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('teacher.create-lesson', [
            'lesson' => null,
        ]);
    }

    public function createFromTemplate()
    {
        $template = LessonTemplate::where('is_default', true)->first();

        if (! $template) {
            return redirect()
                ->route('lesson.create-lesson')
                ->with('error', 'No default lesson plan template is set. Please ask the admin to upload one.');
        }

        $templatePath = storage_path('app/public/' . $template->file_path);

        if (! file_exists($templatePath)) {
            return redirect()
                ->route('lesson.create-lesson')
                ->with('error', 'The default lesson plan template file was not found.');
        }

        $title = $this->generateUniqueLessonTitle('Untitled Lesson Plan');

        $fileName = $title . '.docx';

        $path = 'lessons/' . Str::uuid() . '.docx';

        Storage::disk('public')->put(
            $path,
            file_get_contents($templatePath)
        );

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $title,
            'subject' => null,
            'grade_level' => null,
            'section' => null,
            'term' => null,

            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => 'docx',
            'document_key' => 'lesson-' . Str::uuid(),

            'status' => 'draft',
            'has_revision_changes' => false,
            'is_revision_resubmitted' => false,
        ]);

        return redirect()->route('lesson.edit', $lesson);
    }

    public function uploadTemplate(Request $request)
    {
        $validated = $request->validate([
            'template' => ['required', 'file', 'mimes:docx', 'extensions:docx', 'max:20480'],
            'title' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $validated['template'];

        $path = $file->store('lessons', 'public');

        $baseTitle = $validated['title'] ?? pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $title = $this->generateUniqueLessonTitle($baseTitle);
        $fileName = $title . '.docx';

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $title,

            'subject' => $validated['subject'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => 'docx',
            'document_key' => 'lesson-' . uniqid() . '-' . time(),
            'status' => 'draft',
        ]);

        return response()->json([
            'message' => 'Template uploaded successfully.',
            'lesson' => $lesson,
            'edit_url' => route('lesson.edit', $lesson),
        ]);
    }

    public function dll()
    {
        $lessons = Lesson::where('teacher_id', Auth::id())
            ->whereIn('status', ['pending', 'returned'])
            ->orderByDesc('updated_at')
            ->get();

        return view('teacher.submitted-dll', compact('lessons'));
    }

    public function submitLesson(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if (! in_array($lesson->status, ['draft', 'returned'], true)) {
            return back()->with('error', 'Only draft or returned lessons can be submitted.');
        }

        if ($lesson->status === 'returned' && ! $lesson->has_revision_changes) {
            return back()->with('error', 'Please edit the returned lesson before resubmitting it.');
        }

        $missing = [];

        if (blank($lesson->subject)) {
            $missing[] = 'Subject';
        }

        if (blank($lesson->grade_level)) {
            $missing[] = 'Grade Level';
        }

        if (blank($lesson->section)) {
            $missing[] = 'Section';
        }

        if (blank($lesson->term)) {
            $missing[] = 'Term';
        }

        if (!empty($missing)) {
            return back()->with('error', 'Please complete the following before submitting: ' . implode(', ', $missing) . '.');
        }

        $wasReturned = $lesson->status === 'returned';

        $lesson->update([
            'status' => 'pending',
            'submitted_at' => now(),
            'approved_by' => null,
            'approved_at' => null,
            'e_signature' => null,
            'has_revision_changes' => false,
            'is_revision_resubmitted' => $wasReturned,
        ]);

        $schoolHeads = User::where('role', 'school_head')->get();

        foreach ($schoolHeads as $schoolHead) {
            AppNotification::create([
                'user_id' => $schoolHead->id,
                'lesson_id' => $lesson->id,
                'title' => 'New Lesson Submitted',
                'message' => Auth::user()->fname . ' submitted "' . $lesson->title . '" for review.',
                'type' => 'lesson_submitted',
                'is_read' => false,
            ]);
        }

        return redirect()
            ->route('lesson.dll')
            ->with('success', 'Lesson submitted successfully.');
    }

    public function cancelResubmission(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if ($lesson->status !== 'pending' || ! $lesson->is_revision_resubmitted) {
            return back()->with('error', 'Only resubmitted revision lessons can be cancelled.');
        }

        $lesson->update([
            'status' => 'returned',
            'submitted_at' => null,
            'has_revision_changes' => true,
            'is_revision_resubmitted' => false,
        ]);

        return redirect()
            ->route('lesson.dll')
            ->with('success', 'Resubmission cancelled. You can edit the revision again.');
    }

    public function moveToDraft(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if ($lesson->status !== 'pending') {
            return back()->with('error', 'Only submitted lessons can be moved back to drafts.');
        }

        if ($lesson->is_revision_resubmitted) {
            return back()->with('error', 'Revision resubmissions cannot be moved to drafts. Cancel the resubmission instead.');
        }

        $lesson->update([
            'status' => 'draft',
            'submitted_at' => null,
            'has_revision_changes' => false,
            'is_revision_resubmitted' => false,
        ]);

        return redirect()
            ->route('lesson.draft')
            ->with('success', 'Lesson moved back to drafts successfully.');
    }

    public function approved()
    {
        $teacherId = Auth::id();

        $approvedQuery = Lesson::with('approver')
            ->where('teacher_id', $teacherId)
            ->where('status', 'approved');

        if (request('subject') && request('subject') !== 'all') {
            $approvedQuery->where('subject', request('subject'));
        }

        if (request('term') && request('term') !== 'all') {
            $approvedQuery->where('term', request('term'));
        }

        $approvedLessons = $approvedQuery
            ->orderByDesc('approved_at')
            ->paginate(10)
            ->withQueryString();

        $allApprovedLessons = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'approved')
            ->get();

        $reviewedCount = Lesson::where('teacher_id', $teacherId)
            ->whereIn('status', ['approved', 'returned'])
            ->count();

        $approvedCount = $allApprovedLessons->count();

        $approvalRate = $reviewedCount > 0
            ? round(($approvedCount / $reviewedCount) * 100)
            : 0;

        return view('teacher.approved-lesson', compact(
            'approvedLessons',
            'allApprovedLessons',
            'approvalRate'
        ));
    }

    public function reuseLesson(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if ($lesson->status !== 'approved') {
            return back()->with('error', 'Only approved lessons can be reused.');
        }

        if (! $lesson->file_path) {
            return back()->with('error', 'This approved lesson has no document file to reuse.');
        }

        $oldFilePath = storage_path('app/public/' . $lesson->file_path);

        if (! file_exists($oldFilePath)) {
            return back()->with('error', 'The original lesson file was not found.');
        }

        $newPath = 'lessons/' . Str::uuid() . '.docx';
        $newFilePath = storage_path('app/public/' . $newPath);

        if (! is_dir(dirname($newFilePath))) {
            mkdir(dirname($newFilePath), 0755, true);
        }

        copy($oldFilePath, $newFilePath);

        $title = $this->generateUniqueLessonTitle('Copy of ' . ($lesson->title ?? 'Untitled Lesson Plan'));
        $fileName = $title . '.docx';

        $newLesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $title,
            'subject' => $lesson->subject,
            'section' => $lesson->section,
            'grade_level' => $lesson->grade_level,
            'term' => $lesson->term,

            'file_path' => $newPath,
            'file_name' => $fileName,
            'file_type' => $lesson->file_type ?? 'docx',
            'document_key' => 'lesson-' . uniqid() . '-' . time(),

            'status' => 'draft',
            'remarks' => null,
            'submitted_at' => null,
            'approved_at' => null,
            'approved_by' => null,
            'e_signature' => null,
        ]);

        return redirect()
            ->route('lesson.edit', $newLesson)
            ->with('success', 'Approved lesson reused as a new draft.');
    }

    public function archive()
    {
        $teacherId = Auth::id();

        $query = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'archived');

        if (request('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('grade_level', 'like', "%{$search}%")
                    ->orWhere('section', 'like', "%{$search}%")
                    ->orWhere('term', 'like', "%{$search}%");
            });
        }

        $lessons = $query
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $allArchivedLessons = Lesson::where('teacher_id', $teacherId)
            ->where('status', 'archived')
            ->get();

        $thisSchoolYearCount = $allArchivedLessons
            ->filter(fn($lesson) => $lesson->created_at && $lesson->created_at->year === now()->year)
            ->count();

        $mostArchivedSubject = $allArchivedLessons
            ->pluck('subject')
            ->filter()
            ->countBy()
            ->sortDesc()
            ->keys()
            ->first() ?? 'N/A';

        return view('teacher.archive', compact(
            'lessons',
            'allArchivedLessons',
            'thisSchoolYearCount',
            'mostArchivedSubject'
        ));
    }

    public function archiveLesson(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if ($lesson->status !== 'draft') {
            return back()->with('error', 'Only draft lessons can be archived.');
        }

        Log::info('Archive button clicked', [
            'lesson_id' => $lesson->id,
            'old_status' => $lesson->status,
            'teacher_id' => Auth::id(),
        ]);

        $lesson->status = 'archived';
        $lesson->save();

        Log::info('Lesson archived successfully', [
            'lesson_id' => $lesson->id,
            'new_status' => $lesson->fresh()->status,
        ]);

        return redirect()
            ->route('lesson.draft')
            ->with('success', 'Draft archived successfully.');
    }

    public function restoreArchivedLesson(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

        if ($lesson->status !== 'archived') {
            return back()->with('error', 'Only archived lessons can be restored.');
        }

        $lesson->update([
            'status' => 'draft',
        ]);

        return redirect()
            ->route('lesson.draft')
            ->with('success', 'Archived lesson restored to drafts successfully.');
    }

    public function notifications()
    {
        $notifications = AppNotification::with('lesson')
            ->where('user_id', Auth::id())
            ->where('is_read', false)
            ->latest()
            ->get();

        $totalNotifications = AppNotification::where('user_id', Auth::id())->count();

        $unreadNotifications = AppNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        $readNotifications = AppNotification::where('user_id', Auth::id())
            ->where('is_read', true)
            ->count();

        return view('notifications.index', compact(
            'notifications',
            'totalNotifications',
            'unreadNotifications',
            'readNotifications'
        ));
    }

    public function unreadNotificationCount()
    {
        $count = AppNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'count' => $count,
        ]);
    }

    public function dismissNotification(AppNotification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);

        $notification->update([
            'is_read' => true,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Notification dismissed.');
    }

    public function openNotification(AppNotification $notification)
    {
        abort_unless($notification->user_id === Auth::id(), 403);

        $notification->update([
            'is_read' => true,
        ]);

        $lesson = $notification->lesson;

        if (! $lesson) {
            return redirect()
                ->back()
                ->with('error', 'Related lesson no longer exists.');
        }

        if (Auth::user()->role === 'school_head' && $lesson->status === 'pending') {
            return redirect()->route('school-head.review', $lesson);
        }

        if (Auth::user()->role === 'teacher' && $lesson->status === 'returned') {
            return redirect()->route('lesson.edit', $lesson);
        }

        return redirect()->route('lesson.view', $lesson);
    }

    public function settings()
    {
        return view('teacher.settings');
    }

    public function updateTeacherPassword(Request $request)
    {
        abort_unless(Auth::user()->role === 'teacher', 403);

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->numbers(),
            ],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('settings')
            ->with('success', 'Password updated successfully.');
    }

    public function searchLessons(Request $request)
    {
        $search = trim($request->input('q'));

        $lessons = Lesson::with(['teacher', 'approver'])
            ->when(Auth::user()->role === 'teacher', function ($query) {
                $query->where('teacher_id', Auth::id());
            })
            ->when(Auth::user()->role === 'school_head', function ($query) {
                $query->whereIn('status', ['pending', 'approved', 'returned']);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('grade_level', 'like', "%{$search}%")
                        ->orWhere('section', 'like', "%{$search}%")
                        ->orWhere('term', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%");
                });
            })
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('lesson-search.index', compact('lessons', 'search'));
    }

    private function generateUniqueLessonTitle(string $baseTitle, ?int $teacherId = null, ?int $ignoreLessonId = null): string
    {
        $teacherId = $teacherId ?? Auth::id();

        $baseTitle = trim($baseTitle);
        $title = $baseTitle;
        $counter = 1;

        while (
            Lesson::where('teacher_id', $teacherId)
            ->where('title', $title)
            ->when($ignoreLessonId, function ($query) use ($ignoreLessonId) {
                $query->where('id', '!=', $ignoreLessonId);
            })
            ->exists()
        ) {
            $title = $baseTitle . ' (' . $counter . ')';
            $counter++;
        }

        return $title;
    }

    private function isValidOnlyOfficeCallback(Request $request): bool
    {
        $secret = config('onlyoffice.jwt_secret');

        if (blank($secret)) {
            Log::warning('ONLYOFFICE callback JWT validation skipped because ONLYOFFICE_JWT_SECRET is not configured.');

            return true;
        }

        $header = $request->bearerToken();

        if (! $header) {
            return false;
        }

        $parts = explode('.', $header);

        if (count($parts) !== 3) {
            return false;
        }

        [$encodedHeader, $encodedPayload, $signature] = $parts;
        $expected = $this->base64UrlEncode(
            hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $secret, true)
        );

        if (! hash_equals($expected, $signature)) {
            return false;
        }

        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);

        return is_array($payload);
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        return base64_decode(strtr($value, '-_', '+/')) ?: '';
    }

    private function getSystemSettings(): array
    {
        $schoolYear = SystemSetting::getValue('school_year', '2025-2026');

        $submissionDeadlineDay = SystemSetting::getValue('submission_deadline_day', 'Friday');

        $submissionDeadlineTime = SystemSetting::getValue('submission_deadline_time', '23:59');

        $formattedSubmissionDeadlineTime = Carbon::createFromFormat('H:i', $submissionDeadlineTime)
            ->format('h:i A');

        return [
            'schoolYear' => $schoolYear,
            'submissionDeadlineDay' => $submissionDeadlineDay,
            'submissionDeadlineTime' => $submissionDeadlineTime,
            'formattedSubmissionDeadlineTime' => $formattedSubmissionDeadlineTime,
            'weeklySubmissionDeadline' => $submissionDeadlineDay . ', ' . $formattedSubmissionDeadlineTime,
        ];
    }

    private function getCurrentWeekDeadline(array $settings): Carbon
    {
        $timezone = 'Asia/Manila';

        $startOfWeek = now($timezone)->startOfWeek();

        $dayMap = [
            'Monday' => 0,
            'Tuesday' => 1,
            'Wednesday' => 2,
            'Thursday' => 3,
            'Friday' => 4,
            'Saturday' => 5,
            'Sunday' => 6,
        ];

        $deadlineDay = $settings['submissionDeadlineDay'] ?? 'Friday';
        $deadlineTime = $settings['submissionDeadlineTime'] ?? '23:59';

        [$hour, $minute] = explode(':', $deadlineTime);

        return $startOfWeek
            ->copy()
            ->addDays($dayMap[$deadlineDay] ?? 4)
            ->setTime((int) $hour, (int) $minute, 0);
    }
}

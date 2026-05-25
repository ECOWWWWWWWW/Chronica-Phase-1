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
use Illuminate\Support\Facades\DB;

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
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:draft,pending,approved,rejected,returned'],
        ]);

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? 'draft',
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

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'grade_level' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:draft,pending,approved,rejected,returned'],
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'subject' => $validated['subject'] ?? $lesson->subject,
            'grade_level' => $validated['grade_level'] ?? $lesson->grade_level,
            'content' => $validated['content'] ?? '',
            'status' => $validated['status'] ?? $lesson->status,
            // 'document_key' => 'lesson-' . $lesson->id . '-' . time(),
        ]);

        return response()->json([
            'message' => 'Lesson updated successfully.',
            'lesson' => $lesson,
            'update_url' => route('lesson.update', $lesson),
        ]);
    }

    public function teacherMonitoring()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $startOfWeek = now()->startOfWeek();
        $endOfWeek = now()->endOfWeek();

        $lastWeekStart = now()->subWeek()->startOfWeek();
        $lastWeekEnd = now()->subWeek()->endOfWeek();

        /*
    |--------------------------------------------------------------------------
    | Key Metrics
    |--------------------------------------------------------------------------
    */

        $totalSubmissions = Lesson::whereNotNull('submitted_at')->count();

        $lastWeekSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        $thisWeekSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$startOfWeek, $endOfWeek])
            ->count();

        $submissionGrowth = $lastWeekSubmissions > 0
            ? round((($thisWeekSubmissions - $lastWeekSubmissions) / $lastWeekSubmissions) * 100)
            : ($thisWeekSubmissions > 0 ? 100 : 0);

        $reviewedCount = Lesson::whereIn('status', ['approved', 'returned'])->count();

        $approvedCount = Lesson::where('status', 'approved')->count();

        $approvalRate = $reviewedCount > 0
            ? round(($approvedCount / $reviewedCount) * 100)
            : 0;

        $lastWeekReviewedCount = Lesson::whereIn('status', ['approved', 'returned'])
            ->whereBetween('updated_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        $lastWeekApprovedCount = Lesson::where('status', 'approved')
            ->whereBetween('updated_at', [$lastWeekStart, $lastWeekEnd])
            ->count();

        $lastWeekApprovalRate = $lastWeekReviewedCount > 0
            ? round(($lastWeekApprovedCount / $lastWeekReviewedCount) * 100)
            : 0;

        $approvalRateChange = $approvalRate - $lastWeekApprovalRate;

        $reviewedLessons = Lesson::whereNotNull('submitted_at')
            ->whereNotNull('approved_at')
            ->where('status', 'approved')
            ->get();

        $averageReviewTime = $reviewedLessons->count() > 0
            ? round($reviewedLessons->avg(function ($lesson) {
                return $lesson->submitted_at->diffInHours($lesson->approved_at);
            }), 1)
            : 0;

        $lastWeekReviewedLessons = Lesson::whereNotNull('submitted_at')
            ->whereNotNull('approved_at')
            ->where('status', 'approved')
            ->whereBetween('approved_at', [$lastWeekStart, $lastWeekEnd])
            ->get();

        $lastWeekAverageReviewTime = $lastWeekReviewedLessons->count() > 0
            ? round($lastWeekReviewedLessons->avg(function ($lesson) {
                return $lesson->submitted_at->diffInHours($lesson->approved_at);
            }), 1)
            : 0;

        $averageReviewTimeChange = round($averageReviewTime - $lastWeekAverageReviewTime, 1);

        $totalTeachers = User::where('role', 'teacher')->count();

        $activeTeachers = User::where('role', 'teacher')
            ->whereHas('lessons', function ($query) {
                $query->whereNotNull('submitted_at');
            })
            ->count();

        /*
    |--------------------------------------------------------------------------
    | Weekly Submissions Chart
    |--------------------------------------------------------------------------
    */

        $weeklySubmissions = collect([
            ['id' => 'mon', 'day' => 'Mon', 'date' => now()->startOfWeek()->copy()],
            ['id' => 'tue', 'day' => 'Tue', 'date' => now()->startOfWeek()->copy()->addDay()],
            ['id' => 'wed', 'day' => 'Wed', 'date' => now()->startOfWeek()->copy()->addDays(2)],
            ['id' => 'thu', 'day' => 'Thu', 'date' => now()->startOfWeek()->copy()->addDays(3)],
            ['id' => 'fri', 'day' => 'Fri', 'date' => now()->startOfWeek()->copy()->addDays(4)],
            ['id' => 'sat', 'day' => 'Sat', 'date' => now()->startOfWeek()->copy()->addDays(5)],
            ['id' => 'sun', 'day' => 'Sun', 'date' => now()->startOfWeek()->copy()->addDays(6)],
        ])->map(function ($day) {
            $dateStart = $day['date']->copy()->startOfDay();
            $dateEnd = $day['date']->copy()->endOfDay();

            return [
                'id' => $day['id'],
                'day' => $day['day'],
                'submitted' => Lesson::whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$dateStart, $dateEnd])
                    ->count(),
                'approved' => Lesson::where('status', 'approved')
                    ->whereBetween('approved_at', [$dateStart, $dateEnd])
                    ->count(),
                'revised' => Lesson::where('status', 'returned')
                    ->whereBetween('updated_at', [$dateStart, $dateEnd])
                    ->count(),
            ];
        });

        /*
    |--------------------------------------------------------------------------
    | Teacher Activity Table
    |--------------------------------------------------------------------------
    */

        $teacherActivity = User::where('role', 'teacher')
            ->withCount([
                'lessons as submitted' => function ($query) {
                    $query->whereNotNull('submitted_at');
                },
                'lessons as approved' => function ($query) {
                    $query->where('status', 'approved');
                },
                'lessons as pending' => function ($query) {
                    $query->where('status', 'pending');
                },
                'lessons as returned' => function ($query) {
                    $query->where('status', 'returned');
                },
            ])
            ->get()
            ->map(function ($teacher) {
                $name = trim(($teacher->fname ?? '') . ' ' . ($teacher->lname ?? ''));

                if ($name === '') {
                    $name = $teacher->name ?? 'Unknown Teacher';
                }

                $reviewed = $teacher->approved + $teacher->returned;

                $approvalRate = $reviewed > 0
                    ? round(($teacher->approved / $reviewed) * 100)
                    : 0;

                return [
                    'id' => $teacher->id,
                    'name' => $name,
                    'submitted' => $teacher->submitted,
                    'approved' => $teacher->approved,
                    'pending' => $teacher->pending,
                    'returned' => $teacher->returned,
                    'approvalRate' => $approvalRate,
                ];
            })
            ->sortByDesc('submitted')
            ->values();

        /*
    |--------------------------------------------------------------------------
    | Subject Distribution Chart
    |--------------------------------------------------------------------------
    */

        $subjectDistribution = Lesson::selectRaw('COALESCE(subject, "No Subject") as subject, COUNT(*) as count')
            ->whereNotNull('submitted_at')
            ->groupBy('subject')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => Str::slug($item->subject),
                    'subject' => $item->subject,
                    'count' => $item->count,
                ];
            });

        /*
    |--------------------------------------------------------------------------
    | Insights
    |--------------------------------------------------------------------------
    */

        $topPerformer = $teacherActivity->sortByDesc('approvalRate')->first();

        $mostActive = $teacherActivity->sortByDesc('submitted')->first();

        $needsAttention = $teacherActivity
            ->filter(fn($teacher) => $teacher['submitted'] > 0)
            ->sortBy('approvalRate')
            ->first();

        return view('head.monitor', compact(
            'totalSubmissions',
            'submissionGrowth',
            'approvalRate',
            'approvalRateChange',
            'averageReviewTime',
            'averageReviewTimeChange',
            'activeTeachers',
            'totalTeachers',
            'weeklySubmissions',
            'teacherActivity',
            'subjectDistribution',
            'topPerformer',
            'mostActive',
            'needsAttention'
        ));
    }

    public function edit(Lesson $lesson)
    {
        abort_unless($lesson->teacher_id === Auth::id(), 403);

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
                    'name' => auth()->user()->name ?? 'Teacher',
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
                    'name' => Auth::user()->name ?? 'Teacher',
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

        $previousStatus = $lesson->status;

        if ($lesson->file_path) {
            $filePath = storage_path('app/public/' . $lesson->file_path);

            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
        $mode = $lesson->status === 'draft' ? 'edit' : 'view';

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
        Log::info('ONLYOFFICE callback received', [
            'lesson_id' => $lesson->id,
            'data' => $request->all(),
        ]);

        $data = $request->all();

        try {
            if (in_array(($data['status'] ?? null), [2, 6]) && isset($data['url'])) {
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

                if ($lesson->file_path) {
                    file_put_contents(
                        storage_path('app/public/' . $lesson->file_path),
                        $response->body()
                    );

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
            ->whereIn('status', ['rejected', 'returned'])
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
            ->whereIn('status', ['approved', 'rejected', 'returned'])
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
        ));
    }

    public function approvalQueue()
    {
        $lessons = Lesson::with('teacher')
            ->where('status', 'pending')
            ->latest('submitted_at')
            ->get();

        $pendingLessons = $lessons->map(function ($lesson) {
            $submittedAt = $lesson->submitted_at ?? $lesson->created_at;

            $daysWaiting = $submittedAt
                ? $submittedAt->diffInDays(now())
                : 0;

            return [
                'id' => $lesson->id,
                'teacher' => $lesson->teacher
                    ? trim(($lesson->teacher->fname ?? '') . ' ' . ($lesson->teacher->lname ?? ''))
                    : 'Unknown Teacher',
                'subject' => $lesson->subject ?? 'N/A',
                'grade' => $lesson->grade_level ?? 'N/A',
                'section' => $lesson->section ?? 'N/A',
                'topic' => $lesson->title ?? 'Untitled Lesson Plan',
                'quarter' => $lesson->term ?? 'N/A',
                'dateSubmitted' => $submittedAt
                    ? $submittedAt->format('Y-m-d h:i A')
                    : 'Not submitted',
                'daysWaiting' => $daysWaiting,
                'priority' => $daysWaiting >= 2 ? 'high' : ($daysWaiting >= 1 ? 'medium' : 'high'),
            ];
        })->toArray();

        return view('head.approval-queue', compact('pendingLessons'));
    }

    public function reviewLesson(Lesson $lesson)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $lesson->load('teacher', 'approver');

        if (! $lesson->file_path) {
            return back()->with('error', 'This lesson has no document file.');
        }

        $laravelUrl = rtrim(env('ONLYOFFICE_LARAVEL_URL', config('app.url')), '/');

        $fileUrl = $laravelUrl . '/storage/' . $lesson->file_path;

        $teacherName = $lesson->teacher
            ? trim(($lesson->teacher->fname ?? '') . ' ' . ($lesson->teacher->lname ?? ''))
            : 'Unknown Teacher';

        $lessonData = [
            'id' => $lesson->id,
            'teacher' => $teacherName,
            'learningArea' => $lesson->subject ?? 'N/A',
            'gradeLevel' => $lesson->grade_level ?? 'N/A',
            'week' => $lesson->term ?? 'N/A',
            'sectionTime' => $lesson->section ?? 'N/A',
            'submittedDate' => $lesson->submitted_at
                ? $lesson->submitted_at->timezone('Asia/Manila')->format('Y-m-d h:i A')
                : 'Not submitted',
            'status' => $lesson->status,
            'preparedBy' => $teacherName,
            'checkedBy' => $lesson->approver
                ? trim(($lesson->approver->fname ?? '') . ' ' . ($lesson->approver->lname ?? ''))
                : '',
        ];

        $config = [
            'document' => [
                'fileType' => $lesson->file_type ?? 'docx',
                'key' => $lesson->document_key . '-review',
                'title' => $lesson->file_name ?? $lesson->title . '.docx',
                'url' => $fileUrl,

                'permissions' => [
                    'edit' => false,
                    'download' => true,
                    'print' => true,
                    'comment' => false,
                    'review' => false,
                    'copy' => true,
                ],
            ],

            'documentType' => 'word',

            'editorConfig' => [
                'mode' => 'view',

                'user' => [
                    'id' => (string) Auth::id(),
                    'name' => Auth::user()->fname . ' ' . Auth::user()->lname,
                ],
            ],

            'height' => '100%',
            'width' => '100%',
        ];

        return view('head.modal.review-lesson', compact('lessonData', 'lesson', 'config'));
    }

    public function reviewAction(Request $request, Lesson $lesson)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $validated = $request->validate([
            'action_type' => ['required', 'in:approve,return'],
            'signature' => ['required', 'string', 'max:255'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        if ($validated['action_type'] === 'approve') {
            $lesson->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => Auth::id(),
                'e_signature' => $validated['signature'] ?? null,
                'remarks' => $validated['comment'] ?? null,
                'has_revision_changes' => false,
                'is_revision_resubmitted' => false,
            ]);

            $title = 'Lesson Approved';
            $message = 'Your lesson "' . $lesson->title . '" has been approved.';
            $type = 'lesson_approved';
        } else {
            $lesson->update([
                'status' => 'returned',
                'remarks' => $validated['comment'] ?? null,
                'approved_at' => null,
                'approved_by' => null,
                'e_signature' => null,
                'has_revision_changes' => false,
                'is_revision_resubmitted' => false,
                'document_key' => 'lesson-' . uniqid() . '-' . time(),
            ]);

            $title = 'Revision Needed';
            $message = 'Your lesson "' . $lesson->title . '" needs revision. Please check the feedback.';
            $type = 'lesson_returned';
        }

        AppNotification::create([
            'user_id' => $lesson->teacher_id,
            'lesson_id' => $lesson->id,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'is_read' => false,
        ]);

        return redirect()
            ->route('head.approve')
            ->with('success', 'Lesson review action saved successfully.');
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
        $templatePath = storage_path('app/templates/default-lesson-template.docx');

        if (!file_exists($templatePath)) {
            abort(404, 'Default lesson template not found.');
        }

        $title = $this->generateUniqueLessonTitle('Untitled Lesson Plan');
        $fileName = $title . '.docx';
        $path = 'lessons/' . Str::uuid() . '.docx';
        $destinationPath = storage_path('app/public/' . $path);

        if (!is_dir(dirname($destinationPath))) {
            mkdir(dirname($destinationPath), 0755, true);
        }

        copy($templatePath, $destinationPath);

        $lesson = Lesson::create([
            'teacher_id' => Auth::id(),
            'title' => $title,
            'subject' => null,
            'grade_level' => null,
            'content' => null,
            'file_path' => $path,
            'file_name' => $fileName,
            'file_type' => 'docx',
            'document_key' => 'lesson-' . uniqid() . '-' . time(),
            'status' => 'draft',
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
            'content' => null,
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
            ->whereIn('status', ['approved', 'returned', 'rejected'])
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

    public function approveLesson(Lesson $lesson)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $lesson->update([
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $lesson->teacher_id,
            'lesson_id' => $lesson->id,
            'title' => 'Lesson Approved',
            'message' => 'Your lesson "' . $lesson->title . '" has been approved.',
            'type' => 'lesson_approved',
            'is_read' => false,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Lesson approved successfully.');
    }

    public function rejectLesson(Lesson $lesson)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $lesson->update([
            'status' => 'returned',
        ]);

        AppNotification::create([
            'user_id' => $lesson->teacher_id,
            'lesson_id' => $lesson->id,
            'title' => 'Lesson Returned for Revision',
            'message' => 'Your lesson "' . $lesson->title . '" was returned for revision.',
            'type' => 'lesson_returned',
            'is_read' => false,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Lesson returned for revision.');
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

    public function searchLessons(Request $request)
    {
        $search = trim($request->input('q'));

        $lessons = Lesson::with(['teacher', 'approver'])
            ->when(Auth::user()->role === 'teacher', function ($query) {
                $query->where('teacher_id', Auth::id());
            })
            ->when(Auth::user()->role === 'school_head', function ($query) {
                $query->whereIn('status', ['pending', 'approved', 'returned', 'rejected']);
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

    public function reports()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $dateRange = request('date_range', 'this-year');
        $reportType = request('report_type', 'overview');

        /*
    |--------------------------------------------------------------------------
    | Date Range Filter
    |--------------------------------------------------------------------------
    */

        $now = now();

        if ($dateRange === 'this-week') {
            $startDate = $now->copy()->startOfWeek();
            $endDate = $now->copy()->endOfWeek();
        } elseif ($dateRange === 'this-month') {
            $startDate = $now->copy()->startOfMonth();
            $endDate = $now->copy()->endOfMonth();
        } elseif ($dateRange === 'this-quarter') {
            $startDate = $now->copy()->firstOfQuarter();
            $endDate = $now->copy()->lastOfQuarter();
        } else {
            // School year example: June to May
            $currentYear = $now->year;

            if ($now->month >= 6) {
                $startDate = now()->setDate($currentYear, 6, 1)->startOfDay();
                $endDate = now()->setDate($currentYear + 1, 5, 31)->endOfDay();
            } else {
                $startDate = now()->setDate($currentYear - 1, 6, 1)->startOfDay();
                $endDate = now()->setDate($currentYear, 5, 31)->endOfDay();
            }
        }

        /*
    |--------------------------------------------------------------------------
    | Summary Cards
    |--------------------------------------------------------------------------
    */

        $totalSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$startDate, $endDate])
            ->count();

        $reviewedCount = Lesson::whereIn('status', ['approved', 'returned'])
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $approvedCount = Lesson::where('status', 'approved')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $approvalRate = $reviewedCount > 0
            ? round(($approvedCount / $reviewedCount) * 100, 1)
            : 0;

        $reviewedLessons = Lesson::where('status', 'approved')
            ->whereNotNull('submitted_at')
            ->whereNotNull('approved_at')
            ->whereBetween('approved_at', [$startDate, $endDate])
            ->get();

        $averageReviewTime = $reviewedLessons->count() > 0
            ? round($reviewedLessons->avg(function ($lesson) {
                return $lesson->submitted_at->diffInMinutes($lesson->approved_at) / 60;
            }), 1)
            : 0;

        $totalTeachers = User::where('role', 'teacher')->count();

        $activeTeachers = User::where('role', 'teacher')
            ->whereHas('lessons', function ($query) use ($startDate, $endDate) {
                $query->whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$startDate, $endDate]);
            })
            ->count();

        $participationRate = $totalTeachers > 0
            ? round(($activeTeachers / $totalTeachers) * 100)
            : 0;

        /*
    |--------------------------------------------------------------------------
    | Monthly Submission Graph
    | Rolling 7 months including current month.
    | If current month is January: Jul, Aug, Sep, Oct, Nov, Dec, Jan.
    | If February: Aug, Sep, Oct, Nov, Dec, Jan, Feb.
    |--------------------------------------------------------------------------
    */

        $monthlyData = collect();

        for ($i = 6; $i >= 0; $i--) {
            $monthDate = now()->copy()->subMonths($i);

            $monthStart = $monthDate->copy()->startOfMonth();
            $monthEnd = $monthDate->copy()->endOfMonth();

            $monthlyData->push([
                'id' => strtolower($monthDate->format('M')),
                'month' => $monthDate->format('M'),
                'submitted' => Lesson::whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$monthStart, $monthEnd])
                    ->count(),
                'approved' => Lesson::where('status', 'approved')
                    ->whereBetween('approved_at', [$monthStart, $monthEnd])
                    ->count(),
                'revised' => Lesson::where('status', 'returned')
                    ->whereBetween('updated_at', [$monthStart, $monthEnd])
                    ->count(),
            ]);
        }

        /*
    |--------------------------------------------------------------------------
    | Status Distribution
    |--------------------------------------------------------------------------
    */

        $statusDistribution = collect([
            [
                'id' => 'approved',
                'name' => 'Approved',
                'value' => Lesson::where('status', 'approved')
                    ->whereBetween('updated_at', [$startDate, $endDate])
                    ->count(),
                'color' => '#10B981',
            ],
            [
                'id' => 'pending',
                'name' => 'Pending',
                'value' => Lesson::where('status', 'pending')
                    ->whereBetween('submitted_at', [$startDate, $endDate])
                    ->count(),
                'color' => '#F59E0B',
            ],
            [
                'id' => 'returned',
                'name' => 'For Revision',
                'value' => Lesson::where('status', 'returned')
                    ->whereBetween('updated_at', [$startDate, $endDate])
                    ->count(),
                'color' => '#DC2626',
            ],
        ]);

        /*
    |--------------------------------------------------------------------------
    | Department Performance
    | Since your DB has no department column, this uses subject as department.
    |--------------------------------------------------------------------------
    */

        $subjects = Lesson::select('subject')
            ->whereNotNull('subject')
            ->where('subject', '!=', '')
            ->distinct()
            ->orderBy('subject')
            ->pluck('subject');

        $departmentPerformance = $subjects->map(function ($subject) use ($startDate, $endDate) {
            $submitted = Lesson::where('subject', $subject)
                ->whereNotNull('submitted_at')
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->count();

            $approved = Lesson::where('subject', $subject)
                ->where('status', 'approved')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->count();

            $rate = $submitted > 0
                ? round(($approved / $submitted) * 100)
                : 0;

            return [
                'id' => \Illuminate\Support\Str::slug($subject),
                'department' => $subject,
                'submitted' => $submitted,
                'approved' => $approved,
                'rate' => $rate,
            ];
        })->values();

        /*
    |--------------------------------------------------------------------------
    | Quarterly Summary
    |--------------------------------------------------------------------------
    */

        $quarterData = collect([
            ['id' => 'q1', 'quarter' => 'Q1', 'months' => [6, 7, 8]],
            ['id' => 'q2', 'quarter' => 'Q2', 'months' => [9, 10, 11]],
            ['id' => 'q3', 'quarter' => 'Q3', 'months' => [12, 1, 2]],
            ['id' => 'q4', 'quarter' => 'Q4', 'months' => [3, 4, 5]],
        ])->map(function ($quarter) use ($startDate, $endDate) {
            $lessons = Lesson::whereNotNull('submitted_at')
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->whereIn(DB::raw('MONTH(submitted_at)'), $quarter['months'])
                ->get();

            $approved = $lessons->where('status', 'approved')->count();

            $approvedWithReviewTime = $lessons
                ->where('status', 'approved')
                ->whereNotNull('approved_at');

            $avgHours = $approvedWithReviewTime->count() > 0
                ? round($approvedWithReviewTime->avg(function ($lesson) {
                    return $lesson->submitted_at->diffInMinutes($lesson->approved_at) / 60;
                }), 1)
                : 0;

            return [
                'id' => $quarter['id'],
                'quarter' => $quarter['quarter'],
                'total' => $lessons->count(),
                'approved' => $approved,
                'avgTime' => $avgHours . 'h',
            ];
        });

        $schoolYearLabel = $startDate->format('Y') . '-' . $endDate->format('Y');

        return view('head.report', compact(
            'dateRange',
            'reportType',
            'totalSubmissions',
            'approvalRate',
            'averageReviewTime',
            'activeTeachers',
            'totalTeachers',
            'participationRate',
            'monthlyData',
            'statusDistribution',
            'departmentPerformance',
            'quarterData',
            'schoolYearLabel'
        ));
    }
}

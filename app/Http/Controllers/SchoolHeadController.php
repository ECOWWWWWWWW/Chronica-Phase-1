<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lesson;
use Illuminate\Support\Str;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Validation\Rules\Password;

class SchoolHeadController extends Controller
{

    public function dashboard()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $settings = $this->getSystemSettings();

        $now = now();
        $currentYear = $now->year;

        if ($now->month >= 6) {
            $startDate = $now->copy()->setDate($currentYear, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear + 1, 5, 31)->endOfDay();
        } else {
            $startDate = $now->copy()->setDate($currentYear - 1, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear, 5, 31)->endOfDay();
        }

        $thisMonthSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->count();

        $lastMonthSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [
                $now->copy()->subMonth()->startOfMonth(),
                $now->copy()->subMonth()->endOfMonth(),
            ])
            ->count();

        $submissionGrowth = $lastMonthSubmissions > 0
            ? round((($thisMonthSubmissions - $lastMonthSubmissions) / $lastMonthSubmissions) * 100)
            : ($thisMonthSubmissions > 0 ? 100 : 0);

        $totalSubmissions = Lesson::whereNotNull('submitted_at')
            ->whereBetween('submitted_at', [$startDate, $endDate])
            ->count();

        $pendingReview = Lesson::where('status', 'pending')->count();

        $reviewedCount = Lesson::whereIn('status', ['approved', 'returned'])
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $approvedCount = Lesson::where('status', 'approved')
            ->whereBetween('updated_at', [$startDate, $endDate])
            ->count();

        $approvalRate = $reviewedCount > 0
            ? round(($approvedCount / $reviewedCount) * 100)
            : 0;

        $totalTeachers = User::where('role', 'teacher')->count();

        $participatingTeachers = User::where('role', 'teacher')
            ->whereHas('lessons', function ($query) use ($startDate, $endDate) {
                $query->whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$startDate, $endDate]);
            })
            ->count();

        $approvalQueue = Lesson::with('teacher')
            ->where('status', 'pending')
            ->latest('submitted_at')
            ->take(5)
            ->get()
            ->map(function ($lesson) {
                return [
                    'id' => $lesson->id,
                    'teacher' => $lesson->teacher
                        ? trim(($lesson->teacher->fname ?? '') . ' ' . ($lesson->teacher->lname ?? ''))
                        : 'Unknown Teacher',
                    'teachingLevel' => $lesson->teacher
                        ? match ($lesson->teacher->teaching_level) {
                            'junior_high' => 'Junior High School',
                            'senior_high' => 'Senior High School',
                            default => 'Not assigned',
                        }
                        : 'Not assigned',
                    'subject' => $lesson->subject ?? 'N/A',
                    'grade' => $lesson->grade_level ?? 'N/A',
                    'date' => $lesson->submitted_at
                        ? $lesson->submitted_at->timezone('Asia/Manila')->format('M d, Y h:i A')
                        : 'Not submitted',
                    'status' => $lesson->status,
                ];
            });

        $monthlyData = collect();

        for ($i = 6; $i >= 0; $i--) {
            $monthDate = now()->copy()->subMonths($i);

            $monthlyData->push([
                'month' => $monthDate->format('M'),
                'submitted' => Lesson::whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [
                        $monthDate->copy()->startOfMonth(),
                        $monthDate->copy()->endOfMonth(),
                    ])
                    ->count(),
                'approved' => Lesson::where('status', 'approved')
                    ->whereBetween('approved_at', [
                        $monthDate->copy()->startOfMonth(),
                        $monthDate->copy()->endOfMonth(),
                    ])
                    ->count(),
                'returned' => Lesson::where('status', 'returned')
                    ->whereBetween('updated_at', [
                        $monthDate->copy()->startOfMonth(),
                        $monthDate->copy()->endOfMonth(),
                    ])
                    ->count(),
            ]);
        }

        $teachingLevelData = collect([
            [
                'label' => 'Junior High School',
                'value' => User::where('role', 'teacher')
                    ->where('teaching_level', 'junior_high')
                    ->count(),
            ],
            [
                'label' => 'Senior High School',
                'value' => User::where('role', 'teacher')
                    ->where('teaching_level', 'senior_high')
                    ->count(),
            ],
        ]);

        return view('head.index', compact(
            'totalSubmissions',
            'submissionGrowth',
            'pendingReview',
            'approvalRate',
            'participatingTeachers',
            'totalTeachers',
            'approvalQueue',
            'monthlyData',
            'teachingLevelData',
            'settings',
        ));
    }

    public function teachers()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $now = now('Asia/Manila');
        $currentYear = $now->year;

        if ($now->month >= 6) {
            $startDate = $now->copy()->setDate($currentYear, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear + 1, 5, 31)->endOfDay();
        } else {
            $startDate = $now->copy()->setDate($currentYear - 1, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear, 5, 31)->endOfDay();
        }

        $searchQuery = request('search', '');
        $filterTeachingLevel = request('teaching_level', 'all');

        $teacherUsers = User::where('role', 'teacher')
            ->with('lessons')
            ->when($searchQuery, function ($query) use ($searchQuery) {
                $query->where(function ($q) use ($searchQuery) {
                    $q->where('fname', 'like', "%{$searchQuery}%")
                        ->orWhere('lname', 'like', "%{$searchQuery}%")
                        ->orWhere('email', 'like', "%{$searchQuery}%");
                });
            })
            ->when($filterTeachingLevel !== 'all', function ($query) use ($filterTeachingLevel) {
                $query->where('teaching_level', $filterTeachingLevel);
            })
            ->orderBy('lname')
            ->get();

        $teachers = $teacherUsers->map(function ($teacher) {
            $lessons = $teacher->lessons;

            $submittedLessons = $lessons->whereNotNull('submitted_at');
            $approvedLessons = $lessons->where('status', 'approved');
            $returnedLessons = $lessons->where('status', 'returned');

            $reviewedLessons = $approvedLessons->count() + $returnedLessons->count();

            $approvalRate = $reviewedLessons > 0
                ? round(($approvedLessons->count() / $reviewedLessons) * 100)
                : 0;

            $approvedWithReviewTime = $lessons
                ->where('status', 'approved')
                ->whereNotNull('submitted_at')
                ->whereNotNull('approved_at');

            $avgReviewTime = $approvedWithReviewTime->count() > 0
                ? round($approvedWithReviewTime->avg(function ($lesson) {
                    return $lesson->submitted_at->diffInMinutes($lesson->approved_at) / 60;
                }), 1) . 'h'
                : '0h';

            $subjects = $submittedLessons
                ->pluck('subject')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            $sections = $submittedLessons
                ->pluck('section')
                ->filter()
                ->unique()
                ->values()
                ->toArray();

            return [
                'id' => $teacher->id,
                'name' => trim(($teacher->fname ?? '') . ' ' . ($teacher->lname ?? '')),
                'email' => $teacher->email,
                'phone' => 'No phone recorded',
                'teachingLevel' => match ($teacher->teaching_level) {
                    'junior_high' => 'Junior High School',
                    'senior_high' => 'Senior High School',
                    default => 'Not assigned',
                },
                'subjects' => count($subjects) > 0 ? $subjects : ['No subjects yet'],
                'sections' => count($sections) > 0 ? $sections : ['No sections yet'],
                'totalLessons' => $submittedLessons->count(),
                'approvedLessons' => $approvedLessons->count(),
                'approvalRate' => $approvalRate,
                'avgReviewTime' => $avgReviewTime,
                'joinDate' => $teacher->created_at?->format('Y-m-d') ?? 'N/A',
            ];
        });

        $totalTeachers = User::where('role', 'teacher')->count();

        $participatingTeachers = User::where('role', 'teacher')
            ->whereHas('lessons', function ($query) use ($startDate, $endDate) {
                $query->whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$startDate, $endDate]);
            })
            ->count();

        $avgApprovalRate = $teachers->count() > 0
            ? round($teachers->avg('approvalRate'))
            : 0;

        $topPerformer = $teachers->sortByDesc('approvalRate')->first();

        return view('head.teacher', compact(
            'teachers',
            'searchQuery',
            'filterTeachingLevel',
            'totalTeachers',
            'participatingTeachers',
            'avgApprovalRate',
            'topPerformer'
        ));
    }

    public function settings()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        return view('head.settings');
    }

    public function updatePassword(Request $request)
    {

        abort_unless(Auth::user()->role === 'school_head', 403);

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
            ->route('school-head.settings')
            ->with('success', 'Password updated successfully.');
    }

    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'unique:users,email'],
            'teaching_level' => ['required', 'in:junior_high,senior_high'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'fname' => $validated['fname'],
            'lname' => $validated['lname'],
            'gender' => $validated['gender'],
            'email' => $validated['email'],
            'teaching_level' => $validated['teaching_level'],

            // Strict security rule:
            // School head can only create teacher accounts.
            'role' => 'teacher',

            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('school-head.teachers')
            ->with('success', 'Teacher account created successfully.');
    }



    public function teacherMonitoring()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $settings = $this->getSystemSettings();

        $timezone = 'Asia/Manila';

        $now = now($timezone);
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();

        $currentWeekDeadline = $this->getCurrentWeekDeadline($settings);
        $deadlineHasPassed = $now->greaterThan($currentWeekDeadline);

        $lastWeekStart = $now->copy()->subWeek()->startOfWeek();
        $lastWeekEnd = $now->copy()->subWeek()->endOfWeek();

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
            ->with(['lessons' => function ($query) use ($startOfWeek, $endOfWeek) {
                $query->whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('submitted_at');
            }])
            ->get()
            ->map(function ($teacher) use ($currentWeekDeadline, $deadlineHasPassed) {
                $name = trim(($teacher->fname ?? '') . ' ' . ($teacher->lname ?? ''));

                if ($name === '') {
                    $name = 'Unknown Teacher';
                }

                $reviewed = $teacher->approved + $teacher->returned;

                $approvalRate = $reviewed > 0
                    ? round(($teacher->approved / $reviewed) * 100)
                    : 0;

                $firstSubmissionThisWeek = $teacher->lessons->first();

                if ($firstSubmissionThisWeek) {
                    $submittedAt = $firstSubmissionThisWeek->submitted_at->timezone('Asia/Manila');

                    if ($submittedAt->lessThanOrEqualTo($currentWeekDeadline)) {
                        $complianceStatus = 'On Time';
                        $complianceColor = 'green';
                    } else {
                        $complianceStatus = 'Late';
                        $complianceColor = 'red';
                    }
                } else {
                    if ($deadlineHasPassed) {
                        $complianceStatus = 'Missing';
                        $complianceColor = 'red';
                    } else {
                        $complianceStatus = 'Pending Submission';
                        $complianceColor = 'amber';
                    }
                }

                return [
                    'id' => $teacher->id,
                    'name' => $name,
                    'teachingLevel' => match ($teacher->teaching_level) {
                        'junior_high' => 'Junior High School',
                        'senior_high' => 'Senior High School',
                        default => 'Not assigned',
                    },
                    'submitted' => $teacher->submitted,
                    'approved' => $teacher->approved,
                    'pending' => $teacher->pending,
                    'returned' => $teacher->returned,
                    'approvalRate' => $approvalRate,

                    'weeklyCompliance' => $complianceStatus,
                    'weeklyComplianceColor' => $complianceColor,
                    'firstSubmittedThisWeek' => $firstSubmissionThisWeek?->submitted_at
                        ? $firstSubmissionThisWeek->submitted_at->timezone('Asia/Manila')->format('M d, h:i A')
                        : null,
                ];
            })
            ->sortByDesc('submitted')
            ->values();

        $onTimeCount = $teacherActivity->where('weeklyCompliance', 'On Time')->count();

        $lateCount = $teacherActivity->where('weeklyCompliance', 'Late')->count();

        $missingCount = $teacherActivity->where('weeklyCompliance', 'Missing')->count();

        $pendingSubmissionCount = $teacherActivity->where('weeklyCompliance', 'Pending Submission')->count();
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
            'needsAttention',
            'settings',
            'onTimeCount',
            'lateCount',
            'missingCount',
            'pendingSubmissionCount',
            'currentWeekDeadline',
            'deadlineHasPassed',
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

            return [
                'id' => $lesson->id,
                'teacher' => $lesson->teacher
                    ? trim(($lesson->teacher->fname ?? '') . ' ' . ($lesson->teacher->lname ?? ''))
                    : 'Unknown Teacher',
                'teachingLevel' => $lesson->teacher
                    ? match ($lesson->teacher->teaching_level) {
                        'junior_high' => 'Junior High School',
                        'senior_high' => 'Senior High School',
                        default => 'Not assigned',
                    }
                    : 'Not assigned',
                'subject' => $lesson->subject ?? 'N/A',
                'grade' => $lesson->grade_level ?? 'N/A',
                'section' => $lesson->section ?? 'N/A',
                'topic' => $lesson->title ?? 'Untitled Lesson Plan',
                'quarter' => $lesson->term ?? 'N/A',
                'dateSubmitted' => $submittedAt
                    ? $submittedAt->format('Y-m-d h:i A')
                    : 'Not submitted',

                'waitingTime' => $submittedAt
                    ? $submittedAt->diffForHumans(null, true)
                    : 'N/A',

                'waitingMinutes' => $submittedAt
                    ? $submittedAt->diffInMinutes(now())
                    : 0,

                'daysWaiting' => $submittedAt
                    ? $submittedAt->diffInDays(now())
                    : 0,

                'priority' => $submittedAt && $submittedAt->diffInHours(now()) >= 24
                    ? 'high'
                    : 'medium',
            ];
        })->toArray();

        return view('head.approval-queue', compact('pendingLessons'));
    }



    public function reviewLesson(Lesson $lesson)
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        if ($lesson->status !== 'pending') {
            return redirect()
                ->route('head.approve')
                ->with('error', 'Only pending lessons can be reviewed.');
        }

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
            'teachingLevel' => $lesson->teacher
                ? match ($lesson->teacher->teaching_level) {
                    'junior_high' => 'Junior High School',
                    'senior_high' => 'Senior High School',
                    default => 'Not assigned',
                }
                : 'Not assigned',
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

        if ($lesson->status !== 'pending') {
            return redirect()
                ->route('head.approve')
                ->with('error', 'Only pending lessons can be reviewed.');
        }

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



    public function reports()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $settings = $this->getSystemSettings();

        $timezone = 'Asia/Manila';

        $now = now($timezone);
        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();

        $currentWeekDeadline = $this->getCurrentWeekDeadline($settings);
        $deadlineHasPassed = $now->greaterThan($currentWeekDeadline);

        $weeklyTeacherCompliance = User::where('role', 'teacher')
            ->with(['lessons' => function ($query) use ($startOfWeek, $endOfWeek) {
                $query->whereNotNull('submitted_at')
                    ->whereBetween('submitted_at', [$startOfWeek, $endOfWeek])
                    ->orderBy('submitted_at');
            }])
            ->get()
            ->map(function ($teacher) use ($currentWeekDeadline, $deadlineHasPassed) {
                $firstSubmissionThisWeek = $teacher->lessons->first();

                if ($firstSubmissionThisWeek) {
                    $submittedAt = $firstSubmissionThisWeek->submitted_at->timezone('Asia/Manila');

                    if ($submittedAt->lessThanOrEqualTo($currentWeekDeadline)) {
                        $status = 'On Time';
                    } else {
                        $status = 'Late';
                    }
                } else {
                    $status = $deadlineHasPassed ? 'Missing' : 'Pending Submission';
                }

                return [
                    'teacher_id' => $teacher->id,
                    'status' => $status,
                ];
            });

        $onTimeCount = $weeklyTeacherCompliance->where('status', 'On Time')->count();
        $lateCount = $weeklyTeacherCompliance->where('status', 'Late')->count();
        $missingCount = $weeklyTeacherCompliance->where('status', 'Missing')->count();
        $pendingSubmissionCount = $weeklyTeacherCompliance->where('status', 'Pending Submission')->count();

        $totalComplianceTeachers = $weeklyTeacherCompliance->count();

        $weeklyComplianceRate = $totalComplianceTeachers > 0
            ? round(($onTimeCount / $totalComplianceTeachers) * 100)
            : 0;

        $now = now();
        $currentYear = $now->year;

        if ($now->month >= 6) {
            $startDate = $now->copy()->setDate($currentYear, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear + 1, 5, 31)->endOfDay();
        } else {
            $startDate = $now->copy()->setDate($currentYear - 1, 6, 1)->startOfDay();
            $endDate = $now->copy()->setDate($currentYear, 5, 31)->endOfDay();
        }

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

        $termData = collect(['Term 1', 'Term 2', 'Term 3'])->map(function ($term) use ($startDate, $endDate) {
            $lessons = Lesson::whereNotNull('submitted_at')
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->where('term', $term)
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
                'id' => Str::slug($term),
                'term' => $term,
                'total' => $lessons->count(),
                'approved' => $approved,
                'avgTime' => $avgHours . 'h',
            ];
        });

        $schoolYearLabel = $startDate->format('Y') . '-' . $endDate->format('Y');

        $teachingLevelSummary = collect([
            [
                'key' => 'junior_high',
                'label' => 'Junior High School',
            ],
            [
                'key' => 'senior_high',
                'label' => 'Senior High School',
            ],
        ])->map(function ($level) use ($startDate, $endDate) {
            $teacherIds = User::where('role', 'teacher')
                ->where('teaching_level', $level['key'])
                ->pluck('id');

            $totalTeachersByLevel = $teacherIds->count();

            $submitted = Lesson::whereIn('teacher_id', $teacherIds)
                ->whereNotNull('submitted_at')
                ->whereBetween('submitted_at', [$startDate, $endDate])
                ->count();

            $approved = Lesson::whereIn('teacher_id', $teacherIds)
                ->where('status', 'approved')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->count();

            $returned = Lesson::whereIn('teacher_id', $teacherIds)
                ->where('status', 'returned')
                ->whereBetween('updated_at', [$startDate, $endDate])
                ->count();

            $reviewed = $approved + $returned;

            $approvalRateByLevel = $reviewed > 0
                ? round(($approved / $reviewed) * 100)
                : 0;

            return [
                'label' => $level['label'],
                'teachers' => $totalTeachersByLevel,
                'submitted' => $submitted,
                'approved' => $approved,
                'returned' => $returned,
                'approvalRate' => $approvalRateByLevel,
            ];
        });

        return view('head.report', compact(
            'totalSubmissions',
            'approvalRate',
            'teachingLevelSummary',
            'averageReviewTime',
            'activeTeachers',
            'totalTeachers',
            'participationRate',
            'monthlyData',
            'statusDistribution',
            'departmentPerformance',
            'termData',
            'schoolYearLabel',
            'settings',
            'weeklyTeacherCompliance',
            'onTimeCount',
            'lateCount',
            'missingCount',
            'pendingSubmissionCount',
            'totalComplianceTeachers',
            'weeklyComplianceRate',
            'currentWeekDeadline',
            'deadlineHasPassed'
        ));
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

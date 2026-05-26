<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SchoolHeadController extends Controller
{

    public function dashboard()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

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
            'teachingLevelData'
        ));
    }
    
    public function teachers()
    {
        abort_unless(Auth::user()->role === 'school_head', 403);

        $now = now();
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
}

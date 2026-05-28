@extends('layouts.app')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8">
        @php
            $gender = strtolower(auth()->user()->gender ?? '');
            $firstName = auth()->user()->fname ?? 'Teacher';
        @endphp

        <h1 class="text-3xl text-gray-900 mb-2">
            @if ($gender === 'male')
                Good morning, Mr. {{ $firstName }}
            @elseif ($gender === 'female')
                Good morning, Ma'am {{ $firstName }}
            @else
                Good morning, {{ $firstName }}
            @endif
        </h1>

        <p class="text-gray-600">
            Here's your lesson planning overview for today.
        </p>
    </div>

    {{-- Weekly Compliance Status --}}
    @php
        $statusColor = $weeklyComplianceColor ?? 'gray';

        $statusClasses = match ($statusColor) {
            'green' => 'bg-green-100 text-green-700 border-green-200',
            'red' => 'bg-red-100 text-red-700 border-red-200',
            'amber' => 'bg-amber-100 text-amber-700 border-amber-200',
            default => 'bg-gray-100 text-gray-700 border-gray-200',
        };
    @endphp

    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl text-gray-900 mb-2">
                    Your Weekly Submission Status
                </h2>

                <p class="text-sm text-gray-600">
                    Weekly deadline:
                    <strong>{{ $settings['weeklySubmissionDeadline'] ?? 'Friday, 11:59 PM' }}</strong>
                </p>

                @if (!empty($firstSubmittedThisWeek))
                    <p class="text-sm text-gray-500 mt-1">
                        First submitted this week: {{ $firstSubmittedThisWeek }}
                    </p>
                @else
                    <p class="text-sm text-gray-500 mt-1">
                        No lesson submitted yet for the current week.
                    </p>
                @endif
            </div>

            <div class="text-right">
                <span class="inline-flex px-4 py-2 rounded-full text-sm border {{ $statusClasses }}">
                    {{ $weeklyComplianceStatus ?? 'Pending Submission' }}
                </span>
            </div>
        </div>
    </div>

    {{-- School Year and Submission Deadline --}}
    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-600 mb-1">
                        Current School Year
                    </div>

                    <div class="text-2xl text-gray-900">
                        {{ $settings['schoolYear'] ?? '2025-2026' }}
                    </div>
                </div>

                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="calendar-days" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-600 mb-1">
                        Weekly Submission Deadline
                    </div>

                    <div class="text-2xl text-gray-900">
                        {{ $settings['weeklySubmissionDeadline'] ?? 'Friday, 11:59 PM' }}
                    </div>

                    <div class="text-xs text-green-600 mt-1">
                        Submit lesson plans before the weekly deadline.
                    </div>
                </div>

                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <i data-lucide="calendar-clock" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">

        <!-- Pending -->
        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex justify-between mb-4">
                <div class="p-3 rounded-lg bg-amber-100">
                    <i data-lucide="file-clock" class="w-6 h-6 text-amber-500"></i>
                </div>
                <div class="text-right">
                    <div class="text-3xl text-gray-900">{{ $pendingCount }}</div>
                    <div class="text-sm text-gray-600">Pending</div>
                </div>
            </div>
            <div class="text-xs text-amber-500 flex items-center">
                <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                +{{ $submittedThisWeek }} this week
            </div>
        </div>

        <!-- Submitted -->
        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex justify-between mb-4">
                <div class="p-3 rounded-lg bg-blue-100">
                    <i data-lucide="file-check" class="w-6 h-6 text-blue-600"></i>
                </div>
                <div class="text-right">
                    <div class="text-3xl text-gray-900">{{ $draftCount }}</div>
                    <div class="text-sm text-gray-600">Drafts</div>
                </div>
            </div>
            <div class="text-xs text-blue-600 flex items-center">
                <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                +{{ $draftsThisWeek }} this week
            </div>
        </div>

        <!-- Approved -->
        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex justify-between mb-4">
                <div class="p-3 rounded-lg bg-green-100">
                    <i data-lucide="check-circle-2" class="w-6 h-6 text-green-600"></i>
                </div>
                <div class="text-right">
                    <div class="text-3xl text-gray-900">{{ $approvedCount }}</div>
                    <div class="text-sm text-gray-600">Approved</div>
                </div>
            </div>
            <div class="text-xs text-green-600 flex items-center">
                <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                +{{ $approvedThisWeek }} this week
            </div>
        </div>

      
        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="flex justify-between mb-4">
                <div class="p-3 rounded-lg bg-red-100">
                    <i data-lucide="file-x" class="w-6 h-6 text-red-600"></i>
                </div>
                <div class="text-right">
                    <div class="text-3xl text-gray-900">{{ $revisionCount }}</div>
                    <div class="text-sm text-gray-600">Revision Needed</div>
                </div>
            </div>
            <div class="text-xs text-red-600">
                Review required
            </div>
        </div>

    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-3 gap-8">

        <!-- Recent Activity -->
        <div class="col-span-2 bg-white rounded-lg p-6 shadow-md">
            <h2 class="text-xl text-gray-900 mb-4">Recent Activity</h2>

            <div class="space-y-4">
                @forelse ($recentLessons as $lesson)
                    <a href="{{ route('lesson.edit', $lesson) }}"
                        onclick="return confirm('Open this lesson in the document editor?')"
                        class="flex justify-between p-4 border rounded-lg hover:bg-blue-50 transition cursor-pointer">
                        <div class="flex items-center space-x-4">
                            @if ($lesson->status === 'approved')
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            @elseif ($lesson->status === 'pending')
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                            @elseif ($lesson->status === 'returned')
                                <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            @else
                                <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                            @endif

                            <div>
                                <div class="text-sm text-gray-900">
                                    {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                </div>

                                <div class="text-sm text-gray-600">
                                    {{ $lesson->subject ?? 'No subject' }}
                                    •
                                    {{ $lesson->grade_level ?? 'No grade level' }}
                                </div>
                            </div>
                        </div>

                        <div class="text-sm text-gray-500">
                            {{ $lesson->updated_at?->timezone('Asia/Manila')->format('M d, Y') }}
                        </div>
                    </a>
                @empty
                    <div class="p-4 border rounded-lg text-sm text-gray-500">
                        No recent lesson activity yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Right Side -->
        <div class="space-y-6">

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg p-6 shadow-md">
                <h3 class="text-lg text-gray-900 mb-4">Quick Actions</h3>

                <form method="POST" action="{{ route('lesson.create-from-template') }}">
                    @csrf

                    <button type="submit" onclick="return confirm('Create a new Lesson?')"
                        class="w-full flex items-center justify-center space-x-2 py-3 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                        <i data-lucide="plus" class="w-5 h-5"></i>
                        <span>Create New Lesson</span>
                    </button>
                </form>

                <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <div class="flex items-start space-x-3">
                        <i data-lucide="info" class="w-5 h-5 text-blue-600 mt-0.5"></i>

                        <p class="text-sm text-blue-700">
                            Weekly deadline:
                            <strong>{{ $settings['weeklySubmissionDeadline'] ?? 'Friday, 11:59 PM' }}</strong>.
                            Make sure to submit your lesson plan before the deadline.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Stats -->
            <div class="bg-white rounded-lg p-6 shadow-md">
                <h3 class="text-lg text-gray-900 mb-4">This Month</h3>

                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Lessons Created</span>
                        <span class="text-gray-900">{{ $createdThisMonth }}</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Approval Rate</span>
                        <span class="text-green-600">{{ $approvalRate }}%</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Avg. Review Time</span>
                        <span class="text-gray-900">
                            @if ($averageReviewTime > 0)
                                {{ $averageReviewTime }} hrs
                            @else
                                N/A
                            @endif
                        </span>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- ✅ Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
@endsection

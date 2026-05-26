@extends('layouts.app')

@section('content')

    @php
        /*
        Expected dynamic data from controller:

        $pendingLessons = [
            [
                'id' => 1,
                'teacher' => 'Maria Santos',
                'subject' => 'English',
                'grade' => 'Grade 10',
                'section' => 'Section A',
                'topic' => 'Text Types and Structures',
                'quarter' => 'Q3',
                'dateSubmitted' => '2026-03-18 09:30 AM',
                'daysWaiting' => 0,
                'priority' => 'high',
            ],
        ];
    */

        $pendingLessons = $pendingLessons ?? [];

        $filterSubject = request('subject', 'all');
        $filterPriority = request('priority', 'all');
        $sortBy = request('sort', 'newest');

        $filteredLessons = collect($pendingLessons)->filter(function ($lesson) use ($filterSubject, $filterPriority) {
            $matchSubject = $filterSubject === 'all' || $lesson['subject'] === $filterSubject;
            $matchPriority = $filterPriority === 'all' || $lesson['priority'] === $filterPriority;

            return $matchSubject && $matchPriority;
        });

        if ($sortBy === 'newest') {
            $filteredLessons = $filteredLessons->sortByDesc('id');
        } elseif ($sortBy === 'oldest') {
            $filteredLessons = $filteredLessons->sortBy('daysWaiting');
        } elseif ($sortBy === 'priority') {
            $priorityOrder = [
                'high' => 0,
                'medium' => 1,
                'low' => 2,
            ];

            $filteredLessons = $filteredLessons->sortBy(function ($lesson) use ($priorityOrder) {
                return $priorityOrder[$lesson['priority']] ?? 99;
            });
        }

        $filteredLessons = $filteredLessons->values();

        $newTodayCount = collect($pendingLessons)->where('daysWaiting', 0)->count();
        $highPriorityCount = collect($pendingLessons)->where('priority', 'high')->count();
        $overdueCount = collect($pendingLessons)->where('daysWaiting', '>=', 2)->count();

        function priorityBadgeStyle($priority)
        {
            return match ($priority) {
                'high' => [
                    'bg' => '#DC262615',
                    'text' => '#DC2626',
                    'label' => 'High Priority',
                ],
                'medium' => [
                    'bg' => '#F59E0B15',
                    'text' => '#F59E0B',
                    'label' => 'Medium Priority',
                ],
                'low' => [
                    'bg' => '#6B728015',
                    'text' => '#6B7280',
                    'label' => 'Low Priority',
                ],
                default => [
                    'bg' => '#6B728015',
                    'text' => '#6B7280',
                    'label' => ucfirst($priority) . ' Priority',
                ],
            };
        }

        function teacherInitials($teacher)
        {
            return collect(explode(' ', $teacher))->map(fn($name) => strtoupper(substr($name, 0, 1)))->join('');
        }
    @endphp

    <div class="flex h-screen" style="background-color: #F3F4F6;">

        <div class="flex-1 flex flex-col overflow-hidden">

            <main class="flex-1 overflow-y-auto p-8">

                {{-- Header --}}
                <div class="mb-8">
                    <h1 class="text-3xl mb-2" style="color: #111827;">
                        Approval Queue
                    </h1>
                    <p class="text-gray-600">
                        Review and approve pending lesson plans
                    </p>
                </div>

                {{-- Summary Cards --}}
                <div class="grid grid-cols-4 gap-6 mb-8">

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">Pending Review</div>
                        <div class="text-3xl" style="color: #F59E0B;">
                            {{ count($pendingLessons) }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">New Today</div>
                        <div class="text-3xl" style="color: #2563EB;">
                            {{ $newTodayCount }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">High Priority</div>
                        <div class="text-3xl" style="color: #DC2626;">
                            {{ $highPriorityCount }}
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">Avg. Review Time</div>
                        <div class="text-3xl mb-1" style="color: #10B981;">
                            {{ $averageReviewTime ?? 0 }}h
                        </div>
                    </div>

                </div>

                {{-- Filters and Sort --}}
                <div class="bg-white rounded-lg p-4 shadow-md mb-6">

                    <form method="GET" action="{{ url()->current() }}">
                        <div class="flex items-center justify-between">

                            <div class="flex items-center space-x-4">

                                <div class="flex items-center space-x-2">
                                    {{-- Filter Icon --}}
                                    <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                    </svg>

                                    <span class="text-sm text-gray-700">Filter:</span>
                                </div>

                                <select name="subject" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all" {{ $filterSubject === 'all' ? 'selected' : '' }}>All Subjects
                                    </option>
                                    <option value="Mathematics" {{ $filterSubject === 'Mathematics' ? 'selected' : '' }}>
                                        Mathematics</option>
                                    <option value="English" {{ $filterSubject === 'English' ? 'selected' : '' }}>English
                                    </option>
                                    <option value="Science" {{ $filterSubject === 'Science' ? 'selected' : '' }}>Science
                                    </option>
                                    <option value="Filipino" {{ $filterSubject === 'Filipino' ? 'selected' : '' }}>Filipino
                                    </option>
                                </select>

                                <select name="priority" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="all" {{ $filterPriority === 'all' ? 'selected' : '' }}>All Priority
                                    </option>
                                    <option value="high" {{ $filterPriority === 'high' ? 'selected' : '' }}>High Priority
                                    </option>
                                    <option value="medium" {{ $filterPriority === 'medium' ? 'selected' : '' }}>Medium
                                        Priority</option>
                                    <option value="low" {{ $filterPriority === 'low' ? 'selected' : '' }}>Low Priority
                                    </option>
                                </select>

                            </div>

                            <div class="flex items-center space-x-2">
                                <span class="text-sm text-gray-700">Sort by:</span>

                                <select name="sort" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="newest" {{ $sortBy === 'newest' ? 'selected' : '' }}>Newest First
                                    </option>
                                    <option value="oldest" {{ $sortBy === 'oldest' ? 'selected' : '' }}>Oldest First
                                    </option>
                                    <option value="priority" {{ $sortBy === 'priority' ? 'selected' : '' }}>Priority
                                    </option>
                                </select>
                            </div>

                        </div>
                    </form>

                </div>

                {{-- Alert for Overdue --}}
                @if ($overdueCount > 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <div class="flex items-start space-x-3">

                            {{-- Alert Circle Icon --}}
                            <svg class="w-5 h-5 text-red-600 mt-0.5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>

                            <div>
                                <h4 class="text-sm mb-1" style="color: #DC2626;">
                                    Attention Required
                                </h4>

                                <p class="text-sm text-red-700">
                                    {{ $overdueCount }} lesson plan(s) have been waiting for 2+ days
                                </p>
                            </div>

                        </div>
                    </div>
                @endif

                {{-- Queue List --}}
                <div class="space-y-4">

                    @foreach ($filteredLessons as $lesson)
                        @php
                            $badge = priorityBadgeStyle($lesson['priority']);
                        @endphp

                        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-200 cursor-pointer"
                            onclick="window.location.href='{{ route('school-head.review', $lesson['id']) }}'">

                            <div class="flex items-start justify-between">


                                <div class="flex items-start space-x-4 flex-1">

                                    {{-- Teacher Avatar --}}
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center text-white text-sm"
                                        style="background-color: #2563EB;">
                                        {{ teacherInitials($lesson['teacher']) }}
                                    </div>

                                    {{-- Lesson Info --}}
                                    <div class="flex-1">

                                        <div class="flex items-center space-x-3 mb-2">
                                            <h3 class="text-lg" style="color: #111827;">
                                                {{ $lesson['topic'] }}
                                            </h3>

                                            <span class="px-3 py-1 rounded-full text-xs"
                                                style="background-color: {{ $badge['bg'] }}; color: {{ $badge['text'] }};">
                                                {{ $badge['label'] }}
                                            </span>
                                        </div>

                                        <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">

                                            <div class="flex items-center space-x-1">
                                                {{-- User Icon --}}
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="12" cy="7" r="4"></circle>
                                                </svg>

                                                <span>{{ $lesson['teacher'] }}</span>
                                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                                    {{ $lesson['teachingLevel'] }}
                                                </span>
                                            </div>

                                            <span>•</span>
                                            <span>{{ $lesson['subject'] }}</span>
                                            <span>•</span>
                                            <span>{{ $lesson['grade'] }} - {{ $lesson['section'] }}</span>
                                            <span>•</span>

                                            <span class="px-2 py-1 rounded" style="background-color: #F3F4F6;">
                                                {{ $lesson['quarter'] }}
                                            </span>

                                        </div>

                                        <div class="flex items-center space-x-4 text-sm text-gray-500">

                                            <div class="flex items-center space-x-1">
                                                {{-- Calendar Icon --}}
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <rect x="3" y="4" width="18" height="18" rx="2"
                                                        ry="2"></rect>
                                                    <line x1="16" y1="2" x2="16" y2="6">
                                                    </line>
                                                    <line x1="8" y1="2" x2="8" y2="6">
                                                    </line>
                                                    <line x1="3" y1="10" x2="21" y2="10">
                                                    </line>
                                                </svg>

                                                <span>Submitted: {{ $lesson['dateSubmitted'] }}</span>
                                            </div>

                                            <span>•</span>

                                            <div class="flex items-center space-x-1">
                                                {{-- Clock Icon --}}
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <polyline points="12 6 12 12 16 14"></polyline>
                                                </svg>

                                                <span
                                                    class="{{ $lesson['daysWaiting'] >= 2 ? 'text-red-600 font-medium' : '' }}">
                                                    Waiting:
                                                    @if ($lesson['daysWaiting'] == 0)
                                                        Today
                                                    @else
                                                        {{ $lesson['daysWaiting'] }}
                                                        day{{ $lesson['daysWaiting'] > 1 ? 's' : '' }}
                                                    @endif
                                                </span>
                                            </div>

                                        </div>

                                    </div>

                                </div>

                                {{-- Review Button --}}
                                <a href="{{ route('school-head.review', $lesson['id']) }}"
                                    onclick="event.stopPropagation();"
                                    class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white transition-all hover:shadow-lg"
                                    style="background-color: #2563EB;">
                                    {{-- Eye Icon --}}
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>

                                    <span>Review Now</span>
                                </a>

                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Empty State --}}
                @if ($filteredLessons->count() === 0)
                    <div class="bg-white rounded-lg p-12 shadow-md text-center">

                        {{-- Clock Icon --}}
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <polyline points="12 6 12 12 16 14"></polyline>
                        </svg>

                        <h3 class="text-xl mb-2" style="color: #111827;">
                            No pending lessons
                        </h3>

                        <p class="text-gray-600">
                            @if ($filterSubject !== 'all' || $filterPriority !== 'all')
                                Try adjusting your filters
                            @else
                                All lessons have been reviewed
                            @endif
                        </p>

                    </div>
                @endif

            </main>

        </div>

    </div>
@endsection

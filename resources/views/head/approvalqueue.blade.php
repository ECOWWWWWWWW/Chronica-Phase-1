{{-- resources/views/school-head/approval-queue.blade.php --}}
@extends('layouts.schoolhead')

@php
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
        'daysWaiting' => 2,
        'priority' => 'high'
    ],
    [
        'id' => 2,
        'teacher' => 'Juan Dela Cruz',
        'subject' => 'Mathematics',
        'grade' => 'Grade 9',
        'section' => 'Section B',
        'topic' => 'Quadratic Functions',
        'quarter' => 'Q3',
        'dateSubmitted' => '2026-03-18 08:15 AM',
        'daysWaiting' => 0,
        'priority' => 'medium'
    ]
];
@endphp
@section('content')
<div class="flex h-screen bg-gray-100">

    <div class="flex-1 flex flex-col overflow-hidden">

        <main class="flex-1 overflow-y-auto p-8">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl text-gray-900 mb-2">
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
                    <div class="text-3xl text-amber-500">
                        {{ count($pendingLessons) }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">New Today</div>
                    <div class="text-3xl text-blue-600">
                        {{ collect($pendingLessons)->where('daysWaiting', 0)->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">High Priority</div>
                    <div class="text-3xl text-red-600">
                        {{ collect($pendingLessons)->where('priority', 'high')->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Avg. Review Time</div>
                    <div class="text-3xl text-green-600">
                        2.3h
                    </div>
                </div>

            </div>

            {{-- Filters --}}
            <div class="bg-white rounded-lg p-4 shadow-md mb-6">
                <div class="flex items-center justify-between">

                    <div class="flex items-center space-x-4">

                        <div class="flex items-center space-x-2">
                            <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
                            <span class="text-sm text-gray-700">Filter:</span>
                        </div>

                        <select
                            id="subjectFilter"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="all">All Subjects</option>
                            <option value="Mathematics">Mathematics</option>
                            <option value="English">English</option>
                            <option value="Science">Science</option>
                            <option value="Filipino">Filipino</option>
                        </select>

                        <select
                            id="priorityFilter"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="all">All Priority</option>
                            <option value="high">High Priority</option>
                            <option value="medium">Medium Priority</option>
                            <option value="low">Low Priority</option>
                        </select>

                    </div>

                    <div class="flex items-center space-x-2">

                        <span class="text-sm text-gray-700">
                            Sort by:
                        </span>

                        <select
                            id="sortBy"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="newest">Newest First</option>
                            <option value="oldest">Oldest First</option>
                            <option value="priority">Priority</option>
                        </select>

                    </div>

                </div>
            </div>

            {{-- Overdue Alert --}}
            @if(collect($pendingLessons)->where('daysWaiting', '>=', 2)->count() > 0)
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                    <div class="flex items-start space-x-3">

                        <i data-lucide="alert-circle" class="w-5 h-5 text-red-600 mt-0.5"></i>

                        <div>
                            <h4 class="text-sm text-red-600 mb-1">
                                Attention Required
                            </h4>

                            <p class="text-sm text-red-700">
                                {{ collect($pendingLessons)->where('daysWaiting', '>=', 2)->count() }}
                                lesson plan(s) have been waiting for 2+ days
                            </p>
                        </div>

                    </div>
                </div>
            @endif

            {{-- Queue List --}}
            <div class="space-y-4" id="lessonContainer">

                @foreach($pendingLessons as $lesson)

                    <div
                        class="lesson-card bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-200"
                        data-subject="{{ $lesson['subject'] }}"
                        data-priority="{{ $lesson['priority'] }}"
                        data-days="{{ $lesson['daysWaiting'] }}"
                    >

                        <div class="flex items-start justify-between">

                            <div class="flex items-start space-x-4 flex-1">

                                {{-- Avatar --}}
                                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white text-sm bg-blue-600">
                                    {{ strtoupper(substr($lesson['teacher'], 0, 1)) }}
                                </div>

                                {{-- Lesson Info --}}
                                <div class="flex-1">

                                    <div class="flex items-center space-x-3 mb-2">

                                        <h3 class="text-lg text-gray-900">
                                            {{ $lesson['topic'] }}
                                        </h3>

                                        {{-- Priority Badge --}}
                                        @php
                                            $priorityColors = [
                                                'high' => 'bg-red-100 text-red-600',
                                                'medium' => 'bg-amber-100 text-amber-600',
                                                'low' => 'bg-gray-200 text-gray-600',
                                            ];
                                        @endphp

                                        <span class="px-3 py-1 rounded-full text-xs {{ $priorityColors[$lesson['priority']] }}">
                                            {{ ucfirst($lesson['priority']) }} Priority
                                        </span>

                                    </div>

                                    <div class="flex items-center space-x-4 text-sm text-gray-600 mb-2">

                                        <div class="flex items-center space-x-1">
                                            <i data-lucide="user" class="w-4 h-4"></i>
                                            <span>{{ $lesson['teacher'] }}</span>
                                        </div>

                                        <span>•</span>

                                        <span>{{ $lesson['subject'] }}</span>

                                        <span>•</span>

                                        <span>
                                            {{ $lesson['grade'] }} - {{ $lesson['section'] }}
                                        </span>

                                        <span>•</span>

                                        <span class="px-2 py-1 rounded bg-gray-100">
                                            {{ $lesson['quarter'] }}
                                        </span>

                                    </div>

                                    <div class="flex items-center space-x-4 text-sm text-gray-500">

                                        <div class="flex items-center space-x-1">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>

                                            <span>
                                                Submitted:
                                                {{ $lesson['dateSubmitted'] }}
                                            </span>
                                        </div>

                                        <span>•</span>

                                        <div class="flex items-center space-x-1">

                                            <i data-lucide="clock" class="w-4 h-4"></i>

                                            <span class="{{ $lesson['daysWaiting'] >= 2 ? 'text-red-600 font-medium' : '' }}">
                                                Waiting:
                                                {{ $lesson['daysWaiting'] == 0
                                                    ? 'Today'
                                                    : $lesson['daysWaiting'].' day'.($lesson['daysWaiting'] > 1 ? 's' : '')
                                                }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            {{-- Review Button --}}
                            <a
                                href="{{ route('schoolhead.review', $lesson['id']) }}"
                                class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white bg-blue-600 hover:shadow-lg transition-all"
                            >
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                <span>Review Now</span>
                            </a>

                        </div>

                    </div>

                @endforeach

            </div>

            {{-- Empty State --}}
            <div
                id="emptyState"
                class="hidden bg-white rounded-lg p-12 shadow-md text-center"
            >
                <i data-lucide="clock" class="w-16 h-16 mx-auto mb-4 text-gray-400"></i>

                <h3 class="text-xl text-gray-900 mb-2">
                    No pending lessons
                </h3>

                <p class="text-gray-600">
                    Try adjusting your filters
                </p>
            </div>

        </main>

    </div>

</div>

{{-- Plain JS Filtering --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const subjectFilter = document.getElementById('subjectFilter');
    const priorityFilter = document.getElementById('priorityFilter');
    const sortBy = document.getElementById('sortBy');

    const container = document.getElementById('lessonContainer');
    const emptyState = document.getElementById('emptyState');

    function filterLessons() {

        const subject = subjectFilter.value;
        const priority = priorityFilter.value;
        const sort = sortBy.value;

        let cards = Array.from(document.querySelectorAll('.lesson-card'));

        cards.forEach(card => {

            const cardSubject = card.dataset.subject;
            const cardPriority = card.dataset.priority;

            const subjectMatch =
                subject === 'all' || cardSubject === subject;

            const priorityMatch =
                priority === 'all' || cardPriority === priority;

            if(subjectMatch && priorityMatch){
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        let visibleCards = cards.filter(card => card.style.display !== 'none');

        visibleCards.sort((a, b) => {

            if(sort === 'oldest'){
                return parseInt(b.dataset.days) - parseInt(a.dataset.days);
            }

            if(sort === 'priority'){

                const order = {
                    high: 0,
                    medium: 1,
                    low: 2
                };

                return order[a.dataset.priority] - order[b.dataset.priority];
            }

            return 0;
        });

        visibleCards.forEach(card => {
            container.appendChild(card);
        });

        emptyState.classList.toggle(
            'hidden',
            visibleCards.length !== 0
        );
    }

    subjectFilter.addEventListener('change', filterLessons);
    priorityFilter.addEventListener('change', filterLessons);
    sortBy.addEventListener('change', filterLessons);

    lucide.createIcons();
});
</script>
@endsection
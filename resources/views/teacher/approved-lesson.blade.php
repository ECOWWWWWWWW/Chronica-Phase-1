@extends('layouts.app')

@section('content')
    @php
        $allApprovedLessons = $allApprovedLessons ?? collect();

        $filterSubject = request('subject', 'all');
        $filterTerm = request('term', 'all');

        $thisTermCount = $allApprovedLessons
            ->where('term', 'Term 3')
            ->count();

        $signedLessons = $allApprovedLessons
            ->whereNotNull('e_signature')
            ->count();

        $latestApproval = $allApprovedLessons
            ->sortByDesc('approved_at')
            ->first();
    @endphp

    <div class="fixed left-0 lg:left-64 right-0 top-16 bottom-0 overflow-y-auto" style="background-color: #F3F4F6;">

        <main class="p-8">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl mb-2" style="color: #111827;">
                    Approved Lessons
                </h1>

                <p class="text-gray-600">
                    Your successfully approved lesson plans
                </p>
            </div>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Total Approved
                    </div>

                    <div class="text-3xl text-green-600">
                        {{ $allApprovedLessons->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        This Term
                    </div>

                    <div class="text-3xl" style="color: #111827;">
                        {{ $thisTermCount }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Signed Lessons
                    </div>

                    <div class="text-3xl text-green-600">
                        {{ $signedLessons }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Approval Rate
                    </div>

                    <div class="text-3xl text-green-600">
                        {{ $approvalRate ?? 0 }}%
                    </div>
                </div>

            </div>

            {{-- Filters --}}
            <div class="bg-white rounded-lg p-4 shadow-md mb-6">

                <form method="GET" action="{{ route('lesson.approved') }}">
                    <div class="flex flex-wrap items-center gap-4">

                        <div class="flex items-center space-x-2">
                            <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>

                            <span class="text-sm text-gray-700">
                                Filter by:
                            </span>
                        </div>

                        <select name="subject" onchange="this.form.submit()"
                            class="border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all" {{ $filterSubject === 'all' ? 'selected' : '' }}>
                                All Subjects
                            </option>

                            @foreach ($allApprovedLessons->pluck('subject')->filter()->unique()->sort() as $subject)
                                <option value="{{ $subject }}" {{ $filterSubject === $subject ? 'selected' : '' }}>
                                    {{ $subject }}
                                </option>
                            @endforeach
                        </select>

                        <select name="term" onchange="this.form.submit()"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="all" {{ $filterTerm === 'all' ? 'selected' : '' }}>
                                All Terms
                            </option>

                            @foreach ($allApprovedLessons->pluck('term')->filter()->unique()->sort() as $term)
                                <option value="{{ $term }}" {{ $filterTerm === $term ? 'selected' : '' }}>
                                    {{ $term }}
                                </option>
                            @endforeach
                        </select>

                        <a href="{{ route('lesson.approved') }}"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                            Reset
                        </a>

                    </div>
                </form>

            </div>

            {{-- Approved Lessons Grid --}}
            <div class="grid grid-cols-1 gap-6">

                @forelse ($approvedLessons as $lesson)
                    <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all duration-200">

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4 mb-4">

                            <div class="flex items-start space-x-4 flex-1">

                                <div class="p-3 rounded-lg shrink-0" style="background-color: #10B98115;">
                                    <i data-lucide="check-circle-2" class="w-6 h-6 text-green-600"></i>
                                </div>

                                <div class="flex-1">

                                    <h3 class="text-lg mb-2" style="color: #111827;">
                                        {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                    </h3>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-600 mb-2">
                                        <span>{{ $lesson->subject ?? 'No Subject' }}</span>
                                        <span>•</span>
                                        <span>{{ $lesson->grade_level ?? 'No Grade Level' }}</span>
                                        <span>•</span>
                                        <span>{{ $lesson->section ?? 'No Section' }}</span>

                                        <span class="px-2 py-1 rounded" style="background-color: #F3F4F6;">
                                            {{ $lesson->term ?? 'No Term' }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-600">
                                        <span>
                                            Approved:
                                            {{ $lesson->approved_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? 'N/A' }}
                                        </span>

                                        <span>•</span>

                                        <span>
                                            By:
                                            {{ trim(($lesson->approver->fname ?? '') . ' ' . ($lesson->approver->lname ?? '')) ?: 'School Head' }}
                                        </span>

                                        @if (!empty($lesson->e_signature))
                                            <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-700">
                                                Signed
                                            </span>
                                        @endif
                                    </div>

                                </div>

                            </div>

                            <div class="text-sm text-green-600 flex items-center space-x-1">
                                <i data-lucide="badge-check" class="w-5 h-5"></i>
                                <span>Approved</span>
                            </div>

                        </div>

                        {{-- Feedback --}}
                        @if (!empty($lesson->remarks))
                            <div class="mb-4 p-4 rounded-lg" style="background-color: #10B98110;">
                                <div class="text-sm mb-1" style="color: #059669;">
                                    Reviewer's Feedback:
                                </div>

                                <p class="text-sm text-gray-700">
                                    {{ $lesson->remarks }}
                                </p>
                            </div>
                        @endif

                        {{-- Actions --}}
                        <div class="flex flex-wrap gap-3">

                            <a href="{{ route('lesson.view', $lesson) }}"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg transition-colors"
                                style="background-color: #2563EB15; color: #2563EB;">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                                <span>View Details</span>
                            </a>

                            <form method="POST" action="{{ route('lesson.reuse', $lesson) }}"
                                onsubmit="return confirm('Reuse this approved lesson as a new draft?')">
                                @csrf

                                <button type="submit"
                                    class="flex items-center space-x-2 px-4 py-2 rounded-lg transition-colors"
                                    style="background-color: #10B98115; color: #059669;">
                                    <i data-lucide="copy" class="w-4 h-4"></i>
                                    <span>Reuse</span>
                                </button>
                            </form>

                            <button type="button"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                <span>Download PDF</span>
                            </button>

                        </div>

                    </div>
                @empty
                    <div class="bg-white rounded-lg p-12 shadow-md text-center">
                        <i data-lucide="check-circle-2" class="w-16 h-16 mx-auto mb-4 text-gray-400"></i>

                        <h3 class="text-xl mb-2" style="color: #111827;">
                            No approved lessons found
                        </h3>

                        <p class="text-gray-600">
                            Try adjusting your filters.
                        </p>
                    </div>
                @endforelse

            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $approvedLessons->links() }}
            </div>

        </main>

    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection
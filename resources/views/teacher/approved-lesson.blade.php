@extends('layouts.app')

@section('content')
    @php
        $approvedLessons = $approvedLessons ?? collect();

        $approvedThisMonth = collect($approvedLessons)
            ->filter(function ($lesson) {
                return $lesson->approved_at && $lesson->approved_at->isSameMonth(now());
            })
            ->count();

        $signedLessons = collect($approvedLessons)->whereNotNull('e_signature')->count();

        $latestApproval = collect($approvedLessons)->first();
    @endphp

    <div class="mb-8">
        <h1 class="text-3xl mb-2" style="color: #111827;">
            Approved Lessons
        </h1>
        <p class="text-gray-600">Your successfully approved lesson plans</p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Total Approved</div>
            <div class="text-3xl text-green-600">{{ $approvedLessons->count() }}</div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Approved This Month</div>
            <div class="text-3xl" style="color: #111827;">
                {{ $approvedThisMonth }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Signed Lessons</div>
            <div class="text-3xl text-green-600">
                {{ $signedLessons }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Latest Approval</div>
            <div class="text-xl" style="color: #111827;">
                {{ $latestApproval?->approved_at?->format('M d, Y') ?? 'N/A' }}
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg p-4 shadow-md mb-6">
        <form method="GET" action="{{ route('lesson.approved') }}">
            <div class="flex items-center space-x-4">

                <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
                <span class="text-sm text-gray-700">Filter by:</span>

                <select name="subject" onchange="this.form.submit()"
                    class="w-full sm:w-auto min-w-[10px] border rounded-lg">
                    <option value="">All Subjects</option>
                    @foreach ($approvedLessons->pluck('subject')->filter()->unique() as $subject)
                        <option value="{{ $subject }}" {{ request('subject') === $subject ? 'selected' : '' }}>
                            {{ $subject }}
                        </option>
                    @endforeach
                </select>

                <select name="term" onchange="this.form.submit()"
                    class="w-full sm:w-auto min-w-[10px] border rounded-lg">
                    <option value="">All Terms</option>
                    @foreach ($approvedLessons->pluck('term')->filter()->unique() as $term)
                        <option value="{{ $term }}" {{ request('term') === $term ? 'selected' : '' }}>
                            {{ $term }}
                        </option>
                    @endforeach
                </select>

            </div>
        </form>
    </div>

    @php
        $filteredLessons = collect($approvedLessons);

        if (request('subject')) {
            $filteredLessons = $filteredLessons->where('subject', request('subject'));
        }

        if (request('term')) {
            $filteredLessons = $filteredLessons->where('term', request('term'));
        }
    @endphp

    {{-- Lessons --}}
    <div class="grid grid-cols-1 gap-6">

        @foreach ($filteredLessons as $lesson)
            <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all">

                <div class="flex items-start justify-between mb-4">

                    <div class="flex items-start space-x-4 flex-1">

                        <div class="p-3 rounded-lg" style="background-color:#10B98115;">
                            <i data-lucide="check-circle-2" class="w-6 h-6 text-green-600"></i>
                        </div>

                        <div class="flex-1">
                            <h3 class="text-lg mb-2" style="color:#111827;">
                                {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                            </h3>

                            <div class="text-sm text-gray-600 mb-1">
                                {{ $lesson->subject ?? 'No Subject' }}
                                • {{ $lesson->grade_level ?? 'No Grade Level' }}
                                • {{ $lesson->section ?? 'No Section' }}

                                <span class="px-2 py-1 rounded ml-2" style="background:#F3F4F6;">
                                    {{ $lesson->term ?? 'No Term' }}
                                </span>
                            </div>

                            <div class="text-sm text-gray-600">
                                Approved:
                                {{ $lesson->approved_at?->format('M d, Y h:i A') ?? 'N/A' }}
                                • By:
                                {{ trim(($lesson->approver->fname ?? '') . ' ' . ($lesson->approver->lname ?? '')) ?: 'School Head' }}
                            </div>

                            @if (!empty($lesson->e_signature))
                                <div class="text-sm text-green-700 mt-1">
                                    E-Signature: {{ $lesson->e_signature }}
                                </div>
                            @endif
                        </div>

                    </div>

                    <div class="flex items-center space-x-1 text-green-600">
                        <i data-lucide="badge-check" class="w-6 h-6"></i>
                        <span class="text-sm">Approved</span>
                    </div>

                </div>

                {{-- Feedback --}}
                @if (!empty($lesson->remarks))
                    <div class="mb-4 p-4 rounded-lg" style="background-color:#10B98110;">
                        <div class="text-sm text-green-700 mb-1">Reviewer's Feedback:</div>
                        <p class="text-sm text-gray-700">{{ $lesson->remarks }}</p>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex space-x-3">
                    <a href="{{ route('lesson.view', $lesson) }}" class="px-4 py-2 rounded-lg text-blue-600"
                        style="background:#2563EB15;">
                        <i data-lucide="eye" class="w-4 h-4 inline"></i> View Details
                    </a>

                    <form method="POST" action="{{ route('lesson.reuse', $lesson) }}"
                        onsubmit="return confirm('Reuse this approved lesson as a new draft?')">
                        @csrf

                        <button type="submit" class="px-4 py-2 rounded-lg text-green-600" style="background:#10B98115;">
                            <i data-lucide="copy" class="w-4 h-4 inline"></i> Reuse
                        </button>
                    </form>

                    <button type="button" class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                        <i data-lucide="download" class="w-4 h-4 inline"></i> Download PDF
                    </button>
                </div>

            </div>
        @endforeach

    </div>

    @if ($filteredLessons->count() === 0)
        <div class="bg-white rounded-lg p-12 shadow-md text-center mt-6">
            <i data-lucide="check-circle-2" class="w-16 h-16 mx-auto text-gray-400"></i>
            <h3 class="text-xl mt-2" style="color:#111827;">No approved lessons found</h3>
            <p class="text-gray-600">Try adjusting your filters</p>
        </div>
    @endif

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

@extends('layouts.app')

@section('content')
    @php
        $allApprovedLessons = $allApprovedLessons ?? collect();

        $approvedThisMonth = $allApprovedLessons
            ->filter(function ($lesson) {
                return $lesson->approved_at && $lesson->approved_at->isSameMonth(now());
            })
            ->count();

        $signedLessons = $allApprovedLessons->whereNotNull('e_signature')->count();

        $latestApproval = $allApprovedLessons->sortByDesc('approved_at')->first();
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
            <div class="text-3xl text-green-600">{{ $allApprovedLessons->count() }}</div>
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

    {{-- Search and Filters --}}
    {{-- Filters --}}
    <div class="bg-white rounded-lg p-4 shadow-md mb-6">
        <form method="GET" action="{{ route('lesson.approved') }}">
            <div class="flex flex-wrap items-center gap-4">

                <div class="flex items-center space-x-2">
                    <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
                    <span class="text-sm text-gray-700">Filter by:</span>
                </div>

                <select name="subject"
                    class=" border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Subjects</option>
                    @foreach ($allApprovedLessons->pluck('subject')->filter()->unique()->sort() as $subject)
                        <option value="{{ $subject }}" {{ request('subject') === $subject ? 'selected' : '' }}>
                            {{ $subject }}
                        </option>
                    @endforeach
                </select>

                <select name="term"
                    class=" border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Terms</option>
                    @foreach ($allApprovedLessons->pluck('term')->filter()->unique()->sort() as $term)
                        <option value="{{ $term }}" {{ request('term') === $term ? 'selected' : '' }}>
                            {{ $term }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="px-4 py-2 rounded-lg text-white hover:opacity-90"
                    style="background-color: #2563EB;">
                    Apply
                </button>

                <a href="{{ route('lesson.approved') }}"
                    class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Approved Lessons Table --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Lesson</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Subject</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Grade & Section</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Term</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Approved Date</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Approved By</th>
                        <th class="text-right py-4 px-6 text-sm text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($approvedLessons as $lesson)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <div class="flex items-start space-x-3">
                                    <div class="p-2 rounded-lg" style="background-color:#10B98115;">
                                        <i data-lucide="check-circle-2" class="w-5 h-5 text-green-600"></i>
                                    </div>

                                    <div>
                                        <div class="text-sm text-gray-900">
                                            {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                        </div>

                                        @if (!empty($lesson->remarks))
                                            <div class="text-xs text-gray-500 mt-1">
                                                Feedback: {{ Str::limit($lesson->remarks, 60) }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $lesson->subject ?? 'No Subject' }}
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $lesson->grade_level ?? 'No Grade' }}
                                -
                                {{ $lesson->section ?? 'No Section' }}
                            </td>

                            <td class="py-4 px-6">
                                <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-900">
                                    {{ $lesson->term ?? 'No Term' }}
                                </span>
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $lesson->approved_at?->format('M d, Y h:i A') ?? 'N/A' }}
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ trim(($lesson->approver->fname ?? '') . ' ' . ($lesson->approver->lname ?? '')) ?: 'School Head' }}

                                @if (!empty($lesson->e_signature))
                                    <div class="text-xs text-green-700 mt-1">
                                        Signed
                                    </div>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('lesson.view', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-3 py-2 rounded-lg text-blue-600"
                                        style="background:#2563EB15;">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                        <span>View</span>
                                    </a>

                                    <form method="POST" action="{{ route('lesson.reuse', $lesson) }}"
                                        onsubmit="return confirm('Reuse this approved lesson as a new draft?')">
                                        @csrf

                                        <button type="submit"
                                            class="inline-flex items-center space-x-2 px-3 py-2 rounded-lg text-green-600"
                                            style="background:#10B98115;">
                                            <i data-lucide="copy" class="w-4 h-4"></i>
                                            <span>Reuse</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-6 text-center text-gray-500">
                                <i data-lucide="check-circle-2" class="w-14 h-14 mx-auto text-gray-400 mb-3"></i>
                                <div class="text-lg text-gray-700">No approved lessons found</div>
                                <div class="text-sm text-gray-500 mt-1">Try adjusting your search or filters.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $approvedLessons->links() }}
    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

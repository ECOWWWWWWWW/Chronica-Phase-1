@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl mb-2 text-gray-900">
            Submitted DLLs
        </h1>
        <p class="text-gray-600">Track the status of your submitted lesson plans</p>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Total Submitted</div>
            <div class="text-3xl text-gray-900">
                {{ $lessons->count() }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Under Review</div>
            <div class="text-3xl text-yellow-500">
                {{ $lessons->where('status', 'pending')->count() }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Pending Revision</div>
            <div class="text-3xl text-red-600">
                {{ $lessons->where('status', 'returned')->count() }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Avg. Review Time</div>
            <div class="text-3xl mb-1" style="color: #10B981;">
                {{ $averageReviewTime ?? 0 }}h
            </div>
        </div>

    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Lesson Details</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Quarter</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Date Submitted</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Reviewer</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Status</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Feedback</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Waiting</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lessons as $lesson)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <div>
                                    <div class="text-sm text-gray-900">
                                        {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        {{ $lesson->subject ?? 'No subject' }} •
                                        {{ $lesson->grade_level ?? 'No grade level' }} •
                                        {{ $lesson->section ?? 'No section' }}
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-900">
                                    {{ $lesson->term }}
                                </span>
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $lesson->submitted_at?->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                School Head
                            </td>

                            <td class="py-4 px-6">
                                @if ($lesson->status === 'pending' && $lesson->is_revision_resubmitted)
                                    <span class="px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-600">
                                        Revision Resubmitted
                                    </span>
                                @elseif ($lesson->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-600">
                                        Under Review
                                    </span>
                                @elseif ($lesson->status === 'returned')
                                    <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-600">
                                        Revision Needed
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700 max-w-xs">
                                @if ($lesson->status === 'returned')
                                    @php
                                        $feedback = $lesson->remarks ?? 'No feedback provided.';
                                        $wordCount = str_word_count(strip_tags($feedback));
                                    @endphp

                                    @if ($wordCount > 10)
                                        <div>
                                            <p class="text-sm text-gray-700">
                                                {{ \Illuminate\Support\Str::words($feedback, 10, '...') }}
                                            </p>

                                            <button type="button"
                                                onclick="openFeedbackModal('feedback-modal-{{ $lesson->id }}')"
                                                class="text-gray-500 hover:text-gray-700" style="font-size: 12px;">
                                                See more...
                                            </button>
                                        </div>

                                        <!-- Feedback Modal -->
                                        <div id="feedback-modal-{{ $lesson->id }}"
                                            class="hidden fixed inset-0 z-50 items-center justify-center bg-black bg-opacity-40">

                                            <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 relative p-6">

                                                <!-- X Button -->
                                                <button type="button"
                                                    onclick="closeFeedbackModal('feedback-modal-{{ $lesson->id }}')"
                                                    class="absolute top-3 right-3 text-gray-500 hover:text-gray-800 text-xl">
                                                    &times;
                                                </button>

                                                <h2 class="text-lg font-semibold text-gray-900 mb-4">
                                                    Feedback Message
                                                </h2>

                                                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                                                    {{ $feedback }}
                                                </p>
                                            </div>
                                        </div>
                                    @else
                                        {{ $feedback }}
                                    @endif
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-600">
                                @if ($lesson->submitted_at)
                                    @php
                                        $minutes = $lesson->submitted_at->diffInMinutes(now());
                                    @endphp

                                    @if ($minutes < 1)
                                        Just now
                                    @elseif ($minutes < 60)
                                        {{ floor($minutes) }} min{{ floor($minutes) > 1 ? 's' : '' }}
                                    @elseif ($minutes < 1440)
                                        @php
                                            $hours = floor($minutes / 60);
                                        @endphp
                                        {{ $hours }} hr{{ $hours > 1 ? 's' : '' }}
                                    @else
                                        @php
                                            $days = floor($minutes / 1440);
                                        @endphp
                                        {{ $days }} day{{ $days > 1 ? 's' : '' }}
                                    @endif
                                @else
                                    N/A
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">

                                    @if ($lesson->status === 'returned')
                                        <a href="{{ route('lesson.edit', $lesson) }}"
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                            style="background-color: #DC2626">
                                            <i data-lucide="file-pen-line" class="w-4 h-4"></i>
                                            <span>Edit</span>
                                        </a>

                                        @if ((int) $lesson->has_revision_changes === 1)
                                            <form method="POST" action="{{ route('lesson.submit', $lesson) }}"
                                                onsubmit="return confirm('Resubmit this revised lesson for review?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                                                    <i data-lucide="send" class="w-4 h-4"></i>
                                                    <span>Submit</span>
                                                </button>
                                            </form>
                                        @endif
                                    @elseif ($lesson->status === 'pending' && $lesson->is_revision_resubmitted)
                                        <a href="{{ route('lesson.view', $lesson) }}"
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                            style="background-color: #2563EB">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                            <span>View</span>
                                        </a>

                                        <form method="POST" action="{{ route('lesson.cancel-resubmission', $lesson) }}"
                                            onsubmit="return confirm('Cancel this resubmission and edit the revision again?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg border border-red-300 text-red-600 hover:bg-red-50">
                                                <i data-lucide="undo-2" class="w-4 h-4"></i>
                                                <span>Cancel Resubmission</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('lesson.view', $lesson) }}"
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                            style="background-color: #2563EB">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                            <span>View</span>
                                        </a>

                                        <form method="POST" action="{{ route('lesson.move-to-draft', $lesson) }}"
                                            onsubmit="return confirm('Move this submitted lesson back to drafts? It will be removed from Submitted DLLs.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                                <i data-lucide="file-text" class="w-4 h-4"></i>
                                                <span>Move to Drafts</span>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-6 text-center text-gray-500">
                                No submitted DLLs yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    </div>

    <script>
        function openFeedbackModal(id) {
            const modal = document.getElementById(id);
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeFeedbackModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('bg-opacity-40')) {
                event.target.classList.add('hidden');
                event.target.classList.remove('flex');
            }
        });
    </script>

@endsection

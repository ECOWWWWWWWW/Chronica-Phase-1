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
                {{ collect($submittedLessons ?? [])->where('status', 'Pending Revision')->count() }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Avg. Review Time</div>
            <div class="text-3xl text-gray-900">2.3d</div>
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
                                <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-600">
                                    Under Review
                                </span>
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
                                    <a href="{{ route('lesson.view', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                        style="background-color: #2563EB">
                                        <i data-lucide="file-pen-line" class="w-4 h-4"></i>
                                        <span>Open</span>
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
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-6 text-center text-gray-500">
                                No submitted DLLs yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>


@endsection

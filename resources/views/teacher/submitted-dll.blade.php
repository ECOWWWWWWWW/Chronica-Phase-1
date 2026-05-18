@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl mb-2 text-gray-900">
        Submitted DLLs
    </h1>
    <p class="text-gray-600">Track the status of your submitted lesson plans</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Total Submitted</div>
        <div class="text-3xl text-gray-900">
            {{ count($submittedLessons ?? []) }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Under Review</div>
        <div class="text-3xl text-yellow-500">
            {{ collect($submittedLessons ?? [])->where('status', 'Under Review')->count() }}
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
                @foreach($submittedLessons ?? [] as $lesson)
                <tr class="border-b hover:bg-gray-50">

                    <td class="py-4 px-6">
                        <div>
                            <div class="text-sm text-gray-900">{{ $lesson['topic'] }}</div>
                            <div class="text-xs text-gray-600">
                                {{ $lesson['subject'] }} • {{ $lesson['grade'] }} • {{ $lesson['section'] }}
                            </div>
                        </div>
                    </td>

                    <td class="py-4 px-6">
                        <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-900">
                            {{ $lesson['quarter'] }}
                        </span>
                    </td>

                    <td class="py-4 px-6 text-sm text-gray-700">
                        {{ $lesson['dateSubmitted'] }}
                    </td>

                    <td class="py-4 px-6 text-sm text-gray-700">
                        {{ $lesson['reviewer'] }}
                    </td>

                    <td class="py-4 px-6">
                        @if($lesson['status'] === 'Under Review')
                            <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-600">
                                Under Review
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-600">
                                Pending Revision
                            </span>
                        @endif
                    </td>

                    <td class="py-4 px-6 text-sm text-gray-600">
                        {{ $lesson['daysWaiting'] }}d
                    </td>

                    <td class="py-4 px-6">
                        <div class="flex space-x-2">

                            <button class="p-2 hover:bg-blue-50 rounded">
                                👁
                            </button>

                            <button class="p-2 hover:bg-gray-100 rounded">
                                ⬇
                            </button>

                        </div>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>
    </div>

</div>

<!-- Info Box -->
<div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">

    <h4 class="text-sm text-blue-800 mb-1">
        Review Process Information
    </h4>

    <p class="text-sm text-gray-700">
        Submitted lessons are typically reviewed within 2–3 business days.
    </p>

</div>

@endsection
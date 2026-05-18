@extends('layouts.app')

@section('content')
@php
$approvedLessons = $approvedLessons ?? [];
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
        <div class="text-3xl text-green-600">{{ count($approvedLessons) }}</div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">This Quarter</div>
        <div class="text-3xl" style="color: #111827;">
            {{ collect($approvedLessons)->where('quarter', 'Q3')->count() }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Average Rating</div>
        <div class="flex items-center">
            <div class="text-3xl mr-2" style="color: #111827;">4.8</div>
            <i data-lucide="star" class="w-6 h-6 text-amber-400 fill-amber-400"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Approval Rate</div>
        <div class="text-3xl text-green-600">96%</div>
    </div>

</div>

{{-- Filters (static for now) --}}
<div class="bg-white rounded-lg p-4 shadow-md mb-6">
    <div class="flex items-center space-x-4">

        <i data-lucide="filter" class="w-5 h-5 text-gray-600"></i>
        <span class="text-sm text-gray-700">Filter by:</span>

        <select class="px-4 py-2 border rounded-lg">
            <option>All Subjects</option>
            <option>Mathematics</option>
            <option>English</option>
            <option>Science</option>
            <option>Filipino</option>
        </select>

        <select class="px-4 py-2 border rounded-lg">
            <option>All Quarters</option>
            <option>Q1</option>
            <option>Q2</option>
            <option>Q3</option>
            <option>Q4</option>
        </select>

    </div>
</div>

{{-- Lessons --}}
<div class="grid grid-cols-1 gap-6">

    @foreach ($approvedLessons as $lesson)
        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition-all">

            <div class="flex items-start justify-between mb-4">

                <div class="flex items-start space-x-4 flex-1">

                    <div class="p-3 rounded-lg" style="background-color:#10B98115;">
                        <i data-lucide="check-circle-2" class="w-6 h-6 text-green-600"></i>
                    </div>

                    <div class="flex-1">
                        <h3 class="text-lg mb-2" style="color:#111827;">
                            {{ $lesson['topic'] }}
                        </h3>

                        <div class="text-sm text-gray-600 mb-1">
                            {{ $lesson['subject'] }} • {{ $lesson['grade'] }} • {{ $lesson['section'] }}
                            <span class="px-2 py-1 rounded ml-2" style="background:#F3F4F6;">
                                {{ $lesson['quarter'] }}
                            </span>
                        </div>

                        <div class="text-sm text-gray-600">
                            Approved: {{ $lesson['dateApproved'] }}
                            • By: {{ $lesson['approvedBy'] }}
                        </div>
                    </div>

                </div>

                {{-- Stars --}}
                <div class="flex space-x-1">
                    @for ($i = 0; $i < 5; $i++)
                        <i data-lucide="star"
                           class="w-5 h-5 {{ $i < $lesson['rating'] ? 'text-amber-400 fill-amber-400' : 'text-gray-300' }}">
                        </i>
                    @endfor
                </div>

            </div>

            {{-- Feedback --}}
            @if (!empty($lesson['feedback']))
                <div class="mb-4 p-4 rounded-lg" style="background-color:#10B98110;">
                    <div class="text-sm text-green-700 mb-1">Reviewer's Feedback:</div>
                    <p class="text-sm text-gray-700">{{ $lesson['feedback'] }}</p>
                </div>
            @endif

            {{-- Actions --}}
            <div class="flex space-x-3">
                <button class="px-4 py-2 rounded-lg text-blue-600" style="background:#2563EB15;">
                    <i data-lucide="eye" class="w-4 h-4 inline"></i> View Details
                </button>

                <button class="px-4 py-2 rounded-lg border text-gray-700 hover:bg-gray-50">
                    <i data-lucide="download" class="w-4 h-4 inline"></i> Download PDF
                </button>
            </div>

        </div>
    @endforeach

</div>

@if (count($approvedLessons) === 0)
    <div class="bg-white rounded-lg p-12 shadow-md text-center mt-6">
        <i data-lucide="check-circle-2" class="w-16 h-16 mx-auto text-gray-400"></i>
        <h3 class="text-xl mt-2" style="color:#111827;">No approved lessons found</h3>
        <p class="text-gray-600">Try adjusting your filters</p>
    </div>
@endif

@endsection
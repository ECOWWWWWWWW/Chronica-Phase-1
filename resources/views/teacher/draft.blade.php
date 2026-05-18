@extends('layouts.app')

@section('content')

@php
    $drafts = $drafts ?? [];
@endphp

<div class="mb-8">
    <h1 class="text-3xl mb-2" style="color:#111827;">My Drafts</h1>
    <p class="text-gray-600">Continue working on your saved lesson plans</p>
</div>

<!-- Summary Cards -->
<div class="grid grid-cols-3 gap-6 mb-8">

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Total Drafts</div>
        <div class="text-3xl" style="color:#111827;">
            {{ count($drafts) }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Nearly Complete</div>
        <div class="text-3xl text-green-600">
            {{ collect($drafts)->where('progress', '>=', 70)->count() }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">In Progress</div>
        <div class="text-3xl text-yellow-600">
            {{ collect($drafts)->where('progress', '<', 70)->count() }}
        </div>
    </div>

</div>

<!-- Drafts Grid -->
<div class="grid grid-cols-2 gap-6">

    @forelse ($drafts as $draft)

        <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition">

            <!-- Header -->
            <div class="flex items-start justify-between mb-4">

                <div class="flex-1">
                    <h3 class="text-lg mb-1" style="color:#111827;">
                        {{ $draft->topic }}
                    </h3>

                    <p class="text-sm text-gray-600">
                        {{ $draft->subject }} • {{ $draft->grade }} • {{ $draft->section }}
                    </p>
                </div>

                <span class="px-3 py-1 rounded-full text-xs"
                      style="background:#2563EB15; color:#2563EB;">
                    {{ $draft->quarter }}
                </span>

            </div>

            <!-- Progress -->
            <div class="mb-4">

                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Completion</span>
                    <span class="text-sm" style="color:#111827;">
                        {{ $draft->progress }}%
                    </span>
                </div>

                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full rounded-full"
                         style="width: {{ $draft->progress }}%;
                         background-color:
                            {{ $draft->progress >= 70 ? '#10B981' : ($draft->progress >= 40 ? '#F59E0B' : '#DC2626') }};
                         ">
                    </div>
                </div>

            </div>

            <!-- Last Modified -->
            <div class="text-sm text-gray-500 mb-4 flex items-center">
                <i data-lucide="clock" class="w-4 h-4 mr-2"></i>
                Last modified: {{ $draft->lastModified }}
            </div>

            <!-- Actions -->
            <div class="flex space-x-2">

                <a href="{{ url('/teacher/lesson-builder') }}"
                   class="flex-1 flex items-center justify-center space-x-2 px-4 py-2 rounded-lg text-white"
                   style="background-color:#2563EB;">
                    <i data-lucide="edit" class="w-4 h-4"></i>
                    <span>Continue Editing</span>
                </a>

                <button class="p-2 border rounded-lg hover:bg-gray-50">
                    <i data-lucide="eye" class="w-4 h-4 text-gray-600"></i>
                </button>

                <button class="p-2 border border-red-300 rounded-lg hover:bg-red-50">
                    <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                </button>

            </div>

        </div>

    @empty

        <div class="col-span-2 bg-white rounded-lg p-12 text-center shadow-md">

            <i data-lucide="edit" class="w-16 h-16 mx-auto text-gray-400 mb-4"></i>

            <h3 class="text-xl mb-2" style="color:#111827;">
                No drafts yet
            </h3>

            <p class="text-gray-600 mb-6">
                Start creating your lesson plans
            </p>

            <a href="{{ url('/teacher/lesson-builder') }}"
               class="px-6 py-3 rounded-lg text-white"
               style="background-color:#2563EB;">
                Create New Lesson
            </a>

        </div>

    @endforelse

</div>

@endsection
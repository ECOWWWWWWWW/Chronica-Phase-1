@extends('layouts.app')

@section('content')

<div class="mb-8">
    <h1 class="text-3xl mb-2" style="color:#111827;">
        Archive
    </h1>
    <p class="text-gray-600">Previously completed and archived lesson plans</p>
</div>

{{-- Summary Cards --}}
<div class="grid grid-cols-4 gap-6 mb-8">

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Total Archived</div>
        <div class="text-3xl" style="color:#111827;">
            {{ count($archivedLessons ?? []) }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">This School Year</div>
        <div class="text-3xl" style="color:#111827;">
            {{ collect($archivedLessons ?? [])->filter(fn($l) => str_starts_with($l['originalDate'], '2025'))->count() }}
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Most Archived</div>
        <div class="text-base" style="color:#111827;">
            Mathematics
        </div>
    </div>

    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="text-sm text-gray-600 mb-2">Storage Used</div>
        <div class="text-3xl" style="color:#111827;">
            2.4GB
        </div>
    </div>

</div>

{{-- Search --}}
<div class="bg-white rounded-lg p-4 shadow-md mb-6">
    <div class="relative">
        <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

        <input type="text"
               placeholder="Search archived lessons..."
               class="w-full pl-10 pr-4 py-2 border rounded-lg">
    </div>
</div>

{{-- Table --}}
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Lesson Details</th>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Quarter</th>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Original Date</th>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Date Archived</th>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Status</th>
                    <th class="text-left py-4 px-6 text-sm text-gray-600">Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($archivedLessons ?? [] as $lesson)
                    <tr class="border-b hover:bg-gray-50">

                        <td class="py-4 px-6">
                            <div class="flex items-start space-x-3">

                                <div class="p-2 rounded-lg" style="background:#6B728015;">
                                    <i data-lucide="archive" class="w-5 h-5 text-gray-600"></i>
                                </div>

                                <div>
                                    <div class="text-sm" style="color:#111827;">
                                        {{ $lesson['topic'] }}
                                    </div>
                                    <div class="text-xs text-gray-600">
                                        {{ $lesson['subject'] }} • {{ $lesson['grade'] }} • {{ $lesson['section'] }}
                                    </div>
                                </div>

                            </div>
                        </td>

                        <td class="py-4 px-6 text-sm">
                            <span class="px-2 py-1 rounded bg-gray-100">
                                {{ $lesson['quarter'] }}
                            </span>
                        </td>

                        <td class="py-4 px-6 text-sm text-gray-700">
                            <i data-lucide="calendar" class="w-4 h-4 inline text-gray-400 mr-1"></i>
                            {{ $lesson['originalDate'] }}
                        </td>

                        <td class="py-4 px-6 text-sm text-gray-700">
                            {{ $lesson['dateArchived'] }}
                        </td>

                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">
                                {{ $lesson['status'] }}
                            </span>
                        </td>

                        <td class="py-4 px-6">
                            <div class="flex space-x-2">

                                <button class="p-2 hover:bg-blue-50 rounded">
                                    <i data-lucide="eye" class="w-4 h-4 text-blue-600"></i>
                                </button>

                                <button class="p-2 hover:bg-green-50 rounded">
                                    <i data-lucide="rotate-ccw" class="w-4 h-4 text-green-600"></i>
                                </button>

                                <button class="p-2 hover:bg-red-50 rounded">
                                    <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                </button>

                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-10 text-gray-500">
                            No archived lessons found
                        </td>
                    </tr>
                @endforelse

            </tbody>

        </table>

    </div>
</div>

{{-- Info Box --}}
<div class="mt-6 bg-gray-50 border rounded-lg p-4">
    <div class="flex items-start space-x-3">

        <i data-lucide="archive" class="w-5 h-5 text-gray-600 mt-1"></i>

        <div>
            <h4 class="text-sm" style="color:#111827;">Archive Information</h4>
            <p class="text-sm text-gray-700">
                Archived lessons are stored for records and can be restored anytime.
            </p>
        </div>

    </div>
</div>

@endsection
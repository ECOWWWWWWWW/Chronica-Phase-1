@extends('layouts.app')

@section('content')
    @php
        $allArchivedLessons = $allArchivedLessons ?? collect();
        $searchQuery = request('search', '');
    @endphp

    <div class="fixed left-0 lg:left-64 right-0 top-16 bottom-0 overflow-y-auto" style="background-color: #F3F4F6;">

        <main class="p-8">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl mb-2" style="color: #111827;">
                    Archive
                </h1>

                <p class="text-gray-600">
                    Previously archived lesson plans
                </p>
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

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Total Archived
                    </div>

                    <div class="text-3xl" style="color: #111827;">
                        {{ $allArchivedLessons->count() }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        This School Year
                    </div>

                    <div class="text-3xl" style="color: #111827;">
                        {{ $thisSchoolYearCount ?? 0 }}
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Most Archived
                    </div>

                    <div class="text-base" style="color: #111827;">
                        {{ $mostArchivedSubject ?? 'N/A' }}
                    </div>
                </div>

            </div>

            {{-- Search Bar --}}
            <div class="bg-white rounded-lg p-4 shadow-md mb-6">
                <form method="GET" action="{{ route('lesson.archive') }}">
                    <div class="flex flex-col sm:flex-row gap-3">

                        <div class="relative flex-1">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="M21 21l-4.35-4.35"></path>
                            </svg>

                            <input type="text" name="search" value="{{ $searchQuery }}"
                                placeholder="Search archived lessons by title, subject, grade, section, or term..."
                                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <button type="submit" class="px-4 py-2 rounded-lg text-white hover:opacity-90"
                            style="background-color:#2563EB;">
                            Search
                        </button>

                        <a href="{{ route('lesson.archive') }}"
                            class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-center">
                            Reset
                        </a>

                    </div>
                </form>
            </div>

            {{-- Archived Lessons Table --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Lesson Details
                                </th>

                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Term
                                </th>

                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Created Date
                                </th>

                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Date Archived
                                </th>

                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Status
                                </th>

                                <th class="text-left py-4 px-6 text-sm text-gray-600">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($lessons as $index => $lesson)
                                <tr
                                    class="border-b border-gray-100 hover:bg-gray-50 transition-colors {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">

                                    <td class="py-4 px-6">
                                        <div class="flex items-start space-x-3">

                                            <div class="p-2 rounded-lg" style="background-color: #6B728015;">
                                                <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <rect x="3" y="4" width="18" height="4" rx="1"></rect>
                                                    <path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"></path>
                                                    <path d="M10 12h4"></path>
                                                </svg>
                                            </div>

                                            <div>
                                                <div class="text-sm mb-1" style="color: #111827;">
                                                    {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                                </div>

                                                <div class="text-xs text-gray-600">
                                                    {{ $lesson->subject ?? 'No subject' }}
                                                    • {{ $lesson->grade_level ?? 'No grade level' }}
                                                    • {{ $lesson->section ?? 'No section' }}
                                                </div>
                                            </div>

                                        </div>
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="px-2 py-1 rounded text-xs"
                                            style="background-color: #F3F4F6; color: #111827;">
                                            {{ $lesson->term ?? 'No term' }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-6">
                                        <div class="flex items-center text-sm text-gray-700">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <rect x="3" y="4" width="18" height="18" rx="2"
                                                    ry="2"></rect>
                                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                                <line x1="3" y1="10" x2="21" y2="10"></line>
                                            </svg>

                                            {{ $lesson->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? 'N/A' }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-6 text-sm text-gray-700">
                                        {{ $lesson->updated_at?->timezone('Asia/Manila')->format('M d, Y h:i A') ?? 'N/A' }}
                                    </td>

                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                                            Archived
                                        </span>
                                    </td>

                                    <td class="py-4 px-6">
                                        <div class="flex space-x-2">

                                            {{-- View Button --}}
                                            <a href="{{ route('lesson.view', $lesson) }}"
                                                class="p-2 hover:bg-blue-50 rounded transition-colors" title="View">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"></path>
                                                    <circle cx="12" cy="12" r="3"></circle>
                                                </svg>
                                            </a>

                                            {{-- Restore to Drafts --}}
                                            <form method="POST" action="{{ route('lesson.restore', $lesson) }}"
                                                onsubmit="return confirm('Restore this archived lesson to drafts?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="p-2 hover:bg-green-50 rounded transition-colors"
                                                    title="Restore to Drafts">
                                                    <svg class="w-4 h-4 text-green-600" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                        <path d="M3 12a9 9 0 1 0 3-6.7"></path>
                                                        <path d="M3 3v6h6"></path>
                                                    </svg>
                                                </button>
                                            </form>

                                            {{-- Delete --}}
                                            <form method="POST" action="{{ route('lesson.destroy', $lesson) }}"
                                                onsubmit="return confirm('Delete this archived lesson permanently? This cannot be undone.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="p-2 hover:bg-red-50 rounded transition-colors" title="Delete">
                                                    <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24"
                                                        stroke="currentColor" stroke-width="2">
                                                        <polyline points="3 6 5 6 21 6"></polyline>
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                        <path d="M10 11v6"></path>
                                                        <path d="M14 11v6"></path>
                                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"></path>
                                                    </svg>
                                                </button>
                                            </form>

                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 px-6 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="4" rx="1"></rect>
                                            <path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"></path>
                                            <path d="M10 12h4"></path>
                                        </svg>

                                        <h3 class="text-xl mb-2" style="color: #111827;">
                                            No archived lessons found
                                        </h3>

                                        <p class="text-gray-600">
                                            {{ $searchQuery ? 'Try a different search term' : 'Archived lessons will appear here' }}
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                </div>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $lessons->links() }}
            </div>

            {{-- Info Box --}}
            <div class="mt-6 bg-gray-50 border border-gray-200 rounded-lg p-4">
                <div class="flex items-start space-x-3">

                    <svg class="w-5 h-5 text-gray-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <rect x="3" y="4" width="18" height="4" rx="1"></rect>
                        <path d="M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8"></path>
                        <path d="M10 12h4"></path>
                    </svg>

                    <div>
                        <h4 class="text-sm mb-1" style="color: #111827;">
                            Archive Information
                        </h4>

                        <p class="text-sm text-gray-700">
                            Archived lessons are stored for your records. You can view, restore to drafts, or delete
                            archived lessons.
                        </p>
                    </div>

                </div>
            </div>

        </main>

    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

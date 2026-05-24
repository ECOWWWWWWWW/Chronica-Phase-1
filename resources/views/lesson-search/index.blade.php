@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl mb-2 text-gray-900">Search Results</h1>
        <p class="text-gray-600">
            Showing results for:
            <span class="font-medium text-gray-900">
                "{{ $search }}"
            </span>
        </p>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Lesson</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Subject</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Grade & Section</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Term</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Status</th>
                        <th class="text-right py-4 px-6 text-sm text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($lessons as $lesson)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-900">
                                    {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                </div>

                                @if (auth()->user()->role === 'school_head')
                                    <div class="text-xs text-gray-500">
                                        Teacher:
                                        {{ trim(($lesson->teacher->fname ?? '') . ' ' . ($lesson->teacher->lname ?? '')) ?: 'Unknown Teacher' }}
                                    </div>
                                @endif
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

                            <td class="py-4 px-6">
                                @if ($lesson->status === 'draft')
                                    <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">Draft</span>
                                @elseif ($lesson->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-sm bg-yellow-100 text-yellow-700">Pending</span>
                                @elseif ($lesson->status === 'approved')
                                    <span class="px-3 py-1 rounded-full text-sm bg-green-100 text-green-700">Approved</span>
                                @elseif (in_array($lesson->status, ['returned', 'rejected']))
                                    <span class="px-3 py-1 rounded-full text-sm bg-red-100 text-red-700">Revision</span>
                                @elseif ($lesson->status === 'archived')
                                    <span class="px-3 py-1 rounded-full text-sm bg-gray-200 text-gray-700">Archived</span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm bg-gray-100 text-gray-700">
                                        {{ ucfirst($lesson->status) }}
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-right">
                                @if (auth()->user()->role === 'school_head' && $lesson->status === 'pending')
                                    <a href="{{ route('school-head.review', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                        style="background-color: #2563EB">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                        <span>Review</span>
                                    </a>
                                @elseif ($lesson->status === 'draft')
                                    <a href="{{ route('lesson.edit', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                        style="background-color: #2563EB">
                                        <i data-lucide="file-pen-line" class="w-4 h-4"></i>
                                        <span>Open</span>
                                    </a>
                                @else
                                    <a href="{{ route('lesson.view', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-blue-600"
                                        style="background:#2563EB15;">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                        <span>View</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-6 text-center text-gray-500">
                                No lessons found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $lessons->links() }}
    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection
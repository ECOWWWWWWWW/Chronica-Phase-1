@extends('layouts.app')

@section('content')
    <div class="fixed left-64 right-0 top-16 bottom-0 overflow-y-auto" style="background-color: #F5F5F5">
        <div class="w-full max-w-7xl mx-auto p-8">

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Archive</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        View lessons that were archived and kept for records.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">Title</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">File Name</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">Archived/Updated</th>
                            <th class="text-right px-6 py-3 font-medium text-gray-700">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200">
                        @forelse ($lessons as $lesson)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-900">
                                    {{ $lesson->title ?? 'Untitled Lesson Plan' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $lesson->file_name ?? 'No file name' }}
                                </td>

                                <td class="px-6 py-4 text-gray-600">
                                    {{ $lesson->updated_at?->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('lesson.edit', $lesson) }}"
                                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                        style="background-color: #2563EB">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                        <span>Open</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    No archived lessons yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

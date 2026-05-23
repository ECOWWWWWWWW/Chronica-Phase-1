@extends('layouts.app')

@section('content')
    <div class="fixed left-64 right-0 top-16 bottom-0 overflow-y-auto" style="background-color: #F5F5F5">
        <div class="w-full max-w-7xl mx-auto p-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">My Drafts</h1>
                    <p class="text-sm text-gray-600 mt-1">
                        Reopen and continue editing your saved lesson drafts.
                    </p>
                </div>

                <form method="POST" action="{{ route('lesson.create-from-template') }}">
                    @csrf
                    <button type="submit"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                        style="background-color: #2563EB">
                        <i data-lucide="plus" class="w-4 h-4"></i>
                        <span>Create Lesson</span>
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-100 border-b border-gray-200">
                        <tr>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">Title</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">File Name</th>
                            <th class="text-left px-6 py-3 font-medium text-gray-700">Last Updated</th>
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
                                    {{ $lesson->updated_at?->format('M d, Y h:i A') }}
                                </td>

                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('lesson.edit', $lesson) }}"
                                            class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg text-white hover:opacity-90"
                                            style="background-color: #2563EB">
                                            <i data-lucide="file-pen-line" class="w-4 h-4"></i>
                                            <span>Open</span>
                                        </a>
                                        <form method="POST" action="{{ route('lesson.archive-lesson', $lesson) }}"
                                            onsubmit="return confirm('Archive this draft? You can find it later in Archive.')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg bg-gray-600 text-white hover:bg-gray-700">
                                                <i data-lucide="archive" class="w-4 h-4"></i>
                                                <span>Archive</span>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('lesson.destroy', $lesson) }}"
                                            onsubmit="return confirm('Are you sure you want to delete this draft? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                <span>Delete</span>
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('lesson.submit', $lesson) }}"
                                            onsubmit="return confirm('Submit this lesson for review?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                                                <i data-lucide="send" class="w-4 h-4"></i>
                                                <span>Submit</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-gray-500">
                                    No draft lessons yet.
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

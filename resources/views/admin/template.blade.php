@extends('layouts.app')

@section('content')
    @php
        $templates = collect($templates ?? []);
        $defaultTemplate = $defaultTemplate ?? null;
    @endphp

    {{-- Header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl mb-2 text-gray-900">
                Lesson Plan Templates
            </h1>

            <p class="text-gray-600">
                Upload and manage the default lesson plan template used by teachers
            </p>
        </div>
    </div>

    {{-- Success / Error Messages --}}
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

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Total Templates
            </div>

            <div class="text-3xl text-gray-900">
                {{ $templates->count() }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Default Template
            </div>

            <div class="text-base text-gray-900 truncate">
                {{ $defaultTemplate?->name ?? 'Not set' }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Template Format
            </div>

            <div class="text-3xl text-blue-600">
                DOCX
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Uploaded Templates
            </div>

            <div class="text-3xl text-green-600">
                {{ $templates->count() }}
            </div>
        </div>

    </div>

    {{-- Upload Template --}}
    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <h2 class="text-xl text-gray-900 mb-4">
            Upload New Lesson Plan Template
        </h2>

        <form method="POST" action="{{ route('admin.template.store') }}" enctype="multipart/form-data"
            class="grid grid-cols-2 gap-4">
            @csrf

            <input type="text" name="name" placeholder="Template Name"
                value="{{ old('name') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>

            <input type="file" name="template_file" accept=".docx"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                required>

            <textarea name="description" placeholder="Description"
                class="col-span-2 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                rows="3">{{ old('description') }}</textarea>

            <div class="col-span-2 flex justify-end">
                <button type="submit"
                    class="px-6 py-2 rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
                    Upload Template
                </button>
            </div>
        </form>
    </div>

    {{-- Current Default Template --}}
    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <h2 class="text-xl text-gray-900 mb-4">
            Current Default Template
        </h2>

        @if ($defaultTemplate)
            <div class="flex items-center justify-between border border-green-200 bg-green-50 rounded-lg p-4">
                <div>
                    <div class="text-base text-gray-900">
                        {{ $defaultTemplate->name }}
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $defaultTemplate->file_name }}
                    </div>

                    @if ($defaultTemplate->description)
                        <div class="text-sm text-gray-500 mt-1">
                            {{ $defaultTemplate->description }}
                        </div>
                    @endif
                </div>

                <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                    Default
                </span>
            </div>
        @else
            <div class="border border-yellow-200 bg-yellow-50 rounded-lg p-4 text-sm text-yellow-700">
                No default lesson plan template is currently set. Upload a template first.
            </div>
        @endif
    </div>

    {{-- Templates Table --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden pb-8">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-xl text-gray-900">
                Uploaded Templates
            </h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Template Name</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">File Name</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Uploaded By</th>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Uploaded Date</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Default</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($templates as $template)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">

                            <td class="py-4 px-6">
                                <div class="text-sm text-gray-900">
                                    {{ $template->name }}
                                </div>

                                @if ($template->description)
                                    <div class="text-xs text-gray-500 mt-1">
                                        {{ $template->description }}
                                    </div>
                                @endif
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $template->file_name }}
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $template->uploader
                                    ? trim(($template->uploader->fname ?? '') . ' ' . ($template->uploader->lname ?? ''))
                                    : 'Unknown' }}
                            </td>

                            <td class="py-4 px-6 text-sm text-gray-700">
                                {{ $template->created_at?->format('M d, Y') ?? 'N/A' }}
                            </td>

                            <td class="py-4 px-6 text-center">
                                @if ($template->is_default)
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Default
                                    </span>
                                @else
                                    <form method="POST" action="{{ route('admin.template.default', $template) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700 hover:bg-blue-200">
                                            Set Default
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex justify-center space-x-2">

                                    <a href="{{ asset('storage/' . $template->file_path) }}"
                                        target="_blank"
                                        class="px-3 py-1 rounded text-xs bg-gray-100 text-gray-700 hover:bg-gray-200">
                                        View
                                    </a>

                                    <form method="POST" action="{{ route('admin.template.delete', $template) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this template?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="px-3 py-1 rounded text-xs
                                                {{ $template->is_default
                                                    ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                                                    : 'bg-red-100 text-red-700 hover:bg-red-200' }}"
                                            {{ $template->is_default ? 'disabled' : '' }}>
                                            Delete
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-500">
                                No lesson plan templates uploaded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
@endsection
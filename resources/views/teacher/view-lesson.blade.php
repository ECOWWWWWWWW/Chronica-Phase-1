@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div class="fixed left-64 right-0 top-[64px] bottom-0 overflow-hidden" style="background-color: #F5F5F5">

        <div class="absolute left-0 right-0 top-0 bottom-[60px] overflow-hidden">
            <div id="onlyoffice-editor" style="width: 100%; height: 100%;"></div>
        </div>

        <div class="absolute left-0 right-0 bottom-0 h-[60px] bg-white border-t border-gray-200 px-8 shadow-lg">
            <div class="h-full flex items-center justify-between">
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>{{ $lesson->title ?? 'Untitled Lesson Plan' }}</span>
                </div>

                <div class="flex items-center space-x-2">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('teacher.dashboard') }}"
                        class="inline-flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Back</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ rtrim(config('onlyoffice.document_server_url'), '/') }}/web-apps/apps/api/documents/api.js"></script>

    <script>
        const config = @json($config);
        window.docEditor = new DocsAPI.DocEditor("onlyoffice-editor", config);

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

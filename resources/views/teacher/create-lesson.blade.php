@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div class="flex flex-col h-full min-h-0 overflow-hidden" style="background-color: #F5F5F5">

        {{-- ONLYOFFICE Editor Area --}}
        <div class="flex-1 min-h-0">
            <div id="onlyoffice-editor" style="width: 100%; height: 100%;"></div>
        </div>

        {{-- Bottom Action Bar --}}
        <div class="flex-none bg-white border-t border-gray-200 px-8 py-4 shadow-lg">
            <div class="flex items-center justify-between max-w-7xl mx-auto">
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    <span>Document Editor</span>
                </div>

                <div class="flex items-center space-x-3">
                    <button
                        type="button"
                        onclick="handleTemplateUpload()"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Upload Template</span>
                    </button>

                    <a
                        href="{{ route('lesson.draft') }}"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>My Drafts</span>
                    </a>

                    <button
                        type="button"
                        onclick="window.print()"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        <span>Print</span>
                    </button>

                    <button
                        type="button"
                        onclick="alert('Download PDF function will be added next.')"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors"
                    >
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download PDF</span>
                    </button>

                    <button
                        type="button"
                        onclick="alert('Download Word function will be added next.')"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white transition-colors"
                        style="background-color: #2563EB"
                    >
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Download Word</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ config('onlyoffice.document_server_url') }}/web-apps/apps/api/documents/api.js"></script>

    <script>
        const config = @json($config);

        window.docEditor = new DocsAPI.DocEditor("onlyoffice-editor", config);

        async function handleTemplateUpload() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.docx';

            input.addEventListener('change', async () => {
                const file = input.files?.[0];

                if (!file) return;

                const formData = new FormData();
                formData.append('template', file);
                formData.append('title', 'Untitled Lesson Plan');

                try {
                    const response = await fetch('{{ route('lesson.template-upload') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json',
                        },
                        body: formData,
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Upload failed.');
                    }

                    window.location.href = data.edit_url;
                } catch (error) {
                    console.error(error);
                    alert('Template upload failed. Please upload a valid DOCX file.');
                }
            });

            input.click();
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection
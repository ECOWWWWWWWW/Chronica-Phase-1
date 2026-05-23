@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div class="fixed left-64 right-0 top-[64px] bottom-0 overflow-hidden" style="background-color: #F5F5F5">

        {{-- ONLYOFFICE Editor Area --}}
        <div class="absolute left-0 right-0 top-0 bottom-[60px] overflow-hidden">
            <div id="onlyoffice-editor" style="width: 100%; height: 100%;"></div>
        </div>

        {{-- Bottom Action Bar --}}
        <div
            class="absolute left-0 right-0 bottom-0 h-[60px] bg-white border-t border-gray-200 px-6 py-2 shadow-lg z-[9999]">

            <div class="flex items-center justify-between w-full h-full">

                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <i data-lucide="file-text" class="w-4 h-4"></i>

                    <input id="lesson-title-input" type="text" value="{{ $lesson->title ?? 'Untitled Lesson Plan' }}"
                        class="w-80 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onblur="renameLesson()"
                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); this.blur(); }">

                    <span id="rename-status" class="text-xs text-gray-400"></span>
                </div>

                {{-- Right Side --}}
                <div class="flex items-center space-x-2">
                    <form method="POST" action="{{ route('lesson.submit', $lesson) }}"
                        onsubmit="return confirm('Submit this lesson for review? You can no longer see it in drafts after submitting.')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors text-sm">
                            <i data-lucide="send" class="w-4 h-4"></i>
                            <span>Submit</span>
                        </button>
                    </form>

                    <button type="button" onclick="handleTemplateUpload()"
                        class="flex items-center space-x-2 px-3 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors text-sm">
                        <i data-lucide="upload" class="w-4 h-4"></i>
                        <span>Upload Template</span>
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
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .content,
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
        async function renameLesson() {
            const input = document.getElementById('lesson-title-input');
            const status = document.getElementById('rename-status');

            if (!input || !status) return;

            const title = input.value.trim();

            if (!title) {
                alert('Lesson title cannot be empty.');
                input.value = 'Untitled Lesson Plan';
                return;
            }

            try {
                status.textContent = 'Saving...';

                const response = await fetch('{{ route('lesson.rename', $lesson) }}', {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        title: title,
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Rename failed.');
                }

                status.textContent = 'Saved';

                window.location.reload();

                setTimeout(() => {
                    status.textContent = '';
                }, 1500);
            } catch (error) {
                console.error(error);
                status.textContent = 'Failed';
                alert('Failed to rename lesson.');
            }
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

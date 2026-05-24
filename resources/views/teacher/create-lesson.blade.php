@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div class="fixed left-64 right-0 top-[64px] bottom-0 overflow-hidden" style="background-color: #F5F5F5">
        @if (session('error'))
            <div
                class="absolute top-4 left-6 right-6 z-[99999] rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- ONLYOFFICE Editor Area --}}
        <div id="editor-area" class="absolute left-0 right-0 top-0 overflow-hidden">
            <div id="onlyoffice-editor" style="width: 100%; height: 100%;"></div>
        </div>

        {{-- Bottom Action Bar --}}
        <div id="bottom-toolbar"
            class="absolute left-0 right-0 bottom-0 min-h-[60px] bg-white border-t border-gray-200 px-4 sm:px-6 py-2 shadow-lg z-[9999]">

            <div class="min-h-[44px] flex flex-col gap-2 xl:flex-row xl:items-center xl:justify-between">

                <div class="flex flex-wrap items-center gap-2 text-sm text-gray-600 min-w-0">
                    <i data-lucide="file-text" class="w-4 h-4"></i>

                    <input id="lesson-title-input" type="text" value="{{ $lesson->title ?? 'Untitled Lesson Plan' }}"
                        class="w-52 sm:w-64 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onblur="renameLesson(true)"
                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); this.blur(); }">

                    <input id="lesson-subject-input" type="text" value="{{ $lesson->subject ?? '' }}"
                        placeholder="Subject"
                        class="w-32 sm:w-40 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700"
                        onblur="renameLesson()"
                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); this.blur(); }">

                    <input id="lesson-grade-input" type="text" value="{{ $lesson->grade_level ?? '' }}"
                        placeholder="Grade Level"
                        class="w-32 sm:w-36 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700"
                        onblur="renameLesson()"
                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); this.blur(); }">

                    <input id="lesson-section-input" type="text" value="{{ $lesson->section ?? '' }}"
                        placeholder="Section"
                        class="w-28 sm:w-32 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        onblur="renameLesson(false)"
                        onkeydown="if (event.key === 'Enter') { event.preventDefault(); this.blur(); }">

                    <select id="lesson-term-input"
                        class="w-28 sm:w-32 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700"
                        onchange="renameLesson()">
                        class="w-32 px-3 py-1.5 border border-gray-300 rounded-lg text-sm text-gray-700"
                        onchange="renameLesson()">
                        <option value="">Term</option>
                        <option value="Term 1" @selected(($lesson->term ?? '') === 'Term 1')>Term 1</option>
                        <option value="Term 2" @selected(($lesson->term ?? '') === 'Term 2')>Term 2</option>
                        <option value="Term 3" @selected(($lesson->term ?? '') === 'Term 3')>Term 3</option>
                    </select>

                    <span id="rename-status" class="text-xs text-gray-400"></span>
                    <span id="details-status" class="text-xs text-gray-400"></span>
                </div>

                {{-- Right Side --}}

                @if ($lesson->status === 'returned')
                    <div class="flex flex-wrap items-center gap-2 justify-start xl:justify-end">

                        <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('teacher.dashboard') }}"
                            class="flex items-center space-x-2 px-3 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors text-sm">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                            <span>Back</span>
                        </a>

                        <form method="POST" action="{{ route('lesson.submit', $lesson) }}"
                            onsubmit="return confirm('Resubmit this revised lesson for review?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="flex items-center space-x-2 px-3 py-1.5 rounded-lg bg-green-600 text-white hover:bg-green-700 transition-colors text-sm">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Submit</span>
                            </button>
                        </form>

                    </div>
                @else
                    <div class="flex flex-wrap items-center gap-2 justify-start xl:justify-end">
                        <a href="{{ route('lesson.draft') }}"
                            class="flex items-center space-x-2 px-3 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors text-sm">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Drafts</span>
                        </a>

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
                            <span>Upload Lesson</span>
                        </button>
                    </div>
                @endif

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

        function resizeEditorArea() {
            const toolbar = document.getElementById('bottom-toolbar');
            const editorArea = document.getElementById('editor-area');

            if (!toolbar || !editorArea) return;

            editorArea.style.bottom = toolbar.offsetHeight + 'px';

            if (window.docEditor && typeof window.docEditor.resize === 'function') {
                window.docEditor.resize();
            }
        }

        window.addEventListener('load', resizeEditorArea);
        window.addEventListener('resize', resizeEditorArea);

        const bottomToolbar = document.getElementById('bottom-toolbar');

        if (bottomToolbar) {
            new ResizeObserver(resizeEditorArea).observe(bottomToolbar);
        }

        async function renameLesson(shouldReload = false) {
            const titleInput = document.getElementById('lesson-title-input');
            const subjectInput = document.getElementById('lesson-subject-input');
            const gradeInput = document.getElementById('lesson-grade-input');
            const termInput = document.getElementById('lesson-term-input');
            const status = document.getElementById('rename-status');
            const sectionInput = document.getElementById('lesson-section-input');

            if (!titleInput || !status) return;

            const title = titleInput.value.trim();

            if (!title) {
                alert('Lesson title cannot be empty.');
                titleInput.value = 'Untitled Lesson Plan';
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
                        subject: subjectInput ? subjectInput.value.trim() : '',
                        grade_level: gradeInput ? gradeInput.value.trim() : '',
                        section: sectionInput ? sectionInput.value.trim() : '',
                        term: termInput ? termInput.value : '',
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message || 'Update failed.');
                }

                status.textContent = 'Saved';

                if (shouldReload) {
                    window.location.reload();
                    return;
                }

                setTimeout(() => {
                    status.textContent = '';
                }, 1500);

            } catch (error) {
                console.error(error);
                status.textContent = 'Failed';
                alert('Failed to update lesson details.');
            }
        }


        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

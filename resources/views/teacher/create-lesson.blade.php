@extends('layouts.app')

@section('content')
    <div x-data="lessonBuilder()" class="flex h-screen" style="background-color: #F5F5F5">

        <div class="flex-1 flex flex-col overflow-hidden">

            <main class="flex-1 flex flex-col overflow-hidden">

                {{-- Document Toolbar --}}
                <div class="bg-white border-b border-gray-200 px-6 py-3">
                    <div class="flex items-center justify-between mb-3">
                        <input type="text" x-model="documentTitle"
                            class="text-lg px-2 py-1 border-0 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded"
                            style="color: #111827">

                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <template x-if="isSaving">
                                <span>Saving...</span>
                            </template>

                            <template x-if="lastSaved && !isSaving">
                                <span class="flex items-center">
                                    <i data-lucide="check" class="w-4 h-4 mr-1 text-green-600"></i>
                                    Saved <span x-text="lastSaved"></span>
                                </span>
                            </template>
                        </div>
                    </div>

                    {{-- Formatting Toolbar --}}
                    <div class="flex items-center space-x-1 flex-wrap gap-y-2">

                        <div class="flex items-center space-x-1 pr-3 border-r border-gray-300">
                            <button type="button" @mousedown.prevent="formatText('undo')" class="p-2 hover:bg-gray-100 rounded transition-colors"
                                title="Undo">
                                <i data-lucide="undo" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="formatText('redo')" class="p-2 hover:bg-gray-100 rounded transition-colors"
                                title="Redo">
                                <i data-lucide="redo" class="w-4 h-4 text-gray-700"></i>
                            </button>
                        </div>

                        <div class="flex items-center space-x-1 pr-3 border-r border-gray-300">
                            <button type="button" @mousedown.prevent="toggleFormat('bold')"
                                :class="isActive('bold') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Bold">
                                <i data-lucide="bold" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('italic')"
                                :class="isActive('italic') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Italic">
                                <i data-lucide="italic" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('underline')"
                                :class="isActive('underline') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Underline">
                                <i data-lucide="underline" class="w-4 h-4 text-gray-700"></i>
                            </button>
                        </div>

                        {{-- Font Size --}}
                        <div class="relative pr-3 border-r border-gray-300 font-size-menu"
                            @click.outside="showFontSizeMenu = false">
                            <button type="button" @mousedown.prevent="toggleFontSizeMenu()"
                                class="flex items-center space-x-1 px-3 py-2 hover:bg-gray-100 rounded transition-colors">
                                <span class="text-sm text-gray-700" x-text="currentFontSize"></span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <div x-show="showFontSizeMenu"
                                class="absolute top-full left-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 min-w-[100px]">
                                <div class="p-1 max-h-64 overflow-y-auto">
                                    <template x-for="size in fontSizes" :key="size">
                                        <button type="button" @mousedown.prevent="changeFontSize(size)"
                                            class="w-full text-left px-3 py-2 text-sm hover:bg-blue-50 rounded transition-colors"
                                            :class="currentFontSize === size ? 'bg-blue-100 text-blue-700' : 'text-gray-700'"
                                            x-text="size"></button>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-1 pr-3 border-r border-gray-300">
                            <button type="button" @mousedown.prevent="toggleFormat('justifyLeft')"
                                :class="isActive('justifyLeft') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Align Left">
                                <i data-lucide="align-left" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('justifyCenter')"
                                :class="isActive('justifyCenter') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Align Center">
                                <i data-lucide="align-center" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('justifyRight')"
                                :class="isActive('justifyRight') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Align Right">
                                <i data-lucide="align-right" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('justifyFull')"
                                :class="isActive('justifyFull') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Justify">
                                <i data-lucide="align-justify" class="w-4 h-4 text-gray-700"></i>
                            </button>
                        </div>

                        <div class="flex items-center space-x-1 pr-3 border-r border-gray-300">
                            <button type="button" @mousedown.prevent="toggleFormat('insertUnorderedList')"
                                :class="isActive('insertUnorderedList') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Bullet List">
                                <i data-lucide="list" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="toggleFormat('insertOrderedList')"
                                :class="isActive('insertOrderedList') ?
                                    'bg-blue-100 text-blue-700 border border-blue-300' :
                                    'hover:bg-gray-100 text-gray-700'"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Numbered List">
                                <i data-lucide="list-ordered" class="w-4 h-4 text-gray-700"></i>
                            </button>
                        </div>

                        {{-- AI Assist --}}
                        <div class="relative template-menu">
                            <button @click="showTemplateMenu = !showTemplateMenu; showFontSizeMenu = false"
                                class="flex items-center space-x-2 px-3 py-2 hover:bg-gray-100 rounded transition-colors">
                                <i data-lucide="sparkles" class="w-4 h-4" style="color: #2563EB"></i>
                                <span class="text-sm text-gray-700">AI Assist</span>
                            </button>

                            <div x-show="showTemplateMenu" @click.outside="showTemplateMenu = false"
                                class="absolute top-full left-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-lg z-10 min-w-[200px]">
                                <div class="p-2">
                                    <div class="px-3 py-2 text-xs text-gray-500 border-b border-gray-200 mb-2">AI
                                        Suggestions</div>

                                    <button @click="handleAISuggest('objectives')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Generate
                                        Objectives</button>
                                    <button @click="handleAISuggest('activities')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Suggest
                                        Activities</button>
                                    <button @click="handleAISuggest('assessment')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Create
                                        Assessment</button>
                                    <button @click="handleAISuggest('resources')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Recommend
                                        Resources</button>

                                    <div class="px-3 py-2 text-xs text-gray-500 border-t border-gray-200 mt-2">Templates
                                    </div>

                                    <button @click="loadTemplate('basic')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Basic
                                        Lesson Plan</button>
                                    <button @click="loadTemplate('detailed')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Detailed
                                        Lesson Plan</button>
                                    <button @click="loadTemplate('weekly')"
                                        class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-blue-50 rounded">Weekly
                                        Learning Plan</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Document Editor Area --}}
                <div class="flex-1 overflow-y-auto p-8" style="background-color: #F5F5F5">
                    <div class="max-w-4xl mx-auto">
                        <div x-ref="editor" contenteditable="true" @mouseup="saveSelection()" @keyup="saveSelection()"
                            @keydown="handleEditorKeydown($event)" @input="saveSelection()"
                            class="lesson-editor bg-white min-h-[297mm] p-16 shadow-lg rounded-lg focus:outline-none"
                            style="font-size: 11pt; line-height: 1.6; font-family: Arial, sans-serif; color: #111827">
                            <h1>Untitled Lesson Plan</h1>
                            <p>Click here to start writing your lesson plan. Use the toolbar above to format your text.</p>
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar --}}
                <div class="bg-white border-t border-gray-200 px-8 py-4 shadow-lg">
                    <div class="flex items-center justify-between max-w-7xl mx-auto">
                        <div class="flex items-center space-x-2 text-sm text-gray-600">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                            <span>Document Editor</span>
                        </div>

                        <div class="flex items-center space-x-3">
                            <button @click="handleTemplateUpload()"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                <i data-lucide="upload" class="w-4 h-4"></i>
                                <span>Upload Template</span>
                            </button>

                            <button @click="handleSave()"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span>Save</span>
                            </button>

                            <button @click="handlePrint()"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                                <span>Print</span>
                            </button>

                            <button @click="handleDownload('pdf')"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                <span>Download PDF</span>
                            </button>

                            <button @click="handleDownload('docx')"
                                class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white transition-colors"
                                style="background-color: #2563EB">
                                <i data-lucide="download" class="w-4 h-4"></i>
                                <span>Download Word</span>
                            </button>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        {{-- AI Suggestion Modal --}}
        <div x-show="isAIModalOpen"
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-lg shadow-xl max-w-3xl w-full max-h-[90vh] flex flex-col">
                <div class="flex items-center justify-between p-6 border-b border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 rounded-lg" style="background-color: #2563EB15">
                            <i data-lucide="sparkles" class="w-6 h-6" style="color: #2563EB"></i>
                        </div>
                        <div>
                            <h3 class="text-xl" style="color: #111827">AI-Generated Content</h3>
                            <p class="text-sm text-gray-600">Review and insert AI-generated suggestions</p>
                        </div>
                    </div>

                    <button @click="isAIModalOpen = false" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <i data-lucide="x" class="w-5 h-5 text-gray-600"></i>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto p-6">
                    <template x-if="isGenerating">
                        <div class="flex flex-col items-center justify-center py-12">
                            <div class="relative">
                                <div class="w-16 h-16 border-4 border-blue-200 rounded-full animate-spin"
                                    style="border-top-color: #2563EB"></div>
                                <i data-lucide="sparkles"
                                    class="w-8 h-8 absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2"
                                    style="color: #2563EB"></i>
                            </div>
                            <p class="mt-4 text-gray-600">Generating content...</p>
                            <p class="text-sm text-gray-500 mt-2">Please wait while AI creates suggestions</p>
                        </div>
                    </template>

                    <template x-if="!isGenerating">
                        <div>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-4">
                                <div class="flex items-start space-x-2">
                                    <i data-lucide="sparkles" class="w-5 h-5 mt-0.5" style="color: #2563EB"></i>
                                    <div class="flex-1">
                                        <p class="text-sm mb-1" style="color: #1E3A8A">AI-Powered Suggestion</p>
                                        <p class="text-xs text-gray-700">
                                            Content generated based on DepEd standards. Review and customize as needed.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white border border-gray-200 rounded-lg p-6">
                                <div class="prose max-w-none" x-html="aiSuggestion"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="flex items-center justify-between p-6 border-t border-gray-200 bg-gray-50">
                    <button @click="copySuggestion()" :disabled="isGenerating"
                        class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition-colors disabled:opacity-50">
                        <i data-lucide="copy" class="w-4 h-4"></i>
                        <span>Copy</span>
                    </button>

                    <div class="flex items-center space-x-3">
                        <button @click="isAIModalOpen = false"
                            class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition-colors">
                            Cancel
                        </button>

                        <button @click="handleInsertAISuggestion()" :disabled="isGenerating"
                            class="flex items-center space-x-2 px-6 py-2 rounded-lg text-white transition-colors disabled:opacity-50"
                            style="background-color: #2563EB">
                            <span>Insert into Document</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .lesson-editor ul,
        .lesson-editor ol {
            margin: 0.5rem 0 0.5rem 1.5rem;
            padding-left: 1.5rem;
        }

        .lesson-editor ul {
            list-style: disc;
        }

        .lesson-editor ul ul {
            list-style: circle;
        }

        .lesson-editor ul ul ul {
            list-style: square;
        }

        .lesson-editor ol {
            list-style: decimal;
        }

        .lesson-editor ol ol {
            list-style: lower-alpha;
        }

        .lesson-editor ol ol ol {
            list-style: lower-roman;
        }

        .lesson-editor li {
            display: list-item;
            margin: 0.2rem 0;
            padding-left: 0.25rem;
        }
    </style>

    <script>
    function lessonBuilder() {
        return {
            documentTitle: 'Untitled Lesson Plan',
            lastSaved: null,
            isSaving: false,
            isAIModalOpen: false,
            aiSuggestion: '',
            isGenerating: false,
            showTemplateMenu: false,
            showFontSizeMenu: false,
            currentFontSize: '11pt',
            savedRange: null,
            activeFormats: [],
            fontSizes: ['8pt', '10pt', '11pt', '12pt', '14pt', '16pt', '18pt', '20pt', '24pt', '28pt', '32pt'],

            init() {
                setInterval(() => {
                    this.handleSave();
                }, 30000);

                this.$nextTick(() => {
                    lucide.createIcons();
                });

                document.addEventListener('selectionchange', () => {
                    this.saveSelection();
                    this.updateActiveFormats();
                });
            },

            focusEditor() {
                this.$refs.editor.focus({ preventScroll: true });
            },

            cleanEditorContent() {
                this.$refs.editor.innerHTML = this.$refs.editor.innerHTML.replace(/\u200B/g, '');
            },

            saveSelection() {
                const selection = window.getSelection();

                if (
                    selection.rangeCount > 0 &&
                    this.$refs.editor &&
                    this.$refs.editor.contains(selection.getRangeAt(0).commonAncestorContainer)
                ) {
                    this.savedRange = selection.getRangeAt(0).cloneRange();
                }
            },

            restoreSelection() {
                if (!this.savedRange) return;

                const selection = window.getSelection();
                selection.removeAllRanges();
                selection.addRange(this.savedRange);
            },

            toggleFormat(command, value = null) {
                this.focusEditor();
                this.restoreSelection();

                document.execCommand('styleWithCSS', false, true);
                document.execCommand(command, false, value);

                this.saveSelection();
                this.updateActiveFormats();
            },

            toggleFontSizeMenu() {
                this.showFontSizeMenu = !this.showFontSizeMenu;
                this.showTemplateMenu = false;
                this.saveSelection();
            },

            getCurrentListItem() {
                const selection = window.getSelection();

                if (!selection.rangeCount || !this.$refs.editor.contains(selection.anchorNode)) {
                    return null;
                }

                let node = selection.anchorNode;

                if (node.nodeType === Node.TEXT_NODE) {
                    node = node.parentElement;
                }

                return node?.closest?.('li') ?? null;
            },

            handleEditorKeydown(event) {
                const listItem = this.getCurrentListItem();

                if (event.key === 'Tab' && listItem) {
                    event.preventDefault();
                    document.execCommand(event.shiftKey ? 'outdent' : 'indent');
                    this.saveSelection();
                    this.updateActiveFormats();
                    return;
                }

                if (event.key === 'Enter' && listItem && listItem.textContent.trim() === '') {
                    event.preventDefault();
                    document.execCommand('outdent');

                    if (this.getCurrentListItem()) {
                        document.execCommand('insertParagraph');
                    }

                    this.saveSelection();
                    this.updateActiveFormats();
                }
            },

            isActive(command) {
                return this.activeFormats.includes(command);
            },

            updateActiveFormats() {
                const formats = [
                    'bold',
                    'italic',
                    'underline',
                    'justifyLeft',
                    'justifyCenter',
                    'justifyRight',
                    'justifyFull',
                    'insertUnorderedList',
                    'insertOrderedList'
                ];

                this.activeFormats = formats.filter(format =>
                    document.queryCommandState(format)
                );
            },

            formatText(command, value = null) {
                this.focusEditor();
                this.restoreSelection();

                document.execCommand('styleWithCSS', false, true);
                document.execCommand(command, false, value);

                this.saveSelection();
                this.updateActiveFormats();
            },

            changeFontSize(size) {
                this.restoreSelection();
                this.focusEditor();

                const selection = window.getSelection();

                this.currentFontSize = size;
                this.showFontSizeMenu = false;

                if (!selection.rangeCount) return;

                const range = selection.getRangeAt(0);

                document.execCommand('styleWithCSS', false, false);
                document.execCommand('fontSize', false, '7');
                this.normalizeFontSizeElements(size);
                this.updateActiveFormats();
                this.saveSelection();
            },

            normalizeFontSizeElements(size) {
                this.$refs.editor.querySelectorAll('font[size="7"]').forEach(font => {
                    font.style.fontSize = size;
                    font.removeAttribute('size');
                });
            },

            handleSave() {
                this.cleanEditorContent();

                this.isSaving = true;

                setTimeout(() => {
                    this.lastSaved = new Date().toLocaleTimeString();
                    this.isSaving = false;
                }, 500);
            },

            handleTemplateUpload() {
                const input = document.createElement('input');
                input.type = 'file';
                input.accept = '.docx,.doc,.txt';
                input.click();
            },

            handleDownload(format) {
                console.log(`Downloading as ${format}`);
            },

            handlePrint() {
                window.print();
            },

            loadTemplate(type) {
                const templates = {
                    basic: `<h1>Daily Lesson Log</h1><p><strong>Teacher:</strong> [Your Name]</p><p><strong>Learning Area:</strong> [Subject]</p><p><strong>Grade Level:</strong> [Grade]</p><p><strong>Date:</strong> [Date]</p><br><h2>I. Learning Competency</h2><p>[Enter the learning competency with MELC code]</p><br><h2>II. Learning Objectives</h2><ul><li><strong>Cognitive:</strong> [Knowledge objectives]</li><li><strong>Psychomotor:</strong> [Skill objectives]</li><li><strong>Affective:</strong> [Attitude objectives]</li></ul>`,

                    detailed: `<h1>Detailed Lesson Plan</h1><p><strong>Learning Area:</strong> [Subject]</p><p><strong>Grade Level:</strong> [Grade]</p><hr><h2>I. Objectives</h2><ol><li>[Objective 1]</li><li>[Objective 2]</li><li>[Objective 3]</li></ol>`,

                    weekly: `<h1>Weekly Learning Plan</h1><p><strong>Week:</strong> [Week Number]</p><p><strong>Learning Area:</strong> [Subject]</p><hr><h2>Monday - Session 1</h2><p>[Daily objective]</p>`
                };

                this.$refs.editor.innerHTML = templates[type];
                this.showTemplateMenu = false;
            },

            handleAISuggest(type) {
                this.isGenerating = true;
                this.isAIModalOpen = true;
                this.showTemplateMenu = false;

                setTimeout(() => {
                    this.aiSuggestion = this.getAISuggestion(type);
                    this.isGenerating = false;
                }, 1500);
            },

            getAISuggestion(type) {
                const suggestions = {
                    objectives: `<strong>Suggested Learning Objectives:</strong><br><br>• Define the topic<br>• Explain the main concept<br>• Apply the lesson in real-life situations`,
                    activities: `<strong>Suggested Learning Activities:</strong><br><br>• Group activity<br>• Class discussion<br>• Short reflection`,
                    assessment: `<strong>Suggested Assessment Strategies:</strong><br><br>• Quiz<br>• Exit ticket<br>• Performance task`,
                    resources: `<strong>Suggested Learning Resources:</strong><br><br>• DepEd module<br>• Textbook<br>• PowerPoint`
                };

                return suggestions[type] ?? '';
            },

            handleInsertAISuggestion() {
                this.$refs.editor.innerHTML += '<br>' + this.aiSuggestion;
                this.isAIModalOpen = false;
            },

            copySuggestion() {
                navigator.clipboard.writeText(this.aiSuggestion.replace(/<[^>]*>/g, ''));
            }
        };
    }
</script>
@endsection

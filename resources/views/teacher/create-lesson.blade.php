@extends('layouts.app')

@section('fullwidth', true)

@section('content')
    <div x-data="lessonBuilder({
        lessonId: @js($lesson?->id),
        title: @js($lesson?->title ?? 'Untitled Lesson Plan'),
        content: @js($lesson?->content),
        storeUrl: @js(route('lesson.store')),
        updateUrl: @js($lesson ? route('lesson.update', $lesson) : null),
        templateUploadUrl: @js(route('lesson.template-upload')),
        downloadPdfUrl: @js(route('lesson.download-pdf')),
        downloadWordUrl: @js(route('lesson.download-word'))
    })" class="flex h-full min-h-0 overflow-hidden" style="background-color: #F5F5F5">

        <div class="flex-1 flex flex-col min-h-0 overflow-hidden">

            <main class="flex-1 flex flex-col min-h-0 overflow-hidden">

                {{-- Document Toolbar --}}
                <div class="document-toolbar flex-none bg-white border-b border-gray-200 px-6 py-3">
                    <div class="flex items-center justify-between mb-3">
                        <input type="text" x-model="documentTitle"
                            class="text-lg px-2 py-1 border-0 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded"
                            style="color: #111827">

                        <div class="flex items-center space-x-3 text-sm text-gray-600">
                            <span class="flex items-center">
                                <i data-lucide="file-text" class="w-4 h-4 mr-1 text-gray-500"></i>
                                <span x-text="pageCount + (pageCount === 1 ? ' page' : ' pages')"></span>
                            </span>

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
                            <button type="button" @mousedown.prevent="formatText('undo')"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Undo">
                                <i data-lucide="undo" class="w-4 h-4 text-gray-700"></i>
                            </button>
                            <button type="button" @mousedown.prevent="formatText('redo')"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Redo">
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

                        <div class="flex items-center space-x-1 pr-3 border-r border-gray-300">
                            <button type="button" @mousedown.prevent="insertTable()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Insert Table">
                                <i data-lucide="table" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <button type="button" @mousedown.prevent="addTableRow()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Add Row">
                                <i data-lucide="rows-3" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <button type="button" @mousedown.prevent="addTableColumn()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Add Column">
                                <i data-lucide="columns-3" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <button type="button" @mousedown.prevent="deleteTableRow()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Delete Row">
                                <i data-lucide="minus" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <button type="button" @mousedown.prevent="deleteTableColumn()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Delete Column">
                                <i data-lucide="panel-left-close" class="w-4 h-4 text-gray-700"></i>
                            </button>

                            <button type="button" @mousedown.prevent="deleteTable()"
                                class="p-2 hover:bg-gray-100 rounded transition-colors" title="Delete Table">
                                <i data-lucide="trash-2" class="w-4 h-4 text-gray-700"></i>
                            </button>
                        </div>

                        {{-- AI Assist --}}
                        <div class="relative template-menu">
                            <button @click="showTemplateMenu = !showTemplateMenu; showFontSizeMenu = false"
                                class="flex items-center space-x-2 px-3 py-2 hover:bg-gray-100 rounded transition-colors">
                                <i data-lucide="sparkles" class="w-4 h-4" style="color: #2563EB"></i>
                                <span class="text-sm text-gray-700">AI Assist</span>
                            </button>

                            <div x-cloak x-show="showTemplateMenu" @click.outside="showTemplateMenu = false"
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
                <div class="document-workspace flex-1 min-h-0 overflow-y-auto">
                    <div class="document-print-wrapper document-page-container">
                        <div x-ref="editor" class="lesson-editor document-page focus:outline-none"
                            style="font-size: 11pt; line-height: 1.6; font-family: Arial, sans-serif; color: #111827">
                        </div>
                    </div>
                </div>

                {{-- Bottom Action Bar --}}
                <div class="bottom-action-bar flex-none bg-white border-t border-gray-200 px-8 py-4 shadow-lg">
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
        <div x-cloak x-show="isAIModalOpen"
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
        .lesson-editor .ProseMirror {
            min-height: calc(297mm - 40mm);
            outline: none;
            font-size: 11pt;
            line-height: 1.6;
            font-family: Arial, sans-serif;
            color: #111827;
            word-break: break-word;
            position: relative;
            z-index: 2;
        }

        [x-cloak] {
            display: none !important;
        }

        .lesson-editor .ProseMirror p {
            margin: 0 0 0.75rem;
            min-height: 1.6em;
            position: relative;
        }

        .lesson-editor .ProseMirror h1 {
            font-size: 2em;
            font-weight: 700;
            margin: 0.67em 0;
        }

        .lesson-editor .ProseMirror h2 {
            font-size: 1.5em;
            font-weight: 700;
            margin: 0.83em 0;
        }

        .lesson-editor .ProseMirror h3 {
            font-size: 1.17em;
            font-weight: 700;
            margin: 1em 0;
        }

        .lesson-editor .ProseMirror ul,
        .lesson-editor .ProseMirror ol {
            margin: 0.5rem 0 0.5rem 1.5rem;
            padding-left: 1.5rem;
        }

        .lesson-editor .ProseMirror ul {
            list-style: disc;
        }

        .lesson-editor .ProseMirror ul ul {
            list-style: circle;
        }

        .lesson-editor .ProseMirror ul ul ul {
            list-style: square;
        }

        .lesson-editor .ProseMirror ol {
            list-style: decimal;
        }

        .lesson-editor .ProseMirror ol ol {
            list-style: lower-alpha;
        }

        .lesson-editor .ProseMirror ol ol ol {
            list-style: lower-roman;
        }

        .lesson-editor .ProseMirror li {
            display: list-item;
            margin: 0.2rem 0;
            padding-left: 0.25rem;
        }

        .lesson-editor .ProseMirror table {
            border-collapse: collapse;
            table-layout: fixed;
            width: 100%;
            margin: 1rem 0;
            overflow: hidden;
            max-width: 100%;
        }

        .lesson-editor .ProseMirror td,
        .lesson-editor .ProseMirror th {
            border: 1px solid #9ca3af;
            box-sizing: border-box;
            min-width: 1em;
            padding: 8px;
            position: relative;
            vertical-align: top;
        }

        .lesson-editor .ProseMirror th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        .lesson-editor .ProseMirror td>*,
        .lesson-editor .ProseMirror th>* {
            margin-bottom: 0;
        }

        .lesson-editor .ProseMirror .selectedCell::after {
            background: rgba(37, 99, 235, 0.15);
            content: '';
            inset: 0;
            pointer-events: none;
            position: absolute;
            z-index: 2;
        }

        .lesson-editor .ProseMirror .column-resize-handle {
            background-color: #2563eb;
            bottom: -2px;
            pointer-events: none;
            position: absolute;
            right: -2px;
            top: 0;
            width: 4px;
        }

        .lesson-editor .ProseMirror.resize-cursor {
            cursor: col-resize;
        }

        .lesson-editor .ProseMirror .page-break {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 36px;
            margin: 24px 0;
            border-top: 2px dashed #9ca3af;
            color: #6b7280;
            font-size: 12px;
            user-select: none;
        }

        .lesson-editor .ProseMirror .page-break span {
            background: white;
            padding: 0 12px;
            transform: translateY(-50%);
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 20mm;
            }

            html,
            body {
                background: white !important;
                overflow: visible !important;
                height: auto !important;
            }

            aside,
            nav,
            header,
            .document-toolbar,
            .bottom-action-bar {
                display: none !important;
            }

            body>*:not(.print-root) {
                visibility: hidden;
            }

            .document-workspace,
            .document-workspace * {
                visibility: visible !important;
            }

            .document-workspace {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .document-print-wrapper {
                max-width: none !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .lesson-editor {
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 0 !important;
                min-height: auto !important;
                width: 100% !important;
                background: white !important;
            }

            .lesson-editor .ProseMirror {
                min-height: auto !important;
                outline: none !important;
                font-size: 11pt !important;
                line-height: 1.6 !important;
                font-family: Arial, sans-serif !important;
                color: black !important;
            }

            .lesson-editor .ProseMirror table {
                page-break-inside: auto;
            }

            .lesson-editor .ProseMirror tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .lesson-editor .ProseMirror h1,
            .lesson-editor .ProseMirror h2,
            .lesson-editor .ProseMirror h3 {
                page-break-after: avoid;
            }

            .document-page-container {
                display: block !important;
                width: 100% !important;
            }

            .document-page {
                width: 100% !important;
                min-height: auto !important;
                padding: 0 !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                background: white !important;
                overflow: visible !important;
            }

            .lesson-editor .ProseMirror .page-break {
                display: block !important;
                height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
                border: 0 !important;
                page-break-after: always !important;
                break-after: page !important;
            }

            .lesson-editor .ProseMirror .page-break span {
                display: none !important;
            }

            .visual-page-background,
            .visual-page-label,
            .auto-page-break-guide {
                display: none !important;
            }
        }

        .document-workspace {
            background-color: #f5f5f5;
            padding: 32px 0;
        }

        .document-page-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .document-page {
            width: 210mm;
            min-height: 297mm;
            background: transparent;
            padding: 20mm;
            box-sizing: border-box;
            position: relative;
            overflow: visible;
        }

        .visual-page-background {
            position: absolute;
            left: 0;
            width: 210mm;
            height: 297mm;
            background: white;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16);
            border-radius: 2px;
            z-index: 0;
            pointer-events: none;
        }

        .visual-page-label {
            position: absolute;
            right: -72px;
            top: 12px;
            font-size: 12px;
            color: #6b7280;
            background: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 999px;
            padding: 4px 10px;
            white-space: nowrap;
        }

        .auto-page-break-guide {
            position: absolute;
            left: 0;
            right: 0;
            height: 0;
            border-top: 2px dashed #cbd5e1;
            z-index: 3;
            pointer-events: none;
        }

        .auto-page-break-guide span {
            position: absolute;
            top: -11px;
            left: 50%;
            transform: translateX(-50%);
            background: #f8fafc;
            color: #64748b;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            font-size: 11px;
            line-height: 1;
            padding: 4px 10px;
        }

        .auto-content-page-break-before {
            position: relative;
        }

        .auto-content-page-break-before::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: -18px;
            border-top: 1px dashed rgba(148, 163, 184, 0.5);
            pointer-events: none;
        }
    </style>

    <script>
        function lessonBuilder(initialData = {}) {
            return {
                lessonId: initialData.lessonId ?? null,
                storeUrl: initialData.storeUrl,
                updateUrl: initialData.updateUrl,
                documentTitle: initialData.title ?? 'Untitled Lesson Plan',
                downloadPdfUrl: initialData.downloadPdfUrl,
                downloadWordUrl: initialData.downloadWordUrl,
                initialContent: initialData.content ?? null,
                templateUploadUrl: initialData.templateUploadUrl,

                lastSaved: null,
                isSaving: false,

                isAIModalOpen: false,
                aiSuggestion: '',
                isGenerating: false,
                showTemplateMenu: false,
                showFontSizeMenu: false,
                currentFontSize: '11pt',
                activeFormats: [],
                fontSizes: ['8pt', '10pt', '11pt', '12pt', '14pt', '16pt', '18pt', '20pt', '24pt', '28pt', '32pt'],
                isUploadingTemplate: false,
                pageCount: 1,
                pageHeightPx: 0,
                pageContentHeightPx: 0,
                pageGapPx: 32,
                paginationObserver: null,
                paginationTimer: null,
                skipNextEnterAutoPageBreak: false,
                isNormalizingPastedContent: false,

                init() {
                    setInterval(() => {
                        this.handleSave();
                    }, 30000);

                    this.$nextTick(() => {
                        this.mountEditor();
                        lucide.createIcons();
                    });
                },

                mountEditor() {
                    if (window.editor) {
                        window.editor.destroy();
                    }

                    const {
                        Editor,
                        StarterKit,
                        Underline,
                        TextAlign,
                        TextStyle,
                        FontSize,
                        PageBreak,
                        Table,
                        TableRow,
                        TableCell,
                        TableHeader,
                    } = window.ChronicaEditor;

                    window.editor = new Editor({
                        element: this.$refs.editor,
                        extensions: [
                            StarterKit.configure({
                                bulletList: {
                                    keepMarks: true,
                                },
                                orderedList: {
                                    keepMarks: true,
                                },
                            }),

                            Underline,

                            TextAlign.configure({
                                types: ['heading', 'paragraph'],
                            }),

                            TextStyle,
                            FontSize,
                            PageBreak,

                            Table.configure({
                                resizable: true,
                            }),
                            TableRow,
                            TableHeader,
                            TableCell,
                        ],
                        content: this.initialContent || this.defaultEditorContent(),
                        editorProps: {
                            handleKeyDown: (view, event) => {
                                if (event.key === 'Enter' && !event.shiftKey) {
                                    if (this.skipNextEnterAutoPageBreak) {
                                        this.skipNextEnterAutoPageBreak = false;
                                        return false;
                                    }

                                    if (this.shouldAutoPageBreakOnEnter()) {
                                        event.preventDefault();

                                        this.skipNextEnterAutoPageBreak = true;

                                        window.editor
                                            .chain()
                                            .focus()
                                            .insertPageBreak()
                                            .run();

                                        this.schedulePaginationUpdate();

                                        return true;
                                    }
                                }

                                if (event.key === 'Tab' && window.editor?.isActive('listItem')) {
                                    event.preventDefault();

                                    if (event.shiftKey) {
                                        return window.editor.chain().focus().liftListItem('listItem').run();
                                    }

                                    return window.editor.chain().focus().sinkListItem('listItem').run();
                                }

                                return false;
                            },

                            handlePaste: () => {
                                setTimeout(() => {
                                    this.normalizePastedContentPagination();
                                }, 120);

                                return false;
                            },
                        },
                        onSelectionUpdate: () => {
                            this.updateActiveFormats();
                            this.updateCurrentFontSize();
                        },
                        onUpdate: () => {
                            this.updateActiveFormats();
                            this.updateCurrentFontSize();
                            this.schedulePaginationUpdate();
                        },
                    });

                    this.updateActiveFormats();
                    this.updateCurrentFontSize();
                    this.initializePagination();
                },

                initializePagination() {
                    this.$nextTick(() => {
                        this.calculatePageMeasurements();
                        this.updatePaginationGuides();

                        const editorElement = this.$refs.editor?.querySelector('.ProseMirror');

                        if (!editorElement) return;

                        if (this.paginationObserver) {
                            this.paginationObserver.disconnect();
                        }

                        this.paginationObserver = new ResizeObserver(() => {
                            this.schedulePaginationUpdate();
                        });

                        this.paginationObserver.observe(editorElement);

                        window.addEventListener('resize', () => {
                            this.calculatePageMeasurements();
                            this.schedulePaginationUpdate();
                        });
                    });
                },

                calculatePageMeasurements() {
                    const pageElement = this.$refs.editor;

                    if (!pageElement) return;

                    const pageStyles = window.getComputedStyle(pageElement);

                    const paddingTop = parseFloat(pageStyles.paddingTop) || 0;
                    const paddingBottom = parseFloat(pageStyles.paddingBottom) || 0;

                    // A4 page height based on the actual rendered page
                    this.pageHeightPx = pageElement.offsetWidth * (297 / 210);

                    // Content area height after top and bottom page margins
                    this.pageContentHeightPx = this.pageHeightPx - paddingTop - paddingBottom;
                },

                schedulePaginationUpdate() {
                    clearTimeout(this.paginationTimer);

                    this.paginationTimer = setTimeout(() => {
                        this.updatePaginationGuides();
                    }, 80);
                },
                shouldAutoPageBreakOnEnter() {
                    if (!window.editor) return false;

                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return false;

                    this.calculatePageMeasurements();

                    const selection = window.editor.state.selection;
                    const cursorDom = window.editor.view.domAtPos(selection.from);

                    let node = cursorDom.node;

                    if (node.nodeType === Node.TEXT_NODE) {
                        node = node.parentElement;
                    }

                    if (!node || !node.closest) return false;

                    const block = node.closest('p, h1, h2, h3, ul, ol, table, div[data-page-break]');

                    if (!block || !editorElement.contains(block)) return false;

                    const blockRect = block.getBoundingClientRect();
                    const editorRect = editorElement.getBoundingClientRect();

                    const cursorApproxTop = blockRect.top - editorRect.top;
                    const cursorApproxBottom = blockRect.bottom - editorRect.top;

                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const fullPageHeight = this.pageHeightPx || 1;
                    const pageGap = this.pageGapPx || 0;
                    const pageSpan = fullPageHeight + pageGap;

                    const currentPageIndex = Math.floor(cursorApproxTop / pageSpan);
                    const currentPageStart = currentPageIndex * pageSpan;
                    const currentPageContentBottom = currentPageStart + usablePageHeight;
                    const nextPageStart = (currentPageIndex + 1) * pageSpan;

                    const isNearPageEnd = cursorApproxBottom >= currentPageContentBottom - 24;
                    const isInsideGap =
                        cursorApproxTop >= currentPageContentBottom &&
                        cursorApproxTop < nextPageStart;

                    return isNearPageEnd || isInsideGap;
                },

                normalizePastedContentPagination() {
                    if (this.isNormalizingPastedContent || !window.editor) return;

                    this.isNormalizingPastedContent = true;

                    setTimeout(() => {
                        const maxSplitPasses = 6;
                        let splitPass = 0;

                        const runSplitPass = () => {
                            splitPass++;

                            const splitParagraph = this.splitOversizedParagraphs();
                            const splitTableRow = this.splitOversizedTableRows();
                            const splitTable = this.splitOversizedTables();

                            if ((splitParagraph || splitTableRow || splitTable) && splitPass < maxSplitPasses) {
                                setTimeout(runSplitPass, 120);
                                return;
                            }

                            const maxPageBreakPasses = 16;
                            let pageBreakPass = 0;

                            const runPageBreakPass = () => {
                                pageBreakPass++;

                                const inserted = this.insertPageBreakBeforeOverflowingBlock();

                                this.schedulePaginationUpdate();

                                if (inserted && pageBreakPass < maxPageBreakPasses) {
                                    setTimeout(runPageBreakPass, 120);
                                    return;
                                }

                                this.isNormalizingPastedContent = false;
                            };

                            setTimeout(runPageBreakPass, 120);
                        };

                        runSplitPass();
                    }, 80);
                },

                splitOversizedParagraphs() {
                    if (!window.editor) return false;

                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return false;

                    this.calculatePageMeasurements();

                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const maxParagraphHeight = usablePageHeight * 0.65;

                    const paragraphs = Array.from(editorElement.children).filter(block => {
                        return block.tagName === 'P' &&
                            block.textContent.trim().length > 300 &&
                            block.offsetHeight > maxParagraphHeight;
                    });

                    let didSplit = false;

                    for (const paragraph of paragraphs) {
                        const text = paragraph.textContent.trim();

                        if (!text) continue;

                        const chunks = this.splitTextIntoReadableChunks(text, 650);

                        if (chunks.length <= 1) continue;

                        const position = window.editor.view.posAtDOM(paragraph, 0);
                        const node = window.editor.state.doc.nodeAt(position);

                        if (!node) continue;

                        const replacementContent = chunks.map(chunk => ({
                            type: 'paragraph',
                            content: [{
                                type: 'text',
                                text: chunk,
                            }, ],
                        }));

                        window.editor
                            .chain()
                            .focus()
                            .insertContentAt({
                                    from: position,
                                    to: position + node.nodeSize,
                                },
                                replacementContent
                            )
                            .run();

                        didSplit = true;

                        break;
                    }

                    return didSplit;
                },

                splitOversizedTables() {
                    if (!window.editor) return false;

                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return false;

                    this.calculatePageMeasurements();

                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const maxTableHeight = usablePageHeight * 0.75;
                    const maxChunkHeight = usablePageHeight * 0.70;

                    const tables = Array.from(editorElement.children).filter(block => {
                        return block.tagName === 'TABLE' && block.offsetHeight > maxTableHeight;
                    });

                    for (const table of tables) {
                        const tablePosition = window.editor.view.posAtDOM(table, 0);
                        const tableNode = window.editor.state.doc.nodeAt(tablePosition);

                        if (!tableNode || tableNode.type.name !== 'table') {
                            continue;
                        }

                        const tableJson = tableNode.toJSON();
                        const tableRows = tableJson.content || [];

                        if (tableRows.length <= 2) {
                            continue;
                        }

                        const domRows = Array.from(table.querySelectorAll('tr'));

                        if (!domRows.length) {
                            continue;
                        }

                        const firstRowIsHeader =
                            tableRows[0]?.content?.every(cell => cell.type === 'tableHeader') ?? false;

                        const headerRow = firstRowIsHeader ? tableRows[0] : null;
                        const bodyRows = firstRowIsHeader ? tableRows.slice(1) : tableRows;
                        const bodyDomRows = firstRowIsHeader ? domRows.slice(1) : domRows;

                        const tableChunks = [];
                        let currentChunk = [];
                        let currentHeight = headerRow ? domRows[0].offsetHeight : 0;

                        bodyRows.forEach((row, index) => {
                            const domRow = bodyDomRows[index];
                            const rowHeight = domRow?.offsetHeight || 40;

                            const wouldExceedLimit =
                                currentChunk.length > 0 &&
                                currentHeight + rowHeight > maxChunkHeight;

                            if (wouldExceedLimit) {
                                tableChunks.push(currentChunk);
                                currentChunk = [];
                                currentHeight = headerRow ? domRows[0].offsetHeight : 0;
                            }

                            currentChunk.push(row);
                            currentHeight += rowHeight;
                        });

                        if (currentChunk.length > 0) {
                            tableChunks.push(currentChunk);
                        }

                        if (tableChunks.length <= 1) {
                            continue;
                        }

                        const replacementTables = [];

                        tableChunks.forEach((chunkRows, chunkIndex) => {
                            const rowsForTable = [];

                            if (headerRow) {
                                rowsForTable.push(headerRow);
                            }

                            rowsForTable.push(...chunkRows);

                            replacementTables.push({
                                type: 'table',
                                content: rowsForTable,
                            });

                            if (chunkIndex < tableChunks.length - 1) {
                                replacementTables.push({
                                    type: 'pageBreak',
                                });
                            }
                        });

                        window.editor
                            .chain()
                            .focus()
                            .insertContentAt({
                                    from: tablePosition,
                                    to: tablePosition + tableNode.nodeSize,
                                },
                                replacementTables
                            )
                            .run();

                        return true;
                    }

                    return false;
                },

                splitOversizedTableRows() {
                    if (!window.editor) return false;

                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return false;

                    this.calculatePageMeasurements();

                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const maxRowHeight = usablePageHeight * 0.65;

                    const tables = Array.from(editorElement.children).filter(block => {
                        return block.tagName === 'TABLE';
                    });

                    for (const table of tables) {
                        const tablePosition = window.editor.view.posAtDOM(table, 0);
                        const tableNode = window.editor.state.doc.nodeAt(tablePosition);

                        if (!tableNode || tableNode.type.name !== 'table') {
                            continue;
                        }

                        const tableJson = tableNode.toJSON();
                        const tableRows = tableJson.content || [];
                        const domRows = Array.from(table.querySelectorAll('tr'));

                        if (!tableRows.length || !domRows.length) {
                            continue;
                        }

                        for (let rowIndex = 0; rowIndex < domRows.length; rowIndex++) {
                            const domRow = domRows[rowIndex];
                            const rowJson = tableRows[rowIndex];

                            if (!rowJson || domRow.offsetHeight <= maxRowHeight) {
                                continue;
                            }

                            const cells = rowJson.content || [];

                            if (!cells.length) {
                                continue;
                            }

                            const cellTexts = cells.map(cell => this.extractTextFromTableCell(cell));
                            const longestTextLength = Math.max(...cellTexts.map(text => text.length));

                            if (longestTextLength < 250) {
                                continue;
                            }

                            const splitCellTexts = cellTexts.map(text => {
                                if (!text.trim()) {
                                    return [''];
                                }

                                return this.splitTextIntoReadableChunks(text, 350);
                            });

                            const maxParts = Math.max(...splitCellTexts.map(parts => parts.length));

                            if (maxParts <= 1) {
                                continue;
                            }

                            const newRows = [];

                            for (let partIndex = 0; partIndex < maxParts; partIndex++) {
                                const newCells = cells.map((cell, cellIndex) => {
                                    const cellType = cell.type || 'tableCell';
                                    const cellAttrs = cell.attrs || {};
                                    const textPart = splitCellTexts[cellIndex][partIndex] || '';

                                    return {
                                        type: cellType,
                                        attrs: cellAttrs,
                                        content: [{
                                            type: 'paragraph',
                                            content: textPart ? [{
                                                type: 'text',
                                                text: textPart,
                                            }, ] : [],
                                        }, ],
                                    };
                                });

                                newRows.push({
                                    type: 'tableRow',
                                    content: newCells,
                                });
                            }

                            const newTableRows = [
                                ...tableRows.slice(0, rowIndex),
                                ...newRows,
                                ...tableRows.slice(rowIndex + 1),
                            ];

                            const replacementTable = {
                                type: 'table',
                                content: newTableRows,
                            };

                            window.editor
                                .chain()
                                .focus()
                                .insertContentAt({
                                        from: tablePosition,
                                        to: tablePosition + tableNode.nodeSize,
                                    },
                                    replacementTable
                                )
                                .run();

                            return true;
                        }
                    }

                    return false;
                },

                extractTextFromTableCell(cell) {
                    const pieces = [];

                    const walk = node => {
                        if (!node) return;

                        if (node.type === 'text' && node.text) {
                            pieces.push(node.text);
                            return;
                        }

                        if (Array.isArray(node.content)) {
                            node.content.forEach(child => walk(child));
                        }
                    };

                    walk(cell);

                    return pieces.join(' ').replace(/\s+/g, ' ').trim();
                },

                splitTextIntoReadableChunks(text, maxLength = 650) {
                    const sentences = text
                        .replace(/\s+/g, ' ')
                        .trim()
                        .match(/[^.!?]+[.!?]+|[^.!?]+$/g) || [text];

                    const chunks = [];
                    let currentChunk = '';

                    sentences.forEach(sentence => {
                        const cleanSentence = sentence.trim();

                        if (!cleanSentence) return;

                        if ((currentChunk + ' ' + cleanSentence).trim().length <= maxLength) {
                            currentChunk = (currentChunk + ' ' + cleanSentence).trim();
                            return;
                        }

                        if (currentChunk) {
                            chunks.push(currentChunk);
                        }

                        if (cleanSentence.length > maxLength) {
                            const words = cleanSentence.split(' ');
                            let wordChunk = '';

                            words.forEach(word => {
                                if ((wordChunk + ' ' + word).trim().length <= maxLength) {
                                    wordChunk = (wordChunk + ' ' + word).trim();
                                } else {
                                    if (wordChunk) {
                                        chunks.push(wordChunk);
                                    }

                                    wordChunk = word;
                                }
                            });

                            currentChunk = wordChunk;
                        } else {
                            currentChunk = cleanSentence;
                        }
                    });

                    if (currentChunk) {
                        chunks.push(currentChunk);
                    }

                    return chunks;
                },

                insertPageBreakBeforeOverflowingBlock() {
                    if (!window.editor) return false;

                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return false;

                    this.calculatePageMeasurements();

                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const fullPageHeight = this.pageHeightPx || 1;
                    const pageGap = this.pageGapPx || 0;
                    const pageSpan = fullPageHeight + pageGap;

                    const blocks = Array.from(editorElement.children).filter(block => {
                        return !block.classList.contains('visual-page-background') &&
                            !block.classList.contains('auto-page-break-guide');
                    });

                    for (const block of blocks) {
                        const isPageBreakBlock =
                            block.classList.contains('page-break') ||
                            block.dataset.pageBreak === 'true';

                        if (isPageBreakBlock) {
                            continue;
                        }

                        const blockTop = block.offsetTop;
                        const blockHeight = block.offsetHeight;
                        const blockBottom = blockTop + blockHeight;

                        if (blockHeight <= 0) {
                            continue;
                        }

                        const currentPageIndex = Math.floor(blockTop / pageSpan);
                        const currentPageStart = currentPageIndex * pageSpan;
                        const currentPageContentBottom = currentPageStart + usablePageHeight;
                        const nextPageStart = (currentPageIndex + 1) * pageSpan;

                        const positionInsideCurrentPage = blockTop - currentPageStart;
                        const blockIsAtStartOfPage = positionInsideCurrentPage < 80;

                        const blockIsTooTallForOnePage = blockHeight >= usablePageHeight * 0.9;

                        if (blockIsTooTallForOnePage) {
                            continue;
                        }

                        const blockCrossesPageBoundary = blockBottom > currentPageContentBottom;

                        const blockStartsInsideGap =
                            blockTop >= currentPageContentBottom &&
                            blockTop < nextPageStart;

                        if ((blockCrossesPageBoundary || blockStartsInsideGap) && !blockIsAtStartOfPage) {
                            const previousBlock = block.previousElementSibling;

                            const previousBlockIsPageBreak =
                                previousBlock &&
                                (
                                    previousBlock.classList.contains('page-break') ||
                                    previousBlock.dataset.pageBreak === 'true'
                                );

                            if (previousBlockIsPageBreak) {
                                continue;
                            }

                            const position = window.editor.view.posAtDOM(block, 0);

                            window.editor
                                .chain()
                                .focus()
                                .insertContentAt(position, {
                                    type: 'pageBreak',
                                })
                                .run();

                            return true;
                        }
                    }

                    return false;
                },

                updatePaginationGuides() {
                    const pageElement = this.$refs.editor;
                    const editorElement = pageElement?.querySelector('.ProseMirror');

                    if (!pageElement || !editorElement) return;

                    this.calculatePageMeasurements();

                    const pageGap = this.pageGapPx || 0;
                    const fullPageHeight = this.pageHeightPx || 1;
                    const usablePageHeight = this.pageContentHeightPx || 1;
                    const fullPageSpan = fullPageHeight + pageGap;

                    this.removeVisualPaginationElements(pageElement);
                    this.clearAutoPaginationStyles(editorElement);

                    this.applyContentAwarePagination(
                        editorElement,
                        usablePageHeight,
                        fullPageHeight,
                        pageGap,
                        fullPageSpan
                    );

                    const contentBottom = this.getContentBottom(editorElement);

                    this.pageCount = Math.max(
                        1,
                        Math.floor(contentBottom / fullPageSpan) + 1
                    );

                    const totalHeight =
                        (fullPageHeight * this.pageCount) +
                        (pageGap * (this.pageCount - 1));

                    pageElement.style.minHeight = `${totalHeight}px`;

                    this.renderVisualPages(pageElement, fullPageHeight, pageGap);
                    this.renderAutomaticPageGuides(pageElement, fullPageHeight, pageGap);
                },

                removeVisualPaginationElements(pageElement) {
                    pageElement.querySelectorAll('.auto-page-break-guide').forEach(guide => {
                        guide.remove();
                    });

                    pageElement.querySelectorAll('.visual-page-background').forEach(page => {
                        page.remove();
                    });
                },

                clearAutoPaginationStyles(editorElement) {
                    Array.from(editorElement.children).forEach(block => {
                        if (block.dataset.autoPaginationMarginTop !== undefined) {
                            block.style.marginTop = block.dataset.autoPaginationMarginTop;
                            delete block.dataset.autoPaginationMarginTop;
                        }

                        if (block.dataset.autoPaginationMarginBottom !== undefined) {
                            block.style.marginBottom = block.dataset.autoPaginationMarginBottom;
                            delete block.dataset.autoPaginationMarginBottom;
                        }

                        block.classList.remove('auto-content-page-break-before');
                    });
                },

                saveOriginalBlockMargins(block) {
                    if (block.dataset.autoPaginationMarginTop === undefined) {
                        block.dataset.autoPaginationMarginTop = block.style.marginTop || '';
                    }

                    if (block.dataset.autoPaginationMarginBottom === undefined) {
                        block.dataset.autoPaginationMarginBottom = block.style.marginBottom || '';
                    }
                },

                applyContentAwarePagination(editorElement, usablePageHeight, fullPageHeight, pageGap, fullPageSpan) {
                    const blocks = Array.from(editorElement.children).filter(block => {
                        return !block.classList.contains('visual-page-background') &&
                            !block.classList.contains('auto-page-break-guide');
                    });

                    for (const block of blocks) {
                        const computedStyle = window.getComputedStyle(block);

                        const marginTop = parseFloat(computedStyle.marginTop) || 0;
                        const marginBottom = parseFloat(computedStyle.marginBottom) || 0;

                        const blockTop = block.offsetTop;
                        const blockHeight = block.offsetHeight;
                        const blockBottom = blockTop + blockHeight + marginBottom;

                        if (blockHeight <= 0 && marginBottom <= 0) continue;

                        const currentPageIndex = Math.floor(blockTop / fullPageSpan);
                        const currentPageStart = currentPageIndex * fullPageSpan;
                        const currentPageContentBottom = currentPageStart + usablePageHeight;
                        const nextPageContentStart = (currentPageIndex + 1) * fullPageSpan;

                        const isManualPageBreak =
                            block.classList.contains('page-break') ||
                            block.dataset.pageBreak === 'true';

                        const isEmptyParagraph =
                            block.tagName === 'P' &&
                            block.textContent.trim() === '';

                        if (isManualPageBreak) {
                            const pushAmount = nextPageContentStart - blockBottom;

                            if (pushAmount > 0) {
                                this.saveOriginalBlockMargins(block);

                                block.style.marginBottom = `${marginBottom + pushAmount}px`;
                                block.classList.add('auto-content-page-break-before');

                                void editorElement.offsetHeight;
                            }

                            continue;
                        }

                        const blockIsTooTallForOnePage = blockHeight >= usablePageHeight * 0.9;

                        if (blockIsTooTallForOnePage) {
                            continue;
                        }

                        const blockCrossesPageBoundary = blockBottom > currentPageContentBottom;

                        const blockStartsInsideNonEditableArea =
                            blockTop >= currentPageContentBottom &&
                            blockTop < nextPageContentStart;

                        const emptyParagraphReachesPageEnd =
                            isEmptyParagraph &&
                            blockBottom >= currentPageContentBottom - 4 &&
                            blockTop < nextPageContentStart;

                        const blockIsNotAlreadyAtPageTop = blockTop > currentPageStart + 8;

                        if (
                            blockIsNotAlreadyAtPageTop &&
                            (
                                blockCrossesPageBoundary ||
                                blockStartsInsideNonEditableArea ||
                                emptyParagraphReachesPageEnd
                            )
                        ) {
                            const pushAmount = nextPageContentStart - blockTop;

                            if (pushAmount > 0) {
                                this.saveOriginalBlockMargins(block);

                                block.style.marginTop = `${marginTop + pushAmount}px`;
                                block.classList.add('auto-content-page-break-before');

                                void editorElement.offsetHeight;
                            }
                        }
                    }
                },

                getContentBottom(editorElement) {
                    const blocks = Array.from(editorElement.children);

                    if (!blocks.length) {
                        return editorElement.scrollHeight;
                    }

                    return Math.max(
                        editorElement.scrollHeight,
                        ...blocks.map(block => block.offsetTop + block.offsetHeight)
                    );
                },

                renderVisualPages(pageElement, fullPageHeight, pageGap) {
                    for (let page = 0; page < this.pageCount; page++) {
                        const visualPage = document.createElement('div');

                        visualPage.className = 'visual-page-background';
                        visualPage.style.top = `${page * (fullPageHeight + pageGap)}px`;

                        visualPage.innerHTML = `
            <span class="visual-page-label">Page ${page + 1}</span>
        `;

                        pageElement.appendChild(visualPage);
                    }
                },

                renderAutomaticPageGuides(pageElement, fullPageHeight, pageGap) {
                    for (let page = 1; page < this.pageCount; page++) {
                        const guide = document.createElement('div');

                        guide.className = 'auto-page-break-guide';
                        guide.innerHTML = `<span>Page ${page + 1}</span>`;

                        guide.style.top = `${page * (fullPageHeight + pageGap)}px`;

                        pageElement.appendChild(guide);
                    }
                },

                defaultEditorContent() {
                    return '<h1>Untitled Lesson Plan</h1><p>Click here to start writing your lesson plan. Use the toolbar above to format your text.</p>';
                },

                toggleFormat(command) {
                    if (!window.editor) return;

                    const editor = window.editor;

                    const commands = {
                        bold: () => editor.chain().focus().toggleBold().run(),
                        italic: () => editor.chain().focus().toggleItalic().run(),
                        underline: () => editor.chain().focus().toggleUnderline().run(),

                        justifyLeft: () => editor.chain().focus().setTextAlign('left').run(),
                        justifyCenter: () => editor.chain().focus().setTextAlign('center').run(),
                        justifyRight: () => editor.chain().focus().setTextAlign('right').run(),
                        justifyFull: () => editor.chain().focus().setTextAlign('justify').run(),

                        insertUnorderedList: () => editor.chain().focus().toggleBulletList().run(),
                        insertOrderedList: () => editor.chain().focus().toggleOrderedList().run(),
                    };

                    commands[command]?.();

                    this.updateActiveFormats();
                    this.updateCurrentFontSize();
                },

                toggleFontSizeMenu() {
                    this.showFontSizeMenu = !this.showFontSizeMenu;
                    this.showTemplateMenu = false;
                },

                isActive(command) {
                    return this.activeFormats.includes(command);
                },

                updateActiveFormats() {
                    if (!window.editor) {
                        this.activeFormats = [];
                        return;
                    }

                    const formats = [];

                    if (window.editor.isActive('bold')) formats.push('bold');
                    if (window.editor.isActive('italic')) formats.push('italic');
                    if (window.editor.isActive('underline')) formats.push('underline');
                    if (window.editor.isActive({
                            textAlign: 'left'
                        })) formats.push('justifyLeft');
                    if (window.editor.isActive({
                            textAlign: 'center'
                        })) formats.push('justifyCenter');
                    if (window.editor.isActive({
                            textAlign: 'right'
                        })) formats.push('justifyRight');
                    if (window.editor.isActive({
                            textAlign: 'justify'
                        })) formats.push('justifyFull');
                    if (window.editor.isActive('bulletList')) formats.push('insertUnorderedList');
                    if (window.editor.isActive('orderedList')) formats.push('insertOrderedList');

                    this.activeFormats = formats;
                },

                formatText(command) {
                    if (!window.editor) return;

                    if (command === 'undo') {
                        window.editor.chain().focus().undo().run();
                    }

                    if (command === 'redo') {
                        window.editor.chain().focus().redo().run();
                    }

                    this.updateActiveFormats();
                    this.updateCurrentFontSize();
                },

                changeFontSize(size) {
                    if (!window.editor) return;

                    const normalizedSize = this.normalizeFontSizeValue(size);

                    this.currentFontSize = normalizedSize;
                    this.showFontSizeMenu = false;

                    window.editor.chain().focus().setFontSize(normalizedSize).run();
                    this.updateActiveFormats();
                    this.updateCurrentFontSize();
                    this.schedulePaginationUpdate();
                },

                updateCurrentFontSize() {
                    if (!window.editor) return;

                    const rawSize = window.editor.getAttributes('textStyle').fontSize;
                    this.currentFontSize = rawSize ? this.normalizeFontSizeValue(rawSize) : '11pt';
                },

                normalizeFontSizeValue(value) {
                    if (!value) return this.currentFontSize || '11pt';

                    const size = String(value).trim().toLowerCase();

                    if (size.endsWith('pt')) {
                        return `${parseFloat(size)}pt`;
                    }

                    if (size.endsWith('px')) {
                        const points = parseFloat(size) * 72 / 96;
                        return this.closestFontSize(points);
                    }

                    const numericValue = parseFloat(size);

                    if (Number.isFinite(numericValue)) {
                        return `${numericValue}pt`;
                    }

                    return this.currentFontSize || '11pt';
                },

                closestFontSize(points) {
                    const availableSizes = this.fontSizes.map(size => parseFloat(size));
                    const closest = availableSizes.reduce((best, size) =>
                        Math.abs(size - points) < Math.abs(best - points) ? size : best
                    );

                    return `${closest}pt`;
                },
                insertTable() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .insertTable({
                            rows: 3,
                            cols: 3,
                            withHeaderRow: true,
                        })
                        .run();

                    this.schedulePaginationUpdate();
                },

                addTableRow() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .addRowAfter()
                        .run();

                    this.schedulePaginationUpdate();
                },

                addTableColumn() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .addColumnAfter()
                        .run();

                    this.schedulePaginationUpdate();
                },

                deleteTableRow() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .deleteRow()
                        .run();

                    this.schedulePaginationUpdate();
                },

                deleteTableColumn() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .deleteColumn()
                        .run();

                    this.schedulePaginationUpdate();
                },

                deleteTable() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .deleteTable()
                        .run();

                    this.schedulePaginationUpdate();
                },

                insertPageBreak() {
                    if (!window.editor) return;

                    window.editor
                        .chain()
                        .focus()
                        .insertPageBreak()
                        .run();

                    this.schedulePaginationUpdate();
                },

                async handleSave() {
                    if (!window.editor) return;

                    this.isSaving = true;

                    const payload = {
                        title: this.documentTitle || 'Untitled Lesson Plan',
                        content: window.editor.getHTML(),
                        status: 'draft',
                    };

                    try {
                        const url = this.lessonId ? this.updateUrl : this.storeUrl;
                        const method = this.lessonId ? 'patch' : 'post';

                        const response = await axios[method](url, payload);

                        this.lessonId = response.data.lesson.id;
                        this.updateUrl = response.data.update_url;

                        this.lastSaved = new Date().toLocaleTimeString();
                    } catch (error) {
                        console.error('Save failed:', error);

                        alert('Failed to save lesson. Please check the console.');
                    } finally {
                        this.isSaving = false;
                    }
                },

                handleTemplateUpload() {
                    const input = document.createElement('input');

                    input.type = 'file';
                    input.accept = '.docx';

                    input.addEventListener('change', async () => {
                        const file = input.files?.[0];

                        if (!file) return;

                        const formData = new FormData();
                        formData.append('template', file);

                        this.isUploadingTemplate = true;

                        try {
                            const response = await axios.post(this.templateUploadUrl, formData, {
                                headers: {
                                    'Content-Type': 'multipart/form-data',
                                },
                            });

                            window.editor?.commands.setContent(response.data.html || '<p></p>');
                            this.schedulePaginationUpdate();

                            this.lastSaved = null;

                            alert('Template uploaded successfully.');
                        } catch (error) {
                            console.error('Template upload failed:', error);
                            alert('Failed to upload template. Please check the console.');
                        } finally {
                            this.isUploadingTemplate = false;
                        }
                    });

                    input.click();
                },

                async handleDownload(format) {
                    if (!window.editor) return;

                    if (format === 'pdf') {
                        try {
                            const response = await axios.post(
                                this.downloadPdfUrl, {
                                    title: this.documentTitle || 'Untitled Lesson Plan',
                                    content: window.editor.getHTML(),
                                }, {
                                    responseType: 'blob',
                                }
                            );

                            const blob = new Blob([response.data], {
                                type: 'application/pdf',
                            });

                            const url = window.URL.createObjectURL(blob);
                            const link = document.createElement('a');

                            link.href = url;
                            link.download = `${this.documentTitle || 'lesson-plan'}.pdf`;
                            document.body.appendChild(link);
                            link.click();

                            link.remove();
                            window.URL.revokeObjectURL(url);
                        } catch (error) {
                            console.error('PDF download failed:', error);
                            alert('Failed to download PDF. Please check the console.');
                        }

                        return;
                    }

                    if (format === 'docx') {
                        try {
                            const response = await axios.post(
                                this.downloadWordUrl, {
                                    title: this.documentTitle || 'Untitled Lesson Plan',
                                    content: window.editor.getHTML(),
                                }, {
                                    responseType: 'blob',
                                }
                            );

                            const blob = new Blob([response.data], {
                                type: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                            });

                            const url = window.URL.createObjectURL(blob);
                            const link = document.createElement('a');

                            link.href = url;
                            link.download = `${this.documentTitle || 'lesson-plan'}.docx`;
                            document.body.appendChild(link);
                            link.click();

                            link.remove();
                            window.URL.revokeObjectURL(url);
                        } catch (error) {
                            console.error('Word download failed:', error);
                            alert('Failed to download Word file. Please check the console.');
                        }
                    }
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

                    window.editor?.commands.setContent(templates[type] ?? '<p></p>');
                    this.showTemplateMenu = false;
                    this.updateActiveFormats();
                    this.updateCurrentFontSize();
                    this.schedulePaginationUpdate();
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
                    window.editor?.chain().focus().insertContent(this.aiSuggestion).run();
                    this.isAIModalOpen = false;
                    this.schedulePaginationUpdate();
                },

                copySuggestion() {
                    navigator.clipboard.writeText(this.aiSuggestion.replace(/<[^>]*>/g, ''));
                }
            };
        }
    </script>
@endsection

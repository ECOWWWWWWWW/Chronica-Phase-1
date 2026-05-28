@extends('layouts.app')

@section('content')
    @php
        $melcData = collect($melcData ?? []);

        $totalMelc = $melcData->count();
        $totalSubjects = $melcData->pluck('subject')->filter()->unique()->count();
        $totalGrades = $melcData->pluck('grade')->filter()->unique()->count();
        $totalTerms = $melcData->pluck('term')->filter()->unique()->count();

        $subjects = ['English', 'Mathematics', 'Science', 'Filipino', 'Araling Panlipunan'];
        $grades = ['Grade 7', 'Grade 8', 'Grade 9', 'Grade 10'];
        $terms = ['Term 1', 'Term 2', 'Term 3'];
    @endphp

    {{-- Header --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl mb-2" style="color:#111827;">
                MELC References
            </h1>

            <p class="text-gray-600">
                Feature not yet available
            </p>
        </div>

        <div class="flex space-x-3">
            <button type="button" onclick="showPhaseTwoAlert()"
                class="px-6 py-3 border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50 transition">
                + Add MELC
            </button>

        </div>
    </div>

    {{-- Phase Notice --}}
    <div class="mb-8 bg-blue-50 border border-blue-200 rounded-lg p-5">
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
            </div>

            <div>
                <h2 class="text-base font-medium text-blue-900 mb-1">
                    MELC Feature is not yet available
                </h2>

                <p class="text-sm text-blue-700">
                    Chronica focuses on lesson creation, submission, review, monitoring, and
                    reports.
                    MELC references will be used as the curriculum knowledge base for AI Assist and
                    RAG-based lesson suggestions.
                </p>
            </div>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">Total MELC References</div>
            <div class="text-3xl" style="color:#111827;">
                {{ $totalMelc }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">Subjects</div>
            <div class="text-3xl" style="color:#2563EB;">
                {{ $totalSubjects }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">Grade Levels</div>
            <div class="text-3xl" style="color:#10B981;">
                {{ $totalGrades }}
            </div>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">Terms Covered</div>
            <div class="text-3xl" style="color:#F59E0B;">
                {{ $totalTerms }}
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
        <div class="flex items-center space-x-3">
            <input type="text" placeholder="Search MELC code or competency..." disabled
                class="flex-1 border rounded-lg px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">

            <select disabled class="border rounded-lg px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">
                <option>All Subjects</option>
                @foreach ($subjects as $subject)
                    <option>{{ $subject }}</option>
                @endforeach
            </select>

            <select disabled class="border rounded-lg px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">
                <option>All Grades</option>
                @foreach ($grades as $grade)
                    <option>{{ $grade }}</option>
                @endforeach
            </select>

            <select disabled class="border rounded-lg px-4 py-2 bg-gray-100 text-gray-400 cursor-not-allowed">
                <option>All Terms</option>
                @foreach ($terms as $term)
                    <option>{{ $term }}</option>
                @endforeach
            </select>
        </div>

        <p class="text-xs text-gray-500 mt-3">
            Search and filtering will be enabled once MELC import is implemented in Phase 2.
        </p>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <table class="w-full">

            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left p-4 text-sm text-gray-600">Code</th>
                    <th class="text-left p-4 text-sm text-gray-600">Competency Description</th>
                    <th class="text-left p-4 text-sm text-gray-600">Subject</th>
                    <th class="text-center p-4 text-sm text-gray-600">Grade Level</th>
                    <th class="text-center p-4 text-sm text-gray-600">Term</th>
                    <th class="text-center p-4 text-sm text-gray-600">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($melcData as $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-4 text-blue-600 font-mono">
                            {{ $item['code'] ?? 'N/A' }}
                        </td>

                        <td class="p-4 text-gray-700">
                            {{ $item['description'] ?? 'No description available' }}
                        </td>

                        <td class="p-4">
                            <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">
                                {{ $item['subject'] ?? 'N/A' }}
                            </span>
                        </td>

                        <td class="p-4 text-center">
                            {{ $item['grade'] ?? 'N/A' }}
                        </td>

                        <td class="p-4 text-center">
                            {{ $item['term'] ?? 'N/A' }}
                        </td>

                        <td class="p-4 text-center space-x-2">
                            <button type="button" onclick="showPhaseTwoAlert()" class="text-blue-600 hover:underline">
                                Edit
                            </button>

                            <button type="button" onclick="showPhaseTwoAlert()" class="text-red-600 hover:underline">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                                    <i data-lucide="book-open" class="w-8 h-8 text-gray-400"></i>
                                </div>

                                <h3 class="text-lg text-gray-900 mb-2">
                                    No MELC references uploaded yet
                                </h3>

                                <p class="text-sm text-gray-500 max-w-md">
                                    Feature not yet available. MELC references will be used as the
                                    curriculum basis for AI-assisted lesson generation and RAG.
                                </p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        function showPhaseTwoAlert() {
            alert(
                'This feature is not yet available. MELC management will be implemented in Phase 2 for AI Assist and RAG integration.'
                );
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

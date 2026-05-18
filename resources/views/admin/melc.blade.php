@extends('layouts.app')

@section('content')
    @php
        // Example fallback (normally move filtering to controller)
        $melcData = $melcData ?? [];

        $subjects = ['English', 'Mathematics', 'Science', 'Filipino', 'Araling Panlipunan'];
        $grades = ['Grade 7', 'Grade 8', 'Grade 9', 'Grade 10'];
        $quarters = ['Q1', 'Q2', 'Q3', 'Q4'];

        $totalSubjects = collect($melcData)->pluck('subject')->unique()->count();
        $totalGrades = collect($melcData)->pluck('grade')->unique()->count();
        $activeCount = collect($melcData)->where('status', 'active')->count();
    @endphp

    <div class="flex h-screen" style="background-color:#F3F4F6;">


        <div class="flex-1 flex flex-col overflow-hidden">


            <main class="flex-1 overflow-y-auto p-8">

                {{-- Header --}}
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl mb-2" style="color:#111827;">MELC Management</h1>
                        <p class="text-gray-600">Upload and manage Most Essential Learning Competencies</p>
                    </div>

                    <div class="flex space-x-3">
                        <button class="px-6 py-3 border border-blue-500 text-blue-600 rounded-lg hover:bg-blue-50">
                            + Add MELC
                        </button>

                        <button class="px-6 py-3 text-white rounded-lg hover:shadow-lg" style="background:#10B981;">
                            Upload CSV
                        </button>
                    </div>
                </div>

                {{-- Summary Cards --}}
                <div class="grid grid-cols-4 gap-6 mb-8">

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-sm text-gray-600">Total MELC</div>
                        <div class="text-3xl" style="color:#111827;">
                            {{ count($melcData) }}
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-sm text-gray-600">Subjects</div>
                        <div class="text-3xl" style="color:#2563EB;">
                            {{ $totalSubjects }}
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-sm text-gray-600">Grade Levels</div>
                        <div class="text-3xl" style="color:#10B981;">
                            {{ $totalGrades }}
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-sm text-gray-600">Active</div>
                        <div class="text-3xl text-green-600">
                            {{ $activeCount }}
                        </div>
                    </div>

                </div>

                {{-- Filters --}}
                <div class="bg-white p-4 rounded-lg shadow-md mb-6 flex space-x-3">

                    <input type="text" placeholder="Search..." class="flex-1 border rounded-lg px-4 py-2">

                    <select class="border rounded-lg px-4 py-2">
                        <option>All Subjects</option>
                        @foreach ($subjects as $s)
                            <option>{{ $s }}</option>
                        @endforeach
                    </select>

                    <select class="border rounded-lg px-4 py-2">
                        <option>All Grades</option>
                        @foreach ($grades as $g)
                            <option>{{ $g }}</option>
                        @endforeach
                    </select>

                    <select class="border rounded-lg px-4 py-2">
                        <option>All Quarters</option>
                        @foreach ($quarters as $q)
                            <option>{{ $q }}</option>
                        @endforeach
                    </select>

                </div>

                {{-- Table --}}
                <div class="bg-white rounded-lg shadow-md overflow-hidden">

                    <table class="w-full">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="text-left p-4">Code</th>
                                <th class="text-left p-4">Description</th>
                                <th class="text-left p-4">Subject</th>
                                <th class="text-center p-4">Grade</th>
                                <th class="text-center p-4">Quarter</th>
                                <th class="text-center p-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($melcData as $item)
                                <tr class="border-b hover:bg-gray-50">

                                    <td class="p-4 text-blue-600 font-mono">
                                        {{ $item['code'] }}
                                    </td>

                                    <td class="p-4 text-gray-700">
                                        {{ $item['description'] }}
                                    </td>

                                    <td class="p-4">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs">
                                            {{ $item['subject'] }}
                                        </span>
                                    </td>

                                    <td class="p-4 text-center">
                                        {{ $item['grade'] }}
                                    </td>

                                    <td class="p-4 text-center">
                                        {{ $item['quarter'] }}
                                    </td>

                                    <td class="p-4 text-center space-x-2">
                                        <button class="text-blue-600">Edit</button>
                                        <button class="text-red-600">Delete</button>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                </div>

            </main>
        </div>
    </div>
@endsection

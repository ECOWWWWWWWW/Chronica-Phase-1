@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-3xl mb-2 text-gray-900">
        Lesson Builder
    </h1>
    <p class="text-gray-600">Create a new Daily Lesson Log</p>
</div>

<!-- Filter Bar -->
<div class="bg-white rounded-lg p-6 shadow-md mb-6">
    <div class="grid grid-cols-5 gap-4">

        <div>
            <label class="block text-sm mb-2 text-gray-700">Subject</label>
            <select class="w-full px-3 py-2 border rounded-lg">
                <option>English</option>
                <option>Mathematics</option>
                <option>Science</option>
                <option>Filipino</option>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-2 text-gray-700">Grade Level</label>
            <select class="w-full px-3 py-2 border rounded-lg">
                <option>Grade 7</option>
                <option>Grade 8</option>
                <option>Grade 9</option>
                <option>Grade 10</option>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-2 text-gray-700">Quarter</label>
            <select class="w-full px-3 py-2 border rounded-lg">
                <option>Quarter 1</option>
                <option>Quarter 2</option>
                <option>Quarter 3</option>
                <option>Quarter 4</option>
            </select>
        </div>

        <div>
            <label class="block text-sm mb-2 text-gray-700">Date</label>
            <input type="date" class="w-full px-3 py-2 border rounded-lg">
        </div>

        <div>
            <label class="block text-sm mb-2 text-gray-700">Section</label>
            <select class="w-full px-3 py-2 border rounded-lg">
                <option>Section A</option>
                <option>Section B</option>
                <option>Section C</option>
            </select>
        </div>

    </div>
</div>

<!-- Main Layout -->
<div class="grid grid-cols-3 gap-6">

    <!-- LEFT SIDE -->
    <div class="col-span-2 space-y-6">

        <!-- Objectives -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">I. Objectives</h3>
            <textarea class="w-full h-32 px-4 py-3 border rounded-lg"></textarea>
        </div>

        <!-- Content -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">II. Content</h3>
            <textarea class="w-full h-32 px-4 py-3 border rounded-lg"></textarea>
        </div>

        <!-- Resources -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">III. Learning Resources</h3>
            <textarea class="w-full h-24 px-4 py-3 border rounded-lg"></textarea>
        </div>

        <!-- Procedures -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">IV. Procedures</h3>

            <div class="mb-4">
                <label class="block text-sm mb-2 text-gray-700">A. Review</label>
                <textarea class="w-full h-24 px-4 py-3 border rounded-lg"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm mb-2 text-gray-700">B. Activity</label>
                <textarea class="w-full h-32 px-4 py-3 border rounded-lg"></textarea>
            </div>

            <div>
                <label class="block text-sm mb-2 text-gray-700">C. Analysis</label>
                <textarea class="w-full h-24 px-4 py-3 border rounded-lg"></textarea>
            </div>
        </div>

        <!-- Reflection -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">V. Reflection</h3>
            <textarea class="w-full h-32 px-4 py-3 border rounded-lg"></textarea>
        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="space-y-6">
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg text-gray-900 mb-4">AI Suggestions</h3>

            <div class="text-sm text-gray-600 space-y-2">
                <p>• Analyze text structures</p>
                <p>• Apply critical thinking</p>
                <p>• Demonstrate understanding</p>
            </div>
        </div>
    </div>

</div>

<!-- Bottom Actions -->
<div class="fixed bottom-0 left-64 right-0 bg-white border-t px-8 py-4 shadow-lg">
    <div class="flex justify-end space-x-4">

        <button class="px-6 py-2 border rounded-lg">
            Save Draft
        </button>

        <button class="px-6 py-2 border rounded-lg">
            Download PDF
        </button>

        <button class="px-6 py-2 bg-blue-600 text-white rounded-lg">
            Submit for Approval
        </button>

    </div>
</div>

<div class="h-20"></div>

@endsection
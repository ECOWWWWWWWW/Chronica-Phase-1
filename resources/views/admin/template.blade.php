@extends('layouts.app')

@section('content')
    <div class="flex h-screen bg-gray-100">

        @php
            $templates = collect([
                (object) [
                    'id' => 1,
                    'name' => 'Standard DLL Template',
                    'description' => 'Default DepEd-compliant template',
                    'sections' => 8,
                    'status' => 'active',
                    'isDefault' => true,
                ],
                (object) [
                    'id' => 2,
                    'name' => 'MELC Template',
                    'description' => 'MELC aligned version',
                    'sections' => 9,
                    'status' => 'active',
                    'isDefault' => false,
                ],
            ]);

            $templateSections = [
                ['name' => 'Objectives', 'required' => true],
                ['name' => 'Content', 'required' => true],
                ['name' => 'Procedures', 'required' => true],
            ];
        @endphp

        <div class="flex-1 flex flex-col overflow-hidden">



            <main class="flex-1 overflow-y-auto p-8">

                {{-- Header --}}
                <div class="flex justify-between items-center mb-8">
                    <div>
                        <h1 class="text-3xl text-gray-900">Template Editor</h1>
                        <p class="text-gray-600">Create and manage lesson plan templates</p>
                    </div>

                    <button class="bg-green-500 text-white px-6 py-3 rounded-lg hover:shadow-lg">
                        + New Template
                    </button>
                </div>

                {{-- Summary --}}
                <div class="grid grid-cols-4 gap-6 mb-8">

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-sm text-gray-600">Total Templates</p>
                        <p class="text-3xl text-gray-900">{{ $templates->count() }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-sm text-gray-600">Active</p>
                        <p class="text-3xl text-green-600">
                            {{ $templates->where('status', 'active')->count() }}
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-sm text-gray-600">Default Template</p>
                        <p class="text-gray-900">
                            {{ optional($templates->firstWhere('isDefault', true))->name }}
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-sm text-gray-600">Avg Sections</p>
                        <p class="text-3xl text-blue-600">
                            {{ round($templates->avg('sections')) }}
                        </p>
                    </div>

                </div>

                {{-- Layout --}}
                <div class="grid grid-cols-3 gap-8">

                    {{-- Templates List --}}
                    <div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h2 class="text-lg mb-4">Templates</h2>

                            <div class="space-y-3">
                                @foreach ($templates as $template)
                                    <div class="p-4 border rounded-lg hover:bg-gray-50 cursor-pointer">

                                        <div class="flex justify-between">
                                            <h3 class="text-sm text-gray-900">{{ $template->name }}</h3>

                                            @if ($template->isDefault)
                                                <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded">
                                                    Default
                                                </span>
                                            @endif
                                        </div>

                                        <p class="text-xs text-gray-500 mt-1">
                                            {{ $template->description }}
                                        </p>

                                        <div class="flex justify-between mt-2 text-xs text-gray-500">
                                            <span>{{ $template->sections }} sections</span>

                                            <span
                                                class="px-2 py-1 rounded
                                            {{ $template->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">
                                                {{ $template->status }}
                                            </span>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Template Editor --}}
                    <div class="col-span-2">

                        <div class="bg-white p-6 rounded-lg shadow">

                            <h2 class="text-xl mb-4">Template Sections</h2>

                            @foreach ($templateSections as $i => $section)
                                <div class="flex justify-between items-center border p-4 rounded mb-2">

                                    <div class="flex items-center space-x-3">
                                        <span class="text-gray-700">
                                            {{ $i + 1 }}. {{ $section['name'] }}
                                        </span>

                                        @if ($section['required'])
                                            <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded">
                                                Required
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex space-x-2 text-sm">
                                        <button class="text-blue-600">Edit</button>
                                        <button class="text-red-600">Delete</button>
                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>

                </div>

            </main>
        </div>
    </div>
@endsection

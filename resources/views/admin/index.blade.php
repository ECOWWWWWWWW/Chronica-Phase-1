@extends('layouts.app')

@section('content')

<div class="flex-1 flex flex-col overflow-hidden">

    <main class="flex-1 overflow-y-auto p-8">

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl mb-2 text-gray-900">Admin Panel</h1>
            <p class="text-gray-600">Manage users, MELC data, and lesson templates</p>
        </div>

        <!-- ================= USER MANAGEMENT ================= -->
        <div class="bg-white rounded-lg p-6 shadow-md mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl text-gray-900">User Management</h2>
                <button onclick="openModal()"
                    class="flex items-center space-x-2 px-4 py-2 rounded-lg text-white bg-blue-600 hover:shadow-lg">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Add User</span>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="text-left py-3 px-4 text-sm text-gray-600">First Name</th>
                            <th class="text-left py-3 px-4 text-sm text-gray-600">Last Name</th>
                            <th class="text-left py-3 px-4 text-sm text-gray-600">Role</th>
                            <th class="text-left py-3 px-4 text-sm text-gray-600">Email</th>
                            <th class="text-left py-3 px-4 text-sm text-gray-600">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users ?? [] as $user)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-4 px-4 text-sm text-gray-900">{{ $user->fname }}</td>
                            <td class="py-4 px-4 text-sm text-gray-900">{{ $user->lname }}</td>
                            <td class="py-4 px-4 text-sm text-gray-700">{{ $user->role }}</td>
                            <td class="py-4 px-4 text-sm text-gray-700">{{ $user->email }}</td>
                            <td class="py-4 px-4">
                                <div class="flex space-x-2">
                                    <button class="p-2 hover:bg-blue-50 rounded">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                    <button class="p-2 hover:bg-red-50 rounded">
                                        <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ================= MELC ================= -->
        <div class="bg-white rounded-lg p-6 shadow-md mb-8">
            <h2 class="text-xl mb-6 text-gray-900">MELC (Most Essential Learning Competencies)</h2>

            <!-- Upload -->
            <div class="mb-6 p-8 border-2 border-dashed border-gray-300 rounded-lg text-center hover:border-blue-400 cursor-pointer">
                <i data-lucide="upload" class="w-12 h-12 mx-auto mb-4 text-gray-400"></i>
                <p class="text-sm mb-2 text-gray-900">Upload MELC CSV File</p>
                <p class="text-xs text-gray-500">Drag and drop or click to browse</p>
                <button class="mt-4 px-6 py-2 rounded-lg text-white bg-blue-600">
                    Choose File
                </button>
            </div>

            <!-- Table -->
            <div>
                <h3 class="text-lg mb-4 text-gray-900">Current MELC Data</h3>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Code</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Description</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Quarter</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Grade</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($melcs ?? [] as $melc)
                            <tr class="border-b border-gray-100 hover:bg-gray-50">
                                <td class="py-4 px-4 text-sm text-gray-900">{{ $melc->code }}</td>
                                <td class="py-4 px-4 text-sm text-gray-700">{{ $melc->description }}</td>
                                <td class="py-4 px-4 text-sm text-gray-700">{{ $melc->quarter }}</td>
                                <td class="py-4 px-4 text-sm text-gray-700">{{ $melc->grade }}</td>
                                <td class="py-4 px-4">
                                    <div class="flex space-x-2">
                                        <button class="p-2 hover:bg-blue-50 rounded">
                                            <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                        </button>
                                        <button class="p-2 hover:bg-red-50 rounded">
                                            <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ================= TEMPLATE ================= -->
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h2 class="text-xl mb-6 text-gray-900">Lesson Template Editor</h2>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm mb-2 text-gray-700">Template Name</label>
                    <input type="text" value="Standard DLL Template"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block text-sm mb-2 text-gray-700">Template Sections</label>

                    @foreach (['Objectives','Content','Learning Resources','Procedures','Reflection'] as $section)
                    <div class="flex justify-between p-4 border rounded-lg hover:bg-gray-50 mb-2">
                        <div class="flex items-center space-x-3">
                            <input type="checkbox" checked>
                            <span class="text-sm text-gray-900">{{ $section }}</span>
                        </div>
                        <button>
                            <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                        </button>
                    </div>
                    @endforeach
                </div>

                <div class="flex justify-end space-x-3 pt-4">
                    <button class="px-6 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </button>
                    <button class="px-6 py-2 rounded-lg text-white bg-blue-600">
                        Save Template
                    </button>
                </div>
            </div>
        </div>

    </main>
</div>

<!-- ================= MODAL ================= -->
<div id="addUserModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full shadow-xl">
        <h3 class="text-xl mb-6 text-gray-900">Add New User</h3>

        <div class="space-y-4 mb-6">
            <input type="text" placeholder="Full Name" class="w-full px-4 py-2 border rounded-lg">
            <input type="email" placeholder="Email" class="w-full px-4 py-2 border rounded-lg">
            <select class="w-full px-4 py-2 border rounded-lg">
                <option>Teacher</option>
                <option>School Head</option>
                <option>Administrator</option>
            </select>
            <input type="password" placeholder="Password" class="w-full px-4 py-2 border rounded-lg">
        </div>

        <div class="flex space-x-3">
            <button onclick="closeModal()" class="flex-1 border py-2 rounded-lg">Cancel</button>
            <button class="flex-1 bg-blue-600 text-white py-2 rounded-lg">Add</button>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    function openModal() {
        document.getElementById('addUserModal').classList.remove('hidden');
    }

    function closeModal() {
        document.getElementById('addUserModal').classList.add('hidden');
    }
</script>

@endsection
@extends('layouts.app')

@section('content')
<div class="flex h-screen" style="background-color: #F3F4F6;">

    <div class="flex-1 flex flex-col overflow-hidden">


        <main class="flex-1 overflow-y-auto p-8">

            {{-- HEADER --}}
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl mb-2" style="color: #111827;">User Management</h1>
                    <p class="text-gray-600">Manage user accounts and permissions</p>
                </div>

                <div class="flex space-x-3">
                    <button class="flex items-center space-x-2 px-6 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        <i data-lucide="download" class="w-4 h-4"></i>
                        <span>Export Users</span>
                    </button>

                    <button class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white hover:shadow-lg transition"
                            style="background-color: #10B981;">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Add User</span>
                    </button>
                </div>
            </div>

            {{-- SUMMARY CARDS --}}
            <div class="grid grid-cols-4 gap-6 mb-8">

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Total Users</div>
                    <div class="text-3xl text-gray-900">{{ $users->count() }}</div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Teachers</div>
                    <div class="text-3xl text-blue-600">
                        {{ $users->where('role', 'Teacher')->count() }}
                    </div>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="text-sm text-gray-600 mb-2">School Heads</div>
                    <div class="text-3xl text-green-600">
                        {{ $users->where('role', 'School Head')->count() }}
                    </div>
                </div>

            </div>

            {{-- SEARCH + FILTER --}}
            <div class="bg-white rounded-lg p-4 shadow-md mb-6">
                <form method="GET" class="flex items-center space-x-4">

                    <div class="relative flex-1">
                        <i data-lucide="search"
                           class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by name or email..."
                               class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    </div>

                    <select name="role" class="px-4 py-2 border rounded-lg">
                        <option value="all">All Roles</option>
                        <option value="Teacher">Teacher</option>
                        <option value="School Head">School Head</option>
                        <option value="Administrator">Administrator</option>
                    </select>

                    <button class="px-4 py-2 bg-gray-200 rounded-lg">
                        Filter
                    </button>

                </form>
            </div>

            {{-- USERS TABLE --}}
            <div class="bg-white rounded-lg shadow-md overflow-hidden">

                <table class="w-full">

                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4 text-left text-sm">User</th>
                            <th class="p-4 text-left text-sm">Role</th>
                            <th class="p-4 text-left text-sm">Department</th>
                            <th class="p-4 text-left text-sm">Lessons</th>
                            <th class="p-4 text-center text-sm">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                        <tr class="border-b hover:bg-gray-50">

                            {{-- USER --}}
                            <td class="p-4 flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center">
                                    {{ collect(explode(' ', $user->fname))->map(fn($n) => $n[0])->join('') }}
                                </div>

                                <div>
                                    <div class="text-sm text-gray-900">{{ $user->fname }}</div>
                                    <div class="text-sm text-gray-900">{{ $user->lname }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                </div>
                            </td>

                            {{-- ROLE --}}
                            <td class="p-4 text-sm">{{ $user->role }}</td>

                            {{-- DEPARTMENT --}}
                            <td class="p-4 text-sm text-gray-700">{{ $user->department }}</td>

                            {{-- LESSONS --}}
                            <td class="p-4 text-sm">
                                {{ $user->lessons_created ?? 0 }}
                            </td>

                            {{-- ACTIONS --}}
                            <td class="p-4">
                                <div class="flex justify-center space-x-2">

                                    <button class="p-2 hover:bg-blue-50 rounded">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>

                                    <button class="p-2 hover:bg-green-50 rounded">
                                        <i data-lucide="mail" class="w-4 h-4 text-green-600"></i>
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

        </main>
    </div>
</div>

{{-- Lucide --}}
<script>
    lucide.createIcons();
</script>
@endsection
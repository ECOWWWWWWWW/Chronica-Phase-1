@extends('layouts.app')

@section('content')
    <div class="flex h-screen" style="background-color: #F3F4F6;">

        <div class="flex-1 flex flex-col overflow-hidden">


            <main class="flex-1 p-8">

                {{-- HEADER --}}
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl mb-2" style="color: #111827;">User Management</h1>
                        <p class="text-gray-600">Manage user accounts and permissions</p>
                    </div>

                    <div class="flex space-x-3">
                        <button
                            class="flex items-center space-x-2 px-6 py-3 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                            <i data-lucide="download" class="w-4 h-4"></i>
                            <span>Export Users</span>
                        </button>

                        <button type="button" onclick="toggleAddUserForm()"
                            class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white hover:shadow-lg transition"
                            style="background-color: #10B981;">
                            <i data-lucide="user-plus" class="w-4 h-4"></i>
                            <span>Add User</span>
                        </button>
                    </div>
                </div>

                {{-- SUCCESS / ERROR MESSAGES --}}
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ADD USER FORM --}}
                <div id="addUserForm" class="bg-white rounded-lg p-6 shadow-md mb-8 hidden">
                    <h2 class="text-lg mb-4 text-gray-900">Add User</h2>

                    <form method="POST" action="{{ route('admin.users.store') }}" class="grid grid-cols-2 gap-4">
                        @csrf

                        <input type="text" name="fname" placeholder="First Name" value="{{ old('fname') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="text" name="lname" placeholder="Last Name" value="{{ old('lname') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <select name="gender"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Select Gender</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
                        </select>

                        <select id="roleSelect" name="role"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>
                            <option value="">Select Role</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="school_head" {{ old('role') === 'school_head' ? 'selected' : '' }}>School Head
                            </option>
                        </select>

                        <select id="teachingLevelSelect" name="teaching_level"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 hidden">
                            <option value="">Select Teaching Level</option>
                            <option value="junior_high" {{ old('teaching_level') === 'junior_high' ? 'selected' : '' }}>
                                Junior High School
                            </option>
                            <option value="senior_high" {{ old('teaching_level') === 'senior_high' ? 'selected' : '' }}>
                                Senior High School
                            </option>
                        </select>

                        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="password" name="password" placeholder="Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <input type="password" name="password_confirmation" placeholder="Confirm Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            required>

                        <div class="flex items-center space-x-3">
                            <button type="submit"
                                class="px-6 py-2 rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
                                Create User
                            </button>

                            <button type="button" onclick="toggleAddUserForm()"
                                class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                                Cancel
                            </button>
                        </div>
                    </form>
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
                            {{ \App\Models\User::where('role', 'teacher')->count() }}
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-md">
                        <div class="text-sm text-gray-600 mb-2">School Heads</div>
                        <div class="text-3xl text-green-600">
                            {{ \App\Models\User::where('role', 'school_head')->count() }}
                        </div>
                    </div>

                </div>

                {{-- SEARCH + FILTER --}}
                <div class="bg-white rounded-lg p-4 shadow-md mb-6">
                    <form method="GET" class="flex items-center space-x-4">

                        <div class="relative flex-1">
                            <i data-lucide="search"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                            <input type="text" name="search" value="{{ request('search') }}"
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
                                <th class="p-4 text-left text-sm">Teaching Level</th>
                                <th class="p-4 text-left text-sm">Lessons</th>
                                <th class="p-4 text-center text-sm">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($users as $user)
                                <tr class="border-b hover:bg-gray-50">

                                    {{-- USER --}}
                                    <td class="p-4 flex items-center space-x-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center">
                                            {{ collect(explode(' ', $user->fname))->map(fn($n) => $n[0])->join('') }}
                                        </div>

                                        <div>
                                            <div class="text-sm text-gray-900">{{ $user->fname }}</div>
                                            <div class="text-sm text-gray-900">{{ $user->lname }}</div>
                                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </td>

                                    {{-- ROLE --}}
                                    <td class="p-4 text-sm">
                                        {{ match ($user->role) {
                                            'admin' => 'Administrator',
                                            'teacher' => 'Teacher',
                                            'school_head' => 'School Head',
                                            default => ucfirst($user->role),
                                        } }}
                                    </td>

                                    {{-- DEPARTMENT --}}
                                    <td class="p-4 text-sm text-gray-700">
                                        @if ($user->role === 'teacher')
                                            {{ match ($user->teaching_level) {
                                                'junior_high' => 'Junior High School',
                                                'senior_high' => 'Senior High School',
                                                default => 'Not assigned',
                                            } }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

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

    <script>
        function toggleAddUserForm() {
            const form = document.getElementById('addUserForm');
            form.classList.toggle('hidden');
        }

        const roleSelect = document.getElementById('roleSelect');
        const teachingLevelSelect = document.getElementById('teachingLevelSelect');

        function toggleTeachingLevel() {
            if (!roleSelect || !teachingLevelSelect) return;

            if (roleSelect.value === 'teacher') {
                teachingLevelSelect.classList.remove('hidden');
                teachingLevelSelect.setAttribute('required', 'required');
            } else {
                teachingLevelSelect.classList.add('hidden');
                teachingLevelSelect.removeAttribute('required');
                teachingLevelSelect.value = '';
            }
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', toggleTeachingLevel);
            toggleTeachingLevel();
        }

        @if ($errors->any())
            document.getElementById('addUserForm')?.classList.remove('hidden');
        @endif

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

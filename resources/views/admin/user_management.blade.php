@extends('layouts.app')

@section('content')


    {{-- HEADER --}}
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl mb-2" style="color: #111827;">User Management</h1>
            <p class="text-gray-600">Manage user accounts and permissions</p>
        </div>

        <div class="flex space-x-3">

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
                <button type="submit" class="px-6 py-2 rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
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
            <div class="text-3xl text-gray-900">{{ $users->total() }}</div>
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

        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="text-sm text-gray-600 mb-2">Administrators</div>
            <div class="text-3xl text-purple-600">
                {{ \App\Models\User::where('role', 'admin')->count() }}
            </div>
        </div>

    </div>

    {{-- SEARCH + FILTER --}}
    <div class="bg-white rounded-lg p-4 shadow-md mb-6">
        <form method="GET" class="flex items-center space-x-4">

            <div class="relative flex-1">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search by name or email..."
                    class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
            </div>

            <select name="role" class="px-4 py-2 border rounded-lg">
                <option value="all" {{ request('role') === 'all' ? 'selected' : '' }}>All Roles</option>
                <option value="teacher" {{ request('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                <option value="school_head" {{ request('role') === 'school_head' ? 'selected' : '' }}>School
                    Head</option>
                <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator
                </option>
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
                    <th class="p-4 text-left text-sm">Gender</th>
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
                            <div class="w-10 h-10 rounded-full bg-blue-600 text-white flex items-center justify-center">
                                {{ collect([$user->fname, $user->lname])->filter()->map(fn($name) => strtoupper(substr($name, 0, 1)))->join('') }}
                            </div>

                            <div>
                                <div class="text-sm text-gray-900">{{ $user->fname }}</div>
                                <div class="text-sm text-gray-900">{{ $user->lname }}</div>
                                <div class="text-xs text-gray-500">{{ $user->email }}</div>
                            </div>
                        </td>

                        <td class="p-4 text-sm text-gray-700">
                            @if ($user->gender === 'Male')
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                    Male
                                </span>
                            @elseif ($user->gender === 'Female')
                                <span class="px-3 py-1 rounded-full text-xs bg-pink-100 text-pink-700">
                                    Female
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                                    Not set
                                </span>
                            @endif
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
                            @if ($user->role === 'teacher')
                                {{ $user->lessons_count ?? 0 }}
                            @else
                                N/A
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td class="p-4">
                            <div class="flex justify-center space-x-2">

                                @if (auth()->id() === $user->id)
                                    <span class="px-3 py-1 rounded-full text-xs bg-gray-100 text-gray-600">
                                        Current Account
                                    </span>
                                @else
                                    <button type="button"
                                        onclick="openEditUserModal(
                                            {{ $user->id }},
                                            @js($user->fname),
                                            @js($user->lname),
                                            @js($user->gender),
                                            @js($user->email),
                                            @js($user->role),
                                            @js($user->teaching_level)
                                        )"
                                        class="p-2 hover:bg-blue-50 rounded">
                                        <i data-lucide="edit" class="w-4 h-4 text-blue-600"></i>
                                    </button>

                                    <form method="POST" action="{{ route('admin.users.delete', $user) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this user? This action cannot be undone.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="p-2 hover:bg-red-50 rounded">
                                            <i data-lucide="trash-2" class="w-4 h-4 text-red-600"></i>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>

                    </tr>
                @endforeach
            </tbody>

        </table>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

    </div>

    {{-- EDIT USER MODAL --}}
    <div id="editUserModal" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-40" onclick="closeEditUserModal()"></div>

        <div class="relative mx-auto mt-20 bg-white rounded-lg shadow-xl w-full max-w-3xl p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl text-gray-900">
                        Edit User
                    </h2>
                    <p class="text-sm text-gray-600">
                        Update user details or reset the user password.
                    </p>
                </div>

                <button type="button" onclick="closeEditUserModal()" class="p-2 rounded-lg hover:bg-gray-100">
                    <i data-lucide="x" class="w-5 h-5 text-gray-600"></i>
                </button>
            </div>

            <form id="editUserForm" method="POST" class="grid grid-cols-2 gap-4">
                @csrf
                @method('PATCH')

                <input type="text" id="edit_fname" name="fname" placeholder="First Name"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>

                <input type="text" id="edit_lname" name="lname" placeholder="Last Name"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>

                <select id="edit_gender" name="gender"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>

                <input type="email" id="edit_email" name="email" placeholder="Email"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>

                <select id="edit_role" name="role" onchange="toggleEditTeachingLevel()"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                    required>
                    <option value="">Select Role</option>
                    <option value="admin">Administrator</option>
                    <option value="teacher">Teacher</option>
                    <option value="school_head">School Head</option>
                </select>

                <select id="edit_teaching_level" name="teaching_level"
                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 hidden">
                    <option value="">Select Teaching Level</option>
                    <option value="junior_high">Junior High School</option>
                    <option value="senior_high">Senior High School</option>
                </select>

                <div class="col-span-2 border-t pt-4 mt-2">
                    <h3 class="text-sm text-gray-900 mb-2">
                        Reset Password
                    </h3>

                    <p class="text-xs text-gray-500 mb-4">
                        Leave password fields blank if you do not want to change the password.
                    </p>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="password" name="password" placeholder="New Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">

                        <input type="password" name="password_confirmation" placeholder="Confirm New Password"
                            class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="col-span-2 flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeEditUserModal()"
                        class="px-6 py-2 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </button>

                    <button type="submit"
                        class="px-6 py-2 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                        Save Changes
                    </button>
                </div>
            </form>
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

        function openEditUserModal(id, fname, lname, gender, email, role, teachingLevel) {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');

            form.action = `/admin/users/${id}`;

            document.getElementById('edit_fname').value = fname ?? '';
            document.getElementById('edit_lname').value = lname ?? '';
            document.getElementById('edit_gender').value = gender ?? '';
            document.getElementById('edit_email').value = email ?? '';
            document.getElementById('edit_role').value = role ?? '';
            document.getElementById('edit_teaching_level').value = teachingLevel ?? '';

            toggleEditTeachingLevel();

            modal.classList.remove('hidden');

            if (window.lucide) {
                lucide.createIcons();
            }
        }

        function closeEditUserModal() {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');

            modal.classList.add('hidden');
            form.reset();
        }

        function toggleEditTeachingLevel() {
            const role = document.getElementById('edit_role');
            const teachingLevel = document.getElementById('edit_teaching_level');

            if (!role || !teachingLevel) return;

            if (role.value === 'teacher') {
                teachingLevel.classList.remove('hidden');
                teachingLevel.setAttribute('required', 'required');
            } else {
                teachingLevel.classList.add('hidden');
                teachingLevel.removeAttribute('required');
                teachingLevel.value = '';
            }
        }
    </script>
@endsection

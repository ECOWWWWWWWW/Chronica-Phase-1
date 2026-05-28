@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl mb-2 text-gray-900">
            Admin Dashboard
        </h1>

        <p class="text-gray-600">
            System overview for users, MELC references, and lesson plan templates
        </p>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Total Users
            </div>

            <div class="text-3xl text-gray-900">
                {{ $totalUsers ?? 0 }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Teachers
            </div>

            <div class="text-3xl text-blue-600">
                {{ $teacherCount ?? 0 }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                School Heads
            </div>

            <div class="text-3xl text-green-600">
                {{ $schoolHeadCount ?? 0 }}
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">
                Administrators
            </div>

            <div class="text-3xl text-purple-600">
                {{ $adminCount ?? 0 }}
            </div>
        </div>

    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <a href="{{ route('admin.users') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h2 class="text-lg text-gray-900 mb-1">
                Manage Users
            </h2>

            <p class="text-sm text-gray-600">
                Add and manage admins, teachers, and school heads.
            </p>
        </a>

        <a href="{{ route('admin.melc') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <i data-lucide="book-open" class="w-6 h-6 text-green-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h2 class="text-lg text-gray-900 mb-1">
                MELC References
            </h2>

            <p class="text-sm text-gray-600">
                Curriculum references for Phase 2 AI Assist.
            </p>
        </a>

        <a href="{{ route('admin.template') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-yellow-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h2 class="text-lg text-gray-900 mb-1">
                Lesson Plan Templates
            </h2>

            <p class="text-sm text-gray-600">
                Manage document templates used for lesson planning.
            </p>
        </a>

        <a href="{{ route('admin.settings') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center">
                    <i data-lucide="settings" class="w-6 h-6 text-gray-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h2 class="text-lg text-gray-900 mb-1">
                Settings
            </h2>

            <p class="text-sm text-gray-600">
                Manage admin profile and system preferences.
            </p>
        </a>

    </div>

    {{-- Recent Users --}}
    <div class="bg-white rounded-lg p-6 shadow-md">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl text-gray-900">
                Recent Users
            </h2>

            <a href="{{ route('admin.users') }}" class="text-sm text-blue-600 hover:text-blue-700">
                View all
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Name</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Role</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Teaching Level</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Email</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Created</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recentUsers ?? [] as $user)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="py-4 px-4 text-sm text-gray-900">
                                {{ trim(($user->fname ?? '') . ' ' . ($user->lname ?? '')) }}
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ match ($user->role) {
                                    'admin' => 'Administrator',
                                    'teacher' => 'Teacher',
                                    'school_head' => 'School Head',
                                    default => ucfirst($user->role),
                                } }}
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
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

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ $user->email }}
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ $user->created_at?->format('M d, Y') ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-gray-500">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

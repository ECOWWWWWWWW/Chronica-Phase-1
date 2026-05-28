@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl mb-2 text-gray-900">
            System Settings
        </h1>

        <p class="text-gray-600">
            Manage school year, weekly submission deadline, and your admin account security
        </p>
    </div>

    {{-- Success / Error Messages --}}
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

    {{-- System Settings Form --}}
    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl text-gray-900">
                    Editable System Settings
                </h2>

                <p class="text-sm text-gray-600 mt-1">
                    These settings are used for school year display and weekly submission tracking.
                </p>
            </div>

            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                <i data-lucide="settings" class="w-6 h-6 text-blue-600"></i>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        School Year
                    </label>

                    <select name="school_year_start"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        @foreach ($allowedSchoolYearStarts as $year)
                            <option value="{{ $year }}"
                                {{ (int) old('school_year_start', $settings['school_year_start'] ?? now()->year) === $year ? 'selected' : '' }}>
                                {{ $year }}-{{ $year + 1 }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Select the school year. Example: 2025-2026.
                    </p>
                </div>

                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        Submission Deadline Day
                    </label>

                    <select name="submission_deadline_day"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $day)
                            <option value="{{ $day }}"
                                {{ old('submission_deadline_day', $settings['submission_deadline_day'] ?? 'Friday') === $day ? 'selected' : '' }}>
                                {{ $day }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        Submission Deadline Time
                    </label>

                    <input type="time" name="submission_deadline_time"
                        value="{{ old('submission_deadline_time', $settings['submission_deadline_time'] ?? '23:59') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <i data-lucide="info" class="w-5 h-5 text-green-600 mt-0.5"></i>

                    <div>
                        <div class="text-sm text-green-800 font-medium">
                            Weekly submission policy
                        </div>

                        <p class="text-sm text-green-700 mt-1">
                            Teachers are expected to submit their lesson plans every
                            <strong>{{ $settings['submission_deadline_day'] ?? 'Friday' }}</strong>
                            before
                            <strong>
                                {{ \Carbon\Carbon::createFromFormat('H:i', $settings['submission_deadline_time'] ?? '23:59')->format('h:i A') }}
                            </strong>.
                            These values can be used later for on-time, late, and missing submission reports.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-lg text-white bg-green-600 hover:bg-green-700 transition">
                    Save System Settings
                </button>
            </div>
        </form>
    </div>

    {{-- Account Security --}}
    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl text-gray-900">
                    Account Security
                </h2>

                <p class="text-sm text-gray-600 mt-1">
                    Change the password for your current admin account.
                </p>
            </div>

            <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                <i data-lucide="lock-keyhole" class="w-6 h-6 text-red-600"></i>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.settings.password') }}" class="space-y-6">
            @csrf
            @method('PATCH')

            <div class="grid grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        Current Password
                    </label>

                    <input type="password" name="current_password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        New Password
                    </label>

                    <input type="password" name="password"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm mb-2 text-gray-700">
                        Confirm New Password
                    </label>

                    <input type="password" name="password_confirmation"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <i data-lucide="shield-alert" class="w-5 h-5 text-red-600 mt-0.5"></i>

                    <p class="text-sm text-red-700">
                        For security, you must enter your current password before setting a new one.
                    </p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                    Update Password
                </button>
            </div>
        </form>
    </div>

    {{-- Admin Shortcuts --}}
    <div class="grid grid-cols-3 gap-6 pb-8">

        <a href="{{ route('admin.users') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="users" class="w-6 h-6 text-blue-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h3 class="text-lg text-gray-900 mb-1">
                Manage Users
            </h3>

            <p class="text-sm text-gray-600">
                Add and manage admins, teachers, and school heads.
            </p>
        </a>

        <a href="{{ route('admin.template') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-yellow-100 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-6 h-6 text-yellow-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h3 class="text-lg text-gray-900 mb-1">
                Lesson Plan Templates
            </h3>

            <p class="text-sm text-gray-600">
                Upload templates and choose the default lesson plan template.
            </p>
        </a>

        <a href="{{ route('admin.melc') }}" class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition block">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <i data-lucide="book-open" class="w-6 h-6 text-green-600"></i>
                </div>

                <i data-lucide="arrow-right" class="w-5 h-5 text-gray-400"></i>
            </div>

            <h3 class="text-lg text-gray-900 mb-1">
                MELC References
            </h3>

            <p class="text-sm text-gray-600">
                Prepare curriculum references for Phase 2 AI Assist.
            </p>
        </a>

    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

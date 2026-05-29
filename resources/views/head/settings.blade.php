@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-3xl text-gray-900 mb-2">
            Settings
        </h1>
        <p class="text-gray-600">
            View your account information and update your password.
        </p>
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

    @php
        $user = auth()->user();

        $initials = collect([$user->fname ?? '', $user->lname ?? ''])
            ->filter()
            ->map(fn($name) => strtoupper(substr($name, 0, 1)))
            ->join('');

        $roleLabel = match ($user->role) {
            'school_head' => 'School Head',
            'teacher' => 'Teacher',
            'admin' => 'Administrator',
            default => ucfirst($user->role ?? 'User'),
        };
    @endphp

    <div class="max-w-4xl mx-auto grid grid-cols-1 gap-8 pb-8">

        {{-- LEFT PROFILE SUMMARY --}}
        <div class="col-span-1">
            <div class="bg-white rounded-lg p-6 shadow-md">
                <div class="flex flex-col items-center text-center">
                    <div
                        class="w-24 h-24 rounded-full bg-blue-900 text-white flex items-center justify-center text-2xl mb-4">
                        {{ $initials ?: 'SH' }}
                    </div>

                    <h2 class="text-xl text-gray-900">
                        {{ trim(($user->fname ?? '') . ' ' . ($user->lname ?? '')) ?: 'School Head' }}
                    </h2>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $user->email }}
                    </p>

                    <div class="mt-4">
                        <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                            {{ $roleLabel }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT CONTENT --}}
        <div class="col-span-2 space-y-8">

            {{-- PROFILE INFORMATION --}}
            <div class="bg-white rounded-lg p-8 shadow-md">
                <div class="mb-6">
                    <h2 class="text-xl text-gray-900">
                        Profile Information
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        These details are managed by the administrator.
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            First Name
                        </label>
                        <input type="text" value="{{ $user->fname }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" readonly>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            Last Name
                        </label>
                        <input type="text" value="{{ $user->lname }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" readonly>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            Email Address
                        </label>
                        <input type="email" value="{{ $user->email }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" readonly>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-600 mb-2">
                            Gender
                        </label>
                        <input type="text" value="{{ $user->gender ?? 'Not set' }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" readonly>
                    </div>

                    <div class="col-span-2">
                        <label class="block text-sm text-gray-600 mb-2">
                            Role
                        </label>
                        <input type="text" value="{{ $roleLabel }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-700" readonly>
                    </div>
                </div>
            </div>

            {{-- SECURITY SETTINGS --}}
            <div class="bg-white rounded-lg p-8 shadow-md">
                <div class="mb-6">
                    <h2 class="text-xl text-gray-900">
                        Security Settings
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        Change your account password securely.
                    </p>
                </div>

                <form method="POST" action="{{ route('school-head.settings.password') }}">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm text-gray-700 mb-2">
                                Current Password
                            </label>
                            <input type="password" name="current_password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700 mb-2">
                                New Password
                            </label>
                            <input type="password" name="password"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>

                            <p class="text-xs text-gray-500 mt-1">
                                Use at least 8 characters with letters and numbers.
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-700 mb-2">
                                Confirm New Password
                            </label>
                            <input type="password" name="password_confirmation"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit"
                            class="px-6 py-3 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
@endsection

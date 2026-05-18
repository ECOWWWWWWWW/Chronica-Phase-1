{{-- settings.blade.php --}}
@extends('layouts.app')

@section('title', 'Settings')

@section('styles')

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    .tab-btn.active {
        background-color: #EFF6FF;
        border-left: 4px solid #2563EB;
    }
    .tab-btn.active .tab-icon { color: #2563EB; }
    .tab-btn.active .tab-label { color: #2563EB; }
    .tab-btn:not(.active):hover { background-color: #F9FAFB; }
    .tab-btn:not(.active) .tab-icon { color: #6B7280; }
    .tab-btn:not(.active) .tab-label { color: #374151; }
</style>
@endsection
@yield('styles')
@section('content')
<div class="min-h-screen p-8" style="background-color: #F3F4F6;">

    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-semibold mb-2" style="color: #111827;">Settings</h1>
        <p class="text-gray-600">Manage your account and preferences</p>
    </div>

    <div class="grid grid-cols-4 gap-8">

        {{-- ==================== TAB SIDEBAR ==================== --}}
        <div class="col-span-1">
            <div class="bg-white rounded-lg shadow-md overflow-hidden">

                <button onclick="switchTab('profile')" id="btn-profile"
                        class="tab-btn active w-full flex items-center space-x-3 px-6 py-4 transition-colors">
                    <svg class="tab-icon w-5 h-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/>
                    </svg>
                    <span class="tab-label">Profile</span>
                </button>

                <button onclick="switchTab('notifications')" id="btn-notifications"
                        class="tab-btn w-full flex items-center space-x-3 px-6 py-4 transition-colors">
                    <svg class="tab-icon w-5 h-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0 1 18 14.158V11a6 6 0 0 0-5-5.917V5a1 1 0 1 0-2 0v.083A6 6 0 0 0 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 1 1-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="tab-label">Notifications</span>
                </button>

                <button onclick="switchTab('security')" id="btn-security"
                        class="tab-btn w-full flex items-center space-x-3 px-6 py-4 transition-colors">
                    <svg class="tab-icon w-5 h-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    <span class="tab-label">Security</span>
                </button>

                <button onclick="switchTab('preferences')" id="btn-preferences"
                        class="tab-btn w-full flex items-center space-x-3 px-6 py-4 transition-colors">
                    <svg class="tab-icon w-5 h-5" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                    </svg>
                    <span class="tab-label">Preferences</span>
                </button>

            </div>
        </div>

        {{-- ==================== CONTENT AREA ==================== --}}
        <div class="col-span-3">

            {{-- PROFILE TAB --}}
            <div id="panel-profile" class="tab-panel active">
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <h2 class="text-xl font-semibold mb-6" style="color: #111827;">Profile Information</h2>

                    {{-- Profile Photo --}}
                    <div class="mb-8 flex items-center space-x-6">
                        <div class="relative">
                            <div class="w-24 h-24 rounded-full flex items-center justify-center text-white text-2xl font-semibold"
                                 style="background-color: #2563EB;">MS</div>
                            <button type="button"
                                    class="absolute bottom-0 right-0 p-2 rounded-full bg-white border-2 border-gray-200 hover:bg-gray-50 transition-colors">
                                <svg class="w-4 h-4 text-gray-600" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                                    <circle cx="12" cy="13" r="4"/>
                                </svg>
                            </button>
                        </div>
                        <div>
                            <h3 class="text-base font-medium mb-1" style="color: #111827;">Profile Photo</h3>
                            <p class="text-sm text-gray-600 mb-2">Upload a new photo or remove the current one</p>
                            <div class="flex space-x-2">
                                <button type="button" class="px-4 py-2 text-sm rounded-lg font-medium"
                                        style="background-color: #DBEAFE; color: #2563EB;">Upload New</button>
                                <button type="button"
                                        class="px-4 py-2 text-sm rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50 transition-colors">Remove</button>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="#">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">First Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name ?? 'Maria') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                    @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name ?? 'Santos') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                    @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Email Address</label>
                                <input type="email" name="email" value="{{ old('email', $user->email ?? 'maria.santos@school.edu.ph') }}"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">Department</label>
                                    <select name="department"
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        @foreach(['English Department','Mathematics Department','Science Department','Filipino Department'] as $dept)
                                            <option value="{{ $dept }}" {{ old('department', $user->department ?? 'English Department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">Phone Number</label>
                                    <input type="tel" name="phone" value="{{ old('phone', $user->phone ?? '+63 912 345 6789') }}"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Bio</label>
                                <textarea name="bio" rows="3"
                                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 resize-none">{{ old('bio', $user->bio ?? 'Passionate English teacher with 5 years of experience in secondary education.') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white font-medium"
                                    style="background-color: #2563EB;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span>Save Changes</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- NOTIFICATIONS TAB --}}
            <div id="panel-notifications" class="tab-panel">
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <h2 class="text-xl font-semibold mb-2" style="color: #111827;">Notification Preferences</h2>
                    <p class="text-gray-600 mb-6">Choose what notifications you want to receive</p>
                    <form method="POST" action="#">
                        @csrf
                        @method('PUT')
                        <div class="space-y-4">

                            @foreach([
                                ['key' => 'approvals',      'label' => 'Lesson Approvals',    'desc' => 'Get notified when your lessons are approved or rejected', 'default' => true],
                                ['key' => 'feedback',       'label' => 'Feedback & Comments',  'desc' => 'Receive notifications for new feedback and comments',      'default' => true],
                                ['key' => 'reminders',      'label' => 'Reminders',            'desc' => 'Get reminders for pending drafts and deadlines',           'default' => true],
                                ['key' => 'system_updates', 'label' => 'System Updates',       'desc' => 'Notifications about new features and system maintenance',  'default' => false],
                            ] as $notif)
                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                                <div>
                                    <h3 class="text-base font-medium mb-1" style="color: #111827;">{{ $notif['label'] }}</h3>
                                    <p class="text-sm text-gray-600">{{ $notif['desc'] }}</p>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="{{ $notif['key'] }}" class="sr-only peer"
                                           {{ ($notifications[$notif['key']] ?? $notif['default']) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer
                                                peer-checked:after:translate-x-full peer-checked:after:border-white
                                                after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                                after:bg-white after:border-gray-300 after:border after:rounded-full
                                                after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            @endforeach

                        </div>
                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white font-medium"
                                    style="background-color: #2563EB;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span>Save Preferences</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- SECURITY TAB --}}
            <div id="panel-security" class="tab-panel">
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <h2 class="text-xl font-semibold mb-6" style="color: #111827;">Security Settings</h2>
                    <form method="POST" action="#">
                        @csrf
                        @method('PUT')
                        <div class="mb-8">
                            <h3 class="text-base font-medium mb-4" style="color: #111827;">Change Password</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">Current Password</label>
                                    <input type="password" name="current_password"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                    @error('current_password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">New Password</label>
                                    <input type="password" name="password"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium mb-2 text-gray-700">Confirm New Password</label>
                                    <input type="password" name="password_confirmation"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"/>
                                </div>
                            </div>
                        </div>
                        <div class="mb-8 p-4 border border-gray-200 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-base font-medium mb-1" style="color: #111827;">Two-Factor Authentication</h3>
                                    <p class="text-sm text-gray-600">Add an extra layer of security to your account</p>
                                </div>
                                <button type="button"
                                        class="px-4 py-2 rounded-lg border border-blue-500 text-blue-600 hover:bg-blue-50 transition-colors font-medium">
                                    Enable
                                </button>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white font-medium"
                                    style="background-color: #2563EB;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span>Update Password</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- PREFERENCES TAB --}}
            <div id="panel-preferences" class="tab-panel">
                <div class="bg-white rounded-lg p-8 shadow-md">
                    <h2 class="text-xl font-semibold mb-6" style="color: #111827;">App Preferences</h2>
                    <form method="POST" action="#">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Language</label>
                                <select name="language"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="en"  {{ ($preferences['language'] ?? 'en') === 'en'  ? 'selected' : '' }}>English</option>
                                    <option value="fil" {{ ($preferences['language'] ?? '')   === 'fil' ? 'selected' : '' }}>Filipino</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Timezone</label>
                                <select name="timezone"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="Asia/Manila">Asia/Manila (GMT+8)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Date Format</label>
                                <select name="date_format"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @foreach(['YYYY-MM-DD', 'MM/DD/YYYY', 'DD/MM/YYYY'] as $format)
                                        <option value="{{ $format }}" {{ ($preferences['date_format'] ?? 'YYYY-MM-DD') === $format ? 'selected' : '' }}>{{ $format }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2 text-gray-700">Default Subject</label>
                                <select name="default_subject"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @foreach(['English', 'Mathematics', 'Science', 'Filipino'] as $subject)
                                        <option value="{{ $subject }}" {{ ($preferences['default_subject'] ?? 'English') === $subject ? 'selected' : '' }}>{{ $subject }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-8 flex justify-end">
                            <button type="submit" class="flex items-center space-x-2 px-6 py-3 rounded-lg text-white font-medium"
                                    style="background-color: #2563EB;">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/>
                                    <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                                </svg>
                                <span>Save Preferences</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>{{-- end col-span-3 --}}
    </div>{{-- end grid --}}
</div>

<script>
    const tabs = ['profile', 'notifications', 'security', 'preferences'];

    function switchTab(tab) {
        tabs.forEach(function(t) {
            document.getElementById('panel-' + t).classList.remove('active');
            document.getElementById('btn-' + t).classList.remove('active');
        });
        document.getElementById('panel-' + tab).classList.add('active');
        document.getElementById('btn-' + tab).classList.add('active');
    }

    // Restore tab from URL query param on page load
    var params = new URLSearchParams(window.location.search);
    var initialTab = params.get('tab');
    if (initialTab && tabs.includes(initialTab)) {
        switchTab(initialTab);
    }
</script>
@endsection
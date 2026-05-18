@extends('layouts.app')

@section('title', 'Settings')

@section('styles')
<style>
    body { background: #F3F4F6; }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    .tab-btn.active {
        background-color: #EFF6FF;
        border-left: 4px solid #2563EB;
    }

    .tab-btn.active span,
    .tab-btn.active svg {
        color: #2563EB !important;
    }

    .tab-btn:not(.active):hover {
        background-color: #F9FAFB;
    }
</style>
@endsection

@section('content')

<div class="flex h-screen">


        <main class="flex-1 overflow-y-auto p-8">

            <div class="mb-8">
                <h1 class="text-3xl mb-2" style="color:#111827;">Settings</h1>
                <p class="text-gray-600">Manage your account and school preferences</p>
            </div>

            <div class="grid grid-cols-4 gap-8">

                {{-- Tabs --}}
                <div class="col-span-1">
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">

                        <button class="tab-btn active w-full flex items-center space-x-3 px-6 py-4"
                                onclick="switchTab('profile')" id="btn-profile">
                            👤 <span>Profile</span>
                        </button>

                        <button class="tab-btn w-full flex items-center space-x-3 px-6 py-4"
                                onclick="switchTab('notifications')" id="btn-notifications">
                            🔔 <span>Notifications</span>
                        </button>

                        <button class="tab-btn w-full flex items-center space-x-3 px-6 py-4"
                                onclick="switchTab('approval')" id="btn-approval">
                            📄 <span>Approval Rules</span>
                        </button>

                        <button class="tab-btn w-full flex items-center space-x-3 px-6 py-4"
                                onclick="switchTab('security')" id="btn-security">
                            🔒 <span>Security</span>
                        </button>

                    </div>
                </div>

                {{-- CONTENT --}}
                <div class="col-span-3">

                    {{-- PROFILE --}}
                    <div id="panel-profile" class="tab-panel active">
                        <div class="bg-white p-8 rounded-lg shadow-md">

                            <h2 class="text-xl mb-6">Profile Information</h2>

                            <div class="flex items-center space-x-6 mb-8">
                                <div class="w-24 h-24 rounded-full flex items-center justify-center text-white text-xl"
                                     style="background:#1E3A8A;">
                                    DR
                                </div>
                            </div>

                            <form method="POST" action="#">
                                @csrf

                                <div class="grid grid-cols-2 gap-6">
                                    <input class="border p-2 rounded" placeholder="First Name">
                                    <input class="border p-2 rounded" placeholder="Last Name">
                                </div>

                                <input class="border p-2 rounded w-full mt-4" placeholder="Email">

                                <div class="mt-6 flex justify-end">
                                    <button class="px-6 py-3 text-white rounded"
                                            style="background:#2563EB;">
                                        Save Changes
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>

                    {{-- NOTIFICATIONS --}}
                    <div id="panel-notifications" class="tab-panel">
                        <div class="bg-white p-8 rounded-lg shadow-md">

                            <h2 class="text-xl mb-6">Notification Preferences</h2>

                            <form method="POST">
                                @csrf

                                <div class="space-y-4">

                                    <label class="flex justify-between border p-4 rounded">
                                        <span>New Lesson Submissions</span>
                                        <input type="checkbox" checked>
                                    </label>

                                    <label class="flex justify-between border p-4 rounded">
                                        <span>Urgent Reviews</span>
                                        <input type="checkbox" checked>
                                    </label>

                                    <label class="flex justify-between border p-4 rounded">
                                        <span>Weekly Reports</span>
                                        <input type="checkbox" checked>
                                    </label>

                                </div>

                                <div class="mt-6 flex justify-end">
                                    <button class="px-6 py-3 text-white rounded"
                                            style="background:#2563EB;">
                                        Save Preferences
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                    {{-- APPROVAL --}}
                    <div id="panel-approval" class="tab-panel">
                        <div class="bg-white p-8 rounded-lg shadow-md">
                            <h2 class="text-xl mb-6">Approval Rules</h2>

                            <div class="space-y-4">
                                <select class="w-full border p-2 rounded">
                                    <option>2 days or more</option>
                                </select>

                                <select class="w-full border p-2 rounded">
                                    <option>24 hours</option>
                                </select>
                            </div>

                            <div class="mt-6 flex justify-end">
                                <button class="px-6 py-3 text-white rounded"
                                        style="background:#2563EB;">
                                    Save Rules
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- SECURITY --}}
                    <div id="panel-security" class="tab-panel">
                        <div class="bg-white p-8 rounded-lg shadow-md">

                            <h2 class="text-xl mb-6">Security Settings</h2>

                            <input class="border p-2 rounded w-full mb-4" placeholder="Current Password">
                            <input class="border p-2 rounded w-full mb-4" placeholder="New Password">
                            <input class="border p-2 rounded w-full mb-4" placeholder="Confirm Password">

                            <div class="flex justify-end">
                                <button class="px-6 py-3 text-white rounded"
                                        style="background:#2563EB;">
                                    Update Password
                                </button>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </main>
    </div>
</div>

{{-- TAB SWITCH JS --}}
<script>
    const tabs = ['profile', 'notifications', 'approval', 'security'];

    function switchTab(tab) {
        tabs.forEach(t => {
            document.getElementById('panel-' + t).classList.remove('active');
            document.getElementById('btn-' + t).classList.remove('active');
        });

        document.getElementById('panel-' + tab).classList.add('active');
        document.getElementById('btn-' + tab).classList.add('active');
    }
</script>

@endsection
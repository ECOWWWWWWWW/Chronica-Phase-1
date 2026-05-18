{{-- admin-settings.blade.php --}}

@extends('layouts.app')

@section('title', 'System Settings')

@section('styles')

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
        }

        .tab-btn.active {
            background-color: #EFF6FF;
            border-left: 4px solid #2563EB;
        }

        .tab-btn.active .tab-icon {
            color: #2563EB;
        }

        .tab-btn.active .tab-label {
            color: #2563EB;
        }

        .tab-btn:not(.active):hover {
            background-color: #F9FAFB;
        }

        .tab-btn:not(.active) .tab-icon {
            color: #6B7280;
        }

        .tab-btn:not(.active) .tab-label {
            color: #374151;
        }
    </style>

@endsection
@yield('styles')
@section('content')

    <div class="flex h-screen" style="background-color:#F3F4F6;">



        <div class="flex-1 flex flex-col overflow-hidden">


            <main class="flex-1 overflow-y-auto p-8">

                <div class="mb-8">
                    <h1 class="text-3xl mb-2" style="color:#111827;">System Settings</h1>
                    <p class="text-gray-600">Configure system-wide settings and preferences</p>
                </div>

                <div class="grid grid-cols-4 gap-8">

                    {{-- Tabs --}}
                    <div class="col-span-1">
                        <div class="bg-white rounded-lg shadow-md overflow-hidden">

                            <button onclick="switchTab('system')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 bg-blue-50 border-l-4"
                                data-tab="system" style="border-left-color:#2563EB;">
                                <span class="text-blue-600">System</span>
                            </button>

                            <button onclick="switchTab('database')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 hover:bg-gray-50"
                                data-tab="database">
                                <span class="text-gray-700">Database</span>
                            </button>

                            <button onclick="switchTab('notifications')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 hover:bg-gray-50"
                                data-tab="notifications">
                                <span class="text-gray-700">Notifications</span>
                            </button>

                            <button onclick="switchTab('security')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 hover:bg-gray-50"
                                data-tab="security">
                                <span class="text-gray-700">Security</span>
                            </button>

                            <button onclick="switchTab('regional')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 hover:bg-gray-50"
                                data-tab="regional">
                                <span class="text-gray-700">Regional</span>
                            </button>

                            <button onclick="switchTab('email')"
                                class="tab-btn w-full flex items-center space-x-3 px-6 py-4 hover:bg-gray-50"
                                data-tab="email">
                                <span class="text-gray-700">Email</span>
                            </button>

                        </div>
                    </div>

                    {{-- CONTENT --}}
                    <div class="col-span-3">

                        {{-- SYSTEM --}}
                        <div id="system" class="tab-panel active bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6" style="color:#111827;">System Configuration</h2>

                            <div class="space-y-6">

                                <div>
                                    <label class="block text-sm mb-2 text-gray-700">System Name</label>
                                    <input type="text" value="Chronica - Lesson Planning System"
                                        class="w-full px-4 py-2 border rounded-lg">
                                </div>

                                <div>
                                    <label class="block text-sm mb-2 text-gray-700">School Year</label>
                                    <input type="text" value="2025-2026" class="w-full px-4 py-2 border rounded-lg">
                                </div>

                                <div>
                                    <label class="block text-sm mb-2 text-gray-700">Current Quarter</label>
                                    <select class="w-full px-4 py-2 border rounded-lg">
                                        <option>Q1</option>
                                        <option>Q2</option>
                                        <option selected>Q3</option>
                                        <option>Q4</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm mb-2 text-gray-700">Approval SLA</label>
                                    <select class="w-full px-4 py-2 border rounded-lg">
                                        <option>24 hours</option>
                                        <option selected>48 hours</option>
                                        <option>72 hours</option>
                                    </select>
                                </div>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" checked>
                                        <div>
                                            <div class="text-sm">Enable AI Assistant</div>
                                            <div class="text-xs text-gray-600">AI lesson suggestions</div>
                                        </div>
                                    </label>
                                </div>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" checked>
                                        <div>
                                            <div class="text-sm">Require MELC Alignment</div>
                                            <div class="text-xs text-gray-600">Standards required</div>
                                        </div>
                                    </label>
                                </div>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox">
                                        <div>
                                            <div class="text-sm">Maintenance Mode</div>
                                        </div>
                                    </label>
                                </div>

                            </div>

                            <div class="mt-8 flex justify-end">
                                <button class="px-6 py-3 text-white rounded-lg" style="background:#10B981;">
                                    Save Settings
                                </button>
                            </div>
                        </div>

                        {{-- DATABASE --}}
                        <div id="database" class="tab-panel bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6">Database Management</h2>

                            <div class="grid grid-cols-3 gap-4 mb-6">

                                <div class="p-4 bg-blue-50 rounded-lg">
                                    <div>Total Records</div>
                                    <div class="text-2xl" style="color:#2563EB;">2,847</div>
                                </div>

                                <div class="p-4 bg-green-50 rounded-lg">
                                    <div>Database Size</div>
                                    <div class="text-2xl" style="color:#10B981;">156 MB</div>
                                </div>

                                <div class="p-4 bg-amber-50 rounded-lg">
                                    <div>Last Backup</div>
                                    <div style="color:#F59E0B;">2 hours ago</div>
                                </div>

                            </div>

                            <div class="p-6 border rounded-lg mb-4">
                                <div class="flex justify-between">
                                    <div>
                                        <h3>Backup Database</h3>
                                        <p class="text-sm text-gray-600">Create full backup</p>
                                    </div>
                                    <button class="px-4 py-2 text-white rounded-lg" style="background:#2563EB;">
                                        Backup Now
                                    </button>
                                </div>
                            </div>

                            <div class="p-6 border rounded-lg mb-4">
                                <div class="flex justify-between">
                                    <div>
                                        <h3>Optimize Database</h3>
                                        <p class="text-sm text-gray-600">Improve performance</p>
                                    </div>
                                    <button class="px-4 py-2 border rounded-lg">
                                        Optimize
                                    </button>
                                </div>
                            </div>

                            <div class="p-4 border rounded-lg">
                                <label class="flex items-center space-x-3">
                                    <input type="checkbox" checked>
                                    <div>
                                        <div>Monthly Backups</div>
                                    </div>
                                </label>
                            </div>

                            <div class="mt-6 bg-red-50 p-6 rounded-lg border">
                                <h3 class="text-red-800">Danger Zone</h3>
                                <p class="text-sm text-red-700">Irreversible actions</p>
                                <button class="mt-3 px-4 py-2 bg-red-600 text-white rounded-lg">
                                    Clear Archive
                                </button>
                            </div>

                        </div>

                        {{-- NOTIFICATIONS --}}
                        <div id="notifications" class="tab-panel bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6">Notifications</h2>

                            <div class="space-y-4">

                                <div class="p-4 border rounded-lg">
                                    <label class="flex justify-between">
                                        <div>Email Notifications</div>
                                        <input type="checkbox" checked
                                            onchange="toggleSetting('emailNotifications', this.checked)">
                                    </label>
                                </div>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex justify-between">
                                        <div>System Alerts</div>
                                        <input type="checkbox" checked
                                            onchange="toggleSetting('systemAlerts', this.checked)">
                                    </label>
                                </div>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex justify-between">
                                        <div>Weekly Reports</div>
                                        <input type="checkbox" onchange="toggleSetting('weeklyReports', this.checked)">
                                    </label>
                                </div>

                            </div>
                        </div>

                        {{-- SECURITY --}}
                        <div id="security" class="tab-panel bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6">Security</h2>

                            <div class="space-y-6">

                                <select class="w-full border rounded-lg p-2">
                                    <option selected>8+ chars + special</option>
                                    <option>12+ chars</option>
                                </select>

                                <select class="w-full border rounded-lg p-2">
                                    <option>1 hour</option>
                                    <option selected>2 hours</option>
                                    <option>4 hours</option>
                                </select>

                                <div class="p-4 border rounded-lg">
                                    <label class="flex items-center space-x-3">
                                        <input type="checkbox" checked>
                                        <div>2FA Required</div>
                                    </label>
                                </div>

                            </div>
                        </div>

                        {{-- REGIONAL --}}
                        <div id="regional" class="tab-panel bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6">Regional</h2>

                            <div class="space-y-4">

                                <select class="w-full border p-2 rounded-lg">
                                    <option>English</option>
                                    <option>Filipino</option>
                                </select>

                                <select class="w-full border p-2 rounded-lg">
                                    <option>Asia/Manila</option>
                                </select>

                                <input class="w-full border p-2 rounded-lg" value="Manila Division">

                            </div>
                        </div>

                        {{-- EMAIL --}}
                        <div id="email" class="tab-panel bg-white rounded-lg p-8 shadow-md">
                            <h2 class="text-xl mb-6">Email</h2>

                            <div class="space-y-4">

                                <input class="w-full border p-2 rounded-lg" value="smtp.gmail.com">

                                <div class="grid grid-cols-2 gap-4">
                                    <input class="border p-2 rounded-lg" value="587">
                                    <select class="border p-2 rounded-lg">
                                        <option selected>TLS</option>
                                    </select>
                                </div>

                                <input class="w-full border p-2 rounded-lg" value="noreply@chronica.edu.ph">

                                <input class="w-full border p-2 rounded-lg" value="Chronica System">

                            </div>

                        </div>

                    </div>
                </div>
            </main>
        </div>
    </div>
    <script>
        let notificationSettings = {
            emailNotifications: true,
            systemAlerts: true,
            weeklyReports: false,
        };

        function switchTab(tab) {
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            document.getElementById(tab).classList.add('active');
        }

        function toggleSetting(key, value) {
            notificationSettings[key] = value;
        }
    </script>

@endsection

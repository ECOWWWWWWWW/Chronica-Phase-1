@extends('layouts.app')

@section('content')
    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">



        <!-- Dashboard Content -->
        <main class="flex-1 overflow-y-auto p-8">

            <!-- Welcome Section -->
            <div class="mb-8">
                <h1 class="text-3xl text-gray-900 mb-2">
                    @if (auth()->user()->gender === 'male')
                        Good morning, Mr. {{ auth()->user()->name }}
                    @elseif (auth()->user()->gender === 'female')
                        Good morning, Ma'am {{ auth()->user()->name }}
                    @endif
                </h1>
                <p class="text-gray-600">
                    Here's your lesson planning overview for today.
                </p>
            </div>

            <!-- Status Cards -->
            <div class="grid grid-cols-4 gap-6 mb-8">

                <!-- Pending -->
                <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <div class="flex justify-between mb-4">
                        <div class="p-3 rounded-lg bg-amber-100">
                            <i data-lucide="file-clock" class="w-6 h-6 text-amber-500"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl text-gray-900">3</div>
                            <div class="text-sm text-gray-600">Pending</div>
                        </div>
                    </div>
                    <div class="text-xs text-amber-500 flex items-center">
                        <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                        +2 this week
                    </div>
                </div>

                <!-- Submitted -->
                <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <div class="flex justify-between mb-4">
                        <div class="p-3 rounded-lg bg-blue-100">
                            <i data-lucide="file-check" class="w-6 h-6 text-blue-600"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl text-gray-900">12</div>
                            <div class="text-sm text-gray-600">Submitted</div>
                        </div>
                    </div>
                    <div class="text-xs text-blue-600 flex items-center">
                        <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                        +5 this week
                    </div>
                </div>

                <!-- Approved -->
                <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <div class="flex justify-between mb-4">
                        <div class="p-3 rounded-lg bg-green-100">
                            <i data-lucide="check-circle-2" class="w-6 h-6 text-green-600"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl text-gray-900">45</div>
                            <div class="text-sm text-gray-600">Approved</div>
                        </div>
                    </div>
                    <div class="text-xs text-green-600 flex items-center">
                        <i data-lucide="trending-up" class="w-3 h-3 mr-1"></i>
                        +8 this week
                    </div>
                </div>

                <!-- Rejected -->
                <div class="bg-white rounded-lg p-6 shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
                    <div class="flex justify-between mb-4">
                        <div class="p-3 rounded-lg bg-red-100">
                            <i data-lucide="file-x" class="w-6 h-6 text-red-600"></i>
                        </div>
                        <div class="text-right">
                            <div class="text-3xl text-gray-900">2</div>
                            <div class="text-sm text-gray-600">Revision Needed</div>
                        </div>
                    </div>
                    <div class="text-xs text-red-600">
                        Review required
                    </div>
                </div>

            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-3 gap-8">

                <!-- Recent Activity -->
                <div class="col-span-2 bg-white rounded-lg p-6 shadow-md">
                    <h2 class="text-xl text-gray-900 mb-4">Recent Activity</h2>

                    <div class="space-y-4">

                        <div class="flex justify-between p-4 border rounded-lg hover:bg-blue-50">
                            <div class="flex items-center space-x-4">
                                <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                <div>
                                    <div class="text-sm text-gray-900">Lesson Approved</div>
                                    <div class="text-sm text-gray-600">Mathematics - Grade 10</div>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">2026-02-17</div>
                        </div>

                        <div class="flex justify-between p-4 border rounded-lg hover:bg-blue-50">
                            <div class="flex items-center space-x-4">
                                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                                <div>
                                    <div class="text-sm text-gray-900">Lesson Submitted</div>
                                    <div class="text-sm text-gray-600">Science - Grade 9</div>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500">2026-02-16</div>
                        </div>

                    </div>
                </div>

                <!-- Right Side -->
                <div class="space-y-6">

                    <!-- Quick Actions -->
                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <h3 class="text-lg text-gray-900 mb-4">Quick Actions</h3>

                        <a href="/lesson"
                            class="w-full flex items-center justify-center space-x-2 py-3 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            <span>Create New Lesson</span>
                        </a>
                    </div>

                    <!-- Stats -->
                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <h3 class="text-lg text-gray-900 mb-4">This Month</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Lessons Created</span>
                                <span class="text-gray-900">24</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Approval Rate</span>
                                <span class="text-green-600">96%</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-sm text-gray-600">Avg. Review Time</span>
                                <span class="text-gray-900">2.3 days</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>
    </div>

    <!-- ✅ Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
@endsection

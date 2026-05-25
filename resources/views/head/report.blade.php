@extends('layouts.app')

@section('content')
    @php
        $monthlyData = collect($monthlyData ?? []);
        $statusDistribution = collect($statusDistribution ?? []);
        $departmentPerformance = collect($departmentPerformance ?? []);
        $quarterData = collect($quarterData ?? []);

        $dateRange = request('date_range', $dateRange ?? 'this-year');
        $reportType = request('report_type', $reportType ?? 'overview');
    @endphp

    <div class="flex min-h-screen" style="background-color: #F3F4F6;">

        <div class="flex-1 flex flex-col">

            <main class="p-8">

                {{-- Header --}}
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-3xl mb-2" style="color: #111827;">
                                Reports & Analytics
                            </h1>

                            <p class="text-gray-600">
                                Comprehensive insights and data analysis
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Filters --}}
                <div class="bg-white rounded-lg p-4 shadow-md mb-8">
                    <form method="GET" action="{{ url()->current() }}">
                        <div class="flex items-center justify-between">

                            <div class="flex items-center space-x-4">

                                {{-- Filter Icon --}}
                                <svg class="w-5 h-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                                </svg>

                                <select name="report_type" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="overview" {{ $reportType === 'overview' ? 'selected' : '' }}>Overview
                                        Report</option>
                                    <option value="teacher" {{ $reportType === 'teacher' ? 'selected' : '' }}>Teacher
                                        Performance</option>
                                    <option value="department" {{ $reportType === 'department' ? 'selected' : '' }}>
                                        Department Analysis</option>
                                    <option value="subject" {{ $reportType === 'subject' ? 'selected' : '' }}>Subject
                                        Distribution</option>
                                </select>

                                <select name="date_range" onchange="this.form.submit()"
                                    class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="this-week" {{ $dateRange === 'this-week' ? 'selected' : '' }}>This Week
                                    </option>
                                    <option value="this-month" {{ $dateRange === 'this-month' ? 'selected' : '' }}>This
                                        Month</option>
                                    <option value="this-quarter" {{ $dateRange === 'this-quarter' ? 'selected' : '' }}>This
                                        Quarter</option>
                                    <option value="this-year" {{ $dateRange === 'this-year' ? 'selected' : '' }}>This School
                                        Year</option>
                                    <option value="custom" {{ $dateRange === 'custom' ? 'selected' : '' }}>Custom Range
                                    </option>
                                </select>

                            </div>

                            <div class="flex items-center space-x-2 text-sm text-gray-600">

                                {{-- Calendar Icon --}}
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>

                                <span>School Year {{ $schoolYearLabel ?? 'N/A' }}</span>
                            </div>

                        </div>
                    </form>
                </div>

                {{-- Summary Cards --}}
                <div class="grid grid-cols-4 gap-6 mb-8">

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Total Submissions
                        </div>

                        <div class="text-3xl mb-2" style="color: #111827;">
                            {{ $totalSubmissions ?? 0 }}
                        </div>

                        <div class="flex items-center text-xs text-green-600">

                            {{-- TrendingUp Icon --}}
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>

                            <span>Based on selected range</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Approval Rate
                        </div>

                        <div class="text-3xl mb-2 text-green-600">
                            {{ $approvalRate ?? 0 }}%
                        </div>

                        <div class="flex items-center text-xs text-green-600">

                            {{-- TrendingUp Icon --}}
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>

                            <span>Approved vs reviewed lessons</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Avg. Review Time
                        </div>

                        <div class="text-3xl mb-2" style="color: #111827;">
                            {{ $averageReviewTime ?? 0 }}h
                        </div>

                        <div class="flex items-center text-xs text-green-600">

                            {{-- TrendingUp Icon --}}
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                                <polyline points="17 6 23 6 23 12"></polyline>
                            </svg>
                            <span>Average approval duration</span>
                        </div>
                    </div>

                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <div class="text-sm text-gray-600 mb-2">
                            Active Teachers
                        </div>

                        <div class="text-3xl mb-2" style="color: #111827;">
                            {{ $activeTeachers ?? 0 }}
                        </div>
                        <div class="text-xs text-gray-600">
                            {{ $participationRate ?? 0 }}% participation, {{ $totalTeachers ?? 0 }} total teachers
                        </div>
                    </div>

                </div>

                {{-- Charts Section --}}
                <div class="grid grid-cols-3 gap-6 mb-8">

                    {{-- Monthly Trend --}}
                    <div class="col-span-2 bg-white rounded-lg p-6 shadow-md">
                        <h3 class="text-lg mb-6" style="color: #111827;">
                            Monthly Submission Trends
                        </h3>

                        <div style="height: 300px;">
                            <canvas id="monthlyTrendChart"></canvas>
                        </div>
                    </div>

                    {{-- Status Distribution --}}
                    <div class="bg-white rounded-lg p-6 shadow-md">
                        <h3 class="text-lg mb-6" style="color: #111827;">
                            Status Distribution
                        </h3>

                        <div style="height: 300px;">
                            <canvas id="statusDistributionChart"></canvas>
                        </div>

                        <div class="mt-4 space-y-2">
                            @foreach ($statusDistribution as $item)
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-3 h-3 rounded-full"
                                            style="background-color: {{ $item['color'] }};"></div>

                                        <span class="text-gray-700">
                                            {{ $item['name'] }}
                                        </span>
                                    </div>

                                    <span style="color: #111827;">
                                        {{ $item['value'] }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                {{-- Department Performance --}}
                <div class="bg-white rounded-lg p-6 shadow-md mb-8">
                    <h3 class="text-lg mb-6" style="color: #111827;">
                        Department Performance Analysis
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="w-full">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="text-left py-4 px-6 text-sm text-gray-600">Department</th>
                                    <th class="text-center py-4 px-6 text-sm text-gray-600">Total Submitted</th>
                                    <th class="text-center py-4 px-6 text-sm text-gray-600">Approved</th>
                                    <th class="text-center py-4 px-6 text-sm text-gray-600">Approval Rate</th>
                                    <th class="text-left py-4 px-6 text-sm text-gray-600">Performance</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($departmentPerformance as $dept)
                                    @php
                                        $rate = $dept['rate'];
                                        $barColor = $rate >= 95 ? '#10B981' : ($rate >= 90 ? '#F59E0B' : '#DC2626');
                                    @endphp

                                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">

                                        <td class="py-4 px-6">
                                            <span class="text-sm" style="color: #111827;">
                                                {{ $dept['department'] }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-6 text-center">
                                            <span class="text-sm" style="color: #111827;">
                                                {{ $dept['submitted'] }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-6 text-center">
                                            <span class="text-sm text-green-600">
                                                {{ $dept['approved'] }}
                                            </span>
                                        </td>

                                        <td class="py-4 px-6 text-center">
                                            <span class="text-sm" style="color: #111827;">
                                                {{ $dept['rate'] }}%
                                            </span>
                                        </td>

                                        <td class="py-4 px-6">
                                            <div class="flex items-center space-x-3">
                                                <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden">
                                                    <div class="h-full rounded-full"
                                                        style="width: {{ $dept['rate'] }}%; background-color: {{ $barColor }};">
                                                    </div>
                                                </div>

                                                <span class="text-xs text-gray-600 w-12">
                                                    {{ $dept['rate'] }}%
                                                </span>
                                            </div>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 px-6 text-center text-gray-500">
                                            No department data found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>

                {{-- Quarterly Summary --}}
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg mb-6" style="color: #111827;">
                        Quarterly Summary
                    </h3>

                    <div class="grid grid-cols-3 gap-6">
                        @forelse($quarterData as $index => $quarter)
                            @php
                                $completionRate =
                                    $quarter['total'] > 0 ? round(($quarter['approved'] / $quarter['total']) * 100) : 0;
                            @endphp

                            <div class="p-6 rounded-lg border border-gray-200">

                                <div class="flex items-center justify-between mb-4">
                                    <h4 class="text-base" style="color: #111827;">
                                        {{ $quarter['quarter'] }}
                                    </h4>
                                </div>

                                <div class="space-y-3">

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">
                                            Total Submissions
                                        </span>

                                        <span class="text-sm" style="color: #111827;">
                                            {{ $quarter['total'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">
                                            Approved
                                        </span>

                                        <span class="text-sm text-green-600">
                                            {{ $quarter['approved'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">
                                            Avg. Review Time
                                        </span>

                                        <span class="text-sm" style="color: #111827;">
                                            {{ $quarter['avgTime'] }}
                                        </span>
                                    </div>

                                    <div class="pt-3 border-t border-gray-200">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">
                                                Completion Rate
                                            </span>

                                            <span class="text-sm" style="color: #111827;">
                                                {{ $completionRate }}%
                                            </span>
                                        </div>
                                    </div>

                                </div>

                            </div>
                        @empty
                            <div class="col-span-3 py-10 text-center text-gray-500">
                                No quarterly data found.
                            </div>
                        @endforelse
                    </div>
                </div>

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const monthlyData = @json($monthlyData->values());
        const statusDistribution = @json($statusDistribution->values());

        const monthlyTrendCtx = document.getElementById('monthlyTrendChart');

        new Chart(monthlyTrendCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => item.month),
                datasets: [{
                        label: 'Submitted',
                        data: monthlyData.map(item => item.submitted),
                        borderColor: '#2563EB',
                        backgroundColor: '#2563EB',
                        borderWidth: 3,
                        tension: 0.4
                    },
                    {
                        label: 'Approved',
                        data: monthlyData.map(item => item.approved),
                        borderColor: '#10B981',
                        backgroundColor: '#10B981',
                        borderWidth: 3,
                        tension: 0.4
                    },
                    {
                        label: 'For Revision',
                        data: monthlyData.map(item => item.revised),
                        borderColor: '#DC2626',
                        backgroundColor: '#DC2626',
                        borderWidth: 2,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true
                    },
                    tooltip: {
                        enabled: true
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: '#E5E7EB'
                        },
                        ticks: {
                            color: '#6B7280'
                        }
                    },
                    y: {
                        grid: {
                            color: '#E5E7EB'
                        },
                        ticks: {
                            color: '#6B7280'
                        },
                        beginAtZero: true
                    }
                }
            }
        });

        const statusCtx = document.getElementById('statusDistributionChart');

        new Chart(statusCtx, {
            type: 'pie',
            data: {
                labels: statusDistribution.map(item => item.name),
                datasets: [{
                    data: statusDistribution.map(item => item.value),
                    backgroundColor: statusDistribution.map(item => item.color),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });
    </script>
@endsection

@extends('layouts.app')

@section('content')

@php
    /*
        Expected from controller:

        $monthlyData = [
            ['id' => 'sep', 'month' => 'Sep', 'submitted' => 45, 'approved' => 42, 'revised' => 3],
        ];

        $statusDistribution = [
            ['id' => 'approved', 'name' => 'Approved', 'value' => 302, 'color' => '#10B981'],
        ];

        $departmentPerformance = [
            ['id' => 'english', 'department' => 'English', 'submitted' => 68, 'approved' => 65, 'rate' => 96],
        ];

        $quarterData = [
            ['id' => 'q1', 'quarter' => 'Q1', 'total' => 135, 'approved' => 128, 'avgTime' => '2.1h'],
        ];
    */

    $monthlyData = collect($monthlyData ?? [
        ['id' => 'sep', 'month' => 'Sep', 'submitted' => 45, 'approved' => 42, 'revised' => 3],
        ['id' => 'oct', 'month' => 'Oct', 'submitted' => 52, 'approved' => 48, 'revised' => 4],
        ['id' => 'nov', 'month' => 'Nov', 'submitted' => 48, 'approved' => 45, 'revised' => 3],
        ['id' => 'dec', 'month' => 'Dec', 'submitted' => 38, 'approved' => 36, 'revised' => 2],
        ['id' => 'jan', 'month' => 'Jan', 'submitted' => 55, 'approved' => 52, 'revised' => 3],
        ['id' => 'feb', 'month' => 'Feb', 'submitted' => 60, 'approved' => 57, 'revised' => 3],
        ['id' => 'mar', 'month' => 'Mar', 'submitted' => 65, 'approved' => 62, 'revised' => 3],
    ]);

    $statusDistribution = collect($statusDistribution ?? [
        ['id' => 'approved', 'name' => 'Approved', 'value' => 302, 'color' => '#10B981'],
        ['id' => 'pending', 'name' => 'Pending', 'value' => 18, 'color' => '#F59E0B'],
        ['id' => 'revision', 'name' => 'For Revision', 'value' => 21, 'color' => '#DC2626'],
    ]);

    $departmentPerformance = collect($departmentPerformance ?? [
        ['id' => 'english', 'department' => 'English', 'submitted' => 68, 'approved' => 65, 'rate' => 96],
        ['id' => 'math', 'department' => 'Mathematics', 'submitted' => 72, 'approved' => 68, 'rate' => 94],
        ['id' => 'science', 'department' => 'Science', 'submitted' => 65, 'approved' => 60, 'rate' => 92],
        ['id' => 'filipino', 'department' => 'Filipino', 'submitted' => 58, 'approved' => 55, 'rate' => 95],
        ['id' => 'ap', 'department' => 'AP', 'submitted' => 48, 'approved' => 44, 'rate' => 92],
    ]);

    $quarterData = collect($quarterData ?? [
        ['id' => 'q1', 'quarter' => 'Q1', 'total' => 135, 'approved' => 128, 'avgTime' => '2.1h'],
        ['id' => 'q2', 'quarter' => 'Q2', 'total' => 143, 'approved' => 136, 'avgTime' => '2.3h'],
        ['id' => 'q3', 'quarter' => 'Q3', 'total' => 63, 'approved' => 38, 'avgTime' => '2.2h'],
    ]);

    $dateRange = request('date_range', 'this-year');
    $reportType = request('report_type', 'overview');
@endphp

<div class="flex h-screen" style="background-color: #F3F4F6;">

    <div class="flex-1 flex flex-col overflow-hidden">

        <main class="flex-1 overflow-y-auto p-8">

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
                            <svg class="w-5 h-5 text-gray-600"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon>
                            </svg>

                            <select
                                name="report_type"
                                onchange="this.form.submit()"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="overview" {{ $reportType === 'overview' ? 'selected' : '' }}>Overview Report</option>
                                <option value="teacher" {{ $reportType === 'teacher' ? 'selected' : '' }}>Teacher Performance</option>
                                <option value="department" {{ $reportType === 'department' ? 'selected' : '' }}>Department Analysis</option>
                                <option value="subject" {{ $reportType === 'subject' ? 'selected' : '' }}>Subject Distribution</option>
                            </select>

                            <select
                                name="date_range"
                                onchange="this.form.submit()"
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="this-week" {{ $dateRange === 'this-week' ? 'selected' : '' }}>This Week</option>
                                <option value="this-month" {{ $dateRange === 'this-month' ? 'selected' : '' }}>This Month</option>
                                <option value="this-quarter" {{ $dateRange === 'this-quarter' ? 'selected' : '' }}>This Quarter</option>
                                <option value="this-year" {{ $dateRange === 'this-year' ? 'selected' : '' }}>This School Year</option>
                                <option value="custom" {{ $dateRange === 'custom' ? 'selected' : '' }}>Custom Range</option>
                            </select>

                        </div>

                        <div class="flex items-center space-x-2 text-sm text-gray-600">

                            {{-- Calendar Icon --}}
                            <svg class="w-4 h-4"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>

                            <span>School Year 2025-2026</span>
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
                        341
                    </div>

                    <div class="flex items-center text-xs text-green-600">

                        {{-- TrendingUp Icon --}}
                        <svg class="w-4 h-4 mr-1"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>

                        <span>+18% vs last year</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Approval Rate
                    </div>

                    <div class="text-3xl mb-2 text-green-600">
                        93.8%
                    </div>

                    <div class="flex items-center text-xs text-green-600">

                        {{-- TrendingUp Icon --}}
                        <svg class="w-4 h-4 mr-1"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>

                        <span>+2.1% vs last year</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Avg. Review Time
                    </div>

                    <div class="text-3xl mb-2" style="color: #111827;">
                        2.2h
                    </div>

                    <div class="flex items-center text-xs text-green-600">

                        {{-- TrendingUp Icon --}}
                        <svg class="w-4 h-4 mr-1"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="2">
                            <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                            <polyline points="17 6 23 6 23 12"></polyline>
                        </svg>

                        <span>15 min faster</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">
                        Active Teachers
                    </div>

                    <div class="text-3xl mb-2" style="color: #111827;">
                        20
                    </div>

                    <div class="text-xs text-gray-600">
                        100% participation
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
                        @foreach($statusDistribution as $item)
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 rounded-full" style="background-color: {{ $item['color'] }};"></div>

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
                            @foreach($departmentPerformance as $dept)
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
                                                <div
                                                    class="h-full rounded-full"
                                                    style="width: {{ $dept['rate'] }}%; background-color: {{ $barColor }};"
                                                ></div>
                                            </div>

                                            <span class="text-xs text-gray-600 w-12">
                                                {{ $dept['rate'] }}%
                                            </span>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach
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
                    @foreach($quarterData as $index => $quarter)
                        @php
                            $completionRate = $quarter['total'] > 0
                                ? round(($quarter['approved'] / $quarter['total']) * 100)
                                : 0;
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
                    @endforeach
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
            datasets: [
                {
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
            datasets: [
                {
                    data: statusDistribution.map(item => item.value),
                    backgroundColor: statusDistribution.map(item => item.color),
                    borderWidth: 0
                }
            ]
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
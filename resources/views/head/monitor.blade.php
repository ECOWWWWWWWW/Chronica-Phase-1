@extends('layouts.app')

@php
    $getInitials = function ($name) {
        return collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->join('');
    };

    $weeklySubmissions = collect($weeklySubmissions ?? []);
    $teacherActivity = collect($teacherActivity ?? []);
    $subjectDistribution = collect($subjectDistribution ?? []);

    $topPerformer = $topPerformer ?? null;
    $mostActive = $mostActive ?? null;
    $needsAttention = $needsAttention ?? null;
@endphp

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl mb-2" style="color: #111827;">
            Teacher Monitoring
        </h1>

        <p class="text-gray-600">
            Track teacher activity and lesson plan submissions
        </p>
    </div>

    {{-- Weekly Submission Policy --}}
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-5 mb-8">
        <div class="flex items-start space-x-3">
            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                <i data-lucide="info" class="w-5 h-5 text-blue-600"></i>
            </div>

            <div>
                <h2 class="text-base font-medium text-blue-900 mb-1">
                    Weekly Submission Policy
                </h2>

                <p class="text-sm text-blue-700">
                    Current School Year:
                    <strong>{{ $settings['schoolYear'] ?? '2025-2026' }}</strong>.
                    Teachers are expected to submit lesson plans every
                    <strong>{{ $settings['weeklySubmissionDeadline'] ?? 'Friday, 11:59 PM' }}</strong>.
                </p>
            </div>
        </div>
    </div>

    {{-- Weekly Compliance Summary --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-green-600">
            <div class="text-sm text-gray-600 mb-2">On Time</div>
            <div class="text-3xl text-green-600">
                {{ $onTimeCount ?? 0 }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                Submitted before deadline
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-red-600">
            <div class="text-sm text-gray-600 mb-2">Late</div>
            <div class="text-3xl text-red-600">
                {{ $lateCount ?? 0 }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                Submitted after deadline
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-amber-500">
            <div class="text-sm text-gray-600 mb-2">Pending Submission</div>
            <div class="text-3xl text-amber-600">
                {{ $pendingSubmissionCount ?? 0 }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                Deadline not yet passed
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-gray-500">
            <div class="text-sm text-gray-600 mb-2">Missing</div>
            <div class="text-3xl text-gray-900">
                {{ $missingCount ?? 0 }}
            </div>
            <div class="text-xs text-gray-500 mt-1">
                No submission after deadline
            </div>
        </div>

    </div>

    {{-- Key Metrics --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm text-gray-600">Total Submissions</div>

                {{-- TrendingUp Icon --}}
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline>
                    <polyline points="17 6 23 6 23 12"></polyline>
                </svg>
            </div>

            <div class="text-3xl mb-1" style="color: #111827;">
                {{ $totalSubmissions ?? 0 }}
            </div>

            <div class="text-xs {{ ($submissionGrowth ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ ($submissionGrowth ?? 0) >= 0 ? '+' : '' }}{{ $submissionGrowth ?? 0 }}% from last week
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm text-gray-600">Approval Rate</div>

                {{-- CheckCircle2 Icon --}}
                <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M9 12l2 2 4-4"></path>
                </svg>
            </div>

            <div class="text-3xl mb-1 text-green-600">
                {{ $approvalRate ?? 0 }}%
            </div>

            <div class="text-xs {{ ($approvalRateChange ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ ($approvalRateChange ?? 0) >= 0 ? '+' : '' }}{{ $approvalRateChange ?? 0 }}% from last week
            </div>

        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm text-gray-600">Avg. Review Time</div>

                {{-- Clock Icon --}}
                <svg class="w-5 h-5" style="color: #2563EB;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <polyline points="12 6 12 12 16 14"></polyline>
                </svg>
            </div>

            <div class="text-3xl mb-1" style="color: #111827;">
                {{ $averageReviewTime ?? 0 }}h
            </div>

            <div class="text-xs {{ ($averageReviewTimeChange ?? 0) <= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ ($averageReviewTimeChange ?? 0) >= 0 ? '+' : '' }}{{ $averageReviewTimeChange ?? 0 }}h from
                last week
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm text-gray-600">Active Teachers</div>

                {{-- FileText Icon --}}
                <svg class="w-5 h-5" style="color: #2563EB;" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                    <line x1="10" y1="9" x2="8" y2="9"></line>
                </svg>
            </div>

            <div class="text-3xl mb-1" style="color: #111827;">
                {{ $activeTeachers ?? 0 }}
            </div>

            <div class="text-xs text-gray-600">
                of {{ $totalTeachers ?? 0 }} total
            </div>
        </div>

    </div>

    {{-- Charts Row --}}
    <div class="grid grid-cols-2 gap-6 mb-8">

        {{-- Weekly Submissions Chart --}}
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg mb-6" style="color: #111827;">
                Weekly Submission Trends
            </h3>

            <div style="height: 300px;">
                <canvas id="weeklySubmissionsChart"></canvas>
            </div>
        </div>

        {{-- Subject Distribution Chart --}}
        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg mb-6" style="color: #111827;">
                Submissions by Subject
            </h3>

            <div style="height: 300px;">
                <canvas id="subjectDistributionChart"></canvas>
            </div>
        </div>

    </div>

    {{-- Teacher Activity Table --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">

        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg" style="color: #111827;">
                Teacher Activity Overview
            </h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left py-4 px-6 text-sm text-gray-600">Teacher</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Teaching Level</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Weekly Compliance</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Total Submitted</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Approved</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Pending</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Approval Rate</th>
                        <th class="text-center py-4 px-6 text-sm text-gray-600">Performance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teacherActivity as $teacher)
                        @php
                            $rate = $teacher['approvalRate'];
                            $barColor = $rate >= 85 ? '#10B981' : ($rate >= 50 ? '#F59E0B' : '#DC2626');
                        @endphp

                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">

                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white text-sm"
                                        style="background-color: #2563EB;">
                                        {{ $getInitials($teacher['name']) }}
                                    </div>

                                    <span class="text-sm" style="color: #111827;">
                                        {{ $teacher['name'] }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="px-3 py-1 rounded-full text-xs bg-blue-100 text-blue-700">
                                    {{ $teacher['teachingLevel'] }}
                                </span>
                            </td>

                            <td class="py-4 px-6 text-center">
                                @php
                                    $color = $teacher['weeklyComplianceColor'] ?? 'gray';

                                    $classes = match ($color) {
                                        'green' => 'bg-green-100 text-green-700',
                                        'red' => 'bg-red-100 text-red-700',
                                        'amber' => 'bg-amber-100 text-amber-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp

                                <div class="flex flex-col items-center space-y-1">
                                    <span class="px-3 py-1 rounded-full text-xs {{ $classes }}">
                                        {{ $teacher['weeklyCompliance'] ?? 'N/A' }}
                                    </span>

                                    @if (!empty($teacher['firstSubmittedThisWeek']))
                                        <span class="text-xs text-gray-500">
                                            {{ $teacher['firstSubmittedThisWeek'] }}
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="text-sm" style="color: #111827;">
                                    {{ $teacher['submitted'] }}
                                </span>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="flex items-center justify-center space-x-1">

                                    {{-- CheckCircle2 Icon --}}
                                    <svg class="w-4 h-4 text-green-600" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <path d="M9 12l2 2 4-4"></path>
                                    </svg>

                                    <span class="text-sm text-green-600">
                                        {{ $teacher['approved'] }}
                                    </span>
                                </span>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="flex items-center justify-center space-x-1">

                                    {{-- Clock Icon --}}
                                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"></circle>
                                        <polyline points="12 6 12 12 16 14"></polyline>
                                    </svg>

                                    <span class="text-sm text-amber-600">
                                        {{ $teacher['pending'] }}
                                    </span>
                                </span>
                            </td>

                            <td class="py-4 px-6 text-center">
                                <span class="text-sm" style="color: #111827;">
                                    {{ $teacher['approvalRate'] }}%
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center">
                                    <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full transition-all"
                                            style="width: {{ $teacher['approvalRate'] }}%; background-color: {{ $barColor }};">
                                        </div>
                                    </div>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 px-6 text-center text-gray-500">
                                No teacher activity found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>

    {{-- Additional Insights --}}
    <div class="grid grid-cols-3 gap-6 pb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <h4 class="text-sm mb-4 text-gray-600">
                Top Performer
            </h4>

            <div class="flex items-center space-x-3 mb-2">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white"
                    style="background-color: #10B981;">
                    {{ $getInitials($topPerformer['name'] ?? 'N A') }}
                </div>

                <div>
                    <div class="text-base" style="color: #111827;">
                        {{ $topPerformer['name'] ?? 'N/A' }}
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $topPerformer['approvalRate'] ?? 0 }}% approval rate
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <h4 class="text-sm mb-4 text-gray-600">
                Most Active
            </h4>

            <div class="flex items-center space-x-3 mb-2">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white"
                    style="background-color: #2563EB;">
                    {{ $getInitials($mostActive['name'] ?? 'N A') }}
                </div>

                <div>
                    <div class="text-base" style="color: #111827;">
                        {{ $mostActive['name'] ?? 'N/A' }}
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $mostActive['submitted'] ?? 0 }} submissions
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <h4 class="text-sm mb-4 text-gray-600">
                Needs Attention
            </h4>

            <div class="flex items-center space-x-3 mb-2">
                <div class="w-12 h-12 rounded-full flex items-center justify-center text-white"
                    style="background-color: #F59E0B;">
                    {{ $getInitials($needsAttention['name'] ?? 'N A') }}
                </div>

                <div>
                    <div class="text-base" style="color: #111827;">
                        {{ $needsAttention['name'] ?? 'N/A' }}
                    </div>

                    <div class="text-sm text-gray-600">
                        {{ $needsAttention['approvalRate'] ?? 0 }}% approval rate
                    </div>
                </div>
            </div>
        </div>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const weeklySubmissions = @json(collect($weeklySubmissions ?? [])->values());
        const subjectDistribution = @json(collect($subjectDistribution ?? [])->values());

        const weeklyCtx = document.getElementById('weeklySubmissionsChart');

        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: weeklySubmissions.map(item => item.day),
                datasets: [{
                        label: 'Submitted',
                        data: weeklySubmissions.map(item => item.submitted),
                        borderColor: '#2563EB',
                        backgroundColor: '#2563EB',
                        borderWidth: 2,
                        tension: 0.4
                    },
                    {
                        label: 'Approved',
                        data: weeklySubmissions.map(item => item.approved),
                        borderColor: '#10B981',
                        backgroundColor: '#10B981',
                        borderWidth: 2,
                        tension: 0.4
                    },
                    {
                        label: 'For Revision',
                        data: weeklySubmissions.map(item => item.revised),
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

        const subjectCtx = document.getElementById('subjectDistributionChart');

        new Chart(subjectCtx, {
            type: 'bar',
            data: {
                labels: subjectDistribution.map(item => item.subject),
                datasets: [{
                    label: 'Count',
                    data: subjectDistribution.map(item => item.count),
                    backgroundColor: '#2563EB',
                    borderRadius: 8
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
    </script>
@endsection

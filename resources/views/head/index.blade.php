@extends('layouts.app')

@section('content')
    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl mb-2" style="color: #111827;">
            School Head Dashboard
        </h1>
        <p class="text-gray-600">
            Monitor submissions and approve lesson plans
        </p>
    </div>

    {{-- School Year and Weekly Deadline --}}
    <div class="grid grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-blue-600">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-600 mb-1">
                        Current School Year
                    </div>

                    <div class="text-2xl text-gray-900">
                        {{ $settings['schoolYear'] ?? '2025-2026' }}
                    </div>
                </div>

                <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="calendar-days" class="w-6 h-6 text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md border-l-4 border-green-600">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-sm text-gray-600 mb-1">
                        Weekly Submission Deadline
                    </div>

                    <div class="text-2xl text-gray-900">
                        {{ $settings['weeklySubmissionDeadline'] ?? 'Friday, 11:59 PM' }}
                    </div>

                    <div class="text-xs text-green-600 mt-1">
                        Teacher lesson plans should be submitted before this deadline.
                    </div>
                </div>

                <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center">
                    <i data-lucide="calendar-clock" class="w-6 h-6 text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Overview Cards --}}
    <div class="grid grid-cols-4 gap-6 mb-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Total Submissions</div>
            <div class="text-3xl mb-1" style="color: #111827;">{{ $totalSubmissions ?? 0 }}</div>
            <div class="text-xs {{ ($submissionGrowth ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                {{ ($submissionGrowth ?? 0) >= 0 ? '+' : '' }}{{ $submissionGrowth ?? 0 }}% from last month
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Pending Review</div>
            <div class="text-3xl mb-1" style="color: #F59E0B;">{{ $pendingReview ?? 0 }}</div>
            <div class="text-xs text-amber-600">Requires attention</div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Approval Rate</div>
            <div class="text-3xl mb-1" style="color: #10B981;">{{ $approvalRate ?? 0 }}%</div>
            <div class="text-xs text-green-600">Above target</div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <div class="text-sm text-gray-600 mb-2">Participating Teachers</div>
            <div class="text-3xl mb-1" style="color: #111827;">{{ $participatingTeachers ?? 0 }}</div>
            <div class="text-xs text-blue-600">
                of {{ $totalTeachers ?? 0 }} total teachers
            </div>
        </div>

    </div>

    {{-- Approval Queue --}}
    <div class="bg-white rounded-lg p-6 shadow-md mb-8">
        <h2 class="text-xl mb-4" style="color: #111827;">
            Approval Queue
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead>
                    <tr class="border-b border-gray-200">
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Teacher</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Teaching Level</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Subject</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Grade</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Date</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Status</th>
                        <th class="text-left py-3 px-4 text-sm text-gray-600">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($approvalQueue ?? [] as $item)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">

                            <td class="py-4 px-4 text-sm" style="color:#111827;">
                                {{ $item['teacher'] }}
                            </td>

                            <td class="py-4 px-4 text-sm">
                                <span class="px-3 py-1 rounded-full text-xs" style="background:#2563EB15; color:#2563EB;">
                                    {{ $item['teachingLevel'] }}
                                </span>
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ $item['subject'] }}
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ $item['grade'] }}
                            </td>

                            <td class="py-4 px-4 text-sm text-gray-700">
                                {{ $item['date'] }}
                            </td>

                            <td class="py-4 px-4 text-sm">
                                @php
                                    $status = $item['status'];
                                @endphp

                                @if ($status === 'approved')
                                    <span class="px-3 py-1 rounded-full text-sm"
                                        style="background:#10B98115; color:#10B981;">
                                        Approved
                                    </span>
                                @elseif($status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-sm"
                                        style="background:#F59E0B15; color:#F59E0B;">
                                        Pending
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-sm"
                                        style="background:#DC262615; color:#DC2626;">
                                        For Revision
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <a href="{{ url('/school-head/review/' . $item['id']) }}"
                                    class="inline-flex items-center justify-center space-x-2 px-4 py-2 rounded-lg text-sm transition-colors whitespace-nowrap"
                                    style="background:#2563EB15; color:#2563EB;"
                                    onmouseover="this.style.backgroundColor='#2563EB25'"
                                    onmouseout="this.style.backgroundColor='#2563EB15'">

                                    {{-- Eye icon --}}
                                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>

                                    <span>Review</span>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 px-4 text-center text-gray-500">
                                No pending lessons for review.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid grid-cols-2 gap-8">

        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg mb-4" style="color:#111827;">
                Monthly Submission Rate
            </h3>

            <div style="height: 320px;">
                <canvas id="monthlySubmissionChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-md">
            <h3 class="text-lg mb-4" style="color:#111827;">
                Teachers by Teaching Level
            </h3>

            <div style="height: 320px;">
                <canvas id="teachingLevelChart"></canvas>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const monthlyData = @json(collect($monthlyData ?? [])->values());
        const teachingLevelData = @json(collect($teachingLevelData ?? [])->values());

        const monthlyCtx = document.getElementById('monthlySubmissionChart');

        if (monthlyCtx) {
            new Chart(monthlyCtx, {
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
                            data: monthlyData.map(item => item.returned),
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
                            beginAtZero: true,
                            grid: {
                                color: '#E5E7EB'
                            },
                            ticks: {
                                color: '#6B7280',
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        const teachingLevelCtx = document.getElementById('teachingLevelChart');

        if (teachingLevelCtx) {
            new Chart(teachingLevelCtx, {
                type: 'pie',
                data: {
                    labels: teachingLevelData.map(item => item.label),
                    datasets: [{
                        data: teachingLevelData.map(item => item.value),
                        backgroundColor: ['#2563EB', '#10B981'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom'
                        },
                        tooltip: {
                            enabled: true
                        }
                    }
                }
            });
        }

        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

@extends('layouts.app')

@section('content')
<div class="flex h-screen" style="background-color: #F3F4F6;">


    <div class="flex-1 flex flex-col overflow-hidden">

    
        <main class="flex-1 overflow-y-auto p-8">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl mb-2" style="color: #111827;">
                    School Head Dashboard
                </h1>
                <p class="text-gray-600">
                    Monitor submissions and approve lesson plans
                </p>
            </div>

            {{-- Overview Cards --}}
            <div class="grid grid-cols-4 gap-6 mb-8">

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Total Submissions</div>
                    <div class="text-3xl mb-1" style="color: #111827;">280</div>
                    <div class="text-xs text-green-600">+12% from last month</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Pending Review</div>
                    <div class="text-3xl mb-1" style="color: #F59E0B;">8</div>
                    <div class="text-xs text-amber-600">Requires attention</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Approval Rate</div>
                    <div class="text-3xl mb-1" style="color: #10B981;">94%</div>
                    <div class="text-xs text-green-600">Above target</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Active Teachers</div>
                    <div class="text-3xl mb-1" style="color: #111827;">42</div>
                    <div class="text-xs text-blue-600">All departments</div>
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
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Subject</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Grade</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Date</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Status</th>
                                <th class="text-left py-3 px-4 text-sm text-gray-600">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($approvalQueue ?? []  as $approvalQueue)
                                <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">

                                    <td class="py-4 px-4 text-sm" style="color:#111827;">
                                        {{ $item['teacher'] }}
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

                                        @if($status === 'approved')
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

                                    <td class="py-4 px-4">
                                        <a href="{{ url('/school-head/review/' . $item['id']) }}"
                                           class="flex items-center space-x-2 px-4 py-2 rounded-lg text-sm transition-colors"
                                           style="background:#2563EB15; color:#2563EB;"
                                           onmouseover="this.style.backgroundColor='#2563EB25'"
                                           onmouseout="this.style.backgroundColor='#2563EB15'">

                                            {{-- Eye icon --}}
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z"/>
                                                <circle cx="12" cy="12" r="3"/>
                                            </svg>

                                            <span>Review</span>
                                        </a>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- NOTE: Charts --}}
            <div class="grid grid-cols-2 gap-8">

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg mb-4" style="color:#111827;">
                        Monthly Submission Rate
                    </h3>

                    <p class="text-gray-500 text-sm">
                        (Chart should be implemented using Chart.js in Blade)
                    </p>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <h3 class="text-lg mb-4" style="color:#111827;">
                        Department Compliance
                    </h3>

                    <p class="text-gray-500 text-sm">
                        (Pie chart should be implemented using Chart.js in Blade)
                    </p>
                </div>

            </div>

        </main>
    </div>
</div>
@endsection
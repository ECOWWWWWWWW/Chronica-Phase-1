@extends('layouts.app')

@section('content')
<div class="flex h-screen" style="background-color: #F3F4F6;">
    

    <div class="flex-1 flex flex-col overflow-hidden">
        

        <main class="flex-1 overflow-y-auto p-8">

            {{-- Header --}}
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl mb-2" style="color:#111827;">Notifications</h1>
                        <p class="text-gray-600">Stay updated with your lesson plan activities</p>
                    </div>

                    <button class="flex items-center space-x-2 px-4 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                        <span class="text-sm text-gray-700">Settings</span>
                    </button>
                </div>
            </div>

            @php
                $total = is_countable($notifications ?? null) ? count($notifications) : 0;
                $unread = collect($notifications ?? [])->where('read', false)->count();
                $approvals = collect($notifications ?? [])->where('type', 'approval')->count();
                $feedback = collect($notifications ?? [])->where('type', 'comment')->count();
            @endphp

            {{-- Summary Cards --}}
            <div class="grid grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Total Notifications</div>
                    <div class="text-3xl">{{ $total }}</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Unread</div>
                    <div class="text-3xl text-blue-600">{{ $unread }}</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Approvals</div>
                    <div class="text-3xl text-green-600">{{ $approvals }}</div>
                </div>

                <div class="bg-white rounded-lg p-6 shadow-md">
                    <div class="text-sm text-gray-600 mb-2">Feedback</div>
                    <div class="text-3xl text-blue-600">{{ $feedback }}</div>
                </div>
            </div>

            {{-- Notifications List --}}
            <div class="space-y-3">
                @forelse($notifications ?? [] as $notification)
                    <div class="bg-white rounded-lg p-6 shadow-md border-l-4"
                         style="border-left-color: {{ $notification['color'] ?? '#2563EB' }};">

                        <div class="flex items-start space-x-4">

                            {{-- Icon --}}
                            <div class="p-3 rounded-lg"
                                 style="background-color: {{ $notification['color'] ?? '#2563EB' }}15;">
                                <span style="color: {{ $notification['color'] ?? '#2563EB' }};">
                                    {{ $notification['title'] ?? 'Notification' }}
                                </span>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1">
                                <div class="flex justify-between">
                                    <h3 class="text-base" style="color:#111827;">
                                        {{ $notification['title'] }}
                                    </h3>

                                    @if(!($notification['read'] ?? true))
                                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                    @endif
                                </div>

                                <p class="text-sm text-gray-700 mb-2">
                                    {{ $notification['message'] }}
                                </p>

                                <div class="flex justify-between">
                                    <span class="text-xs text-gray-500">
                                        {{ $notification['time'] }}
                                    </span>

                                    @if(!($notification['read'] ?? true))
                                        <form method="POST" action="#">
                                            @csrf
                                            <button class="text-xs px-3 py-1 rounded"
                                                style="background:#2563EB15;color:#2563EB;">
                                                Mark as read
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="bg-white p-12 rounded-lg shadow-md text-center">
                        <p class="text-gray-600">No notifications</p>
                    </div>
                @endforelse
            </div>

        </main>
    </div>
</div>
@endsection
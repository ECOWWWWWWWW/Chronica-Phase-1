@extends('layouts.app')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl mb-2" style="color:#111827;">Notifications</h1>
        <p class="text-gray-600">Stay updated with your lesson plan activities</p>
    </div>

    @php
        $total = $notifications->count();
        $unread = $notifications->where('is_read', false)->count();
        $approvals = $notifications->whereIn('type', ['lesson_approved'])->count();
        $feedback = $notifications->whereIn('type', ['lesson_returned', 'lesson_feedback'])->count();
    @endphp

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

    <div class="space-y-3">
        @forelse ($notifications as $notification)
            @php
                $color = match ($notification->type) {
                    'lesson_submitted' => '#2563EB',
                    'lesson_approved' => '#16A34A',
                    'lesson_returned', 'lesson_feedback' => '#DC2626',
                    default => '#2563EB',
                };

                $icon = match ($notification->type) {
                    'lesson_submitted' => 'send',
                    'lesson_approved' => 'check-circle-2',
                    'lesson_returned', 'lesson_feedback' => 'rotate-ccw',
                    default => 'bell',
                };
            @endphp

            <div class="bg-white rounded-lg p-6 shadow-md border-l-4" style="border-left-color: {{ $color }};">
                <div class="flex items-start space-x-4">
                    <div class="p-3 rounded-lg" style="background-color: {{ $color }}15;">
                        <i data-lucide="{{ $icon }}" class="w-5 h-5" style="color: {{ $color }};"></i>
                    </div>

                    <div class="flex-1">
                        <div class="flex justify-between">
                            <h3 class="text-base" style="color:#111827;">
                                {{ $notification->title }}
                            </h3>

                            @if (! $notification->is_read)
                                <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                            @endif
                        </div>

                        <p class="text-sm text-gray-700 mb-2">
                            {{ $notification->message }}
                        </p>

                        @if ($notification->lesson)
                            <p class="text-xs text-gray-500 mb-2">
                                Related Lesson:
                                <span class="font-medium">
                                    {{ $notification->lesson->title ?? 'Untitled Lesson Plan' }}
                                </span>
                            </p>
                        @endif

                        <div class="flex justify-between items-center">
                            <span class="text-xs text-gray-500">
                                {{ $notification->created_at->timezone('Asia/Manila')->diffForHumans() }}
                            </span>

                            <div class="flex items-center space-x-2">
                                @if ($notification->lesson_id)
                                    <form method="POST" action="{{ route('notifications.open', $notification) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" onclick="return confirm('Open the related lesson?')"
                                            class="text-xs px-3 py-1 rounded"
                                            style="background:#2563EB15;color:#2563EB;">
                                            Open
                                        </button>
                                    </form>
                                @endif

                                @if (! $notification->is_read)
                                    <form method="POST" action="{{ route('notifications.dismiss', $notification) }}">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="text-xs px-3 py-1 rounded"
                                            style="background:#2563EB15;color:#2563EB;">
                                            Dismiss
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs px-3 py-1 rounded bg-gray-100 text-gray-500">
                                        Read
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white p-12 rounded-lg shadow-md text-center">
                <i data-lucide="bell-off" class="w-10 h-10 mx-auto mb-3 text-gray-400"></i>
                <p class="text-gray-600">No notifications</p>
            </div>
        @endforelse
    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
@endsection

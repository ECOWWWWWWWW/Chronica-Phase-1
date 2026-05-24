@props(['lname'])

@php
    $user = auth()->user();
    $role = strtolower($user->role ?? 'user');

    $roleLabel = ucfirst(str_replace('-', ' ', $role));

    $unreadNotifications = \App\Models\AppNotification::where('user_id', $user->id)->where('is_read', false)->count();

    // Generate initials safely
    $initials = collect(explode(' ', $user->lname ?? 'U'))
        ->map(fn($n) => strtoupper($n[0] ?? ''))
        ->join('');
@endphp

<div class="h-16 bg-white border-b border-gray-200 px-8 flex items-center justify-between shadow-sm">

    <!-- SEARCH -->
    <form action="{{ route('lesson.search') }}" method="GET" class="flex-1 max-w-2xl">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

            <input type="text" name="q" value="{{ request('q') }}"
                placeholder="Search lessons, subjects, or resources..."
                class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>
    </form>

    <!-- RIGHT SIDE -->
    <div class="flex items-center space-x-6 ml-8">

        <!-- NOTIFICATION -->
        <a href="{{ route('school-head.notifications.index') }}" class="relative p-2 hover:bg-gray-100 rounded-lg">
            <i data-lucide="bell" class="w-6 h-6 text-gray-600"></i>
            <span data-notification-count
                class="absolute -top-1 -right-1 bg-red-600 text-white text-xs rounded-full px-1 {{ $unreadNotifications > 0 ? '' : 'hidden' }}">
                {{ $unreadNotifications }}
            </span>
        </a>

        <!-- PROFILE -->
        <div class="relative" id="profileMenu">

            <button onclick="toggleProfileMenu()" class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded-lg">

                <!-- Avatar -->
                <div
                    class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold">
                    {{ $initials }}
                </div>

                <!-- Name + Role -->
                <div class="text-left">
                    <div class="text-sm text-gray-900">
                        {{ $user->lname }}
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ $roleLabel }}
                    </div>
                </div>

                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
            </button>

            <!-- DROPDOWN -->
            <div id="profileDropdown"
                class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg hidden z-50">

                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
                    Profile
                </a>

                <a href="#" class="block px-4 py-2 text-sm hover:bg-gray-100">
                    Settings
                </a>

                <hr>

                <form action="{{ route('logout') }}" method="POST"
                    class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                    @csrf
                    <button type="submit" class="w-full text-left">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>
</div>

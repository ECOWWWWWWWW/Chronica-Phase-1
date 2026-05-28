@props(['lname'])

@php
    $user = auth()->user();
    $role = strtolower($user->role ?? 'user');

    $roleLabel = ucfirst(str_replace('-', ' ', $role));

    $initials = collect(explode(' ', $user->lname ?? 'U'))
        ->map(fn($n) => strtoupper($n[0] ?? ''))
        ->join('');
@endphp

<div class="h-16 bg-white border-b border-gray-200 px-8 flex items-center justify-end shadow-sm">

    <!-- RIGHT SIDE -->
    <div class="flex items-center space-x-6">

        <!-- PROFILE -->
        <div class="relative" id="profileMenu">

            <button onclick="toggleProfileMenu()" class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded-lg">

                <div
                    class="w-9 h-9 rounded-full bg-blue-600 text-white flex items-center justify-center text-sm font-semibold">
                    {{ $initials }}
                </div>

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

            <div id="profileDropdown"
                class="absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg hidden z-50">

                <a href="{{ route('admin.settings') }}" class="block px-4 py-2 text-sm hover:bg-gray-100">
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

{{-- components/sidebar/teacher.blade.php --}}
<div class="w-64 h-screen flex flex-col shadow-lg bg-blue-900">

    <div class="p-6 border-b border-blue-800">
        <div class="flex items-center space-x-3 mb-3">
            <div class="relative">
                <div class="absolute inset-0 -m-[1px] bg-white rounded-full"></div>

                <img src="{{ asset('images/depednobg.png') }}" alt="DepEd Logo" class="w-12 h-12 relative z-10">
            </div>
            <h1 class="text-xl text-white">Chronica</h1>
        </div>
        <p class="text-sm text-blue-200">Teacher Portal</p>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">

        @php
            $menuItems = [
                ['icon' => 'layout-dashboard', 'label' => 'Dashboard', 'path' => '/dashboard'],
                ['icon' => 'plus', 'label' => 'Create Lesson', 'path' => '/lesson'],
                ['icon' => 'file-text', 'label' => 'My Drafts', 'path' => '/lesson-draft'],
                ['icon' => 'send', 'label' => 'Submitted DLLs', 'path' => '/lesson-dll'],
                ['icon' => 'check-circle-2', 'label' => 'Approved Lessons', 'path' => '/lesson-approved'],
                ['icon' => 'archive', 'label' => 'Archive', 'path' => '/lesson-archive'],
                ['icon' => 'bell', 'label' => 'Notifications', 'path' => '/notifications'],
                ['icon' => 'settings', 'label' => 'Settings', 'path' => '/settings'],
            ];
        @endphp

        @foreach ($menuItems as $item)
            @if ($item['label'] === 'Create Lesson')
                <form method="POST" action="{{ route('lesson.create-from-template') }}">
                    @csrf

                    
                    <button type="submit" onclick="return confirm('Create a new lesson from the default template?')"
                        class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white text-left">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                        <span class="text-sm">{{ $item['label'] }}</span>
                    </button>
                </form>
            @else
                <a href="{{ $item['path'] }}"
                    class="flex items-center space-x-3 px-4 py-3 rounded-lg text-blue-100 hover:bg-blue-800 hover:text-white">
                    <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                    <span class="text-sm">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach

    </nav>

    <div class="p-4 border-t border-blue-800 text-xs text-blue-200">
        Version 1.0.0
    </div>
</div>

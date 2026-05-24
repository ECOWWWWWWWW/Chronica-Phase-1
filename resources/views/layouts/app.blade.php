<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Chronica</title>

    <!-- Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 overflow-hidden">

    <!-- PAGE CONTENT -->
    <div class="flex min-h-screen overflow-hidden">

        <!-- Sidebar -->
        @if (auth()->user()->role === 'admin')
            @include('components.sidebar.admin')
        @elseif(auth()->user()->role === 'school_head')
            @include('components.sidebar.schoolHead')
        @else
            @include('components.sidebar.teacher')
        @endif

        <!-- Main area -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden">

            <!-- Navbar -->
            <!-- Sidebar -->
            @if (auth()->user()->role === 'admin')
                @include('components.navbar.admin')
            @elseif(auth()->user()->role === 'school_head')
                @include('components.navbar.school_head')
            @else
                @include('components.navbar.teacher')
            @endif

            <!-- Page Content -->
            <main class="flex-1 min-h-0 overflow-hidden @hasSection('fullwidth')
p-0
@else
p-6
@endif">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- JS (IMPORTANT FOR DROPDOWNS) -->
    <script>
        function toggleProfileMenu() {
            const menu = document.getElementById('profileDropdown');
            menu.classList.toggle('hidden');
        }

        document.addEventListener('click', function(event) {
            const menu = document.getElementById('profileDropdown');
            const profile = document.getElementById('profileMenu');

            if (profile && !profile.contains(event.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

    <!-- Activate Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

    <script>
        function updateNotificationCount() {
            fetch("{{ route('notifications.unread-count') }}", {
                    headers: {
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const badges = document.querySelectorAll('[data-notification-count]');

                    badges.forEach((badge) => {
                        if (data.count > 0) {
                            badge.textContent = data.count;
                            badge.classList.remove('hidden');
                        } else {
                            badge.textContent = '0';
                            badge.classList.add('hidden');
                        }
                    });
                })
                .catch(error => console.error('Notification count error:', error));
        }

        updateNotificationCount();
        setInterval(updateNotificationCount, 5000);
    </script>

</body>



</body>

</html>

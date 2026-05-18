<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Chronica Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS (CDN for frontend only) -->
    <script src="https://cdn.tailwindcss.com"></script>
    @vite('resources/css/app.css')

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite('resources/js/app.js')
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-gray-100 to-white">

    <div class="w-full max-w-md">

        <!-- Login Card -->
        <div class="bg-white rounded-lg p-8 shadow-lg">

            <!-- Logo and Tagline -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center mb-4">
                    <img src="{{ asset('images/depednobg.png') }}" alt="DepEd Logo" class="w-24 h-24">
                </div>

                <h1 class="text-3xl mb-2 text-blue-900">
                    Chronica
                </h1>

                <p class="text-gray-600">
                    Intelligent Lesson Planning System
                </p>
            </div>

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf

                <!-- Email Field -->
                <div>
                    <label class="block text-sm mb-2 text-gray-900">
                        Email Address
                    </label>

                    <div class="relative">
                        <i data-lucide="mail"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input type="email" name="email"
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="you@school.edu.ph" required>
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-sm mb-2 text-gray-900">
                        Password
                    </label>

                    <div class="relative">
                        <i data-lucide="lock"
                            class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>

                        <input type="password" name="password"
                            class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                            placeholder="••••••••" required>
                    </div>
                </div>

                @if ($errors->any())
                    <div>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li style="color:red; list-style: none;">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif


                <!-- Login Button -->
                <button type="submit"
                    class="w-full py-3 rounded-lg text-white bg-blue-600 hover:bg-blue-700 transition-all duration-200 hover:shadow-lg">
                    Login
                </button>

                <!-- Forgot Password -->
                <div class="text-center">
                    <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:underline">
                        Register
                    </a>
                </div>



            </form>
        </div>

        <!-- Footer -->
        <p class="text-center mt-6 text-sm text-gray-600">
            © 2026 Chronica. All rights reserved.
        </p>

    </div>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>

</body>

</html>

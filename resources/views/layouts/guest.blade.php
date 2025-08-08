<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MyWallet') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased flex flex-col min-h-screen bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-purple-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">
            <!-- Logo -->
           <a href="{{ url('/') }}" class="flex items-center gap-2 text-4xl font-black tracking-wide text-white hover:text-purple-300 transition duration-300">
      <div class="flex justify-center mb-4">
            <svg class="h-16 w-16 text-white-600" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m1-2a9 9 0 11-6.219 2.781"></path>
            </svg>
        </div>
    <span>MyWallet</span>
</a>


            <!-- Nav Links -->
            <div class="space-x-6 text-lg">
                <a href="{{ route('login') }}"
                   class="text-white hover:text-purple-300 font-medium transition duration-300">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="bg-white text-purple-900 px-5 py-2 rounded-full font-semibold shadow-md hover:bg-purple-100 transition duration-300">
                    Get Started
                </a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="flex-1 px-6 py-10">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-purple-900 text-gray-300 text-center py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4">
            <p class="text-sm">&copy; {{ date('Y') }} <strong>MyWallet</strong>. All rights reserved.</p>
            <div class="mt-2 space-x-4 text-sm">
                <a href="#" class="hover:underline">Privacy Policy</a>
                <a href="#" class="hover:underline">Terms of Service</a>
                <a href="#" class="hover:underline">Contact</a>
            </div>
        </div>
    </footer>

</body>
</html>

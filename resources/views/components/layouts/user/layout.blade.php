{{-- resources/views/user/layout.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-gray-100 text-gray-900">
    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-purple-900 text-white shadow-lg">
            <div class="p-6 bg-purple-900 rounded-xl shadow-md flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="flex justify-center mb-4">
                        <div class="flex justify-center mb-4">
                            <svg class="h-16 w-16 text-white-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m1-2a9 9 0 11-6.219 2.781"></path>
                            </svg>
                        </div>
                    </div>
                    <h2 class="text-3xl font-bold text-white">MyWallet</h2>
                </div>
            </div>

            <nav class="mt-6 space-y-2">
                <a href="{{ route('dashboard') }}" wire:navigate
                    class="flex items-center gap-3 py-2.5 px-4 hover:bg-purple-800 rounded">
                    <i data-lucide="home" class="w-5 h-5"></i> Home
                </a>
                <a href="{{ route('transactions') }}" wire:navigate
                    class="flex items-center gap-3 py-2.5 px-4 hover:bg-purple-800 rounded">
                    <i data-lucide="credit-card" class="w-5 h-5"></i> Transactions
                </a>
                <a href="{{ route('transfer') }}" wire:navigate
                    class="flex items-center gap-3 py-2.5 px-4 hover:bg-purple-800 rounded">
                    <i data-lucide="send" class="w-5 h-5"></i> Send Money
                </a>
                <a href="{{ route('deposit') }}" wire:navigate
                    class="flex items-center gap-3 py-2.5 px-4 hover:bg-purple-800 rounded">
                    <i data-lucide="banknote" class="w-5 h-5"></i> Deposit
                </a>

                {{-- <a href="#" class="flex items-center gap-3 py-2.5 px-4 hover:bg-purple-800 rounded">
                    <i data-lucide="user" class="w-5 h-5"></i> Profile
                </a> --}}
                <!-- Settings Dropdown Container -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                        class="flex items-center justify-between w-full py-2.5 px-4 hover:bg-purple-800 rounded text-left">
                        <div class="flex items-center gap-3">
                            <i data-lucide="settings" class="w-5 h-5"></i>
                            <span>Settings</span>
                        </div>
                        <svg class="w-4 h-4 transform transition-transform" :class="{ 'rotate-180': open }" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        class="mt-2 bg-white shadow-md rounded text-sm text-gray-800 w-52 absolute z-10 left-0">
                        <a href="{{ route('change-password') }}" wire:navigate
                            class="flex items-center gap-2 px-4 py-3 text-sm text-gray-800 hover:bg-purple-100 hover:text-purple-900 rounded-t-lg transition">
                            <i data-lucide="key" class="w-4 h-4"></i> Change Password
                        </a>
                        @if(is_null(Auth::user()->transaction_pin))
                        <a href="{{ route('transaction-pin') }}" wire:navigate
                            class="flex items-center gap-2 px-4 py-3 text-sm text-gray-800 hover:bg-purple-100 hover:text-purple-900 rounded-t-lg transition">
                            <i data-lucide="lock" class="w-4 h-4"></i> Set Transaction PIN
                        </a> <!-- Add more settings links here -->

                        @else
                        <a href="{{ route('change-pin') }}" wire:navigate
                            class="flex items-center gap-2 px-4 py-3 text-sm text-gray-800 hover:bg-purple-100 hover:text-purple-900 transition">
                            <i data-lucide="key-round" class="w-4 h-4"></i> Change Pin
                        </a>
                        @endif
                    </div>
                </div>


                <form method="GET" action="{{ route('logout') }}" class="block">
                    @csrf
                    <button class="flex items-center gap-3 w-full py-2.5 px-4 hover:bg-purple-800 rounded text-red-200">
                        <i data-lucide="log-out" class="w-5 h-5"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Topbar -->
            <header class="bg-purple-900 text-white shadow px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-semibold"></h1>
                <div class="flex items-center gap-6">
                @php
    $unreadNotifications = auth()->user()->unreadNotifications;
@endphp

<div class="relative">
    <button id="notification-btn" class="relative">
        <i data-lucide="bell" class="w-6 h-6"></i>
        @if($unreadNotifications->count() > 0)
            <span id="notification-badge" class="absolute top-0 right-0 inline-flex items-center justify-center px-1.5 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                {{ $unreadNotifications->count() }}
            </span>
        @endif
    </button>

    <!-- Notifications Dropdown -->
    <div id="notification-dropdown" class="absolute right-0 mt-2 w-64 bg-white shadow-lg rounded-lg hidden z-50">
        <ul class="py-2">
            @forelse ($unreadNotifications as $notification)
                <li class="px-4 py-2 text-sm text-gray-700 border-b border-gray-200 hover:bg-gray-100">
                    {{ $notification->data['message'] ?? 'New Notification' }}
                </li>
            @empty
                <li class="px-4 py-2 text-sm text-gray-500 text-center">
                    No new notifications
                </li>
            @endforelse
        </ul>
    </div>
</div>



                    <button>
                        <i data-lucide="settings" class="w-6 h-6"></i>
                    </button>
                    <div class="flex items-center gap-2">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}"
                            class="w-10 h-10 rounded-full" alt="User Avatar" />
                        <span class="hidden md:inline text-sm">{{ Auth::user()->name }}</span>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
    <script>
        lucide.createIcons();
    </script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
        const bellBtn = document.getElementById('notification-btn');
        const dropdown = document.getElementById('notification-dropdown');

        // Toggle dropdown on bell click
        bellBtn.addEventListener('click', function (event) {
            event.stopPropagation(); // Prevent closing immediately
            dropdown.classList.toggle('hidden');

            // Mark notifications as read if dropdown is now visible
            if (!dropdown.classList.contains('hidden')) {
                fetch('/notifications/mark-as-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                }).then(() => {
                    const bubble = bellBtn.querySelector('span');
                    if (bubble) bubble.remove();
                });
            }
        });

        // Close dropdown if clicking outside
        document.addEventListener('click', function (event) {
            if (!bellBtn.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    });
</script>



</body>

</html>

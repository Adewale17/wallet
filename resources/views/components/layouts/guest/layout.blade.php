
    {{-- Navigation Bar --}}
    <nav class="bg-purple-900 shadow-xl">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between">
                {{-- Logo --}}
               <a href="{{ url('/') }}" class="flex items-center gap-2 text-4xl font-black tracking-wide text-white hover:text-purple-300 transition duration-300">
    <div class="flex justify-center mb-4">
              <div class="flex justify-center mb-4">
            <svg class="h-16 w-16 text-white-600" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m1-2a9 9 0 11-6.219 2.781"></path>
            </svg>
        </div>
        </div>
    <span>MyWallet</span>
</a>


                {{-- Links --}}
                <div class="space-x-8 text-lg">
                    <a href="{{ route('login') }}"
                        class="text-white hover:text-purple-300 font-semibold transition duration-300">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-white text-purple-900 px-6 py-3 rounded-full shadow-md hover:bg-purple-100 font-bold transition duration-300">
                        Get Started
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    <main class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-purple-900 mt-auto text-center py-6 text-sm">
        <div class="max-w-7xl mx-auto px-4">
            <p>&copy; {{ date('Y') }} <strong>MyWallet</strong>. All rights reserved.</p>
            <div class="mt-2 space-x-6">
                <a href="#" class="hover:underline text-gray-300 transition">Privacy Policy</a>
                <a href="#" class="hover:underline text-gray-300 transition">Terms of Service</a>
                <a href="#" class="hover:underline text-gray-300 transition">Contact</a>
            </div>
        </div>
    </footer>



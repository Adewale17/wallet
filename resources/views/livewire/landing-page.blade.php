{{-- Landing Page --}}
<div class="min-h-screen bg-white text-purple-900 flex flex-col justify-center items-center px-6">
    <div class="text-center max-w-3xl">
        <h1 class="text-6xl font-extrabold mb-6 text-purple-900">Welcome to MyWallet</h1>
        <p class="text-xl mb-8 text-purple-700">
            Securely manage your wallet, track balances, and access smart financial tools to help you stay in control.
        </p>
        <div class="space-x-4">
            <a href="{{ route('login') }}" class="inline-block bg-purple-900 text-white font-semibold px-7 py-4 rounded-full hover:bg-purple-800 transition">
                Login
            </a>
            <a href="{{ route('register') }}" class="inline-block border border-purple-900 px-7 py-4 rounded-full text-purple-900 hover:bg-purple-900 hover:text-white transition">
                Register
            </a>
        </div>
    </div>
</div>

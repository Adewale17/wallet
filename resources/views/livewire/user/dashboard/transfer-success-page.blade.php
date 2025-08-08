<div class="min-h-[80vh] flex items-center justify-center bg-gray-100 px-4">
    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-md text-center">

        <!-- Success Icon -->
        <div class="flex justify-center mb-4">
            <svg class="h-16 w-16 text-green-600" fill="none" stroke="currentColor"
                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m1-2a9 9 0 11-6.219 2.781"></path>
            </svg>
        </div>

        <!-- Heading -->
        <h2 class="text-2xl font-extrabold text-green-700 mb-1">Transfer Successful</h2>

        <!-- Message -->
        <p class="text-gray-700 mb-2">
            You've successfully sent
            <span class="font-bold text-purple-900">₦{{ number_format($transaction->amount) }}</span>
            to
            <span class="font-bold text-purple-900">{{ $receiver?->name ?? 'Recipient' }}</span>.
        </p>

        <!-- Reference -->
        <p class="text-sm text-gray-500 mb-5">
            Reference: <span class="font-mono">{{ $transaction->reference }}</span>
        </p>

        <!-- Back Button -->
        <a href="{{ route('dashboard') }}"
           class="inline-block bg-purple-900 text-white px-5 py-2 rounded-lg shadow hover:bg-purple-800 transition">
            Back to Dashboard
        </a>
    </div>
</div>

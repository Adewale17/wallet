<div class="min-h-[80vh] flex items-center justify-center bg-gray-100 px-4">
    <div class="bg-white w-full max-w-lg rounded-2xl shadow-lg p-8">
        <div class="flex flex-col items-center text-center space-y-4">
            <div class="bg-green-100 p-4 rounded-full">
                <svg class="h-12 w-12 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M9 12l2 2 4-4m5 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-green-700">Transfer Successful</h2>

            <p class="text-gray-700">
                You transferred <span class="font-bold text-purple-800">₦{{ number_format($transaction->amount, 2) }}</span>
                to <span class="font-semibold">{{ $receiver?->name ?? 'Recipient' }}</span>.
            </p>

            <div class="w-full mt-4 text-sm bg-white-50 p-4 rounded border text-purple-600">
                <p><strong>Reference:</strong> <span class="font-mono">{{ $transaction->reference }}</span></p>
                <p><strong>Date:</strong> {{ $transaction->created_at->format('F d, Y h:i A') }}</p>
                <p><strong>Description:</strong> {{ $transaction->description ?? 'No description' }}</p>
                <p><strong>Transaction Type:</strong> {{ ucfirst($transaction->type) }}</p>
                <p><strong>Status:</strong>
                    <span class="text-green-600 font-semibold">{{ ucfirst($transaction->status) }}</span>
                </p>
            </div>

            <div class="mt-6 flex justify-between w-full">
                <a href="{{ route('transactions') }}" class="text-purple-700 hover:underline">← Back to Transactions</a>
                <button onclick="window.print()" class="bg-purple-900 text-white px-4 py-2 rounded shadow hover:bg-purple-800 transition">
                    Print Receipt
                </button>
            </div>
        </div>
    </div>
</div>

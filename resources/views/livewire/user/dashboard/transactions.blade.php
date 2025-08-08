<div class="p-6">
    <h2 class="text-xl font-bold text-center text-purple-900 mb-4">Transaction History</h2>

    @if ($transactions->isEmpty())
        <div class="text-center text-gray-500 text-sm">
            You have no transaction history yet.
        </div>
    @else
        <div class="grid gap-4">
            @foreach ($transactions as $transaction)
                <div class="bg-white border border-gray-200 rounded-lg p-4 shadow-sm">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <div class="text-sm font-medium text-gray-800 capitalize">
                                {{ $transaction->type }} - ₦{{ number_format($transaction->amount) }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $transaction->created_at->format('M d, Y • h:i A') }}
                            </div>
                        </div>
                        <span class="text-xs px-2 py-1 rounded-full
                            @if ($transaction->status === 'completed')
                                bg-green-100 text-green-700
                            @else
                                bg-yellow-100 text-yellow-700
                            @endif">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </div>

                    @if ($transaction->description)
                        <div class="text-xs text-gray-600 mb-1">
                            <strong>Description:</strong> {{ $transaction->description }}
                        </div>
                    @endif

                    <div class="text-xs text-gray-400 font-mono">
                        <strong>Ref:</strong> {{ $transaction->reference }}
                    </div>

                    <div class="text-right mt-3">
                        <a href="{{ route('transaction.receipt', $transaction->id) }}" target="_blank"
                           class="inline-block bg-purple-700 text-white text-xs px-3 py-1.5 rounded hover:bg-purple-800 transition">
                            Print Receipt
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-5 text-sm text-center">
            {{ $transactions->links() }}
        </div>
    @endif
</div>

<div>
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-center text-purple-900 mb-6">Transfer Money</h2>

        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif

        <form wire:submit.prevent="transfer" class="space-y-4">

            <!-- Amount -->
            <div>
                <label for="amount" class="block text-gray-700 text-sm font-medium mb-1">Amount (₦)</label>
                <input type="number" wire:model.defer="amount" id="amount" min="1"
                    class="w-full px-4 py-2 border rounded focus:ring-purple-900 focus:border-purple-900 bg-white text-gray-900" />
                @error('amount') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- Account Number -->
          <div>
    <label for="account_number" class="block text-gray-700 text-sm font-medium mb-1">
        Recipient Account Number
    </label>
    <input type="text" wire:model.live.debounce.250ms="account_number" id="account_number"
        class="w-full px-4 py-2 border rounded focus:ring-purple-900 focus:border-purple-900 bg-white text-gray-900" />
    @error('account_number')
        <span class="text-sm text-red-600">{{ $message }}</span>
    @enderror

    <!-- Spinner/Loading Message -->
   <div wire:loading wire:target="account_number" class="flex items-center text-sm text-gray-500 mt-1">
    <svg class="animate-spin h-4 w-4 mr-2 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
        <path class="opacity-75" fill="currentColor"
            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z">
        </path>
    </svg>
    Verifying account number...
</div>
</div>

            <!-- Recipient Name Preview -->
            @if($receiver_name)
                <div class="text-sm text-green-700 bg-green-100 p-2 rounded">
                    Receiver: {{ $receiver_name }}
                </div>
            @endif

            <!-- Transaction PIN -->
            <div>
                <label for="pin" class="block text-gray-700 text-sm font-medium mb-1">Transaction PIN</label>
                <input type="password" wire:model.defer="pin" id="pin" maxlength="4"
                    class="w-full px-4 py-2 border rounded focus:ring-purple-900 focus:border-purple-900 bg-white text-gray-900"
                    placeholder="Enter your 4-digit PIN" />
                @error('pin') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- Submit -->
            <div class="text-center">
                <button type="submit"
                    class="bg-purple-900 text-white px-6 py-2 rounded-lg shadow hover:bg-purple-800 transition duration-200">
                    Send Money
                </button>
            </div>
        </form>
    </div>
</div>

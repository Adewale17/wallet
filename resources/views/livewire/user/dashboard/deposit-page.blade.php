<div class="flex items-center justify-center pt-20 px-4 bg-gray-100 min-h-[70vh]">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
        <h2 class="text-3xl font-bold text-center text-purple-900 mb-6">Fund Your Wallet</h2>

       <form id="paymentForm" class="space-y-5">
            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Amount Field -->
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Amount (₦)</label>
                <input type="number" id="amount" wire:model="amount" min="100" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-purple-900 focus:border-purple-900 bg-white text-gray-900"
                    placeholder="Enter amount (min ₦100)">
            </div>

                    <!-- Hidden Email -->
            <input type="email" id="email-address" value="{{ Auth::user()->email }}" hidden>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit"
                    class="bg-purple-900 text-white px-6 py-2 rounded-lg shadow-md hover:bg-purple-800 transition duration-200 w-full">
                    Pay with Paystack
                </button>
            </div>
        </form>
    </div>
</div>


<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
    const paymentForm = document.getElementById('paymentForm');
    paymentForm.addEventListener("submit", async function (e) {
        e.preventDefault();

        const email = document.getElementById('email-address').value;
        const amount = document.getElementById('amount').value;

        if (!amount || amount < 100) {
            alert("Please enter an amount of ₦100 or more.");
            return;
        }

        // Call backend to get reference
        const response = await fetch('{{ route("deposit.initiate") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ amount: amount })
        });

        const data = await response.json();

        if (!data.success) {
            alert("Error initiating payment.");
            return;
        }

        let handler = PaystackPop.setup({
            key: '{{ env("PAYSTACK_PUBLIC_KEY") }}',
            email: data.email,
            amount: data.amount * 100,
            ref: data.reference,
            callback: function (response) {
                fetch(`/verify-paystack/${response.reference}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            alert('Deposit successful!');
                            window.location.reload();
                        } else {
                            alert(data.message || 'Deposit failed or unverified.');
                        }
                    });
            },
            onClose: function () {
                alert('Transaction was not completed.');
            }
        });

        handler.openIframe();
    });
</script>


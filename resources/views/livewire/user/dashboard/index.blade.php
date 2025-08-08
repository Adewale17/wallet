<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden bg-gray-100">

    <!-- Page Header -->
    <header class="bg-white p-6 shadow-md">
        <p class="text-gray-600 mt-1">Welcome back, <span class="font-semibold text-purple-800">{{ Auth::user()->name }}</span></p>
    </header>



    <!-- Wallet Summary Cards -->
    <main class="flex-1 p-6 overflow-y-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Wallet Balance -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border-l-4 border-purple-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-purple-900">Wallet Balance</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.1 0-2 .9-2 2v1h4v-1c0-1.1-.9-2-2-2z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 8V6a2 2 0 012-2h8a2 2 0 012 2v2m-1 4H7m2 4h6" />
                    </svg>
                </div>
                <p class="text-4xl text-green-600 font-bold mt-4">₦{{ Auth::user()->wallet->balance}}</p>
            </div>

            <!-- Send Money -->
            <div class="bg-white p-6 rounded-2xl shadow-lg border-l-4 border-purple-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-purple-900">Send Money</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </div>
                <p class="text-gray-600 mt-2">Quick transfer to other users.</p>
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('transfer') }}" class="bg-purple-900 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-800 transition duration-200">
                        Send Now
                    </a>
                </div>
            </div>

            <!-- Deposit -->
            <div class="bg-gray-50 p-6 rounded-2xl shadow-lg border-l-4 border-purple-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-purple-900">Deposit</h2>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-purple-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <ul class="mt-4 space-y-2 text-sm text-gray-700">
                    <li> Deposit into your Wallet.</li>
                </ul>
                <div class="mt-6 flex justify-end">
                    <a href="{{ route('deposit') }}" class="bg-purple-900 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-800 transition duration-200">
                        Deposit Now
                    </a>
                </div>
            </div>

        </div>

         <!-- Account Details Section -->
    <div class="p-6 bg-purple-50 border-b border-purple-200">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-purple-900">Account Number</h2>
               <p id="accountNumber" class="text-lg text-gray-700 font-mono bg-white px-4 py-2 rounded-lg shadow inline-block mt-2">
    {{ Auth::user()->account_number }}
</p>
            </div>
           <button
    onclick="copyAccountNumber()"
    class="bg-purple-900 text-white px-4 py-2 rounded-lg shadow hover:bg-purple-800 transition duration-200"
>
    Copy 
</button>

        </div>
    </div>
    </main>
</div>
<script>
function copyAccountNumber() {
    const accNum = document.getElementById("accountNumber");
    const range = document.createRange();
    range.selectNode(accNum);
    window.getSelection().removeAllRanges();
    window.getSelection().addRange(range);
    try {
        const success = document.execCommand("copy");
        if (success) {
            alert("Account number copied!");
        } else {
            alert("Failed to copy account number.");
        }
    } catch (err) {
        alert("Browser does not support copying.");
    }
    window.getSelection().removeAllRanges();
}
</script>

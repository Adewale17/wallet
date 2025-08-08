<div class="max-w-md mx-auto bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold text-purple-900 mb-4">Set Transaction PIN</h2>

    @if (session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
@if (session('error'))
    <div class="mb-4 text-red-600 font-semibold bg-red-100 p-3 rounded">
        {{ session('error') }}
    </div>
@endif
    <form wire:submit.prevent="save">
     <!-- PIN Input with Show/Hide -->
<div x-data="{ show: false }" class="mb-4">
    <label for="pin" class="block text-purple-900 font-semibold mb-1">PIN</label>
    <div class="relative">
        <input :type="show ? 'text' : 'password'" wire:model.defer="pin" id="pin" maxlength="4"
            class="w-full px-4 py-2 border border-purple-300 rounded text-gray-800 bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none"
            placeholder="Enter 4-digit PIN" />
        <button type="button" @click="show = !show" class="absolute right-3 top-2 text-sm text-purple-700 font-medium focus:outline-none">
            <span x-text="show ? 'Hide' : 'Show'"></span>
        </button>
    </div>
    @error('pin') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>

<!-- Confirm PIN Input with Show/Hide -->
<div x-data="{ show: false }" class="mb-4">
    <label for="pin_confirmation" class="block text-purple-900 font-semibold mb-1">Confirm PIN</label>
    <div class="relative">
        <input :type="show ? 'text' : 'password'" wire:model.defer="pin_confirmation" id="pin_confirmation" maxlength="4"
            class="w-full px-4 py-2 border border-purple-300 rounded text-gray-800 bg-white focus:ring-2 focus:ring-purple-500 focus:outline-none"
            placeholder="Confirm PIN" />
        <button type="button" @click="show = !show" class="absolute right-3 top-2 text-sm text-purple-700 font-medium focus:outline-none">
            <span x-text="show ? 'Hide' : 'Show'"></span>
        </button>
    </div>
    @error('pin_confirmation') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
</div>


        <button type="submit" class="bg-purple-900 text-white px-6 py-2 rounded hover:bg-purple-800 transition">
            Save PIN
        </button>
    </form>
</div>

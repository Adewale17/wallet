<div class="max-w-md mx-auto bg-white rounded-lg shadow p-6">
    <h2 class="text-xl font-bold text-purple-900 mb-4">Change Transaction PIN</h2>

    @if (session()->has('success'))
        <div class="mb-4 text-green-600 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="updatePin">
        <div class="mb-4">
            <label class="block text-purple-800 font-medium">Current PIN</label>
            <input type="password" wire:model.defer="current_pin" maxlength="4"
                   class="w-full px-4 py-2 border border-purple-300 rounded text-gray-800 bg-white"
                   placeholder="Current PIN">
            @error('current_pin') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-purple-800 font-medium">New PIN</label>
            <input type="password" wire:model.defer="new_pin" maxlength="4"
                   class="w-full px-4 py-2 border border-purple-300 rounded text-gray-800 bg-white"
                   placeholder="New 4-digit PIN">
            @error('new_pin') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-purple-800 font-medium">Confirm New PIN</label>
            <input type="password" wire:model.defer="confirm_pin" maxlength="4"
                   class="w-full px-4 py-2 border border-purple-300 rounded text-gray-800 bg-white"
                   placeholder="Confirm New PIN">
            @error('confirm_pin') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-purple-900 text-white px-5 py-2 rounded hover:bg-purple-800 transition">
                Update PIN
            </button>
        </div>
    </form>
</div>

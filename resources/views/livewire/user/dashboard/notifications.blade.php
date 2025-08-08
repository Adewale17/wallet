<div class="relative">
    <button wire:click="markAllAsRead" class="relative">
        <i data-lucide="bell" class="w-6 h-6 text-gray-700"></i>
        @if ($unreadCount > 0)
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs px-2 rounded-full">
                {{ $unreadCount }}
            </span>
        @endif
    </button>

    <div class="absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-md z-50">
        <div class="p-4 max-h-96 overflow-y-auto">
            @forelse ($notifications as $note)
                <div class="mb-2 p-2 border-b text-sm {{ $note->is_read ? 'text-gray-500' : 'text-black font-semibold' }}">
                    {{ $note->message }}
                </div>
            @empty
                <div class="text-center text-gray-500">No notifications</div>
            @endforelse
        </div>
    </div>
</div>

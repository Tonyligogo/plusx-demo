<div class="flex space-x-2">
    <button
        wire:click="$dispatch('increaseStock', {{ $item->id }})"
        class="px-3 py-1 rounded hover:bg-green-600">
        +
    </button>
    <button
        wire:click="$dispatch('decreaseStock', '{{ $item->id }}')"
        class="px-3 py-1 rounded hover:bg-yellow-600">
        -
    </button>
</div>

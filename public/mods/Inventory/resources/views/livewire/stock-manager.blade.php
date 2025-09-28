<div class="p-6">
    <h1 class="text-xl font-bold mb-4">Inventory Management</h1>

    <table class="min-w-full border border-gray-200">
        <thead>
            <tr class="bg-gray-100">
                <th class="px-4 py-2 border">Item</th>
                <th class="px-4 py-2 border">Quantity</th>
                <th class="px-4 py-2 border">Min Stock</th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td class="px-4 py-2 border">{{ $item->name }}</td>
                    <td class="px-4 py-2 border">{{ $item->stock->quantity ?? 0 }}</td>
                    <td class="px-4 py-2 border">{{ $item->stock->min_stock_level ?? '-' }}</td>
                    <td class="px-4 py-2 border">
                        <button wire:click="increaseStock('{{ $item->id }}')"
                            class="px-2 py-1 bg-green-500 rounded">+</button>
                        <button wire:click="decreaseStock('{{ $item->id }}')"
                            class="px-2 py-1 bg-yellow-500 rounded">-</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

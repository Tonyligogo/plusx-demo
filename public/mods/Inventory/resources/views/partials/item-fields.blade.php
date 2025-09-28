<div class="grid grid-cols-2 gap-4 mt-4">
    <div>
        <label class="block text-sm font-medium">Quantity</label>
        <input type="number" wire:model.defer="inventory_quantity" class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div>
        <label class="block text-sm font-medium">Minimum Stock Level</label>
        <input type="number" wire:model.defer="inventory_min_stock_level" class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>
</div>

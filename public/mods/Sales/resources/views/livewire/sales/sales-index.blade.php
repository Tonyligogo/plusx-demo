<div class="p-6 bg-white shadow rounded-lg">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <h1 class="text-2xl font-bold text-gray-800">Sales Management</h1>

        <a href="{{ route('sales.create') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg shadow transition duration-300 ease-in-out">
            + New Sale
        </a>
    </div>

    <!-- Filters -->
    {{-- <div class="flex flex-col sm:flex-row gap-4 mb-6">
        <!-- Search -->
        <input type="text" wire:model.debounce.500ms="search" placeholder="Search by customer or phone"
            class="w-full sm:w-1/3 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">

        <!-- Payment Status -->
        <select wire:model="paymentStatus"
            class="w-full sm:w-1/4 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
            <option value="">All Payment Status</option>
            <option value="pending">Pending</option>
            <option value="paid">Paid</option>
        </select>

        <!-- Date Range -->
        <input type="date" wire:model="dateFrom"
            class="w-full sm:w-1/4 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
        <input type="date" wire:model="dateTo"
            class="w-full sm:w-1/4 border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring focus:ring-blue-200">
    </div> --}}

    <!-- Sales Table -->
    <div class="overflow-x-auto">
        <table class="w-full border border-gray-200 rounded-lg shadow-sm">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-left">Items</th>
                    <th class="p-3 text-left">Subtotal</th>
                    <th class="p-3 text-left">Discount</th>
                    <th class="p-3 text-left">Tax</th>
                    <th class="p-3 text-left">Total</th>
                    <th class="p-3 text-left">Payment Status</th>
                    <th class="p-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($sales as $sale)
                    <tr>
                        <!-- Row Number -->
                        <td class="p-3">
                            {{ ($sales->currentPage() - 1) * $sales->perPage() + $loop->iteration }}
                        </td>
                        <td class="p-3">
                            {{ $sale->customer ? $sale->customer->name : $sale->customer_name }}
                        </td>
                        <td class="p-3">
                            {{ $sale->items->count() }} item(s)
                        </td>
                        <td class="p-3">KSh {{ number_format($sale->subtotal, 2) }}</td>
                        <td class="p-3">KSh {{ number_format($sale->discount, 2) }}</td>
                        <td class="p-3">KSh {{ number_format($sale->tax, 2) }}</td>
                        <td class="p-3 font-bold text-gray-800">KSh {{ number_format($sale->total, 2) }}</td>
                        <td class="p-3">
                            @if ($sale->payment_status === 'paid')
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">Paid</span>
                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                            @endif
                        </td>
                        <td class="p-3 flex justify-end space-x-3">
                            <a href="{{ route('sales.edit', $sale->id) }}"
                                class="text-blue-600 hover:underline text-sm">
                                Edit
                            </a>
                            <a href="{{ route('sales.show', $sale->id) }}"
                                class="text-gray-600 hover:underline text-sm">
                                View
                            </a>
                            <button type="button" wire:click="confirmSaleDeletion({{ json_encode($sale->id) }})"
                                class="text-red-600 hover:underline text-sm">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="p-4 text-center text-gray-500">
                            No sales found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $sales->links() }}
    </div>

    <!-- Delete Confirmation Modal -->
    @if ($confirmingSaleDeletion)
        <div class="fixed inset-0 flex items-center justify-center bg-gray-900 bg-opacity-50 z-50">
            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                <h2 class="text-lg font-bold mb-4">Delete Sale</h2>
                <p class="text-gray-600 mb-6">Are you sure you want to delete this sale? This action cannot be undone.</p>
                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('confirmingSaleDeletion', false)"
                        class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded-lg shadow">
                        Cancel
                    </button>
                    <button wire:click="deleteSale"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg shadow">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>

<div class="p-6 bg-white rounded-lg shadow-md" x-data="{ customerMode: @entangle('customer_mode') }">
    <form wire:submit.prevent="save" class="space-y-6">

        <!-- Customer Selection -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Customer</label>
            <div class="flex items-center gap-4">
                <label class="flex items-center gap-2">
                    <input type="radio" value="existing" x-model="customerMode"
                           wire:model="customer_mode"
                           class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
                    <span>Use Existing Customer</span>
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" value="manual" x-model="customerMode"
                           wire:model="customer_mode"
                           class="text-indigo-600 focus:ring-indigo-500 border-gray-300">
                    <span>Enter Manually</span>
                </label>
            </div>
        </div>

        <!-- Existing Customer Dropdown -->
        <div x-show="customerMode === 'existing'" class="transition-all duration-300">
            <label class="block text-sm font-medium text-gray-700">Select Customer</label>
            <div class="flex space-x-2">
                <select wire:model="customer_id"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                    <option value="">-- Choose Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->email }}</option>
                    @endforeach
                </select>
                <a href="{{ route('customers.create') }}" 
                                   class="px-3 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200"
                                   title="Add new customer"
                                   target="_blank">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    </svg>
                                </a>
            </div>
            @error('customer_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Manual Customer Form -->
        <div x-show="customerMode === 'manual'" class="transition-all duration-300 space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Name</label>
                <input wire:model="customer_name" type="text"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                @error('customer_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Email</label>
                <input wire:model="customer_email" type="email"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                @error('customer_email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Phone</label>
                <input wire:model="customer_phone" type="text"
                       class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                @error('customer_phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Address</label>
                <textarea wire:model="customer_address"
                          class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2"></textarea>
                @error('customer_address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <!-- Sale Items -->
        <div class="space-y-4">
            <label class="block text-sm font-medium text-gray-700">Products</label>

            @foreach ($sale_items as $index => $item)
                <div class="flex items-center gap-4 p-4 border rounded-lg bg-gray-50">
                    <div class="w-1/3">
                        <select wire:model="sale_items.{{ $index }}.product_id"
                                wire:change="updateProductPrice({{ $index }})"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                            <option value="">-- Select Product --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="w-1/6">
                        <input type="number" min="1"
                        wire:model="sale_items.{{ $index }}.quantity"
                        wire:change="updateQuantity({{ $index }})"
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                    </div>
                    <div class="w-1/6">
                        <input type="number" step="0.01"
                               wire:model="sale_items.{{ $index }}.unit_price"
                               wire:input="calculateTotals"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
                    </div>
                    <div class="w-1/6">
                        <input type="number" readonly
                               wire:model="sale_items.{{ $index }}.total_price"
                               class="w-full rounded-lg border-gray-300 bg-gray-100 shadow-sm sm:text-sm p-2">
                    </div>
                    <div class="w-1/6 text-right">
                        <button type="button" wire:click="removeItem({{ $index }})"
                                class="px-3 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600">Remove</button>
                    </div>
                </div>
            @endforeach

            <button type="button" wire:click="addItem"
                    class="px-4 py-2 ">
                + Add Product
            </button>
        </div>

        <!-- Totals -->
        <div class="space-y-2 pt-6 border-t">
            <div class="flex justify-between">
                <span>Subtotal:</span>
                <span>{{ number_format($subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Discount:</span>
                <input type="number" wire:model="discount" wire:input="calculateTotals"
                       class="w-24 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
            </div>
            <div class="flex justify-between">
                <span>Tax:</span>
                <input type="number" wire:model="tax" wire:input="calculateTotals"
                       class="w-24 rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm p-2">
            </div>
            <div class="flex justify-between text-lg font-semibold">
                <span>Total:</span>
                <span>{{ number_format($total, 2) }}</span>
            </div>
        </div>

        {{-- Payment status --}}
        <div class="mb-4">
            <label for="payment_status" class="block text-sm font-medium text-gray-700">
                Payment Status
            </label>
            <select wire:model="payment_status" id="payment_status"
                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                <option value="pending">Pending</option>
                <option value="paid">Paid</option>
            </select>
            @error('payment_status') 
                <span class="text-red-500 text-xs">{{ $message }}</span> 
            @enderror
        </div>
        

        <!-- Submit -->
        <div class="flex justify-end pt-4">
            <button type="submit"
                    class="px-6 py-3 rounded-lg hover:bg-green-700 shadow">
                {{ $sale_id ? 'Update Sale' : 'Create Sale' }}
            </button>
        </div>
    </form>
</div>

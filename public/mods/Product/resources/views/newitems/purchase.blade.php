@extends('product::layouts.master')

@section('title', 'Purchase Product')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex items-center mb-4">
            <a href="{{ route('products.show', $product) }}" 
               class="text-gray-600 hover:text-gray-900 transition-colors duration-150 mr-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Purchase Product</h1>
                <p class="text-gray-600 mt-1">Complete your purchase of {{ $product->name }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Product Information -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">Product Details</h2>
                </div>
                <div class="px-6 py-6">
                    <div class="space-y-4">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $product->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $product->category->name }}</p>
                        </div>

                        @if($product->description)
                            <div>
                                <h4 class="text-sm font-medium text-gray-700 mb-2">Description</h4>
                                <p class="text-gray-600 text-sm">{{ $product->description }}</p>
                            </div>
                        @endif

                        <div class="flex items-center justify-between py-4 border-t border-gray-200">
                            <span class="text-lg text-gray-600">Unit Price:</span>
                            <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                        </div>

                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Available
                            </span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $product->category->name }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchase Form -->
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="px-6 py-4 bg-green-50 border-b border-green-200">
                    <h2 class="text-lg font-semibold text-green-900">Purchase Information</h2>
                </div>
                
                <form action="{{ route('products.purchase', $product) }}" method="POST" class="px-6 py-6">
                    @csrf
                    
                    <!-- Quantity -->
                    <div class="mb-6">
                        <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                            Quantity <span class="text-red-500">*</span>
                        </label>
                        <div class="flex items-center space-x-3">
                            <button type="button" 
                                    onclick="decreaseQuantity()" 
                                    class="px-3 py-2 text-gray-600 bg-gray-100 border border-gray-300 rounded-l-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                </svg>
                            </button>
                            
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity" 
                                   value="{{ old('quantity', 1) }}"
                                   min="1"
                                   class="w-20 px-3 py-2 text-center border-t border-b border-gray-300 focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('quantity') border-red-500 @enderror"
                                   oninput="updateTotal()"
                                   required>
                            
                            <button type="button" 
                                    onclick="increaseQuantity()" 
                                    class="px-3 py-2 text-gray-600 bg-gray-100 border border-gray-300 rounded-r-md hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                            </button>
                        </div>
                        
                        @error('quantity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Notes -->
                    <div class="mb-6">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Purchase Notes (Optional)
                        </label>
                        <textarea name="notes" 
                                  id="notes" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 @error('notes') border-red-500 @enderror"
                                  placeholder="Add any notes about this purchase...">{{ old('notes') }}</textarea>
                        
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Purchase Summary -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-sm font-medium text-gray-700 mb-3">Purchase Summary</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>Product:</span>
                                <span class="font-medium">{{ $product->name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Unit Price:</span>
                                <span class="font-medium">${{ number_format($product->price, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Quantity:</span>
                                <span class="font-medium" id="summary-quantity">1</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                                <span>Total Amount:</span>
                                <span id="total-amount" class="text-green-600">${{ number_format($product->price, 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between space-x-4">
                        <a href="{{ route('products.show', $product) }}" 
                           class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                            Cancel
                        </a>
                        
                        <button type="submit" 
                                class="px-8 py-2 text-sm font-medium text-white bg-green-600 border border-transparent rounded-lg hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200">
                            <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m0 0h7.5"></path>
                            </svg>
                            Complete Purchase
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Purchase Information Notice -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800">
                        Purchase Information
                    </h3>
                    <div class="mt-2 text-sm text-blue-700">
                        <p>
                            This purchase will be recorded in your journal for accounting purposes. 
                            You can view and manage all your transactions from the journal module.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const unitPrice = {{ $product->price }};

function updateTotal() {
    const quantity = parseInt(document.getElementById('quantity').value) || 1;
    const total = unitPrice * quantity;
    
    document.getElementById('summary-quantity').textContent = quantity;
    document.getElementById('total-amount').textContent = '$' + total.toFixed(2);
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value) || 1;
    quantityInput.value = currentValue + 1;
    updateTotal();
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value) || 1;
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
        updateTotal();
    }
}

// Initialize total on page load
document.addEventListener('DOMContentLoaded', function() {
    updateTotal();
});
</script>
@endsection
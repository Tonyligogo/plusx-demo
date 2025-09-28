<x-marketplace::layouts.master>
<div class="max-w-3xl mx-auto">
    <div class="bg-white shadow-lg rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Checkout</h1>

        {{-- Plugin Summary --}}
        <div class="flex items-center gap-6 border-b pb-6 mb-6">
            <<!-- Plugin Icon -->
            @if ($plugin->icon)
            <img src="{{ Storage::url($plugin->icon) }}" 
            class="w-16 h-16 object-contain" 
            alt="{{ $plugin->name }} icon">
            @else    
                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
            @endif
            
            <div>
                <h2 class="text-xl font-semibold text-gray-800">{{ $plugin->name }}</h2>
                <p class="text-gray-600">{{ Str::limit($plugin->description, 100) }}</p>
            </div>
        </div>

        {{-- Pricing Details --}}
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Pricing</h3>
            <p class="text-gray-900 text-xl font-bold">
                {{ strtoupper($plugin->currency) }} {{ number_format($plugin->price, 2) }}
            </p>
            <p class="text-sm text-gray-500">
                {{ $plugin->pricing_type === 'one_time' ? 'One-Time Payment' : ucfirst($plugin->billing_interval) . ' Subscription' }}
            </p>
        </div>

        {{-- Payment Method Selection --}}
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-700 mb-2">Select Payment Method</h3>
            <div class="flex flex-col gap-3">
                <label class="flex items-center space-x-3 border py-3 px-3 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="card" checked>
                    <span class="text-gray-700">Credit/Debit Card</span>
                </label>
                <label class="flex items-center space-x-3 border py-3 px-3 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="paypal">
                    <span class="text-gray-700">PayPal</span>
                </label>
                <label class="flex items-center space-x-3 border py-3 px-3 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="radio" name="payment_method" value="mpesa">
                    <span class="text-gray-700">M-Pesa</span>
                </label>
            </div>
        </div>

        {{-- Confirm Payment --}}
        <form method="POST" action="{{ route('payments.process', $plugin->id) }}">
            @csrf
            <button type="submit" 
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition">
                Confirm & Pay {{ strtoupper($plugin->currency) }} {{ number_format($plugin->price, 2) }}
            </button>
        </form>

        {{-- Cancel / Go Back --}}
        <div class="mt-4 text-center">
            <a href="{{ route('marketplace.show', $plugin->id) }}" 
               class="text-gray-500 hover:text-gray-700 text-sm">
                Cancel and go back
            </a>
        </div>
    </div>
</div>

</x-marketplace::layouts.master>
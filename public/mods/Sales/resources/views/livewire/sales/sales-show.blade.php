<div class="p-6 bg-white shadow rounded-lg">
    <!-- Header -->
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Sale #{{ $sale->id }}</h1>
        <a href="{{ route('sales.index') }}"
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg shadow transition duration-300 ease-in-out">
            ← Back to Sales
        </a>
    </div>

    <!-- Customer Info -->
    <div class="bg-blue-50 p-5 rounded-lg mb-6 border border-blue-100">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">Customer Information</h2>
        @if ($sale->customer)
            <p><span class="font-semibold">Name:</span> {{ $sale->customer->name }}</p>
            <p><span class="font-semibold">Email:</span> {{ $sale->customer->email ?? 'N/A' }}</p>
            <p><span class="font-semibold">Phone:</span> {{ $sale->customer->phone ?? 'N/A' }}</p>
            <p><span class="font-semibold">Address:</span> {{ $sale->customer->address ?? 'N/A' }}</p>
        @else
            <p><span class="font-semibold">Name:</span> {{ $sale->customer_name }}</p>
            <p><span class="font-semibold">Email:</span> {{ $sale->customer_email ?? 'N/A' }}</p>
            <p><span class="font-semibold">Phone:</span> {{ $sale->customer_phone ?? 'N/A' }}</p>
            <p><span class="font-semibold">Address:</span> {{ $sale->customer_address ?? 'N/A' }}</p>
        @endif
    </div>

    <!-- Sale Items -->
    <div class="bg-white p-5 rounded-lg border border-gray-200 shadow-sm">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">Sold Items</h2>
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded-lg">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-left">#</th>
                        <th class="p-3 text-left">Product</th>
                        <th class="p-3 text-left">Quantity</th>
                        <th class="p-3 text-left">Unit Price</th>
                        <th class="p-3 text-left">Total Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($sale->items as $index => $item)
                        <tr>
                            <td class="p-3">{{ $index + 1 }}</td>
                            <td class="p-3">{{ $item->product->name }}</td>
                            <td class="p-3">{{ $item->quantity }}</td>
                            <td class="p-3">KSh {{ number_format($item->unit_price, 2) }}</td>
                            <td class="p-3 font-semibold">KSh {{ number_format($item->total_price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sale Summary -->
    <div class="mt-6 bg-gray-50 p-5 rounded-lg border border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800 mb-3">Payment Summary</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <p><span class="font-semibold">Subtotal:</span> KSh {{ number_format($sale->subtotal, 2) }}</p>
            <p><span class="font-semibold">Discount:</span> KSh {{ number_format($sale->discount, 2) }}</p>
            <p><span class="font-semibold">Tax:</span> KSh {{ number_format($sale->tax, 2) }}</p>
            <p class="text-lg font-bold text-gray-800">
                Total: KSh {{ number_format($sale->total, 2) }}
            </p>
            <p>
                <span class="font-semibold">Payment Status:</span>
                @if ($sale->payment_status === 'paid')
                    <span class="px-3 py-1 rounded-full text-green-700 bg-green-100">Paid</span>
                @else
                    <span class="px-3 py-1 rounded-full text-yellow-700 bg-yellow-100">Pending</span>
                @endif
            </p>
        </div>
    </div>
</div>

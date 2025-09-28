<div class="p-6 bg-white shadow rounded-lg max-w-lg mx-auto">
    <h1 class="text-xl font-bold text-blue-600 mb-4">Customer Details</h1>

    <div class="space-y-3">
        <p><strong>Name:</strong> {{ $customer->name }}</p>
        <p><strong>Email:</strong> {{ $customer->email ?? '—' }}</p>
        <p><strong>Phone:</strong> {{ $customer->phone ?? '—' }}</p>
        <p><strong>Address:</strong> {{ $customer->address ?? '—' }}</p>
        <p><strong>Customer Code:</strong> {{ $customer->customer_code }}</p>
    </div>

    <div class="mt-6 flex justify-between">
        <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Back</a>
        <a href="{{ route('customers.edit', $customer->id) }}"
           class="px-4 py-2 bg-blue-600 text-white rounded shadow hover:bg-blue-700">Edit</a>
    </div>
</div>

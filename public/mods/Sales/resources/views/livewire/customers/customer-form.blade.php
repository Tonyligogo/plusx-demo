<div class="p-6 bg-white shadow rounded-lg max-w-xl mx-auto">
    <h1 class="text-xl font-bold text-blue-600 mb-4">
        {{ $customer_id ? 'Edit Customer' : 'Add New Customer' }}
    </h1>

    <form wire:submit.prevent="save" class="space-y-4">
        <div>
            <label class="block text-sm font-medium">Name</label>
            <input wire:model="name" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Email</label>
            <input wire:model="email" type="email" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            @error('email') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Phone</label>
            <input wire:model="phone" type="text" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500" />
            @error('phone') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Address</label>
            <textarea wire:model="address" rows="3" class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
            @error('address') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('customers.index') }}"
                class="px-4 py-2 bg-gray-300 rounded-lg hover:bg-gray-400">Cancel</a>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700">
                {{ $customer_id ? 'Update' : 'Save' }}
            </button>
        </div>
    </form>
</div>

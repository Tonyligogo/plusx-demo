<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Items Manager</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- Form --}}
    <form wire:submit.prevent="{{ $isEditMode ? 'update' : 'store' }}" class="mb-6 space-y-4">
        <div>
            <label class="block text-sm font-medium">Item Name</label>
            <input type="text" wire:model="name" class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Price</label>
            <input type="number" step="0.01" wire:model="price" class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('price') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium">Description</label>
            <textarea wire:model="description" rows="3" class="w-full rounded border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
            @error('description') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

         <!-- Plugin Fields -->
         {{-- @foreach($extraFields as $field => $default)
         <div>
             <label>{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
             <input wire:model="pluginFields.{{ $field }}" type="text" />
         </div>
     @endforeach --}}
     @if($extraFields)
    @foreach($extraFields as $field => $default)
        <div>
            <label>{{ ucfirst(str_replace('_', ' ', $field)) }}</label>
            <input wire:model="pluginFields.{{ $field }}" type="text" />
        </div>
    @endforeach
@endif

        <div class="flex items-center">
            <input type="checkbox" wire:model="is_active" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
            <label class="ml-2 block text-sm">Active</label>
        </div>

        <button type="submit" class="px-4 py-2 bg-indigo-600 rounded shadow hover:bg-indigo-700">
            {{ $isEditMode ? 'Update Item' : 'Create Item' }}
        </button>

        @if($isEditMode)
            <button type="button" wire:click="resetFields" class="px-4 py-2 bg-gray-500 text-white rounded shadow hover:bg-gray-600 ml-2">
                Cancel
            </button>
        @endif
    </form>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white border border-gray-200 shadow-sm rounded">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 text-left">Name</th>
                    <th class="px-4 py-2 text-left">Price</th>
                    <th class="px-4 py-2 text-left">Description</th>
                    {{-- 🔹 Let plugins add table columns --}}
                    {!! \Modules\Core\Helpers\Hook::run('items.table.columns') !!}
                    {{-- 🔹 End plugin table columns --}}
                    <th class="px-4 py-2 text-center">Active</th>
                    <th class="px-4 py-2 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $item->name }}</td>
                        <td class="px-4 py-2">{{ number_format($item->price, 2) }}</td>
                        <td class="px-4 py-2">{{ $item->description }}</td>
                        {{-- 🔹 Let plugins display column data --}}
                        {!! \Modules\Core\Helpers\Hook::run('items.table.data', $item) !!}
                        {{-- 🔹 End plugin column data --}}
                        <td class="px-4 py-2 text-center">
                            <span class="px-2 py-1 rounded text-xs {{ $item->is_active ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                                {{ $item->is_active ? 'Yes' : 'No' }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center space-x-2">
                            <button wire:click="edit('{{ $item->id }}')" class="px-3 py-1 rounded">Edit</button>
                            <button wire:click="delete('{{ $item->id }}')" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-4 text-center text-gray-500">No items found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    {{-- <div class="mt-4">
        {{ $items->links() }}
    </div> --}}
</div>

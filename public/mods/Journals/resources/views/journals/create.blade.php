<x-accounts::layouts.master>
    <div class="max-w-lg mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-xl font-bold mb-4">Create Journal Entry</h1>

        <form action="{{ route('journals.journals.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="entry_date" class="block font-medium">Entry Date</label>
                <input type="date" id="entry_date" name="entry_date" value="{{ old('entry_date') }}"
                       class="w-full border rounded px-3 py-2">
                @error('entry_date') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="block font-medium">Description</label>
                <input type="text" id="description" name="description" value="{{ old('description') }}"
                       class="w-full border rounded px-3 py-2">
                @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="mb-4">
                <label for="reference" class="block font-medium">Reference</label>
                <input type="text" id="reference" name="reference" value="{{ old('reference') }}"
                       class="w-full border rounded px-3 py-2">
                @error('reference') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end">
                <a href="{{ route('journals.journals.index') }}" class="px-4 py-2 bg-gray-300 rounded mr-2">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                    Save
                </button>
            </div>
        </form>
    </div>
</x-accounts::layouts.master>

<x-accounts::layouts.master>
    <div class="max-w-3xl mx-auto p-6 bg-white shadow rounded">
        <h1 class="text-2xl font-bold mb-4">Journal Entry #{{ $journal->id }}</h1>

        <dl class="grid grid-cols-2 gap-4">
            <div>
                <dt class="font-medium">Entry Date</dt>
                <dd>{{ $journal->entry_date }}</dd>
            </div>
            <div>
                <dt class="font-medium">Reference</dt>
                <dd>{{ $journal->reference }}</dd>
            </div>
            <div>
                <dt class="font-medium">Description</dt>
                <dd>{{ $journal->description }}</dd>
            </div>
            <div>
                <dt class="font-medium">Status</dt>
                <dd>{{ ucfirst($journal->status) }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex space-x-2">
            <a href="{{ route('journals.journals.edit', $journal->id) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Edit</a>
            <a href="{{ route('journals.journals.index') }}"
               class="px-4 py-2 bg-gray-300 rounded">Back</a>
        </div>
    </div>
</x-accounts::layouts.master>

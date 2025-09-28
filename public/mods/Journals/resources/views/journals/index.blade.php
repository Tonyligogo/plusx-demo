<x-accounts::layouts.master>
    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Journal Entries</h1>
            <a href="{{ route('journals.journals.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                + New Journal
            </a>
        </div>

        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-hidden">
            <table class="w-full border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-left">Date</th>
                        <th class="p-3 text-left">Description</th>
                        <th class="p-3 text-left">Reference</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($journals as $journal)
                        <tr class="border-t hover:bg-gray-50">
                            <td class="p-3">{{ $journal->entry_date }}</td>
                            <td class="p-3">{{ $journal->description }}</td>
                            <td class="p-3">{{ $journal->reference }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 text-xs rounded 
                                    @if($journal->status === 'posted') bg-green-100 text-green-700
                                    @elseif($journal->status === 'draft') bg-yellow-100 text-yellow-700
                                    @else bg-gray-100 text-gray-700 @endif">
                                    {{ ucfirst($journal->status) }}
                                </span>
                            </td>
                            <td class="p-3 text-right space-x-2">
                                <a href="{{ route('journals.journals.show', $journal->id) }}" class="text-indigo-600 hover:underline">View</a>
                                <a href="{{ route('journals.journals.edit', $journal->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                <form action="{{ route('journals.journals.destroy', $journal->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-center text-gray-500">No journal entries found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $journals->links() }}
        </div>
    </div>
</x-accounts::layouts.master>

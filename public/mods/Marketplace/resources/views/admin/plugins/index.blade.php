<x-marketplace::layouts.master>
    <div class="max-w-6xl mx-auto px-4 py-10">
        <h1 class="text-2xl font-bold text-blue-700 mb-6">Plugin Submissions</h1>
    
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
    
        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Icon</th>
                        <th class="px-4 py-2">Name</th>
                        <th class="px-4 py-2">Author</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plugins as $plugin)
                        <tr class="border-t">
                            <td class="px-4 py-2">
                                @if($plugin->icon)
                                    <img src="{{ Storage::url($plugin->icon) }}"
                                     alt="icon" 
                                     style="width: 64px; height: 40px;"
                                     >
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif
                            </td>
                            <td class="px-4 py-2">
                                <a href="{{ route('plugins.show', $plugin) }}" class="text-blue-600 hover:underline">
                                    {{ $plugin->name }}
                                </a>
                                <div class="text-sm text-gray-500">v{{ $plugin->version }}</div>
                            </td>
                            <td class="px-4 py-2">{{ $plugin->author_name }} ({{ $plugin->author_email }})</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    @if($plugin->status === 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($plugin->status === 'approved') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($plugin->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="{{ route('plugins.show', $plugin) }}"
                                   class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 text-sm">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">No plugins submitted yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    
        <div class="mt-4">
            {{ $plugins->links() }}
        </div>
    </div>
</x-marketplace::layouts.master>
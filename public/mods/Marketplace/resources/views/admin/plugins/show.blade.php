<x-marketplace::layouts.master>
    <div class="max-w-4xl mx-auto px-6 py-12">
        <!-- Back Navigation -->
        <div class="mb-6">
            <a href="{{ route('plugins.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 font-medium text-sm transition-colors duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back
            </a>
        </div>
        <div class="bg-white shadow-lg rounded-2xl border border-gray-200 overflow-hidden">
            <!-- Header -->
            <div class="flex items-center gap-5 p-6 border-b border-gray-100">
                @if($plugin->icon)
                    <img src="{{ Storage::url($plugin->icon) }}" 
                         class="w-16 h-16 object-contain rounded-lg border border-gray-200" 
                         alt="icon">
                @else
                    <div class="w-16 h-16 flex items-center justify-center bg-gray-100 rounded-lg text-gray-400">
                        <i class="fas fa-puzzle-piece text-2xl"></i>
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">
                        {{ $plugin->name }}
                        <span class="ml-1 text-lg font-medium text-gray-500">v{{ $plugin->version }}</span>
                    </h1>
                    <p class="text-sm text-gray-600">
                        by <span class="font-medium">{{ $plugin->author_name }}</span>
                        (<a href="mailto:{{ $plugin->author_email }}" class="text-blue-600 hover:underline">
                            {{ $plugin->author_email }}
                        </a>)
                    </p>
                </div>
            </div>
    
            <!-- Body -->
            <div class="p-6 space-y-6">
                <!-- Description -->
                <p class="text-gray-700 leading-relaxed">
                    {{ $plugin->description ?? 'No description provided.' }}
                </p>
    
                <!-- Metadata -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-gray-700">
                    <div>
                        <p class="font-semibold text-gray-900">Slug:</p>
                        <p>{{ $plugin->slug }}</p>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Status:</p>
                        <p>
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                @if($plugin->status === 'approved') bg-green-100 text-green-700
                                @elseif($plugin->status === 'pending') bg-yellow-100 text-yellow-700
                                @elseif($plugin->status === 'rejected') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-600 @endif">
                                {{ ucfirst($plugin->status) }}
                            </span>
                        </p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="font-semibold text-gray-900">Source:</p>
                        @if(Str::startsWith($plugin->source_url, 'http'))
                            <a href="{{ $plugin->source_url }}" 
                               target="_blank" 
                               class="text-blue-600 hover:underline break-words">
                                {{ $plugin->source_url }}
                            </a>
                        @else
                            <span class="text-gray-500">Zip file uploaded</span>
                        @endif
                    </div>
                </div>
            </div>
    
            <!-- Actions -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                <form method="POST" action="{{ route('plugins.reject', $plugin) }}">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 rounded-lg bg-red-600 text-white text-sm font-medium hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Reject
                    </button>
                </form>
                <form method="POST" action="{{ route('plugins.approve', $plugin) }}">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        Approve
                    </button>
                </form>
            </div>
        </div>
    </div>
    
</x-marketplace::layouts.master>
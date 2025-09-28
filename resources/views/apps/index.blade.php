<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Apps') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="dark:bg-backgroundDark">
            <div>
                <!-- Header Section -->
                <div class="mb-8">
                    <h1 class="text-4xl font-bold text-primary dark:text-white mb-2">My Apps</h1>
                    <p class="text-gray-600 dark:text-gray-300">Manage all your installed apps here.</p>
                </div>

                <!-- Plugins Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 3xl:grid-cols-4 gap-6">
                    @foreach ($plugins as $plugin)
                        <div
                            class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-800 hover:shadow-md transition-shadow duration-200 overflow-hidden">
                            <div class="p-6">
                                <!-- Plugin Icon/Header -->
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="flex-shrink-0">
                                            @if ($plugin->plugin->icon)
                                                <img src="{{ Storage::url($plugin->plugin->icon) }}"
                                                    class="w-16 h-16 object-contain" alt="{{ $plugin->name }} icon">
                                            @else
                                                <div
                                                    class="w-14 h-14 bg-blue-600 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h5 class="text-lg text-gray-900 dark:text-gray-300 truncate">{{ $plugin->plugin->name }}
                                            </h5>
                                            <div class="flex items-center mt-1">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs bg-blue-100 dark:bg-gray-700 text-primary dark:text-gray-300">
                                                    Plugin
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Plugin Status/Rating -->
                                    <div class="flex items-center text-yellow-400 ml-2">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                            <path
                                                d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z" />
                                        </svg>
                                        <span class="text-sm text-gray-500 dark:text-gray-300 ml-1">4.5</span>
                                    </div>
                                </div>

                                <!-- Plugin Description -->
                                <div class="mb-4">
                                    <p class="text-gray-600 dark:text-gray-300 text-sm leading-relaxed line-clamp-3">
                                        {{ Str::limit($plugin->plugin->description, 100) }}
                                    </p>
                                </div>

                                <!-- Author Information -->
                                <div class="flex items-center justify-between mb-6">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-6 h-6 bg-gray-300 rounded-full flex items-center justify-center">
                                            <svg class="w-3 h-3 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd"
                                                    d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <p class="text-sm text-gray-500 dark:text-gray-300">
                                            <span class="font-medium">{{ $plugin->plugin->author_name ?? 'Unknown' }}</span>
                                        </p>
                                    </div>

                                    <!-- Plugin Stats -->
                                    <div class="flex items-center space-x-3 text-sm text-gray-500 dark:text-gray-300">
                                        <div class="flex items-center space-x-1">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z" />
                                            </svg>
                                            <span>324</span>
                                        </div>
                                        <span class="text-blue-600 font-medium text-xs">v1.0</span>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <a href="{{ route('apps.show', $plugin->id) }}"
                                    class="w-full inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 group">
                                    <span>View Details</span>
                                    <svg class="w-4 h-4 ml-2 group-hover:translate-x-0.5 transition-transform duration-200"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Empty State (when no plugins) -->
                @if ($plugins->count() === 0)
                    <div class="text-center py-12">
                        <div class="w-24 h-24 mx-auto mb-6 bg-gray-100 rounded-full flex items-center justify-center">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No plugins available</h3>
                        <p class="text-gray-500 mb-6">You have not installed any plugins yet</p>
                        <button
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm rounded-lg transition-colors duration-200">
                            Refresh Page
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Apps') }}
        </h2>
    </x-slot>
    <div class="p-6">
        <div class="dark:bg-backgroundDark">
            <div class="max-w-4xl mx-auto">
                <!-- Back Navigation -->
                <div class="mb-6">
                    <a href="{{ route('apps.index') }}" class="inline-flex items-center text-primary text-sm dark:text-white">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back
                    </a>
                </div>
            
                <!-- Plugin Header -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-800 overflow-hidden">
                    <!-- Hero Section -->
                    <div class="px-8 pt-12 pb-6">
                        <div class="flex items-center space-x-6 pb-6 border-b border-gray-200 dark:border-gray-600">
                            <!-- Plugin Icon -->
                            @if ($plugin->plugin->icon)
                            <img src="{{ Storage::url($plugin->plugin->icon) }}" 
                            class="w-16 h-16 object-contain" 
                            alt="{{ $plugin->plugin->name }} icon">
                            @else    
                                <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center flex-shrink-0">
                                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                    </svg>
                                </div>
                            @endif
                            
                            <!-- Plugin Info -->
                            <div class="flex-1 min-w-0">
                                <h1 class="text-3xl font-bold dark:text-white mb-2">{{ $plugin->plugin->name }}</h1>
                                <div class="flex items-center space-x-4 dark:text-white">
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium">By {{ $plugin->plugin->author_name ?? 'Unknown' }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="font-medium">Version {{ $plugin->version }}</span>
                                    </div>
                                    <div class="flex items-center text-yellow-300">
                                        <svg class="w-4 h-4 fill-current mr-1" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                        <span class='text-black dark:text-white'>4.8 stars</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            
                    <!-- Content Section -->
                    <div class="p-8">
                        <div>
                            <!-- Main Content -->
                            <div class="space-y-8">
                                <!-- What this plugin does -->
                                <div>
                                    <h2 class="text-2xl text-gray-900 dark:text-white mb-4">What does this plugin do?</h2>
                                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed text-lg">{{ $plugin->plugin->description }}</p>
                                    
                                </div>
            
                                <!-- What happens after Uninstall -->
                                <div>
                                    <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-4">What happens after uninstall</h2>
                                    <div class="pl-6">
                                        <div class="space-y-3">
                                            <div class="flex items-start space-x-3">
                                                <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">1</div>
                                                <p class="text-gray-700 dark:text-gray-300">
                                                    You only get acces to the data and functionality that is provided by our core module. This is what you had when you first started, before installing this plugin.
                                                </p>
                                            </div>
                                            <div class="flex items-start space-x-3">
                                                <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">2</div>
                                                <p class="text-gray-700 dark:text-gray-300">
                                                    All the extra functionality that came with the plugin will no longer be available.
                                                </p>
                                            </div>
                                            <div class="flex items-start space-x-3">
                                                <div class="w-6 h-6 bg-gray-200 text-gray-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0 mt-0.5">3</div>
                                                <p class="text-gray-700 dark:text-gray-300">
                                                    Any data that was added by the plugin will no longer be available
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
            
                                {{-- uninstall button --}}
                                <form method="POST" action="{{ route('marketplace.uninstall', $plugin->id) }}" class="w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-4 px-6 rounded-lg transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 flex items-center justify-center space-x-2 text-lg">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                                        </svg>
                                        <span>Uninstall Plugin</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
        </div>
</div>
</x-app-layout>
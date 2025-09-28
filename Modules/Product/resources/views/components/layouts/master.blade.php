<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Items') }}
        </h2>
    </x-slot>
    <!-- Navigation -->
    <nav class="border-b border-gray-200">
            <div class="h-16 place-content-center pl-6">
                <!-- Navigation Links -->
                <div class="flex items-center space-x-8">
                    <a href="{{ route('newitems.index') }}" 
                       class="text-gray-900 dark:text-gray-300 px-3 py-2 {{ request()->routeIs('newitems.*') ? 'text-primary border-b-2 border-primary' : '' }}">
                        Products
                    </a>
                    <a href="{{ route('categories.index') }}" 
                       class="text-gray-900 dark:text-gray-300 px-3 py-2 {{ request()->routeIs('categories.*') ? 'text-primary border-b-2 border-primary' : '' }}">
                        Categories
                    </a>
                </div>
            </div>
    </nav>

    <div class="p-6">
        <div class="dark:bg-backgroundDark">
            {{ $slot }}
        </div>
    </div>
    <!-- Success/Error Toast Notifications -->
    @if(session('success') || session('error'))
        <div x-data="{ show: true }" 
             x-init="setTimeout(() => show = false, 5000)"
             x-show="show" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 transform translate-x-full"
             x-transition:enter-end="opacity-100 transform translate-x-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 transform translate-x-0"
             x-transition:leave-end="opacity-0 transform translate-x-full"
             class="fixed top-4 right-4 z-50 max-w-sm w-full">
            
            @if(session('success'))
                <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>{{ session('success') }}</span>
                        <button @click="show = false" class="ml-auto text-white hover:text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>{{ session('error') }}</span>
                        <button @click="show = false" class="ml-auto text-white hover:text-gray-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endif
</x-app-layout>
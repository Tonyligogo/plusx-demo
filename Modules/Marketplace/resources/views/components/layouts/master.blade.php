<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Marketplace') }}
        </h2>
    </x-slot>

    <div class="p-6">
        <div class="dark:bg-backgroundDark overflow-hidden">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>

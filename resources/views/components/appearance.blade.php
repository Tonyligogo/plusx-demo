<x-action-section>
    <x-slot name="title">
        {{ __('Appearance') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Update your appearance settings') }}
    </x-slot>

    <x-slot name="content">
        <div class="max-w-xl text-sm text-gray-600 dark:text-gray-400">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Before deleting your account, please download any data or information that you wish to retain.') }}
        </div>

        <div class="mt-5">
            @livewire('theme-switcher')
        </div>
    </x-slot>
</x-action-section>

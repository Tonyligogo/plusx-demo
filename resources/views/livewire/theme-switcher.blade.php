<div 
    x-data="{ 
        theme: @entangle('theme'),
        applyTheme(newTheme) {
            this.theme = newTheme;
            
            if (newTheme === 'dark' || (newTheme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', newTheme);
            } else {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', newTheme);
            }
        }
    }"
    x-init="
        // Initialize theme on component load
        const savedTheme = localStorage.getItem('theme') || 'system';
        $wire.setTheme(savedTheme);
        applyTheme(savedTheme);
        
        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (theme === 'system') {
                applyTheme('system');
            }
        });
    "
    @theme-changed.window="applyTheme($event.detail.theme)"
>
    <div class="inline-flex rounded-lg bg-gray-100 dark:bg-gray-800 p-1">
        {{-- Light Theme Button --}}
        <button
            wire:click="setTheme('light')"
            x-bind:class="{
                'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm': theme === 'light',
                'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300': theme !== 'light'
            }"
            class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-all duration-200"
        >
            {{-- Sun Icon --}}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            {{ __('Light') }}
        </button>

        {{-- Dark Theme Button --}}
        <button
            wire:click="setTheme('dark')"
            x-bind:class="{
                'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm': theme === 'dark',
                'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300': theme !== 'dark'
            }"
            class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-all duration-200"
        >
            {{-- Moon Icon --}}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
            </svg>
            {{ __('Dark') }}
        </button>

        {{-- System Theme Button --}}
        <button
            wire:click="setTheme('system')"
            x-bind:class="{
                'bg-white dark:bg-gray-700 text-gray-900 dark:text-white shadow-sm': theme === 'system',
                'text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300': theme !== 'system'
            }"
            class="inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-all duration-200"
        >
            {{-- Computer Desktop Icon --}}
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            {{ __('System') }}
        </button>
    </div>
</div>

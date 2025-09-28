<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const theme = localStorage.getItem('theme') || 'system';
                
                function applyTheme(theme) {
                    if (theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                }
                
                applyTheme(theme);
            })();
            </script>
            
            <style>
            html {
                background-color: oklch(1 0 0);
            }
            
            html.dark {
                background-color: oklch(0.145 0 0);
            }
            </style>

        <title>{{ config('app.name', 'PlusxOs') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        <x-banner />
    
        <div class="h-screen bg-gray-100 dark:bg-gray-900 grid lg:grid-cols-[256px_1fr] overflow-hidden"> 
            <aside class="w-full bg-white dark:bg-gray-800 shadow-xl border-r border-gray-200 dark:border-gray-700 hidden lg:block">
                @livewire('navigation-menu') 
            </aside>
    
            <div class="flex-1 flex flex-col h-screen overflow-auto"> 
                
                {{-- Mobile Header --}}
                <header class="w-full bg-white dark:bg-gray-800 shadow-md lg:hidden">
                    @livewire('header-nav')
                </header>
    
                @if (isset($header))
                <div class="flex-shrink-0 w-full h-16 place-content-center pl-6 border-b border-gray-300 dark:border-gray-700"> <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100"> {{ $header }} </h1> </div>
                @endif
    
                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
        
        @stack('modals')
        @livewireScripts
    </body>
</html>

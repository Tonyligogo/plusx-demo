import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // 'primary' will become 'bg-primary', 'text-primary', etc.
                'primary': {
                  DEFAULT: '#3762FA', // Your main primary shade
                  'light': '#f4fafd', // A lighter shade for hover/focus
                  'dark': '#0056b3',  // A darker shade for active states
                },
                // 'secondary' will become 'bg-secondary', 'text-secondary', etc.
                'secondary': {
                  DEFAULT: '#17365F',
                  'light': '#a8aeb4',
                  'dark': '#5a6268',
                },
                // gives a dark background
                'backgroundDark': '#111827',
                // You can also define a simple color without shades
                'success': '#28a745',
              },
        },
    },

    plugins: [forms, typography],
};

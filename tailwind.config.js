import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                    bg: '#09090b',        // Main dark background
                    surface: '#18181b',   // Chat panels, cards
                    primary: '#ec4899',   // ← Changed to soft warm pink-500
                    accent: '#f472b6',    // ← Soft pink-400 for glows & highlights // Fuchsia-500 - Secondary glow & highlight
            }
        },
    },

    plugins: [forms],

    darkMode: 'class',
};

import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                primary: '#063D52',   // Dark Teal
                secondary: '#F9A826', // Gold/Orange
            },
            fontFamily: {
                // Inter becomes the default for all normal text
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                // DM Serif Display is registered as the serif font
                serif: ['"DM Serif Display"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms, typography],
};
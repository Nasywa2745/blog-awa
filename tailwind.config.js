import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

   theme: {
    extend: {
        fontFamily: {
            sans: ['Figtree', ...defaultTheme.fontFamily.sans],
        },
        colors: {
            'blush-purple': '#CDB4DB',
            'blush-pink': '#FFC8DD',
            'blush-rose': '#FFAFCC',
            'blush-skye': '#BDE0FE',
            'blush-blue': '#A2D2FF',
        },
    },
},

    plugins: [forms],
};

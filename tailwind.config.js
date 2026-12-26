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
            colors: {
                brand: {
                    primary: '#1b3358',
                    'primary-hover': '#12223c',
                    secondary: '#0EA5E9',
                    accent: '#e5ad41',
                    bg: '#F8FAFC',
                    surface: '#FFFFFF',
                    text: '#334155',
                    'text-secondary': '#64748B',
                    border: '#CBD5E1',
                },
            },
            fontFamily: {
                sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
                display: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(12px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.35s cubic-bezier(0.22, 1, 0.36, 1) forwards',
            },
        },
    },

    plugins: [forms],
};

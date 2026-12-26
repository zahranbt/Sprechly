import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

// Semua warna diambil dari logo: navy, emas, dan abu-abu yang sedikit kebiruan.
// Merah (danger) hanya untuk pesan salah dan tombol hapus.
const neutral = {
    50: '#f6f8fb',
    100: '#edf1f7',
    200: '#dde4ee',
    300: '#c3cedd',
    400: '#8fa0b8',
    500: '#5c6f89',
    600: '#475a75',
    700: '#33465f',
    800: '#223550',
    900: '#14253f',
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            colors: {
                navy: {
                    DEFAULT: '#1b3358',
                    light: '#34568a',
                    dark: '#12223c',
                    tint: '#dbe4f1',
                },
                gold: {
                    DEFAULT: '#e5ad41',
                    light: '#f0c56d',
                    dark: '#8a5a0b',
                    tint: '#f9ecd0',
                },
                danger: {
                    DEFAULT: '#b3261e',
                    dark: '#8f1d17',
                    tint: '#fcefed',
                },
                slate: neutral,
                gray: neutral,
                brand: {
                    primary: '#1b3358',
                    'primary-hover': '#12223c',
                    secondary: '#e5ad41',
                    accent: '#e5ad41',
                    bg: neutral[50],
                    surface: '#ffffff',
                    text: neutral[700],
                    'text-secondary': neutral[500],
                    border: neutral[200],
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};

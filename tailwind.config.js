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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50:  '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                },
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            boxShadow: {
                'card':    '0 2px 12px 0 rgba(15,23,42,0.06)',
                'card-lg': '0 4px 24px 0 rgba(15,23,42,0.08)',
                'brand':   '0 8px 24px 0 rgba(22,163,74,0.30)',
                'brand-lg':'0 12px 32px 0 rgba(22,163,74,0.38)',
                'drawer':  '0 -8px 40px 0 rgba(15,23,42,0.12)',
            },
            animation: {
                'slide-up':   'slideUp 0.3s cubic-bezier(0.32, 0.72, 0, 1)',
                'fade-in':    'fadeIn 0.2s ease-out',
                'bounce-in':  'bounceIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            keyframes: {
                slideUp: {
                    '0%':   { transform: 'translateY(100%)', opacity: '0' },
                    '100%': { transform: 'translateY(0)',    opacity: '1' },
                },
                fadeIn: {
                    '0%':   { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                bounceIn: {
                    '0%':   { transform: 'scale(0.8)', opacity: '0' },
                    '100%': { transform: 'scale(1)',   opacity: '1' },
                },
            },
        },
    },

    plugins: [forms],
};

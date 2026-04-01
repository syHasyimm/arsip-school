import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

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
                surface: '#f7f9fb',
                'surface-bright': '#f7f9fb',
                'surface-dim': '#d8dadc',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f2f4f6',
                'surface-container': '#eceef0',
                'surface-container-high': '#e6e8ea',
                'surface-container-highest': '#e0e3e5',
                primary: '#00288e',
                'primary-container': '#1e40af',
                'on-primary': '#ffffff',
                'on-primary-container': '#a8b8ff',
                secondary: '#515f74',
                'secondary-container': '#d5e3fc',
                tertiary: '#003c36',
                error: '#ba1a1a',
                'error-container': '#ffdad6',
                'on-surface': '#191c1e',
                'outline': '#757684',
                'outline-variant': '#c4c5d5',
            },
            boxShadow: {
                'ambient': '0 20px 50px rgba(25, 28, 30, 0.06)',
            }
        },
    },

    plugins: [forms],
};

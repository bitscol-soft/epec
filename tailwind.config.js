const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                /* EPEC design tokens (docs/03-UI-DESIGN-SYSTEM.md) */
                navy: { DEFAULT: '#0E2E50', 2: '#0A2138', 3: '#143A5E' },
                steel: { DEFAULT: '#1966B2', 2: '#1F94D2' },
                cta: { DEFAULT: '#F15A25', dark: '#D9481B' },
                epec: {
                    ink: '#131B24', body: '#42536A', muted: '#71839B',
                    paper: '#F5F7FA', line: '#DFE6EE',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Archivo', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 10px 34px rgba(14,46,80,.10), inset 0 1px 0 rgba(255,255,255,.85)',
                lift: '0 22px 48px rgba(14,46,80,.18), inset 0 1px 0 rgba(255,255,255,.5)',
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
};

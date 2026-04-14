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
            colors: {
                ui: {
                    canvas: '#f5f5f5',
                    surface: '#ffffff',
                    sidebar: '#fafafa',
                    sidebarHover: 'rgb(0 0 0 / 0.04)',
                    sidebarActive: '#fff5f3',
                    sidebarLine: '#ededed',
                    border: '#e8e8e8',
                    text: '#1f1f1f',
                    muted: '#6b6b6b',
                    accent: '#de4c41',
                    accentHover: '#c73e35',
                    accentSoft: '#fff0ee',
                    accentWash: '#ffeae7',
                    danger: '#b42318',
                    secondary: '#f7a08f',
                    secondaryHover: '#e88b7a',
                },
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                popover:
                    '0 4px 24px rgb(0 0 0 / 0.08), 0 0 1px rgb(0 0 0 / 0.06)',
                row: '0 1px 0 rgb(0 0 0 / 0.04)',
            },
        },
    },

    plugins: [forms],
};

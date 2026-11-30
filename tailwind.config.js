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
                ac: {
                    ink: 'var(--ac-ink)',
                    'ink-soft': 'var(--ac-ink-soft)',
                    surface: 'var(--ac-surface)',
                    raised: 'var(--ac-surface-raised)',
                    sidebar: 'var(--ac-sidebar)',
                    accent: 'var(--ac-accent)',
                    'accent-strong': 'var(--ac-accent-strong)',
                    'accent-muted': 'var(--ac-accent-muted)',
                    border: 'var(--ac-border)',
                    muted: 'var(--ac-muted)',
                },
            },
            fontFamily: {
                sans: ['Manrope', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};

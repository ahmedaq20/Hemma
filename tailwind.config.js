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
                ds: {
                    ocean: {
                        950: '#06101d',
                        900: '#09172a',
                        850: '#0d2038',
                        800: '#102a46',
                    },
                    cyan: {
                        500: '#16c8ff',
                        400: '#38d7ff',
                        300: '#7be7ff',
                    },
                    blue: {
                        700: '#1d4ed8',
                        600: '#2563eb',
                        500: '#3b82f6',
                    },
                    surface: {
                        DEFAULT: 'var(--ds-surface)',
                        muted: 'var(--ds-surface-muted)',
                        raised: 'var(--ds-surface-raised)',
                    },
                    text: {
                        DEFAULT: 'var(--ds-text)',
                        soft: 'var(--ds-text-soft)',
                        muted: 'var(--ds-text-muted)',
                    },
                    border: {
                        DEFAULT: 'var(--ds-border)',
                        soft: 'var(--ds-border-soft)',
                    },
                },
            },
            fontFamily: {
                sans: ['Inter', 'Cairo', 'Alexandria', 'IBM Plex Sans Arabic', ...defaultTheme.fontFamily.sans],
                arabic: ['Cairo', 'IBM Plex Sans Arabic', 'Alexandria', ...defaultTheme.fontFamily.sans],
                display: ['Plus Jakarta Sans', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            borderRadius: {
                ds: 'var(--ds-radius-md)',
                'ds-card': 'var(--ds-radius-lg)',
                'ds-panel': 'var(--ds-radius-xl)',
            },
            boxShadow: {
                'ds-card': 'var(--ds-shadow-card)',
                'ds-soft': 'var(--ds-shadow-soft)',
                'ds-glow': 'var(--ds-shadow-glow)',
            },
            transitionTimingFunction: {
                ds: 'var(--ds-ease-standard)',
            },
        },
    },

    plugins: [forms],
};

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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                pastel: {
                    cream: '#FAF8F5',
                    mint: {
                        50: '#F0FDF4',
                        100: '#DCFCE7',
                        200: '#BBF7D0',
                        300: '#86EFAC',
                        400: '#4ADE80',
                        500: '#22C55E',
                        600: '#16A34A',
                        700: '#15803D',
                        800: '#166534',
                        900: '#14532D',
                    },
                    peach: {
                        50: '#FFF7ED',
                        100: '#FFEDD5',
                        200: '#FED7AA',
                        300: '#FDBA74',
                        400: '#FB923C',
                        500: '#F97316',
                        600: '#EA580C',
                        700: '#C2410C',
                        800: '#9A3412',
                        900: '#7C2D12',
                    },
                    coral: {
                        50: '#FFF1F2',
                        100: '#FFE4E6',
                        200: '#FECDD3',
                        300: '#FDA4AF',
                        400: '#FB7185',
                        500: '#F43F5E',
                        600: '#E11D48',
                    },
                    butter: {
                        50: '#FEFCE8',
                        100: '#FEF9C3',
                        200: '#FEF08A',
                        300: '#FDE047',
                        400: '#FACC15',
                        500: '#EAB308',
                        600: '#CA8A04',
                        700: '#A16207',
                    },
                    sky: {
                        50: '#F0F9FF',
                        100: '#E0F2FE',
                        200: '#BAE6FD',
                        300: '#7DD3FC',
                        400: '#38BDF8',
                        500: '#0EA5E9',
                        600: '#0284C7',
                    },
                    lavender: {
                        50: '#F5F3FF',
                        100: '#EDE9FE',
                        200: '#DDD6FE',
                        300: '#C4B5FD',
                        400: '#A78BFA',
                        500: '#8B5CF6',
                        600: '#7C3AED',
                    },
                },
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            boxShadow: {
                'cute': '0 10px 30px -5px rgba(0, 0, 0, 0.04), 0 4px 10px -2px rgba(0, 0, 0, 0.02)',
                'cute-lg': '0 20px 40px -10px rgba(0, 0, 0, 0.06), 0 8px 16px -4px rgba(0, 0, 0, 0.03)',
            },
        },
    },

    plugins: [forms],
};

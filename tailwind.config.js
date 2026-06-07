import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            colors: {
                brand: {
                    neon:  '#ddff3b',
                    dark:  '#030712',
                    blue:  '#070e1b',
                    slate: '#0d1b2a',
                },
            },
            fontFamily: {
                sans:          ['Outfit', ...defaultTheme.fontFamily.sans],
                gaming:        ['Cinzel', 'serif'],
                display:       ['"Cinzel Decorative"', 'serif'],
                'mono-gaming': ['"Space Grotesk"', 'sans-serif'],
            },
            fontSize: {
                '4xs': ['0.5rem',  { lineHeight: '0.75rem' }],
                '3xs': ['0.6rem',  { lineHeight: '0.875rem' }],
                '2xs': ['0.65rem', { lineHeight: '1rem' }],
            },
            boxShadow: {
                'neon-sm':  '0 0 10px rgba(221, 255, 59, 0.20)',
                'neon':     '0 0 20px rgba(221, 255, 59, 0.30)',
                'neon-lg':  '0 0 40px rgba(221, 255, 59, 0.35)',
                'cyan-sm':  '0 0 10px rgba(6, 182, 212, 0.20)',
                'cyan':     '0 0 20px rgba(6, 182, 212, 0.30)',
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-neon':   'linear-gradient(135deg, #ddff3b, #a3ff00)',
                'gradient-gaming': 'linear-gradient(135deg, #0b1329 0%, #030712 100%)',
            },
            animation: {
                'fade-in-up':   'fadeInUp 0.55s ease both',
                'pulse-slow':   'pulse 4s ease-in-out infinite',
                'spin-slow':    'spin 8s linear infinite',
                'neon-pulse':   'neonPulse 3s ease-in-out infinite',
            },
            keyframes: {
                fadeInUp: {
                    '0%':   { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                neonPulse: {
                    '0%, 100%': { textShadow: '0 0 8px rgba(221,255,59,0.6)' },
                    '50%':      { textShadow: '0 0 24px rgba(221,255,59,1.0), 0 0 48px rgba(221,255,59,0.4)' },
                },
            },
            spacing: {
                '1/10': '10%',
            },
        },
    },

    plugins: [forms],
};

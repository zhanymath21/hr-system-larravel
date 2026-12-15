import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],

    // 👇 SAFELIST — class dinamis yang tidak literal di blade
    safelist: [
        // Status colors (employee status badge)
        'bg-emerald-500', 'bg-emerald-600', 'bg-emerald-700',
        'bg-amber-500',  'bg-amber-600',  'bg-amber-700',
        'bg-sky-500',    'bg-sky-600',    'bg-sky-700',
        'bg-rose-500',   'bg-rose-600',   'bg-rose-700',
        'bg-slate-400',  'bg-slate-500',  'bg-slate-600',

        // Background tints
        'bg-emerald-50', 'bg-emerald-100', 'bg-emerald-200',
        'bg-amber-50',   'bg-amber-100',   'bg-amber-200',
        'bg-sky-50',     'bg-sky-100',     'bg-sky-200',
        'bg-rose-50',    'bg-rose-100',    'bg-rose-200',
        'bg-teal-200',

        // Text colors
        'text-emerald-600', 'text-emerald-700', 'text-emerald-800', 'text-emerald-900',
        'text-amber-600',   'text-amber-700',
        'text-sky-600',     'text-sky-700',
        'text-rose-600',    'text-rose-700',
        'text-slate-700',

        // Border colors
        'border-emerald-100', 'border-emerald-200', 'border-emerald-500',
        'border-amber-100',   'border-amber-200',
        'border-sky-100',     'border-sky-200',
        'border-rose-100',    'border-rose-200',

        // Ring colors
        'ring-emerald-50', 'ring-amber-50', 'ring-sky-50', 'ring-rose-50', 'ring-slate-50',
        'ring-emerald-500', 'ring-amber-500', 'ring-sky-500', 'ring-rose-500',

        // Gradients (for hero header, avatar, buttons)
        'from-emerald-500', 'from-emerald-600',
        'to-emerald-600',   'to-teal-600',
        'via-emerald-600',
        'from-emerald-50',  'from-white',
        'via-emerald-50/60', 'to-white',

        // Shadows
        'shadow-emerald-500/5', 'shadow-emerald-500/30', 'shadow-emerald-500/40',
        'shadow-amber-500/30',  'shadow-sky-500/30',     'shadow-rose-500/30',

        // Opacity variants (blur blobs)
        'bg-emerald-200/30', 'bg-teal-200/20',

        // Badge colors (from x-badge component)
        'bg-emerald-100', 'bg-amber-100', 'bg-sky-100', 'bg-rose-100', 'bg-slate-100',
        'text-emerald-800', 'text-amber-800', 'text-sky-800', 'text-rose-800', 'text-slate-800',
        'ring-emerald-200', 'ring-amber-200', 'ring-sky-200', 'ring-rose-200', 'ring-slate-200',
    ],
};
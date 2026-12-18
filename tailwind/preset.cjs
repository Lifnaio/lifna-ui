const defaultTheme = require('tailwindcss/defaultTheme');
const forms = require('@tailwindcss/forms');
const typography = require('@tailwindcss/typography');
const tokens = require('../tokens/tokens.json');

// Theme colours point at CSS variables from css/tokens.css, so one class works in light and dark.
const v = name => `rgb(var(--lifna-${name}) / <alpha-value>)`;
const tone = name => ({ DEFAULT: v(name), fg: v(`${name}-fg`), soft: v(`${name}-soft`), line: v(`${name}-line`) });

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [],
    darkMode: ['selector', '[data-theme="dark"]'],
    theme: {
        extend: {
            fontFamily: {
                sans: [tokens.font.sans, ...defaultTheme.fontFamily.sans],
                mono: [tokens.font.mono, ...defaultTheme.fontFamily.mono],
            },
            fontSize: {
                '2xs': ['0.6875rem', { lineHeight: '1rem' }],
            },
            colors: {
                purple: tokens.color.purple,
                canvas: v('canvas'),
                surface: v('surface'),
                subtle: v('subtle'),
                line: { DEFAULT: v('line'), strong: v('line-strong') },
                fg: { DEFAULT: v('fg'), muted: v('fg-muted'), subtle: v('fg-subtle'), inverse: v('fg-inverse') },
                accent: tone('accent'),
                success: tone('success'),
                warning: tone('warning'),
                danger: tone('danger'),
                info: tone('info'),
                'chart-grid': v('chart-grid'),
                // Kept for apps written against v0.1: primary is the accent, muted is secondary text.
                primary: { DEFAULT: v('accent'), hover: v('accent'), soft: v('accent-soft') },
                muted: v('fg-muted'),
            },
            borderColor: {
                DEFAULT: v('line'),
            },
            ringColor: {
                DEFAULT: v('accent'),
            },
            borderRadius: {
                card: tokens.radius.card,
                control: tokens.radius.control,
            },
            boxShadow: {
                surface: 'var(--lifna-shadow-surface)',
                overlay: 'var(--lifna-shadow-overlay)',
            },
        },
    },
    plugins: [forms, typography],
};

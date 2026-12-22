const defaultTheme = require('tailwindcss/defaultTheme');
const forms = require('@tailwindcss/forms');
const typography = require('@tailwindcss/typography');
const tokens = require('../tokens/tokens.json');

// Theme colours point at CSS variables from css/tokens.css, so one class works in light and dark.
const v = name => `rgb(var(--lifna-${name}) / <alpha-value>)`;
// Each tone: DEFAULT for dots, strokes and focus; fg for text; soft and line for tinted surfaces; solid and on for filled
// controls. Hover and pressed states are their own tokens, not opacity, so the text on them keeps its contrast.
const tone = name => ({
    DEFAULT: v(name),
    fg: v(`${name}-fg`),
    soft: v(`${name}-soft`),
    'soft-active': v(`${name}-soft-active`),
    line: v(`${name}-line`),
    solid: v(`${name}-solid`),
    'solid-hover': v(`${name}-solid-hover`),
    'solid-active': v(`${name}-solid-active`),
    on: v(`${name}-on`),
});

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [],
    darkMode: ['selector', '[data-theme="dark"]'],
    // Hover styles only where a pointer can hover. On touch screens a tapped control otherwise keeps its
    // hover colour until something else is tapped, which reads as "still pressed".
    future: { hoverOnlyWhenSupported: true },
    theme: {
        // Tailwind's breakpoints in em, not px: the same at the default 16px, but when someone raises the
        // browser's text size the layout steps down to the narrower design instead of overflowing.
        screens: { sm: '40em', md: '48em', lg: '64em', xl: '80em', '2xl': '96em' },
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
                sidebar: v('sidebar'),
                // Logs stay dark in both themes: the same terminal surface wherever output is shown.
                terminal: {
                    DEFAULT: v('terminal'),
                    header: v('terminal-header'),
                    line: v('terminal-line'),
                    fg: v('terminal-fg'),
                    muted: v('terminal-muted'),
                    error: v('terminal-error'),
                    'error-bg': v('terminal-error-bg'),
                    warning: v('terminal-warning'),
                    success: v('terminal-success'),
                },
                surface: v('surface'),
                subtle: { DEFAULT: v('subtle'), active: v('subtle-active') },
                ink: { hover: v('ink-hover'), active: v('ink-active') },
                line: { DEFAULT: v('line'), strong: v('line-strong'), control: v('line-control') },
                fg: { DEFAULT: v('fg'), muted: v('fg-muted'), subtle: v('fg-subtle'), inverse: v('fg-inverse') },
                accent: tone('accent'),
                success: tone('success'),
                warning: tone('warning'),
                danger: tone('danger'),
                info: tone('info'),
                'chart-grid': v('chart-grid'),
                brand: { DEFAULT: v('brand'), on: v('on-brand') },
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
            keyframes: {
                indeterminate: { '0%': { transform: 'translateX(-100%)' }, '100%': { transform: 'translateX(300%)' } },
            },
            animation: {
                indeterminate: 'indeterminate 1.4s ease-in-out infinite',
            },
            boxShadow: {
                surface: 'var(--lifna-shadow-surface)',
                overlay: 'var(--lifna-shadow-overlay)',
            },
        },
    },
    plugins: [forms, typography],
};

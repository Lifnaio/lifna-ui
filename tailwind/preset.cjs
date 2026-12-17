const defaultTheme = require('tailwindcss/defaultTheme');
const forms = require('@tailwindcss/forms');
const typography = require('@tailwindcss/typography');
const tokens = require('../tokens/tokens.json');

const c = tokens.color;

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [],
    theme: {
        extend: {
            fontFamily: {
                sans: [tokens.font.sans, ...defaultTheme.fontFamily.sans],
                mono: [tokens.font.mono, ...defaultTheme.fontFamily.mono],
            },
            // Apps write text-sm for most UI copy; 13px gives the denser, tool-like feel without touching every view.
            fontSize: {
                sm: ['0.8125rem', { lineHeight: '1.25rem' }],
            },
            colors: {
                purple: c.purple,
                // Views use slate-* everywhere, so the neutral greys replace slate rather than adding a new name.
                slate: c.neutral,
                gray: c.neutral,
                primary: { DEFAULT: c.primary, hover: c['primary-hover'], soft: c['primary-soft'] },
                canvas: c.canvas,
                surface: c.surface,
                muted: c.muted,
            },
            borderRadius: {
                card: tokens.radius.card,
                control: tokens.radius.control,
                lg: tokens.radius.control,
                xl: tokens.radius.card,
                '2xl': '12px',
            },
            boxShadow: {
                surface: tokens.shadow.surface,
                sm: tokens.shadow.surface,
            },
        },
    },
    plugins: [forms, typography],
};

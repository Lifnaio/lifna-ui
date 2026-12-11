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
            },
            colors: {
                purple: c.purple,
                primary: { DEFAULT: c.primary, hover: c['primary-hover'], soft: c['primary-soft'] },
                canvas: c.canvas,
                surface: c.surface,
                muted: c.muted,
            },
            borderRadius: {
                card: tokens.radius.card,
                control: tokens.radius.control,
            },
            boxShadow: {
                surface: tokens.shadow.surface,
            },
        },
    },
    plugins: [forms, typography],
};

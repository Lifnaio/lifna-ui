# Sign-in pages

One layout and five small parts for sign-in, registration, password reset, email confirmation, two-factor and invitation pages, so every product's front door looks and behaves the same.

| Part | What it is |
| --- | --- |
| `auth-shell` (layout) | The product's mark, one centred `h1`, an optional subtitle and the card on the canvas. Slots: `mark` (required; Lifna apps pass `<x-lifna-brand::logo product="pilot" size="lg" />`), `notice` above the heading, `after` under the card, `footer` at the bottom. The app supplies `<html>`, `<head>` and the theme script, so light, dark and system all work. |
| `password-input` | `input` with a Show button inside it. The button is a real button with `aria-controls` and `aria-pressed`, says "Show password" or "Hide password" to screen readers, and never submits. Pass `autocomplete="new-password"` on forms that set one. |
| `code-input` | One field for a one-time code (`autocomplete="one-time-code"`, numeric keyboard), so paste and autofill work and screen readers hear one field rather than six boxes. |
| `choice-card` | A radio as a card for a choice that needs a line of explanation. Selected is an ink border; the accent shows only as the focus outline. Put several in a `fieldset` with a `legend`. |
| `provider-button` | "Continue with GitHub" (or GitLab, Google): a full-width secondary button with the provider's mark, inside the provider's own form. |
| `divider` | A rule with an optional word such as "or with email". Hidden from screen readers. |

```blade
<x-lifna::auth-shell title="Sign in to Pilot" subtitle="Welcome back" :home="url('/')">
    <x-slot:mark><x-lifna-brand::logo product="pilot" size="lg" /></x-slot:mark>
    <form method="POST" action="/login/github"><x-lifna::provider-button /></form>
    <x-lifna::divider label="or with email" class="my-5" />
    <form method="POST" action="/login" class="space-y-4">
        <div><x-lifna::label for="email">Email address</x-lifna::label><x-lifna::input id="email" name="email" type="email" autocomplete="username" required /></div>
        <div><x-lifna::label for="password">Password</x-lifna::label><x-lifna::password-input id="password" required /></div>
        <x-lifna::checkbox id="remember" name="remember" label="Keep me signed in" />
        <x-lifna::button class="w-full !h-10">Sign in</x-lifna::button>
    </form>
    <x-slot:after>New here? <x-lifna::link href="/register">Create an account</x-lifna::link></x-slot:after>
</x-lifna::auth-shell>
```

Rules the parts already follow: no coloured card borders or fills; errors are a danger `alert` at the top of the card plus each field's own message linked with `aria-describedby`; a page says what happened rather than whether an address has an account.

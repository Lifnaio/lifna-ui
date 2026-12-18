@props(['invalid' => false])
<input
    {{ $attributes->merge(['type' => 'text'])->class([
        'block h-8 w-full rounded-control border bg-surface px-2.5 text-sm text-fg shadow-surface placeholder:text-fg-subtle transition-colors focus:outline-none disabled:bg-subtle disabled:text-fg-subtle',
        'border-line-strong focus:border-accent focus:ring-2 focus:ring-accent/20' => !$invalid,
        'border-danger text-danger-fg focus:border-danger focus:ring-2 focus:ring-danger/20' => $invalid,
    ]) }}
    @if ($invalid) aria-invalid="true" @endif>

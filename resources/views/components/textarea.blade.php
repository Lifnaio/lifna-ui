@props(['invalid' => false, 'mono' => false])
<textarea
    {{ $attributes->merge(['rows' => 4])->class([
        'block w-full rounded-control border bg-surface px-2.5 py-2 text-sm text-fg shadow-surface placeholder:text-fg-subtle transition-colors focus:outline-none disabled:bg-subtle disabled:text-fg-subtle',
        'font-mono text-xs leading-5' => $mono,
        'border-line-strong focus:border-accent focus:ring-2 focus:ring-accent/20' => !$invalid,
        'border-danger focus:border-danger focus:ring-2 focus:ring-danger/20' => $invalid,
    ]) }}
    @if ($invalid) aria-invalid="true" @endif>{{ $slot }}</textarea>

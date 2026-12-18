@props(['invalid' => false])
<select
    {{ $attributes->class([
        'block h-8 w-full rounded-control border bg-surface py-0 pl-2.5 pr-8 text-sm text-fg shadow-surface transition-colors focus:outline-none disabled:bg-subtle disabled:text-fg-subtle',
        'border-line-strong focus:border-accent focus:ring-2 focus:ring-accent/20' => !$invalid,
        'border-danger focus:border-danger focus:ring-2 focus:ring-danger/20' => $invalid,
    ]) }}
    @if ($invalid) aria-invalid="true" @endif>
    {{ $slot }}
</select>

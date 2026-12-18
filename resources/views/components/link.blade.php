@props([
    'href',
    'external' => false, // opens in a new tab and says so
    'subtle' => false, // ink instead of accent, for links inside dense metadata
])
{{-- Underlined so a link never relies on colour alone. --}}
<a href="{{ $href }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif
    {{ $attributes->class([
        'inline-flex items-baseline gap-0.5 underline underline-offset-[3px] transition-colors hover:decoration-current',
        'text-accent-fg decoration-accent-fg/40' => !$subtle,
        'text-fg decoration-fg/30' => $subtle,
    ]) }}>{{ $slot }}@if ($external)<iconify-icon icon="lucide:arrow-up-right" class="self-center text-xs" aria-hidden="true"></iconify-icon><span class="sr-only"> (opens in a new tab)</span>@endif</a>

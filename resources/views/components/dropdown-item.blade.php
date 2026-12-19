@props([
    'href' => null,
    'icon' => null,
    'danger' => false,
    'disabled' => false,
    'checked' => null, // bool: renders a menuitemradio with a tick, for choices such as a product switcher
    'meta' => null, // right-aligned hint, e.g. a shortcut
])
@php
    $role = $checked === null ? 'menuitem' : 'menuitemradio';
    $cls = 'flex w-full min-h-9 items-center gap-2.5 rounded-control px-2.5 py-1.5 text-left text-sm outline-none transition-colors focus:bg-subtle ' .
        ($disabled ? 'cursor-not-allowed text-fg-subtle' : ($danger ? 'text-danger-fg hover:bg-danger-soft focus:bg-danger-soft' : 'text-fg hover:bg-subtle'));
@endphp
@if ($href && !$disabled)
    <a href="{{ $href }}" role="{{ $role }}" data-lifna-item tabindex="-1" @if ($checked !== null) aria-checked="{{ $checked ? 'true' : 'false' }}" @endif {{ $attributes->merge(['class' => $cls]) }}>
@else
    <button type="button" role="{{ $role }}" data-lifna-item tabindex="-1" @if ($disabled) disabled aria-disabled="true" @endif @if ($checked !== null) aria-checked="{{ $checked ? 'true' : 'false' }}" @endif
        {{ $attributes->merge(['class' => $cls]) }}>
@endif
    @if ($icon)
        <iconify-icon icon="{{ $icon }}" class="flex-shrink-0 text-base {{ $danger ? '' : 'text-fg-muted' }}" aria-hidden="true"></iconify-icon>
    @endif
    <span class="min-w-0 flex-1">{{ $slot }}</span>
    @if ($meta)
        <span class="font-mono text-xs text-fg-subtle">{{ $meta }}</span>
    @endif
    @if ($checked)
        <iconify-icon icon="lucide:check" class="flex-shrink-0 text-base text-accent-fg" aria-hidden="true"></iconify-icon>
    @endif
@if ($href && !$disabled)
    </a>
@else
    </button>
@endif

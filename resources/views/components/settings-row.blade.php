@props([
    'label' => null,
    'description' => null,
    'for' => null,
    'stacked' => false, // put the control under the label, for wide inputs
])
<div {{ $attributes->class(['px-5 py-4', 'flex items-start justify-between gap-6' => !$stacked]) }}>
    @if ($label || $description)
        <div class="min-w-0 {{ $stacked ? 'mb-2' : '' }}">
            @if ($label)
                <label @if ($for) for="{{ $for }}" @endif class="block text-sm font-medium text-fg">{{ $label }}</label>
            @endif
            @if ($description)
                <p class="mt-0.5 text-sm text-fg-muted">{{ $description }}</p>
            @endif
        </div>
    @endif
    <div class="{{ $stacked ? '' : 'flex flex-shrink-0 items-center gap-2' }}">{{ $slot }}</div>
</div>

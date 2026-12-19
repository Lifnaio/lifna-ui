@props([
    'id',
    'label' => null, // visible button text
    'icon' => null,
    'ariaLabel' => null, // required when there is no visible label
    'align' => 'left', // left | right
    'variant' => 'secondary', // secondary | ghost
    'size' => 'md',
])
@php $pos = $align === 'right' ? 'right-0' : 'left-0'; @endphp
<div {{ $attributes->merge(['class' => 'relative inline-block text-left']) }}>
    @isset($trigger)
        {{-- A custom trigger must keep these attributes; see the showcase for the pattern. --}}
        {{ $trigger }}
    @else
        <x-lifna::button :variant="$variant" :size="$size" type="button" :icon="$icon" :iconRight="$label ? 'lucide:chevron-down' : null" :label="$label ? null : ($ariaLabel ?? 'More actions')"
            data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-menu" id="{{ $id }}-button">{{ $label }}</x-lifna::button>
    @endisset
    <div id="{{ $id }}-menu" role="menu" data-lifna-menu aria-labelledby="{{ $id }}-button" hidden
        class="absolute {{ $pos }} z-50 mt-1 min-w-[12rem] max-w-[calc(100vw-2rem)] rounded-card border border-line bg-surface p-1 shadow-overlay">
        @if ($slot->isEmpty())
            <p class="px-2.5 py-1.5 text-sm text-fg-muted">No actions available</p>
        @else
            {{ $slot }}
        @endif
    </div>
</div>
<x-lifna::behaviours />

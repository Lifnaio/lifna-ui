@props([
    'product' => null, // cloud | pilot | energy; null shows the lifna wordmark alone
    'layout' => 'horizontal', // horizontal | stacked
    'size' => 'md', // sm | md | lg
    'icon' => true, // show the product icon
    'wordmark' => true,
])
@php
    $names = ['cloud' => 'Cloud', 'pilot' => 'Pilot', 'energy' => 'Energy'];
    // v0.1 took display names ("Pilot", "Lifna Cloud"); accept them.
    $key = $product ? preg_replace('/^lifna\s+/', '', strtolower(trim($product))) : null;
    $key = array_key_exists((string) $key, $names) ? $key : null;
    $iconPx = ['sm' => 20, 'md' => 24, 'lg' => 32][$size] ?? 24;
    $text = ['sm' => 'text-sm', 'md' => 'text-[0.9375rem]', 'lg' => 'text-lg'][$size] ?? 'text-[0.9375rem]';
    $stacked = $layout === 'stacked';
    $label = 'Lifna' . ($key ? ' ' . $names[$key] : '');
@endphp
<span {{ $attributes->class(['inline-flex text-fg', 'flex-col items-center gap-1.5 text-center' => $stacked, 'items-center gap-2' => !$stacked]) }} @if (!$wordmark) role="img" aria-label="{{ $label }}" @endif>
    @if ($icon && $key)
        <x-lifna::product-icon :product="$key" :size="$stacked ? $iconPx * 1.5 : $iconPx" aria-hidden="true" />
    @endif
    @if ($wordmark)
        {{-- The lowercase wordmark is set tight and confident; the product name stays neutral, never brand-coloured. --}}
        <span data-sidebar-label class="{{ $text }} whitespace-nowrap leading-none">
            <span class="font-semibold tracking-[-0.035em]">lifna</span>@if ($key)<span class="font-normal tracking-[-0.01em] text-fg-muted"> {{ $names[$key] }}</span>@endif
        </span>
    @endif
</span>

@props([
    'wordmark' => true,
    'size' => 'md', // sm | md | lg
    'product' => null, // e.g. "Pilot", shown after the wordmark
])
@php
    $box = ['sm' => 'h-5 w-5', 'md' => 'h-6 w-6', 'lg' => 'h-8 w-8'][$size] ?? 'h-6 w-6';
    $text = ['sm' => 'text-sm', 'md' => 'text-[15px]', 'lg' => 'text-lg'][$size] ?? 'text-[15px]';
@endphp
{{-- The mark is an ink block with an L cut out and one signal dot: the same ink-and-accent rule the whole UI follows. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 text-fg']) }}>
    <svg class="{{ $box }} flex-shrink-0" viewBox="0 0 24 24" aria-hidden="true">
        <rect width="24" height="24" rx="6" class="fill-fg" />
        <path d="M7 6h3v9h7v3H7z" class="fill-fg-inverse" />
        <circle cx="16.5" cy="8.5" r="2" class="fill-accent" />
    </svg>
    @if ($wordmark)
        <span class="{{ $text }} font-semibold tracking-[-0.02em]">lifna</span>
        @if ($product)
            <span class="{{ $text }} font-normal text-fg-subtle">{{ $product }}</span>
        @endif
    @else
        <span class="sr-only">Lifna{{ $product ? ' '.$product : '' }}</span>
    @endif
</span>

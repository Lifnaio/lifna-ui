@props([
    'text',
    'id' => null,
    'side' => 'top', // top | bottom
])
@php
    $id ??= 'tip-' . substr(md5($text . microtime()), 0, 8);
    $pos = $side === 'bottom' ? 'top-full mt-1.5' : 'bottom-full mb-1.5';
    // Link the wrapped element to the tip in the markup itself, so the description exists before (and without) JS.
    $trigger = (string) $slot;
    if (preg_match('/^\s*<[a-z][^>]*>/i', $trigger, $m)) {
        $tag = $m[0];
        $tagged = preg_match('/aria-describedby="([^"]*)"/', $tag)
            ? preg_replace('/aria-describedby="([^"]*)"/', 'aria-describedby="$1 ' . $id . '"', $tag, 1)
            : preg_replace('/^(\s*<[a-z][a-z0-9-]*)/i', '$1 aria-describedby="' . $id . '"', $tag, 1);
        $trigger = $tagged . substr($trigger, strlen($tag));
    }
@endphp
{{-- Wrap one focusable element. It is shown on hover and focus, stays while hovered, and Escape hides it. --}}
{{-- Hidden with display rather than visibility, so a closed tooltip near the edge can't widen the page. --}}
<span data-lifna-tooltip {{ $attributes->merge(['class' => 'group/tip relative inline-flex']) }}>
    {!! $trigger !!}
    <span id="{{ $id }}" role="tooltip"
        class="pointer-events-none hidden absolute left-1/2 {{ $pos }} z-50 w-max max-w-[16rem] -translate-x-1/2 rounded-control bg-fg px-2 py-1 text-xs font-medium text-fg-inverse shadow-overlay group-hover/tip:block group-focus-within/tip:block group-data-[dismissed]/tip:!hidden">{{ $text }}</span>
</span>
<x-lifna::behaviours />

@props([
    'tone' => 'success', // success | error | warning | info
    'icon' => null, // override icon
    'autoDismissMs' => null, // default 6000; errors stay until dismissed. 0 = never. Pauses while hovered, focused or the tab is hidden
    'dismissible' => true,
    'announce' => true, // false for toasts that are part of the page, such as documentation examples
])
@php
    $tones = [
        'success' => ['icon' => 'lucide:circle-check', 'colour' => 'text-success', 'word' => 'Success'],
        'error' => ['icon' => 'lucide:circle-x', 'colour' => 'text-danger', 'word' => 'Error'],
        'warning' => ['icon' => 'lucide:triangle-alert', 'colour' => 'text-warning', 'word' => 'Warning'],
        'info' => ['icon' => 'lucide:info', 'colour' => 'text-info', 'word' => 'Note'],
    ];
    $t = $tones[$tone] ?? $tones['success'];
    $autoDismissMs ??= $tone === 'error' ? 0 : 6000;
@endphp
{{-- Toasts float over content, so they are a raised neutral surface; only the icon carries the tone.
     No live role here: the behaviours script announces the text through a region that already exists, which screen
     readers pick up more reliably than a newly inserted role="status". Errors are announced assertively. --}}
<div data-toast data-tone="{{ $tone }}" data-auto-dismiss="{{ $autoDismissMs }}" @if (!$announce) data-toast-quiet @endif
    {{ $attributes->merge(['class' => 'flex w-full max-w-sm items-start gap-3 rounded-card border border-line bg-surface px-4 py-3 text-sm text-fg shadow-overlay']) }}>
    <iconify-icon icon="{{ $icon ?? $t['icon'] }}" class="mt-0.5 flex-shrink-0 text-base {{ $t['colour'] }}" aria-hidden="true"></iconify-icon>
    <div class="min-w-0 flex-1 break-words" data-toast-message><span class="sr-only">{{ $t['word'] }}: </span>{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" data-toast-dismiss class="-my-1 -mr-2 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg" aria-label="Dismiss notification">
            <iconify-icon icon="lucide:x" aria-hidden="true"></iconify-icon>
        </button>
    @endif
</div>
<x-lifna::behaviours />

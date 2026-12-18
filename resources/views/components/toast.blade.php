@props([
    'tone' => 'success', // success | error | warning | info
    'icon' => null, // override icon
    'autoDismissMs' => 5000, // 0 = no auto-dismiss; pauses while hovered or focused
    'dismissible' => true,
])
@php
    $tones = [
        'success' => ['icon' => 'lucide:circle-check', 'colour' => 'text-success', 'word' => 'Success'],
        'error' => ['icon' => 'lucide:circle-x', 'colour' => 'text-danger', 'word' => 'Error'],
        'warning' => ['icon' => 'lucide:triangle-alert', 'colour' => 'text-warning', 'word' => 'Warning'],
        'info' => ['icon' => 'lucide:info', 'colour' => 'text-info', 'word' => 'Note'],
    ];
    $t = $tones[$tone] ?? $tones['success'];
    $role = $tone === 'error' ? 'alert' : 'status';
@endphp
{{-- Toasts float over content, so they are a raised neutral surface; only the icon carries the tone. --}}
<div data-toast data-tone="{{ $tone }}" data-auto-dismiss="{{ $autoDismissMs }}" role="{{ $role }}"
    {{ $attributes->merge(['class' => 'flex w-full max-w-sm items-start gap-3 rounded-card border border-line bg-surface px-4 py-3 text-sm text-fg shadow-overlay']) }}>
    <iconify-icon icon="{{ $icon ?? $t['icon'] }}" class="mt-0.5 flex-shrink-0 text-base {{ $t['colour'] }}" aria-hidden="true"></iconify-icon>
    <div class="min-w-0 flex-1 break-words"><span class="sr-only">{{ $t['word'] }}: </span>{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" data-toast-dismiss class="-my-1 -mr-2 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg" aria-label="Dismiss notification">
            <iconify-icon icon="lucide:x" aria-hidden="true"></iconify-icon>
        </button>
    @endif
</div>
<x-lifna::behaviours />

@props([
    'tone' => 'success', // success | error | warning | info
    'icon' => null, // override icon
    'autoDismissMs' => 5000, // 0 = no auto-dismiss
    'dismissible' => true,
])
@php
    $tones = [
        'success' => ['icon' => 'lucide:circle-check', 'colour' => 'text-success'],
        'error' => ['icon' => 'lucide:circle-x', 'colour' => 'text-danger'],
        'warning' => ['icon' => 'lucide:triangle-alert', 'colour' => 'text-warning'],
        'info' => ['icon' => 'lucide:info', 'colour' => 'text-info'],
    ];
    $t = $tones[$tone] ?? $tones['success'];
    $role = $tone === 'error' ? 'alert' : 'status';
@endphp
{{-- Toasts float over content, so they are a raised neutral surface; only the icon carries the tone. --}}
<div data-toast data-tone="{{ $tone }}" data-auto-dismiss="{{ $autoDismissMs }}" role="{{ $role }}"
    {{ $attributes->merge(['class' => 'flex w-full max-w-sm items-start gap-3 rounded-card border border-line bg-surface px-4 py-3 text-sm text-fg shadow-overlay']) }}>
    <iconify-icon icon="{{ $icon ?? $t['icon'] }}" class="mt-0.5 flex-shrink-0 text-base {{ $t['colour'] }}"></iconify-icon>
    <div class="min-w-0 flex-1">{{ $slot }}</div>
    @if ($dismissible)
        <button type="button" onclick="this.closest('[data-toast]').remove()" class="-mr-1 flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-control text-fg-subtle hover:bg-subtle hover:text-fg" aria-label="Dismiss">
            <iconify-icon icon="lucide:x"></iconify-icon>
        </button>
    @endif
</div>
@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-toast]').forEach(t => {
                const ms = parseInt(t.dataset.autoDismiss ?? '5000', 10);
                if (ms > 0) setTimeout(() => t.remove(), ms);
            });
        });
    </script>
@endonce

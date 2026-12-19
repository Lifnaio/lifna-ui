@props([
    'title',
    'count' => null,
    'open' => true,
])
{{-- Native disclosure: Enter and Space toggle it, and its state is announced without extra ARIA. --}}
<details {{ $attributes->merge(['class' => 'group/tg']) }} @if ($open) open @endif>
    <summary data-task-group-summary class="flex min-h-8 cursor-pointer list-none items-center gap-1.5 rounded-control px-2.5 text-xs font-medium text-fg-muted hover:text-fg [&::-webkit-details-marker]:hidden">
        <iconify-icon icon="lucide:chevron-right" class="text-sm transition-transform group-open/tg:rotate-90" aria-hidden="true"></iconify-icon>
        <span data-sidebar-label class="flex-1">{{ $title }}</span>
        @if ($count !== null)
            <span data-sidebar-hide class="font-mono tabular-nums">{{ $count }}</span>
        @endif
    </summary>
    <div class="mt-px space-y-px">{{ $slot }}</div>
</details>

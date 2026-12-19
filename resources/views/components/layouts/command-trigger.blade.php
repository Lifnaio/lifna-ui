@props([
    'for' => 'lifna-command', // id of the command palette
    'label' => 'Search or jump to…',
    'variant' => 'field', // field: looks like a search box | icon: a square button for tight headers
])
{{-- Opens the command palette; ⌘K or Ctrl+K does the same from anywhere. --}}
<button type="button" data-lifna-open="{{ $for }}" aria-haspopup="dialog" aria-keyshortcuts="Control+K Meta+K"
    @if ($variant === 'icon') aria-label="{{ rtrim($label, '…') }}" @endif
    {{ $attributes->class([
        'flex flex-shrink-0 items-center rounded-control text-fg-muted transition-colors hover:text-fg',
        'min-h-9 w-full gap-2 border border-line-control bg-surface px-2.5 text-left text-sm shadow-surface hover:border-fg-subtle lg:min-h-8' => $variant === 'field',
        'h-10 w-10 justify-center hover:bg-subtle lg:h-8 lg:w-8' => $variant === 'icon',
    ]) }}>
    <iconify-icon icon="lucide:search" class="flex-shrink-0 text-base" aria-hidden="true"></iconify-icon>
    @if ($variant === 'field')
        <span data-sidebar-label class="min-w-0 flex-1 truncate">{{ $label }}</span>
        <x-lifna::kbd data-sidebar-hide aria-hidden="true">⌘K</x-lifna::kbd>
    @endif
</button>
<x-lifna::behaviours />

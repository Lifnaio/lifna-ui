@props([
    'label' => 'Search',
    'shortcut' => null, // e.g. "/" shown as a hint
])
<div class="relative">
    <iconify-icon icon="lucide:search" class="pointer-events-none absolute left-2.5 top-1/2 -translate-y-1/2 text-base text-fg-muted" aria-hidden="true"></iconify-icon>
    <input type="search" aria-label="{{ $label }}" placeholder="{{ $label }}"
        {{ $attributes->merge(['class' => 'block h-10 w-full rounded-control border border-line-control bg-surface pl-8 pr-10 text-base text-fg shadow-surface placeholder:text-fg-subtle hover:border-fg-subtle focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/25 sm:h-8 sm:text-sm [&::-webkit-search-cancel-button]:hidden']) }}>
    @if ($shortcut)
        <x-lifna::kbd class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2" aria-hidden="true">{{ $shortcut }}</x-lifna::kbd>
    @endif
</div>

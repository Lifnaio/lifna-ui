{{-- Floating controls for a full-page layout preview: which alternative this is, the theme, and the way back. --}}
<aside aria-label="Layout preview" class="fixed bottom-3 right-3 z-50 flex max-w-[calc(100vw-1.5rem)] items-center gap-2 rounded-card border border-line bg-surface py-1.5 pl-3 pr-1.5 shadow-overlay">
    <p class="min-w-0 truncate text-xs text-fg-muted"><span class="font-medium text-fg">{{ $name }}</span><span class="hidden sm:inline"> · {{ $pattern }}</span></p>
    <x-lifna::theme-toggle />
    <a href="#navigation" class="flex min-h-8 items-center gap-1 rounded-control px-2 text-xs font-medium text-fg hover:bg-subtle">
        <iconify-icon icon="lucide:layout-template" aria-hidden="true"></iconify-icon><span>All layouts</span>
    </a>
</aside>

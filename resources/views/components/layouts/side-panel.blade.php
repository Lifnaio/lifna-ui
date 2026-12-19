@props([
    'title',
    'id' => null, // pass one with drawer, so a nav-toggle can name it; otherwise generated
    'drawer' => false, // a column beside the page from 64em, a drawer from the right below it; open it with nav-toggle
    'width' => '20rem',
])
@php $id ??= \Lifnaio\LifnaUi\Id::make('panel'); @endphp
{{-- A contextual panel beside the main content, holding whatever the app puts in it. Non-modal from 64em: the page stays usable. --}}
<aside id="{{ $id }}" aria-labelledby="{{ $id }}-title" @if ($drawer) data-lifna-drawer data-side="right" style="--lifna-panel-width: {{ $width }}" @endif
    {{ $attributes->class(['flex min-w-0 flex-col border-line bg-surface', 'lifna-context-panel lg:border-l' => $drawer]) }}>
    <div class="flex min-h-12 flex-shrink-0 items-center justify-between gap-3 border-b border-line px-4">
        <h2 id="{{ $id }}-title" class="truncate text-sm font-semibold text-fg">{{ $title }}</h2>
        @if (isset($actions) || $drawer)
            <div class="flex items-center gap-1">
                {{ $actions ?? '' }}
                @if ($drawer)
                    <button type="button" data-lifna-drawer-close class="-mr-2 flex h-10 w-10 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg lg:hidden">
                        <iconify-icon icon="lucide:x" class="text-base" aria-hidden="true"></iconify-icon>
                        <span class="sr-only">Close {{ strtolower($title) }}</span>
                    </button>
                @endif
            </div>
        @endif
    </div>
    <div class="min-h-0 flex-1 overflow-y-auto p-4 text-sm">{{ $slot }}</div>
</aside>
@if ($drawer)
    <x-lifna::behaviours />
@endif

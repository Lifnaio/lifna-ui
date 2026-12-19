@props([
    'id',
    'title',
    'description' => null,
    'size' => 'md', // sm | md | lg
    'drawer' => false, // slide-over from the right edge, full height
])
@php
    $width = ['sm' => 'max-w-sm', 'md' => 'max-w-md', 'lg' => 'max-w-2xl'][$size] ?? 'max-w-md';
    $frame = $drawer
        ? "fixed inset-y-0 right-0 left-auto m-0 h-full max-h-full w-full {$width} rounded-none border-l"
        : "m-auto w-[calc(100%-2rem)] {$width} max-h-[calc(100dvh-2rem)] rounded-card border";
@endphp
{{-- Native <dialog> opened with showModal(): focus stays inside, Escape closes, the page behind is inert, and focus returns to the opener. --}}
<dialog id="{{ $id }}" data-lifna-dialog aria-labelledby="{{ $id }}-title" @if ($description) aria-describedby="{{ $id }}-description" @endif
    {{ $attributes->merge(['class' => "{$frame} border-line bg-surface p-0 text-fg shadow-overlay backdrop:bg-black/40 open:flex open:flex-col dark:backdrop:bg-black/60"]) }}>
    <div class="flex items-start justify-between gap-4 border-b border-line px-5 py-4">
        <div class="min-w-0">
            <h2 id="{{ $id }}-title" class="text-base font-semibold text-fg">{{ $title }}</h2>
            @if ($description)
                <p id="{{ $id }}-description" class="mt-1 text-sm text-fg-muted">{{ $description }}</p>
            @endif
        </div>
        <button type="button" data-lifna-close class="-mr-2 -mt-1 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg" aria-label="Close">
            <iconify-icon icon="lucide:x" class="text-base" aria-hidden="true"></iconify-icon>
        </button>
    </div>
    <div class="min-h-0 flex-1 overflow-y-auto px-5 py-4 text-sm">{{ $slot }}</div>
    @isset($footer)
        <div class="flex flex-wrap items-center justify-end gap-2 border-t border-line bg-subtle/60 px-5 py-3">{{ $footer }}</div>
    @endisset
</dialog>
<x-lifna::behaviours />

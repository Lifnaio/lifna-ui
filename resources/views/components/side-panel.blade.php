@props([
    'title',
    'id' => null,
])
@php $id ??= 'panel-' . \Illuminate\Support\Str::slug($title); @endphp
{{-- A contextual panel beside the main content (task details, a file, logs). Non-modal: the page stays usable. --}}
<aside aria-labelledby="{{ $id }}-title" {{ $attributes->merge(['class' => 'flex min-w-0 flex-col border-line bg-surface']) }}>
    <div class="flex min-h-12 items-center justify-between gap-3 border-b border-line px-4">
        <h2 id="{{ $id }}-title" class="truncate text-sm font-semibold text-fg">{{ $title }}</h2>
        @isset($actions)
            <div class="flex items-center gap-1">{{ $actions }}</div>
        @endisset
    </div>
    <div class="min-h-0 flex-1 overflow-y-auto p-4 text-sm">{{ $slot }}</div>
</aside>

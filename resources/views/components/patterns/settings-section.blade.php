@props([
    'title',
    'description' => null,
    'danger' => false, // for destructive settings such as deleting a project
    'id' => null,
])
@php $id ??= 'settings-' . \Illuminate\Support\Str::slug($title); @endphp
{{-- What a group does sits on the left, its controls on the right, and Save in the footer saves exactly this group. --}}
<section id="{{ $id }}" aria-labelledby="{{ $id }}-title" {{ $attributes->merge(['class' => 'grid scroll-mt-20 gap-x-10 gap-y-4 border-t border-line py-8 first:border-t-0 first:pt-0 md:grid-cols-[minmax(0,1fr)_minmax(0,2fr)]']) }}>
    <div>
        <h2 id="{{ $id }}-title" class="text-sm font-semibold {{ $danger ? 'text-danger-fg' : 'text-fg' }}">{{ $title }}</h2>
        @if ($description)
            <p class="mt-1 text-sm text-fg-muted">{{ $description }}</p>
        @endif
    </div>
    <div class="min-w-0 overflow-hidden rounded-card border bg-surface shadow-surface {{ $danger ? 'border-danger-line' : 'border-line' }}">
        <div class="divide-y divide-line">{{ $slot }}</div>
        @isset($footer)
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line bg-subtle/60 px-5 py-3 text-xs text-fg-muted">{{ $footer }}</div>
        @endisset
    </div>
</section>

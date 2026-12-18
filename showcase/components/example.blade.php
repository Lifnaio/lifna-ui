@props([
    'title',
    'description' => null,
    'code' => null, // Blade usage shown under the example
    'compare' => false, // render the example in light and dark side by side
    'pad' => true,
])
@php $id = 'ex-' . \Illuminate\Support\Str::slug($title); @endphp
<section id="{{ $id }}" aria-labelledby="{{ $id }}-title" class="scroll-mt-20 border-t border-line py-8 first:border-t-0 first:pt-0">
    <div class="mb-3 flex flex-wrap items-baseline justify-between gap-x-4">
        <h2 id="{{ $id }}-title" class="text-sm font-semibold text-fg">{{ $title }}</h2>
        <a href="#{{ $id }}" class="text-xs text-fg-muted hover:text-fg hover:underline hover:underline-offset-4">Link to this example</a>
    </div>
    @if ($description)
        <p class="mb-4 max-w-2xl text-sm text-fg-muted">{{ $description }}</p>
    @endif
    @if ($compare)
        <div class="grid gap-px overflow-hidden rounded-card border border-line bg-line md:grid-cols-2">
            @foreach (['light', 'dark'] as $mode)
                <div data-theme="{{ $mode }}" class="min-w-0 bg-canvas text-fg {{ $pad ? 'p-5' : '' }}">
                    <p class="mb-3 text-xs font-medium text-fg-muted">{{ ucfirst($mode) }}</p>
                    {{ $slot }}
                </div>
            @endforeach
        </div>
    @else
        <div class="min-w-0 rounded-card border border-line bg-canvas {{ $pad ? 'p-5' : '' }}">{{ $slot }}</div>
    @endif
    @if ($code)
        <details class="group mt-2">
            <summary class="inline-flex min-h-8 cursor-pointer list-none items-center gap-1.5 rounded-control px-1.5 text-xs font-medium text-fg-muted hover:text-fg [&::-webkit-details-marker]:hidden">
                <iconify-icon icon="lucide:chevron-right" class="transition-transform group-open:rotate-90" aria-hidden="true"></iconify-icon>Usage
            </summary>
            <x-lifna::code-block :filename="'Blade · '.$title" class="mt-2">{{ trim($code) }}</x-lifna::code-block>
        </details>
    @endif
</section>

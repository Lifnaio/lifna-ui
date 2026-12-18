@props([
    'filename' => null,
    'language' => null,
    'id' => null,
    'copy' => true,
    'maxHeight' => 'max-h-96',
])
@php $id ??= 'code-' . substr(md5($filename . microtime()), 0, 8); @endphp
<figure {{ $attributes->merge(['class' => 'overflow-hidden rounded-card border border-line bg-subtle/50']) }}>
    @if ($filename || $language || $copy)
        <figcaption class="flex items-center justify-between gap-3 border-b border-line px-3 py-1.5">
            <span class="min-w-0 truncate font-mono text-xs text-fg-muted">{{ $filename ?? $language }}</span>
            @if ($copy)
                <button type="button" data-lifna-copy="{{ $id }}" class="-mr-1.5 flex h-7 items-center gap-1.5 rounded-control px-2 text-xs text-fg-muted hover:bg-surface hover:text-fg">
                    <iconify-icon icon="lucide:copy" aria-hidden="true"></iconify-icon><span data-copy-label>Copy</span>
                </button>
            @endif
        </figcaption>
    @endif
    {{-- Focusable so keyboard users can scroll long lines sideways. --}}
    <pre id="{{ $id }}" tabindex="0" @if ($filename) aria-label="{{ $filename }}" @endif class="{{ $maxHeight }} overflow-auto px-3 py-2.5 font-mono text-[0.8125rem] leading-5 text-fg focus-visible:outline-offset-[-2px]"><code>{{ $slot }}</code></pre>
</figure>
<x-lifna::behaviours />

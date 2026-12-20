@props([
    'title',
    'href' => null,
    'id' => null, // id of the heading, so the card can be named by it
    'meta' => null, // one mono line under the title: an address, a path, an identifier
    'description' => null,
    'initials' => null, // shown in the leading tile when there is no icon or media slot
    'icon' => null,
    'level' => 3, // heading level, to fit the page outline
    'linkHint' => null, // read after the title by screen readers, e.g. "open overview"
    'attentionTone' => 'warning', // warning | danger | info | accent, for the attention slot
])
@php
    $h = 'h' . max(2, min(6, (int) $level));
    $headingId = $id ?: 'entity-card-' . \Illuminate\Support\Str::random(8);
    $attentionClasses = match ($attentionTone) {
        'danger' => 'border-danger-line bg-danger-soft/60',
        'info' => 'border-info-line bg-info-soft/60',
        'accent' => 'border-accent-line bg-accent-soft/60',
        default => 'border-warning-line bg-warning-soft/60',
    };
@endphp
{{-- One thing the person owns, as a card they can open. With href the title link covers the whole card, so anything
     interactive in a slot needs "relative z-10" to sit above it. Slots: media, facts (dt/dd pairs), default (extra
     sections, each should start with "border-t border-line"), attention (what needs the person, with its action). --}}
<article aria-labelledby="{{ $headingId }}"
    {{ $attributes->class([
        'relative flex min-w-0 flex-col rounded-card border border-line bg-surface shadow-surface',
        'transition-colors hover:border-line-strong focus-within:border-line-strong' => $href,
    ]) }}>
    <div class="flex items-start gap-3 p-4">
        @if (isset($media))
            <span class="flex-shrink-0">{{ $media }}</span>
        @elseif ($icon || $initials)
            <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-control bg-subtle text-xs font-semibold text-fg-muted" aria-hidden="true">
                @if ($icon)
                    <iconify-icon icon="{{ $icon }}" class="text-lg"></iconify-icon>
                @else
                    {{ $initials }}
                @endif
            </span>
        @endif
        <div class="min-w-0 flex-1">
            <{{ $h }} id="{{ $headingId }}" class="text-base font-semibold leading-snug text-fg [overflow-wrap:anywhere]">
                @if ($href)
                    <a href="{{ $href }}"
                        class="rounded-card after:absolute after:inset-0 after:rounded-card focus-visible:outline-none focus-visible:after:outline focus-visible:after:outline-2 focus-visible:after:outline-offset-2 focus-visible:after:outline-accent">{{ $title }}@if ($linkHint)<span class="sr-only">, {{ $linkHint }}</span>@endif</a>
                @else
                    {{ $title }}
                @endif
            </{{ $h }}>
            @if ($meta)
                <p class="mt-0.5 font-mono text-xs text-fg-muted [overflow-wrap:anywhere]">{{ $meta }}</p>
            @endif
            @if ($description)
                <p class="mt-1.5 text-xs text-fg-muted">{{ $description }}</p>
            @endif
        </div>
        @if ($href)
            <iconify-icon icon="lucide:chevron-right" class="mt-1 flex-shrink-0 text-lg text-fg-subtle" aria-hidden="true"></iconify-icon>
        @endif
    </div>

    @isset($facts)
        <dl class="flex flex-wrap gap-x-5 gap-y-1.5 border-t border-line px-4 py-3 text-sm">{{ $facts }}</dl>
    @endisset

    {{ $slot }}

    @isset($attention)
        <div class="relative z-10 mt-auto rounded-b-card border-t px-4 py-1 {{ $attentionClasses }}">{{ $attention }}</div>
    @endisset
</article>

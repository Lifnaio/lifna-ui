@props([
    'mainId' => 'main',
    'mainLabel' => null, // optional accessible name when a page has more than one main region over time
    'skipLabel' => 'Skip to content',
])
{{--
    The frame every Lifna product shares. Its layout comes from the slots you fill, not from a mode:
    header only = top navigation, sidebar only = sidebar navigation, both = hybrid. Navigation content,
    routes and permissions stay in the app.
--}}
<div data-lifna-shell {{ $attributes->merge(['class' => 'lifna-shell flex min-h-dvh flex-col']) }}>
    <a href="#{{ $mainId }}" class="lifna-skip-link">{{ $skipLabel }}</a>
    {{ $header ?? '' }}
    <div class="flex min-h-0 flex-1 flex-col lg:flex-row">
        {{ $sidebar ?? '' }}
        <main id="{{ $mainId }}" tabindex="-1" @if ($mainLabel) aria-label="{{ $mainLabel }}" @endif class="min-w-0 flex-1 focus:outline-none">
            {{ $slot }}
        </main>
        {{ $aside ?? '' }}
    </div>
</div>
<x-lifna::behaviours />

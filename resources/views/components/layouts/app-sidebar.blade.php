@props([
    'id',
    'label' => 'Main', // names the navigation landmark, e.g. "Main", "Settings", "Tasks"
    'title' => null, // visible heading for a contextual sidebar, e.g. "Team settings"
    'width' => 'md', // sm 14rem | md 16rem | lg 18rem
    'collapsible' => false, // can shrink to an icon rail from 64em up
    'collapsed' => false, // initial state, e.g. from a saved user preference
    'persist' => null, // localStorage key that remembers the collapse choice in this browser
    'mobile' => 'drawer', // drawer: off-canvas below 64em | inline: stacks above the content | hidden
])
@php
    $widths = ['sm' => '14rem', 'md' => '16rem', 'lg' => '18rem'];
    $drawer = $mobile === 'drawer';
@endphp
{{--
    One sidebar, three behaviours: persistent, collapsible to an icon rail, and an off-canvas drawer on small screens,
    so the navigation is written once. Inside it, mark text that should become a tooltip when collapsed with
    data-sidebar-label, and anything to drop with data-sidebar-hide; the shared components already do.
    The sidebar sits on the surface colour, like the header, so it reads as app chrome against the canvas
    behind the page in both themes; hover and current states use subtle, which shows on it.
--}}
<div id="{{ $id }}" data-lifna-sidebar @if ($drawer) data-lifna-drawer @endif @if ($collapsible) data-collapsible @endif
    data-collapsed="{{ $collapsible && $collapsed ? 'true' : 'false' }}" @if ($persist) data-persist="{{ $persist }}" @endif
    style="--lifna-sidebar-width: {{ $widths[$width] ?? $width }}"
    {{ $attributes->class([
        'lifna-sidebar flex flex-col border-line bg-sidebar lg:border-r',
        'max-lg:hidden' => $mobile === 'hidden',
        'max-lg:border-b' => $mobile === 'inline',
    ]) }}>
    @if ($drawer)
        <div class="flex min-h-14 flex-shrink-0 items-center justify-between gap-3 border-b border-line px-4 lg:hidden">
            <p class="text-sm font-semibold text-fg">{{ $title ?? $label }}</p>
            <button type="button" data-lifna-drawer-close class="-mr-2 flex h-10 w-10 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg">
                <iconify-icon icon="lucide:x" class="text-base" aria-hidden="true"></iconify-icon>
                <span class="sr-only">Close {{ strtolower($title ?? $label) }} navigation</span>
            </button>
        </div>
    @endif
    @isset($header)
        <div data-sidebar-header {{ $header->attributes->class(['flex flex-shrink-0 flex-col gap-2 px-3 pt-3']) }}>{{ $header }}</div>
    @endisset
    <nav aria-label="{{ $label }}" class="min-h-0 flex-1 overflow-y-auto px-3 pb-4 pt-2">
        {{-- Inside the landmark, so no content sits outside one (axe "region"). --}}
        @if ($title)
            <h2 data-sidebar-label class="px-2 pb-1 pt-3 text-sm font-semibold text-fg @if ($drawer) max-lg:sr-only @endif">{{ $title }}</h2>
        @endif
        {{ $slot }}
    </nav>
    @isset($footer)
        <div data-sidebar-footer {{ $footer->attributes->class(['flex flex-shrink-0 items-center gap-2 border-t border-line px-3 py-2.5']) }}>{{ $footer }}</div>
    @endisset
</div>
@if ($persist)
    {{-- Runs as soon as the sidebar is parsed, so a remembered collapse never flashes open first. --}}
    <script @if (\Illuminate\Support\Facades\Vite::cspNonce()) nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}" @endif>
        (function(s) { try { var v = localStorage.getItem(s.dataset.persist); if (v === 'collapsed' || v === 'expanded') s.dataset.collapsed = v === 'collapsed' ? 'true' : 'false'; } catch (e) {} })(document.getElementById(@json($id)));
    </script>
@endif
<x-lifna::behaviours />

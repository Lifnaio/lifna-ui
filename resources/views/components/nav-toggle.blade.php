@props([
    'for', // id of the app-sidebar or top-nav it controls
    'action' => 'drawer', // drawer: opens the navigation on small screens | collapse: rail on and off from 64em
    'icon' => null, // defaults to a menu, list or panel icon
    'label' => null, // accessible name for the icon-only button; a drawer toggle with visible text uses that instead
])
@php
    $collapse = $action === 'collapse';
    $label ??= $collapse ? 'Collapse sidebar' : 'Open navigation';
    $text = !$collapse && $slot->isNotEmpty();
@endphp
{{-- aria-expanded is kept in step by the shared behaviours; the collapse label flips between Collapse and Expand. --}}
<button type="button" aria-controls="{{ $for }}" aria-expanded="{{ $collapse ? 'true' : 'false' }}" @unless ($text) aria-label="{{ $label }}" @endunless
    @if ($collapse) data-lifna-collapse="{{ $for }}" @else data-lifna-drawer-open="{{ $for }}" @endif
    {{ $attributes->class([
        'flex h-10 flex-shrink-0 items-center justify-center rounded-control transition-colors hover:bg-subtle lg:h-8',
        'w-10 text-fg-muted hover:text-fg lg:w-8' => !$text,
        'gap-1.5 border border-line-strong bg-surface px-3 text-sm font-medium text-fg shadow-surface' => $text,
        'max-lg:hidden' => $collapse,
        'lg:hidden' => !$collapse,
    ]) }}>
    <iconify-icon icon="{{ $icon ?? ($collapse ? 'lucide:panel-left' : ($text ? 'lucide:list' : 'lucide:menu')) }}" class="text-base" aria-hidden="true"></iconify-icon>
    @if ($text)
        {{ $slot }}
    @endif
</button>
<x-lifna::behaviours />

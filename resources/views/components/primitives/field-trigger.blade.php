@props([
    'muted' => false, // placeholder-style text, e.g. a search box that opens a palette
])
{{--
    The shared look of a control that opens something and sits in a stack with others like it: the workspace switcher and
    the search box in a sidebar. One border, height, padding and set of states, so neighbours always line up.
    `leading` is a 20px slot, `trailing` is dropped when a sidebar collapses, the default slot is the label.
--}}
<button type="button" data-lifna-field-trigger
    {{ $attributes->class([
        'flex min-h-9 w-full min-w-0 flex-shrink-0 items-center gap-2 rounded-control border border-line-strong bg-surface px-2 text-left text-sm transition-colors',
        'hover:border-line-control aria-expanded:border-line-control aria-expanded:bg-subtle focus-visible:outline-offset-0',
    ]) }}>
    <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center text-fg-muted" aria-hidden="true">{{ $leading }}</span>
    <span data-sidebar-label @class(['min-w-0 flex-1 truncate', 'text-fg-muted' => $muted, 'font-medium text-fg' => !$muted])>{{ new \Illuminate\Support\HtmlString(trim($slot)) }}</span>
    @isset($trailing)
        <span data-sidebar-hide class="flex h-5 flex-shrink-0 items-center text-fg-muted" aria-hidden="true">{{ $trailing }}</span>
    @endisset
    {{ $after ?? '' }}
</button>

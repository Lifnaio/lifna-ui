@props([
    'mobileOnly' => false, // a sidebar layout's phone bar: shown below 64em only
    'label' => null, // names the banner when a page has more than one header
])
{{-- The top bar. Brand and switchers go in start, a <x-lifna::top-nav> in the default slot, search and account in end. --}}
<header data-lifna-app-header @if ($mobileOnly) data-mobile-only @endif @if ($label) aria-label="{{ $label }}" @endif
    {{ $attributes->class(['sticky top-0 z-40 flex min-h-14 flex-shrink-0 items-center gap-3 border-b border-line bg-surface px-3 sm:px-4', 'lg:hidden' => $mobileOnly]) }}>
    @isset($start)
        <div class="flex min-w-0 items-center gap-2">{{ $start }}</div>
    @endisset
    <div class="flex min-w-0 flex-1 items-center self-stretch">{{ $slot }}</div>
    @isset($end)
        <div class="flex flex-shrink-0 items-center gap-1">{{ $end }}</div>
    @endisset
</header>

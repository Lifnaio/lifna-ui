@props([
    'id',
    'label' => 'Main',
])
{{--
    Horizontal navigation for the app header. Holds ordinary <x-lifna::nav-item>s: from 64em they sit in a row with
    the accent rail underneath; below that the same nav becomes the drawer, so links are written once.
--}}
<nav id="{{ $id }}" aria-label="{{ $label }}" data-lifna-top-nav data-lifna-drawer {{ $attributes->class(['lifna-top-nav lg:flex lg:self-stretch']) }}>
    <div class="flex min-h-14 flex-shrink-0 items-center justify-between gap-3 border-b border-line px-4 lg:hidden">
        <p class="text-sm font-semibold text-fg">Navigation</p>
        <button type="button" data-lifna-drawer-close class="-mr-2 flex h-10 w-10 items-center justify-center rounded-control text-fg-muted hover:bg-subtle hover:text-fg">
            <iconify-icon icon="lucide:x" class="text-base" aria-hidden="true"></iconify-icon>
            <span class="sr-only">Close navigation</span>
        </button>
    </div>
    <div data-top-nav-items class="flex flex-col gap-px p-3 lg:flex-row lg:items-stretch lg:gap-1 lg:p-0">
        {{ $slot }}
    </div>
    @isset($drawerFooter)
        {{-- Extra controls that only the phone drawer needs, such as the theme or account links the header hides. --}}
        <div class="mt-auto border-t border-line p-3 lg:hidden">{{ $drawerFooter }}</div>
    @endisset
</nav>
<x-lifna::behaviours />

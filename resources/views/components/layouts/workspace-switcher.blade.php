@props([
    'id' => null, // generated when left out
    'current', // display name of the current team, organisation, project or repository
    'initials' => null, // defaults to the first letters of the first two words
    'kind' => 'team', // spoken in the button name: "switch team", "switch repository"
    // [['name' => 'Acme Studio', 'href' => '/teams/acme', 'description' => 'Owner · 12 projects', 'current' => true], …]
    'workspaces' => [],
    'variant' => 'field', // field: full-width bordered control for a sidebar | inline: borderless, for a header
    'groupLabel' => null, // names the list (e.g. "Teams") when actions follow it
    'width' => 'lg', // menu width, as on dropdown
    'loading' => false, // show a loading row while the app fetches the list
])
@php
    $id ??= \Lifnaio\LifnaUi\Id::make('workspace');
    $initialsFor = fn ($name) => strtoupper(collect(preg_split('/[\s\-_]+/', trim($name)))->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->join(''));
    $field = $variant === 'field';
@endphp
{{-- Which team or workspace you are in. The list and the actions under it (create, manage) come from the app. --}}
<x-lifna::dropdown :id="$id" :width="$width" :loading="$loading" {{ $attributes->class(['w-full' => $field]) }}>
    <x-slot:trigger>
        @if ($field)
            <x-lifna::field-trigger :id="$id . '-button'" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" :aria-controls="$id . '-menu'" data-workspace-trigger>
                <x-slot:leading>
                    <span class="flex h-5 w-5 items-center justify-center rounded-[4px] bg-fg text-2xs font-semibold text-fg-inverse">{{ $initials ?? $initialsFor($current) }}</span>
                </x-slot:leading>
                {{ $current }}
                <x-slot:trailing><iconify-icon icon="lucide:chevrons-up-down" class="text-sm"></iconify-icon></x-slot:trailing>
                <x-slot:after><span class="sr-only">, switch {{ $kind }}</span></x-slot:after>
            </x-lifna::field-trigger>
        @else
            <button type="button" id="{{ $id }}-button" data-lifna-menu-button aria-haspopup="menu" aria-expanded="false" aria-controls="{{ $id }}-menu"
                class="-mx-1 flex min-h-9 min-w-0 items-center gap-2 rounded-control px-1.5 text-left transition-colors hover:bg-subtle"
                data-workspace-trigger>
                <span class="flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-[4px] bg-fg text-2xs font-semibold text-fg-inverse" aria-hidden="true">{{ $initials ?? $initialsFor($current) }}</span>
                <span data-sidebar-label class="min-w-0 flex-1 truncate text-sm font-medium text-fg">{{ $current }}</span>
                <iconify-icon icon="lucide:chevrons-up-down" data-sidebar-hide class="flex-shrink-0 text-sm text-fg-muted" aria-hidden="true"></iconify-icon>
                <span class="sr-only">, switch {{ $kind }}</span>
            </button>
        @endif
    </x-slot:trigger>
    @isset($header)
        <x-slot:header>{{ $header }}</x-slot:header>
    @endisset
    @if ($groupLabel)
        <x-lifna::dropdown-group :label="$groupLabel" :id="$id . '-group'">
            @foreach ($workspaces as $w)
                <x-lifna::dropdown-item :href="$w['href']" :checked="!empty($w['current'])" :description="$w['description'] ?? $w['meta'] ?? null">{{ $w['name'] }}</x-lifna::dropdown-item>
            @endforeach
        </x-lifna::dropdown-group>
    @else
        @foreach ($workspaces as $w)
            <x-lifna::dropdown-item :href="$w['href']" :checked="!empty($w['current'])" :description="$w['description'] ?? $w['meta'] ?? null">{{ $w['name'] }}</x-lifna::dropdown-item>
        @endforeach
    @endif
    @if ($slot->isNotEmpty())
        <x-lifna::dropdown-separator />
        {{ $slot }}
    @endif
</x-lifna::dropdown>

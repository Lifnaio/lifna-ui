@props([
    'title',
    'subtitle' => null,
    'breadcrumbs' => [], // [['label' => 'Site', 'url' => '/sites/x'], ['label' => 'Production', 'items' => [['label', 'url', 'meta', 'icon', 'active']]]]
    'icon' => null,
])
@php $crumbId = 'crumb-' . substr(md5($title . json_encode($breadcrumbs)), 0, 6); @endphp
<header {{ $attributes->merge(['class' => 'mb-6']) }}>
    @if (count($breadcrumbs) > 0)
        <x-lifna::breadcrumbs :items="$breadcrumbs" :id="$crumbId" class="mb-3" />
    @endif
    {{-- The title keeps at least 20rem; when it can't, the actions wrap under it instead of crushing it (long titles, 200% text). --}}
    <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-4">
        <div class="min-w-0 flex-[1_1_20rem]">
            <div class="flex items-center gap-3">
                @if ($icon)
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-control border border-line bg-surface shadow-surface" aria-hidden="true">
                        <iconify-icon icon="{{ $icon }}" class="text-lg text-fg-muted"></iconify-icon>
                    </div>
                @endif
                <div class="min-w-0">
                    {{-- Long project names wrap instead of disappearing behind an ellipsis. --}}
                    <h1 class="break-words text-xl font-semibold leading-7 tracking-[-0.015em] text-fg [overflow-wrap:anywhere]">{{ $title }}</h1>
                    @if ($subtitle)
                        <p class="mt-0.5 text-sm text-fg-muted">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($meta)
                <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-sm text-fg-muted">{{ $meta }}</div>
            @endisset
        </div>
        @isset($actions)
            <div class="flex flex-shrink-0 flex-wrap items-center gap-2">{{ $actions }}</div>
        @endisset
    </div>
</header>

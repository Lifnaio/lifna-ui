@props([
    'icon' => 'lucide:inbox',
    'title',
    'description' => null,
    'level' => 3, // heading level, to fit the page outline
])
@php $h = 'h' . max(2, min(6, (int) $level)); @endphp
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-12 text-center']) }}>
    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-card border border-dashed border-line-control text-fg-muted" aria-hidden="true">
        <iconify-icon icon="{{ $icon }}" class="text-lg"></iconify-icon>
    </div>
    <{{ $h }} class="text-sm font-semibold text-fg">{{ $title }}</{{ $h }}>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-fg-muted">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5 flex flex-wrap items-center justify-center gap-2">{{ $action }}</div>
    @endisset
</div>

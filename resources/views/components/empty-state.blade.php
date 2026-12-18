@props([
    'icon' => 'lucide:inbox',
    'title',
    'description' => null,
])
<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center text-center py-12 px-6']) }}>
    <div class="mb-4 flex h-10 w-10 items-center justify-center rounded-card border border-dashed border-line-strong text-fg-subtle">
        <iconify-icon icon="{{ $icon }}" class="text-lg"></iconify-icon>
    </div>
    <h3 class="text-sm font-semibold text-fg">{{ $title }}</h3>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-fg-muted">{{ $description }}</p>
    @endif
    @isset($action)
        <div class="mt-5 flex items-center gap-2">{{ $action }}</div>
    @endisset
</div>

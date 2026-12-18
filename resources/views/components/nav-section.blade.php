@props(['title' => null])
<div {{ $attributes->merge(['class' => 'space-y-px']) }}>
    @if ($title)
        <p class="px-2.5 pb-1.5 pt-4 font-mono text-2xs uppercase tracking-[0.08em] text-fg-subtle">{{ $title }}</p>
    @endif
    {{ $slot }}
</div>

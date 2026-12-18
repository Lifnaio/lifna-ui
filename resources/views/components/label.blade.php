@props(['for' => null, 'optional' => false, 'required' => false])
<label @if ($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'mb-1.5 flex items-baseline gap-1.5 text-sm font-medium text-fg']) }}>
    <span>{{ $slot }}</span>
    @if ($optional)
        <span class="text-xs font-normal text-fg-muted">Optional</span>
    @elseif ($required)
        <span class="text-xs font-normal text-fg-muted">Required</span>
    @endif
</label>

@props([
    'label' => null,
    'description' => null,
    'type' => 'checkbox', // checkbox | radio
])
@php
    $id = $attributes->get('id');
    $descId = $description && $id ? $id . '-description' : null;
@endphp
{{-- The whole row is the label, so the target is the text as well as the 16px box. --}}
<label class="group flex cursor-pointer items-start gap-2.5 py-1 has-[:disabled]:cursor-not-allowed">
    <input type="{{ $type }}"
        {{ $attributes->class([
            'mt-0.5 h-4 w-4 flex-shrink-0 border-line-control bg-surface text-accent transition-colors focus:ring-2 focus:ring-accent/25 focus:ring-offset-0 disabled:opacity-60',
            'rounded-[4px]' => $type === 'checkbox',
            'rounded-full' => $type === 'radio',
        ]) }}
        @if ($descId) aria-describedby="{{ $descId }}" @endif>
    @if ($label || $description)
        <span class="min-w-0 group-has-[:disabled]:opacity-60">
            @if ($label)
                <span class="block text-sm text-fg">{{ $label }}</span>
            @endif
            @if ($description)
                <span @if ($descId) id="{{ $descId }}" @endif class="block text-xs text-fg-muted">{{ $description }}</span>
            @endif
        </span>
    @endif
</label>

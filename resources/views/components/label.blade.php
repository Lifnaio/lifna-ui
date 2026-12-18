@props(['for' => null])
<label @if ($for) for="{{ $for }}" @endif {{ $attributes->merge(['class' => 'block text-sm font-medium text-fg mb-1.5']) }}>{{ $slot }}</label>

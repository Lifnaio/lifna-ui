@props(['label' => null])
{{-- Size it to the content it stands in for, so nothing jumps when the real content arrives. --}}
<div {{ $attributes->merge(['class' => 'rounded-control bg-line/70 motion-safe:animate-pulse']) }} @if ($label) role="status" aria-label="{{ $label }}" @else aria-hidden="true" @endif></div>

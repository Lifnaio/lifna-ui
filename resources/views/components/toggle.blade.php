@props(['label' => null])
<label class="relative inline-flex flex-shrink-0 cursor-pointer items-center">
    <input type="checkbox" role="switch" {{ $attributes->merge(['class' => 'peer sr-only']) }} @if ($label) aria-label="{{ $label }}" @endif>
    <span class="h-5 w-9 rounded-full bg-line-strong transition-colors peer-checked:bg-accent peer-disabled:opacity-50 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent"></span>
    <span class="pointer-events-none absolute left-0.5 top-0.5 h-4 w-4 rounded-full bg-white shadow-surface transition-transform peer-checked:translate-x-4"></span>
</label>

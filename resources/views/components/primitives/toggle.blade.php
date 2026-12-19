@props(['label' => null])
{{-- 24px tall target around a 20px track; the switch keeps native checkbox semantics and keyboard behaviour. --}}
<label class="relative inline-flex h-6 flex-shrink-0 cursor-pointer items-center has-[:disabled]:cursor-not-allowed">
    <input type="checkbox" role="switch" {{ $attributes->merge(['class' => 'peer sr-only']) }} @if ($label) aria-label="{{ $label }}" @endif>
    <span
        class="h-5 w-9 rounded-full border border-transparent bg-line-control transition-colors peer-checked:bg-accent-solid peer-disabled:opacity-50 peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent forced-colors:border-[CanvasText] forced-colors:peer-checked:bg-[Highlight]"
        aria-hidden="true"></span>
    <span class="pointer-events-none absolute left-[3px] top-[5px] h-3.5 w-3.5 rounded-full bg-white shadow-surface transition-transform peer-checked:translate-x-4 forced-colors:bg-[CanvasText]" aria-hidden="true"></span>
</label>

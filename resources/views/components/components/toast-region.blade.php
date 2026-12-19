@props(['label' => 'Status messages']) {{-- not "Notifications", which apps also use for settings and inbox regions --}}
{{-- Fixed corner for toasts; put it once in the layout and render toasts inside it. --}}
<div {{ $attributes->merge(['class' => 'pointer-events-none fixed inset-x-4 bottom-4 z-[60] flex flex-col items-end gap-2 sm:left-auto sm:right-6 sm:bottom-6 [&>*]:pointer-events-auto']) }} aria-label="{{ $label }}" role="region">
    {{ $slot }}
</div>

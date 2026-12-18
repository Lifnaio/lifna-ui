@props(['messages' => [], 'id' => null])
@php($messages = array_values(array_filter((array) $messages)))
@if ($messages)
    {{-- An icon and the word in the message, not just red text, so the error doesn't rely on colour. --}}
    <div @if ($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => 'mt-1.5 space-y-0.5 text-xs text-danger-fg']) }}>
        @foreach ($messages as $message)
            <p class="flex items-start gap-1.5"><iconify-icon icon="lucide:circle-alert" class="mt-px flex-shrink-0 text-sm" aria-hidden="true"></iconify-icon><span>{{ $message }}</span></p>
        @endforeach
    </div>
@endif

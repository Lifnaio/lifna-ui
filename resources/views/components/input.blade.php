@props([
    'invalid' => false,
    'hint' => null, // help text under the field, linked with aria-describedby
    'error' => null, // string or array; marks the field invalid and links the message
])
@php
    $errors = array_values(array_filter((array) $error));
    $isInvalid = $invalid || count($errors) > 0;
    $id = $attributes->get('id');
    $hintId = $hint && $id ? $id . '-hint' : null;
    $errorId = $errors && $id ? $id . '-error' : null;
    $describedBy = trim(implode(' ', array_filter([$attributes->get('aria-describedby'), $hintId, $errorId])));
@endphp
{{-- 16px text and 40px height on phones stop iOS zooming in and give a comfortable target; compact from sm up. --}}
<input
    {{ $attributes->except('aria-describedby')->merge(['type' => 'text'])->class([
        'block h-10 w-full rounded-control border bg-surface px-2.5 text-base text-fg shadow-surface transition-colors placeholder:text-fg-subtle focus:outline-none disabled:cursor-not-allowed disabled:bg-subtle disabled:text-fg-muted read-only:bg-subtle sm:h-8 sm:text-sm',
        'border-line-control hover:border-fg-subtle focus:border-accent focus:ring-2 focus:ring-accent/25' => !$isInvalid,
        'border-danger focus:border-danger focus:ring-2 focus:ring-danger/25' => $isInvalid,
    ]) }}
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>
@if ($hint)
    <p @if ($hintId) id="{{ $hintId }}" @endif class="mt-1.5 text-xs text-fg-muted">{{ $hint }}</p>
@endif
@if ($errors)
    <x-lifna::field-error :id="$errorId" :messages="$errors" />
@endif

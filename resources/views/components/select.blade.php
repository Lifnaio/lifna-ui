@props([
    'invalid' => false,
    'hint' => null,
    'error' => null,
])
@php
    $errors = array_values(array_filter((array) $error));
    $isInvalid = $invalid || count($errors) > 0;
    $id = $attributes->get('id');
    $hintId = $hint && $id ? $id . '-hint' : null;
    $errorId = $errors && $id ? $id . '-error' : null;
    $describedBy = trim(implode(' ', array_filter([$attributes->get('aria-describedby'), $hintId, $errorId])));
@endphp
<select
    {{ $attributes->except('aria-describedby')->class([
        'block h-10 w-full rounded-control border bg-surface py-0 pl-2.5 pr-8 text-base text-fg shadow-surface transition-colors focus:outline-none disabled:cursor-not-allowed disabled:bg-subtle disabled:text-fg-muted sm:h-8 sm:text-sm',
        'border-line-control hover:border-fg-subtle focus:border-accent focus:ring-2 focus:ring-accent/25' => !$isInvalid,
        'border-danger focus:border-danger focus:ring-2 focus:ring-danger/25' => $isInvalid,
    ]) }}
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>
    {{ $slot }}
</select>
@if ($hint)
    <p @if ($hintId) id="{{ $hintId }}" @endif class="mt-1.5 text-xs text-fg-muted">{{ $hint }}</p>
@endif
@if ($errors)
    <x-lifna::field-error :id="$errorId" :messages="$errors" />
@endif

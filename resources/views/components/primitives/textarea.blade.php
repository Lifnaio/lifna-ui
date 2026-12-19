@props([
    'invalid' => false,
    'mono' => false,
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
<textarea
    {{ $attributes->except('aria-describedby')->merge(['rows' => 4])->class([
        'block w-full rounded-control border bg-surface px-2.5 py-2 text-base text-fg shadow-surface transition-colors placeholder:text-fg-subtle focus:outline-none disabled:cursor-not-allowed disabled:bg-subtle disabled:text-fg-muted sm:text-sm',
        'font-mono !text-[0.8125rem] leading-5' => $mono,
        'border-line-control hover:border-fg-subtle focus:border-accent focus:ring-2 focus:ring-accent/25' => !$isInvalid,
        'border-danger focus:border-danger focus:ring-2 focus:ring-danger/25' => $isInvalid,
    ]) }}
    @if ($isInvalid) aria-invalid="true" @endif
    @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif>{{ $slot }}</textarea>
@if ($hint)
    <p @if ($hintId) id="{{ $hintId }}" @endif class="mt-1.5 text-xs text-fg-muted">{{ $hint }}</p>
@endif
@if ($errors)
    <x-lifna::field-error :id="$errorId" :messages="$errors" />
@endif

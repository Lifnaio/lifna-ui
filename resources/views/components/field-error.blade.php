@props(['messages' => []])
@foreach ((array) $messages as $message)
    <p {{ $attributes->merge(['class' => 'mt-1.5 text-xs text-danger-fg']) }}>{{ $message }}</p>
@endforeach

@props(['invalid' => false])
<input
    {{ $attributes->merge(['type' => 'text'])->class([
        'block w-full rounded-control shadow-surface text-sm',
        'border-slate-200 focus:border-purple-700 focus:ring-purple-700' => !$invalid,
        'border-red-300 text-red-900 focus:border-red-600 focus:ring-red-600' => $invalid,
    ]) }}
    @if ($invalid) aria-invalid="true" @endif>

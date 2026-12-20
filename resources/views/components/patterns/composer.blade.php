@props([
    'action',
    'method' => 'POST',
    'id' => 'composer',
    'name' => 'body',
    'label' => 'Message', // spoken label for the text box; the placeholder is not a label
    'placeholder' => 'Write a message…',
    'value' => '',
    'submit' => 'Send',
    'submitIcon' => 'lucide:arrow-up',
    'maxlength' => null,
    'hint' => null, // one quiet line in the bar, e.g. "Enter to send"
    'error' => null,
    'disabled' => false, // nothing can be sent, e.g. the conversation is closed
    'busy' => false, // a reply is on its way: Send gives way to the `stop` slot
])
@php
    $method = strtoupper($method);
    $field = $id.'-'.$name;
@endphp
{{-- One box for a conversation: the text grows with what is typed, and everything that goes with a message (attachments,
     a model or recipient choice, Send) sits in a bar inside the same border, so the focus ring belongs to the whole box. --}}
<form id="{{ $id }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}" data-lifna-composer
    @if ($busy) data-busy @endif
    {{ $attributes->merge(['class' => 'rounded-card border border-line-control bg-surface shadow-surface transition-colors focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/25']) }}>
    @unless ($method === 'GET')
        @csrf
        @unless ($method === 'POST')
            @method($method)
        @endunless
    @endunless
    <label for="{{ $field }}" class="sr-only">{{ $label }}</label>
    {{-- field-sizing lets the box grow with its text where the browser supports it; elsewhere it scrolls at one line, which an app can improve with its own script. --}}
    <textarea id="{{ $field }}" name="{{ $name }}" rows="1" placeholder="{{ $placeholder }}" data-lifna-composer-input
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($hint || $error) aria-describedby="{{ trim(($hint ? $id.'-hint ' : '').($error ? $id.'-error' : '')) }}" @endif
        @if ($error) aria-invalid="true" @endif
        @disabled($disabled)
        class="block max-h-[40dvh] min-h-[2.75rem] w-full resize-none border-0 bg-transparent px-3 pb-1 pt-2.5 text-base text-fg [field-sizing:content] placeholder:text-fg-subtle focus:outline-none focus:ring-0 disabled:cursor-not-allowed disabled:text-fg-muted sm:text-sm">{{ $value }}</textarea>
    @isset($attachments)
        <div class="px-3 pt-1 empty:hidden" data-lifna-composer-attachments>{{ $attachments }}</div>
    @endisset
    @if ($error)
        <p id="{{ $id }}-error" class="px-3 pt-1 text-xs text-danger-fg" role="alert">{{ $error }}</p>
    @endif
    <div class="flex items-center justify-between gap-2 px-1.5 pb-1.5 pt-1" data-lifna-composer-bar>
        <div class="flex min-w-0 items-center gap-0.5">
            {{ $tools ?? '' }}
            @if ($hint)
                <p id="{{ $id }}-hint" class="hidden truncate pl-2 text-xs text-fg-subtle lg:block">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex flex-shrink-0 items-center gap-1.5">
            {{ $actions ?? '' }}
            @if ($busy && isset($stop))
                {{ $stop }}
            @else
                <x-lifna::button size="sm" :icon="$submitIcon" :disabled="$disabled" data-lifna-composer-send>{{ $submit }}</x-lifna::button>
            @endif
        </div>
    </div>
</form>

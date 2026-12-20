@props([
    'action',
    'method' => 'POST',
    'id' => null, // defaults to "composer", then "composer-2", "composer-3"… for each further composer on the page
    'name' => 'body',
    'label' => 'Message', // spoken label for the text box; the placeholder is not a label
    'placeholder' => 'Write a message…',
    'value' => '',
    'submit' => 'Send',
    'submitIcon' => 'lucide:arrow-up',
    'maxlength' => null,
    'hint' => null, // one quiet line in the bar, e.g. "Ctrl+Enter to send"
    'error' => null,
    'disabled' => false, // nothing can be sent, e.g. the conversation is closed
    'busy' => false, // a reply is on its way: Send gives way to the `stop` slot, or is switched off when there is none
    'busyLabel' => 'a reply is on its way', // added to Send's name for assistive technology while busy with no `stop` slot
    'focus' => false, // put the caret in the text box when the page loads, e.g. after it came back with an error
])
@php
    $method = strtoupper($method);

    // Ids must be unique on a page, so each composer without one of its own takes the next number for this request.
    if ($id === null) {
        $request = app()->bound('request') ? request() : null;
        $count = (int) ($request?->attributes->get('lifna.composers', 0)) + 1;
        $request?->attributes->set('lifna.composers', $count);
        $id = $count === 1 ? 'composer' : 'composer-'.$count;
    }

    $field = $id.'-'.$name;
    $stopping = $busy && isset($stop);
@endphp
{{-- One box for a conversation: the text grows with what is typed, and everything that goes with a message (attachments,
     a model or recipient choice, Send) sits in a bar inside the same border, so the focus ring belongs to the whole box. --}}
<form id="{{ $id }}" method="{{ $method === 'GET' ? 'GET' : 'POST' }}" action="{{ $action }}" data-lifna-composer
    @if ($busy) data-busy aria-busy="true" @endif
    {{ $attributes->merge(['class' => 'rounded-card border border-line-control bg-surface shadow-surface transition-colors focus-within:border-accent focus-within:ring-2 focus-within:ring-accent/25 motion-reduce:transition-none']) }}>
    @unless ($method === 'GET')
        @csrf
        @unless ($method === 'POST')
            @method($method)
        @endunless
    @endunless
    <label for="{{ $field }}" class="sr-only">{{ $label }}</label>
    {{-- field-sizing lets the box grow with its text where the browser supports it. Elsewhere the shared behaviours script
         sizes it to its content, and with no script at all it is a three-line box that scrolls. --}}
    <textarea id="{{ $field }}" name="{{ $name }}" rows="1" placeholder="{{ $placeholder }}" data-lifna-composer-input
        @if ($maxlength) maxlength="{{ $maxlength }}" @endif
        @if ($hint || $error) aria-describedby="{{ trim(($error ? $id.'-error ' : '').($hint ? $id.'-hint' : '')) }}" @endif
        @if ($error) aria-invalid="true" @endif
        @if ($focus) autofocus @endif
        @disabled($disabled)
        class="block max-h-[40dvh] min-h-[2.75rem] w-full resize-none border-0 bg-transparent px-3 pb-1 pt-2.5 text-base text-fg [field-sizing:content] placeholder:text-fg-subtle focus:outline-none focus:ring-0 disabled:cursor-not-allowed disabled:text-fg-muted sm:text-sm supports-[not(field-sizing:content)]:min-h-[5.5rem] supports-[not(field-sizing:content)]:data-[sized]:min-h-[2.75rem]">{{ $value }}</textarea>
    @isset($attachments)
        <div class="px-3 pt-1 empty:hidden" data-lifna-composer-attachments>{{ $attachments }}</div>
    @endisset
    @if ($error)
        <p id="{{ $id }}-error" class="px-3 pt-1 text-xs text-danger-fg" role="alert">{{ $error }}</p>
    @endif
    {{-- The bar wraps: on a narrow screen the tools take the rows they need and Send stays at the end of the last one. --}}
    <div class="flex flex-wrap items-center gap-x-2 gap-y-1 px-1.5 pb-1.5 pt-1" data-lifna-composer-bar>
        <div class="flex min-w-0 flex-wrap items-center gap-0.5" data-lifna-composer-tools>
            {{ $tools ?? '' }}
            @if ($hint)
                <p id="{{ $id }}-hint" class="sr-only truncate pl-2 text-xs text-fg-subtle lg:not-sr-only">{{ $hint }}</p>
            @endif
        </div>
        <div class="ml-auto flex flex-shrink-0 items-center gap-1.5" data-lifna-composer-actions>
            {{ $actions ?? '' }}
            @if ($stopping)
                <span class="contents" data-lifna-composer-stop>{{ $stop }}</span>
            @else
                {{-- While busy with nothing to stop, Send stays in place so the bar doesn't jump, but can't send a second time. --}}
                <x-lifna::button size="sm" :icon="$submitIcon" :disabled="$disabled || $busy" data-lifna-composer-send>{{ $submit }}@if ($busy)<span class="sr-only">, {{ $busyLabel }}</span>@endif</x-lifna::button>
            @endif
        </div>
    </div>
</form>
<x-lifna::behaviours />

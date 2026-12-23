@props([
    'columns', // ['push' => 'Push', 'email' => 'Email']: how each kind of news can reach the person
    'rows', // [['label', 'description', 'fields' => ['push' => ['name' => …, 'checked' => bool]]]]; leave a column out where it doesn't apply
])
{{-- One line for each kind of news and a switch for each way it can arrive. Goes inside a settings-section, whose footer saves it. --}}
<div {{ $attributes->class('divide-y divide-line') }}>
    {{-- Each switch says its own column, so the headings are for the eye only. --}}
    <div class="flex justify-end gap-4 px-4 py-2 text-xs font-medium text-fg-muted sm:px-5" aria-hidden="true">
        @foreach ($columns as $column)
            <span class="w-9 whitespace-nowrap text-center">{{ $column }}</span>
        @endforeach
    </div>
    @foreach ($rows as $row)
        @php $id = \Lifnaio\LifnaUi\Id::make('preference'); @endphp
        <div class="flex items-start justify-between gap-4 px-4 py-4 sm:gap-6 sm:px-5" role="group" aria-labelledby="{{ $id }}">
            <div class="min-w-0">
                <p id="{{ $id }}" class="text-sm font-medium text-fg">{{ $row['label'] }}</p>
                @if ($row['description'] ?? null)
                    <p id="{{ $id }}-description" class="mt-0.5 text-sm text-fg-muted">{{ $row['description'] }}</p>
                @endif
            </div>
            <div class="flex flex-shrink-0 items-center gap-4">
                @foreach ($columns as $key => $column)
                    @if ($field = $row['fields'][$key] ?? null)
                        <x-lifna::toggle :id="$field['name']" :name="$field['name']" value="1" :checked="(bool) $field['checked']" :label="$row['label'].': '.$column"
                            :aria-describedby="($row['description'] ?? null) ? $id.'-description' : null" />
                    @else
                        <span class="w-9" aria-hidden="true"></span>
                    @endif
                @endforeach
            </div>
        </div>
    @endforeach
</div>

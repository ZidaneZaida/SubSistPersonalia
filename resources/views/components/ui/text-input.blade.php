{{--
    CMP-02 TextInputField — varian text, currency (mono), code (mono uppercase), textarea.
    Selalu memakai label permanen; placeholder tidak menggantikan label.
--}}
@props([
    'name',
    'label',
    'value' => null,
    'type' => 'text',
    'hint' => null,
    'error' => null,
    'tooltip' => null,
    'required' => false,
    'readonly' => false,
    'mono' => false,
])

@php
    $id = $attributes->get('id') ?? 'field-'.$name;
    $isTextarea = $type === 'textarea';
    $describedBy = collect([$hint && ! $error ? $id.'-hint' : null, $error ? $id.'-error' : null])
        ->filter()
        ->implode(' ');

    $control = 'block w-full min-h-11 border bg-card px-3 py-2 text-sm text-ink-primary placeholder:text-ink-secondary/70 '
        .($error ? 'border-danger-text ' : 'border-line-strong ')
        .($readonly ? 'cursor-not-allowed bg-locked text-ink-secondary ' : '')
        .($mono ? 'font-mono font-tabular ' : '');
@endphp

<x-ui.field
    :id="$id"
    :label="$label"
    :hint="$hint"
    :error="$error"
    :tooltip="$tooltip"
    :required="$required"
>
    @if ($isTextarea)
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            rows="3"
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($error) aria-invalid="true" @endif
            @required($required) @readonly($readonly)
            {{ $attributes->except('id')->merge(['class' => $control]) }}
        >{{ $value }}</textarea>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            value="{{ $value }}"
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($error) aria-invalid="true" @endif
            @required($required) @readonly($readonly)
            {{ $attributes->except('id')->merge(['class' => $control]) }}
        >
    @endif
</x-ui.field>

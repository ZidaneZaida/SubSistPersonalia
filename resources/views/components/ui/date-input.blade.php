{{--
    CMP-03 DateInputField — tanggal tunggal (Tgl_Masuk_Kerja, Tgl_Sertifikat) atau periode.
    Memakai <input type="date"> native: keyboard-first, tanpa dependensi kalender JS.
--}}
@props([
    'name',
    'label',
    'value' => null,
    'hint' => 'Format: dd/mm/yyyy',
    'error' => null,
    'tooltip' => null,
    'required' => false,
    'readonly' => false,
])

@php
    $id = $attributes->get('id') ?? 'field-'.$name;
    $describedBy = collect([$hint && ! $error ? $id.'-hint' : null, $error ? $id.'-error' : null])
        ->filter()
        ->implode(' ');

    $control = 'block w-full min-h-11 border bg-card px-3 text-sm text-ink-primary font-mono font-tabular '
        .($error ? 'border-danger-text ' : 'border-line-strong ')
        .($readonly ? 'cursor-not-allowed bg-locked text-ink-secondary ' : '');
@endphp

<x-ui.field
    :id="$id"
    :label="$label"
    :hint="$hint"
    :error="$error"
    :tooltip="$tooltip"
    :required="$required"
>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="date"
        value="{{ $value }}"
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($error) aria-invalid="true" @endif
        @required($required) @readonly($readonly)
        {{ $attributes->except('id')->merge(['class' => $control]) }}
    >
</x-ui.field>

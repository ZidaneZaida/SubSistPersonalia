{{--
    CMP-04 SelectField — pilihan referensi terkendali (ID_Jabatan, Kode_Golongan, pendidikan).
    Memakai <select> native agar navigasi panah & pembaca layar bekerja tanpa JavaScript.
--}}
@props([
    'name',
    'label',
    'options' => [],
    'selected' => null,
    'placeholder' => 'Pilih…',
    'hint' => null,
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

    $control = 'block w-full min-h-11 border bg-card px-3 text-sm text-ink-primary '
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
    <select
        id="{{ $id }}"
        name="{{ $name }}"
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($error) aria-invalid="true" @endif
        @required($required) @disabled($readonly)
        {{ $attributes->except('id')->merge(['class' => $control]) }}
    >
        <option value="">{{ $placeholder }}</option>

        @foreach ($options as $optionValue => $optionLabel)
            <option value="{{ $optionValue }}" @selected((string) $selected === (string) $optionValue)>
                {{ $optionLabel }}
            </option>
        @endforeach
    </select>
</x-ui.field>

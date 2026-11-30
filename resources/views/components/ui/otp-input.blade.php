{{--
    CMP-17 MfaChallengeCard — input kode TOTP 6 digit.
    Memakai inputmode numeric + autocomplete one-time-code agar pengisian dari
    aplikasi autentikator berjalan tanpa mengetik manual.
--}}
@props([
    'name' => 'code',
    'label' => 'Kode Verifikasi (6 digit)',
    'error' => null,
    'hint' => 'Kode berlaku 30 detik. Jangan bagikan kode ini kepada siapa pun.',
])

@php
    $id = 'field-'.$name;
@endphp

<x-ui.field :id="$id" :label="$label" :hint="$hint" :error="$error" required>
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="text"
        inputmode="numeric"
        autocomplete="one-time-code"
        maxlength="6"
        pattern="[0-9]{6}"
        @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
        {{ $attributes->merge([
            'class' => 'block w-full min-h-11 border bg-card px-3 py-2 text-center font-mono font-tabular text-lg tracking-[0.4em] text-ink-primary '
                .($error ? 'border-danger-text' : 'border-line-strong'),
        ]) }}
    >
</x-ui.field>

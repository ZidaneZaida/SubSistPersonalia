{{--
    Pembungkus field bersama: label permanen, tooltip bantuan, hint, dan pesan error.
    Dipakai CMP-02/03/04 agar penanganan aksesibilitas konsisten (DESIGN.md Bagian 10).
    Slot default menerima kontrol input; kontrol wajib memakai `id` dan `aria-describedby`
    yang dihitung lewat properti `describedBy`.
--}}
@props([
    'id',
    'label',
    'hint' => null,
    'error' => null,
    'required' => false,
    'tooltip' => null,
])

@php
    $describedBy = collect([$hint && ! $error ? $id.'-hint' : null, $error ? $id.'-error' : null])
        ->filter()
        ->implode(' ');
@endphp

<div class="flex flex-col gap-2">
    <div class="flex items-center gap-2">
        <label for="{{ $id }}" class="text-sm font-medium text-ink-primary">
            {{ $label }}@if ($required)<span class="text-danger-text" aria-hidden="true"> *</span>@endif
        </label>

        @if ($tooltip)
            <x-ui.help-tooltip :text="$tooltip" :label="'Bantuan untuk '.$label" />
        @endif
    </div>

    {{ $slot }}

    @if ($error)
        <p id="{{ $id }}-error" class="text-xs text-danger-text" role="alert">{{ $error }}</p>
    @elseif ($hint)
        <p id="{{ $id }}-hint" class="text-xs text-ink-secondary">{{ $hint }}</p>
    @endif
</div>

{{--
    CMP-06 DocumentUploadField — unggah berkas PDF tunggal.
    Batasan format & ukuran ditulis eksplisit di hint dan divalidasi di server
    (mimes:pdf, max 5120 KB) — atribut `accept` bukan pengaman.
--}}
@props([
    'name',
    'label',
    'error' => null,
    'hint' => 'Maks. 5 MB • Hanya PDF • Disimpan di private storage terenkripsi.',
    'tooltip' => null,
    'required' => true,
])

@php
    $id = 'field-'.$name;
@endphp

<x-ui.field :id="$id" :label="$label" :hint="$hint" :tooltip="$tooltip" :error="$error" :required="$required">
    <div class="flex flex-col gap-2 border border-line-strong bg-subtle p-3">
        <div class="flex flex-wrap items-center gap-3">
            <input
                id="{{ $id }}"
                name="{{ $name }}"
                type="file"
                accept="application/pdf,.pdf"
                @if ($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @else aria-describedby="{{ $id }}-hint" @endif
                @required($required)
                class="min-h-11 w-full max-w-xs border border-line-strong bg-card px-2 py-1.5 text-sm file:mr-3 file:cursor-pointer file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-brand"
            >
        </div>

        <p class="font-mono text-xs text-ink-secondary" data-file-status>Belum ada berkas dipilih</p>
    </div>
</x-ui.field>

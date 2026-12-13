{{--
    CMP-07 SensitiveDataField — data PII tersamar (UU PDP No. 27/2022).
    Nilai penuh hanya dikirim ke browser saat pengguna menekan "Tampilkan",
    dengan batas waktu 30 detik dan tercatat pada log audit (rb: reveal).
--}}
@props([
    'label',
    'masked',
    'value' => null,
    'duration' => 30,
    'revealed' => false,
])

@php
    $id = 'sensitive-'.Illuminate\Support\Str::slug($label);
@endphp

<div class="flex flex-col gap-2 border border-line bg-card p-3" data-sensitive-field>
    <p class="text-xs text-ink-secondary">{{ $label }}</p>

    <div class="flex flex-wrap items-center justify-between gap-2">
        <p
            id="{{ $id }}"
            class="font-mono font-tabular text-sm font-semibold"
            data-sensitive-value="{{ $value }}"
            data-sensitive-masked="{{ $masked }}"
        >
            {{ $revealed && $value ? $value : $masked }}
        </p>

        <button
            type="button"
            data-sensitive-reveal
            data-duration="{{ $duration }}"
            aria-controls="{{ $id }}"
            class="min-h-11 border border-line px-3 text-xs font-medium text-brand hover:bg-brand-subtle"
        >
            Tampilkan ({{ $duration }} dtk)
        </button>
    </div>
</div>

{{--
    CMP-12 SummaryLedgerCard — kartu ringkasan berbasis angka faktual.
    Varian: count (mis. "184 / 200 Pegawai Aktif"), currency (nominal mono),
    queue (antrean kerja yang dapat diklik). Tanpa grafik hiasan.
--}}
@props([
    'label',
    'value',
    'meta' => null,
    'variant' => 'count',
    'href' => null,
])

@php
    $valueClass = match ($variant) {
        'currency' => 'font-mono font-tabular text-lg font-semibold',
        'queue' => 'text-lg font-semibold',
        default => 'font-mono font-tabular text-xl font-semibold',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1 border border-line bg-card p-4']) }}>
    <p class="text-xs text-ink-secondary">{{ $label }}</p>

    <p class="{{ $valueClass }}">{{ $value }}</p>

    @if ($meta)
        <p class="text-xs text-ink-secondary">{{ $meta }}</p>
    @endif

    @if ($href)
        <a href="{{ $href }}" class="mt-2 text-xs font-medium text-brand underline underline-offset-2">
            Buka antrean
        </a>
    @endif
</div>

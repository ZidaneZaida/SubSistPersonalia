{{--
    Kop Surat / Kop Formulir Resmi PT ABC sesuai rancangan Dokumen Input & Output.
    Memakai sumber tunggal config('company.*') tanpa nilai hex statis.
--}}
@props([
    'documentTitle' => null,
    'documentNumber' => null,
    'subtitle' => null,
    'centered' => false,
    'rangkap' => null,
])

@php
    $companyName = config('company.name', 'PT ABC');
    $companyUnit = config('company.unit', 'Bagian Personalia / HRD - Sistem Informasi Penggajian');
    $companyAddress = config('company.address', 'Jl. Khatib Sulaiman No. 48, Padang, Sumatera Barat');
    $companyPhone = config('company.phone', '(0751) 7054321');
@endphp

<div {{ $attributes->merge(['class' => 'border-b-4 border-double border-brand pb-3']) }}>
    <div class="flex flex-wrap items-start justify-between gap-2">
        <div>
            <p class="text-base font-bold tracking-wide text-brand uppercase">{{ $companyName }}</p>
            <p class="text-xs font-medium text-ink-primary">{{ $companyUnit }}</p>
        </div>

        @if ($rangkap)
            <p class="font-mono text-[11px] font-semibold text-brand uppercase">[{{ $rangkap }}]</p>
        @endif
    </div>

    <div class="mt-1 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-secondary">
        <span>Alamat: {{ $companyAddress }}</span>
        <span class="font-mono">Telp: {{ $companyPhone }}</span>
    </div>
</div>

@if ($documentTitle)
    <div @class(['mt-4', 'text-center' => $centered])>
        <h3 @class([
            'text-base font-bold tracking-wide text-ink-primary uppercase',
            'underline underline-offset-4' => $centered,
        ])>
            {{ $documentTitle }}
        </h3>

        @if ($documentNumber)
            <p class="mt-1 font-mono text-xs font-semibold text-ink-primary">
                Nomor: {{ $documentNumber }}
            </p>
        @endif

        @if ($subtitle)
            <p class="mt-1 text-xs text-ink-secondary">{{ $subtitle }}</p>
        @endif
    </div>
@endif

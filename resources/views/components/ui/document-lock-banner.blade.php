{{--
    CMP-09 DocumentLockBanner — DESIGN.md Bagian 8.
    Tiga varian: approved-locked (Di-ACC), pending-approval (menunggu ACC),
    guard-blocked (prasyarat belum terpenuhi, mis. U-06 / U-13 / U-25).
    Cermin dari immutability lock di Policy & database, bukan sekadar kosmetik UI.
--}}
@props([
    'variant' => 'approved-locked',
    'title' => null,
    'description' => null,
])

@php
    $variants = [
        'approved-locked' => [
            'box' => 'border-line bg-locked text-locked-text',
            'role' => 'status',
            'defaultTitle' => 'Dokumen terkunci',
        ],
        'pending-approval' => [
            'box' => 'border-line bg-pending-bg text-pending-text',
            'role' => 'status',
            'defaultTitle' => 'Menunggu persetujuan Pimpinan',
        ],
        'guard-blocked' => [
            'box' => 'border-danger-text bg-danger-bg text-danger-text',
            'role' => 'alert',
            'defaultTitle' => 'Tindakan diblokir',
        ],
    ];

    $config = $variants[$variant] ?? $variants['approved-locked'];
@endphp

<div
    role="{{ $config['role'] }}"
    {{ $attributes->merge(['class' => 'flex items-start gap-3 border p-4 text-sm '.$config['box']]) }}
>
    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="mt-0.5 shrink-0">
        @if ($variant === 'guard-blocked')
            <path d="M8 2 15 14H1z" />
            <path d="M8 6.5v3" />
            <path d="M8 11.5h.01" />
        @elseif ($variant === 'pending-approval')
            <circle cx="8" cy="8" r="6" />
            <path d="M8 4.5V8l2.5 1.5" />
        @else
            <rect x="3" y="7" width="10" height="7" />
            <path d="M5.5 7V5a2.5 2.5 0 0 1 5 0v2" />
        @endif
    </svg>

    <div class="flex flex-col gap-1">
        <p class="font-medium">{{ $title ?? $config['defaultTitle'] }}</p>

        @if ($description)
            <p class="text-xs opacity-90">{{ $description }}</p>
        @endif

        {{ $slot }}
    </div>
</div>

{{--
    CMP-08 StatusBadge — DESIGN.md Bagian 8.
    Ikon geometris + label teks wajib (WCAG SC 1.4.1: tidak boleh bergantung warna saja).
    Nilai status berasal dari enum server; komponen ini hanya memetakan tampilan.
--}}
@props(['status'])

@php
    $map = [
        'Draf' => ['text-draft-text bg-draft-bg', 'square'],
        'Menunggu' => ['text-pending-text bg-pending-bg', 'circle'],
        'Diusulkan' => ['text-pending-text bg-pending-bg', 'triangle'],
        'Lulus' => ['text-success-text bg-success-bg', 'check'],
        'Tidak Lulus' => ['text-danger-text bg-danger-bg', 'cross'],
        'Terverifikasi' => ['text-info-text bg-info-bg', 'double-check'],
        'Di-ACC' => ['text-approved-text bg-approved-bg', 'check-square'],
        'Terkunci' => ['text-locked-text bg-locked-bg', 'lock'],
        'Aktif' => ['text-success-text bg-success-bg', 'dot'],
        'Nonaktif' => ['text-draft-text bg-draft-bg', 'slash'],
        'Buka' => ['text-success-text bg-success-bg', 'dot'],
        'Tutup' => ['text-draft-text bg-draft-bg', 'slash'],
        'Proses' => ['text-pending-text bg-pending-bg', 'circle'],
        'Pending' => ['text-pending-text bg-pending-bg', 'circle'],
        'ACC' => ['text-approved-text bg-approved-bg', 'check-square'],
        'Tolak' => ['text-danger-text bg-danger-bg', 'cross'],
        'Gagal' => ['text-danger-text bg-danger-bg', 'cross'],
        'Ditolak' => ['text-danger-text bg-danger-bg', 'cross'],
        'Unggah Ulang' => ['text-warning-text bg-warning-bg', 'triangle'],
        'Diajukan' => ['text-pending-text bg-pending-bg', 'circle'],
        'Revisi' => ['text-warning-text bg-warning-bg', 'triangle'],
        'Ditarik' => ['text-danger-text bg-danger-bg', 'slash'],
    ];

    [$tone, $icon] = $map[$status] ?? ['text-ink-secondary bg-subtle', 'square'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 border border-line px-2 py-1 text-xs font-medium '.$tone]) }}>
    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="shrink-0">
        @switch($icon)
            @case('square')
                <rect x="2.5" y="2.5" width="7" height="7" />
                @break
            @case('circle')
                <circle cx="6" cy="6" r="3.75" />
                @break
            @case('triangle')
                <path d="M6 2.5 10 9.5H2z" />
                @break
            @case('check')
                <path d="M2.5 6.5 5 9 9.5 3.5" />
                @break
            @case('cross')
                <path d="M3 3l6 6M9 3l-6 6" />
                @break
            @case('double-check')
                <path d="M1.5 6.5 4 9 8 3.5" />
                <path d="M6 8.5 7.5 10 11 4.5" />
                @break
            @case('check-square')
                <rect x="2" y="2" width="8" height="8" />
                <path d="M4 6.2 5.5 7.7 8.2 4.5" />
                @break
            @case('lock')
                <rect x="2.5" y="5.5" width="7" height="5" />
                <path d="M4.5 5.5V4a1.5 1.5 0 0 1 3 0v1.5" />
                @break
            @case('dot')
                <circle cx="6" cy="6" r="3" fill="currentColor" stroke="none" />
                @break
            @case('slash')
                <circle cx="6" cy="6" r="3.75" />
                <path d="M3.4 8.6 8.6 3.4" />
                @break
        @endswitch
    </svg>

    <span>{{ $status }}</span>
</span>

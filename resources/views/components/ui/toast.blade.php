{{--
    CMP-13 SystemToast — umpan balik hasil aksi.
    Sukses/info memakai role="status"; error memakai role="alert" (persisten hingga ditutup).
    Pesan selalu generik-aman: tanpa stack trace atau nama kolom SQL.
--}}
@props([
    'variant' => 'success',
    'message' => null,
])

@php
    $variants = [
        'success' => 'border-success-text bg-success-bg text-success-text',
        'warning' => 'border-warning-text bg-warning-bg text-warning-text',
        'danger' => 'border-danger-text bg-danger-bg text-danger-text',
        'info' => 'border-info-text bg-info-bg text-info-text',
    ];

    $tone = $variants[$variant] ?? $variants['success'];
    $isAlert = $variant === 'danger';
@endphp

@if ($message)
    <div
        @if ($isAlert) role="alert" @else role="status" aria-live="polite" @endif
        {{ $attributes->merge(['class' => 'flex items-start justify-between gap-4 border p-3 text-sm '.$tone]) }}
    >
        <p>{{ $message }}</p>

        <button
            type="button"
            aria-label="Tutup notifikasi"
            class="-m-2 flex size-11 shrink-0 items-center justify-center"
            onclick="this.closest('[role]').remove()"
        >
            <span aria-hidden="true">×</span>
        </button>
    </div>
@endif

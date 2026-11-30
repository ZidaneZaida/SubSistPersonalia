{{--
    CMP-14 StateFeedbackPanel — empat state non-happy-path wajib per layar:
    empty, error, loading (skeleton), unauthorized.
    Error & Unauthorized tidak membedakan "ID tidak ada" vs "tidak berhak" (anti IDOR).
--}}
@props([
    'variant' => 'empty',
    'title' => null,
    'description' => null,
    'actionLabel' => null,
    'actionHref' => null,
])

@php
    $defaults = [
        'empty' => ['Belum ada data', 'Data akan tampil di sini setelah tersedia.'],
        'error' => ['Gagal memuat data', 'Muat ulang halaman. Jika berulang, hubungi Tim IT dengan kode referensi.'],
        'loading' => ['Memuat data', null],
        'unauthorized' => ['Akses tidak tersedia', 'Anda tidak memiliki kewenangan untuk membuka halaman ini.'],
    ];

    [$defaultTitle, $defaultDescription] = $defaults[$variant] ?? $defaults['empty'];
    $isAlert = in_array($variant, ['error', 'unauthorized'], true);
@endphp

@if ($variant === 'loading')
    <div {{ $attributes->merge(['class' => 'flex flex-col gap-2 border border-line bg-card p-4']) }} aria-busy="true">
        <span class="sr-only">{{ $title ?? $defaultTitle }}</span>
        <div class="h-4 w-1/3 animate-pulse bg-subtle motion-reduce:animate-none"></div>
        <div class="h-4 w-full animate-pulse bg-subtle motion-reduce:animate-none"></div>
        <div class="h-4 w-5/6 animate-pulse bg-subtle motion-reduce:animate-none"></div>
        <div class="h-4 w-2/3 animate-pulse bg-subtle motion-reduce:animate-none"></div>
    </div>
@else
    <div
        @if ($isAlert) role="alert" @else role="status" @endif
        {{ $attributes->merge(['class' => 'flex flex-col items-start gap-2 border border-line bg-card p-6']) }}
    >
        <p class="text-sm font-semibold">{{ $title ?? $defaultTitle }}</p>
        <p class="text-sm text-ink-secondary">{{ $description ?? $defaultDescription }}</p>

        @if ($actionLabel)
            <x-ui.action-button :href="$actionHref" variant="secondary" class="mt-2">
                {{ $actionLabel }}
            </x-ui.action-button>
        @endif
    </div>
@endif

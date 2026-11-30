{{--
    Shell publik (Portal Oprec & Portal Calon Pegawai).
    Judul instansi di kiri, navigasi ringkas di kanan (SCR-ONB-01/02/07).
    Tidak memakai sidebar internal karena pengunjung bukan pegawai.
--}}
@props([
    'title' => null,
    'brand' => 'PT ABC — Portal Lowongan Kerja (Oprec)',
    'meta' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>
    <meta name="robots" content="noindex, nofollow">

    <link rel="preload" href="/fonts/ibm-plex-sans-var.woff2" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas font-sans text-base text-ink-primary antialiased">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <header class="border-b border-line bg-card">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-6 py-4">
            <a href="{{ route('oprec.index') }}" class="text-base font-semibold text-brand">{{ $brand }}</a>

            <div class="flex flex-wrap items-center gap-3 text-sm text-ink-primary">
                @if ($meta)
                    <span class="font-mono text-xs">{{ $meta }}</span>
                @else
                    {{ $nav ?? '' }}
                @endif
            </div>
        </div>
    </header>

    <main id="main-content" class="mx-auto max-w-6xl px-6 py-8">
        {{ $slot }}
    </main>

    <footer class="mx-auto max-w-6xl px-6 pb-8 text-xs text-ink-secondary">
        Data pelamar disimpan terenkripsi dan hanya digunakan untuk proses rekrutmen (UU PDP No. 27 Tahun 2022).
    </footer>

    @livewireScripts
</body>
</html>

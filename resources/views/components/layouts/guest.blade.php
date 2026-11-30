{{--
    Shell tamu: layar Auth (SCR-AUTH-01/02/03) dan portal Calon Pegawai.
    Kartu tunggal di tengah kanvas, maksimal 440px (ekspor SCR-AUTH-01).
--}}
@props([
    'title' => null,
    'maxWidth' => 'max-w-[440px]',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — '.config('app.name') : config('app.name') }}</title>

    <link rel="preload" href="/fonts/ibm-plex-sans-var.woff2" as="font" type="font/woff2" crossorigin>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-canvas font-sans text-base text-ink-primary antialiased">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <main id="main-content" class="flex min-h-screen items-center justify-center px-4 py-8">
        <div class="w-full {{ $maxWidth }} border border-line bg-card p-6">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>
</html>

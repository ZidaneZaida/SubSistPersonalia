{{--
    Shell landing page: kanvas kertas tanpa sidebar, lebar maksimum 72rem.
    Header memuat kop instansi dan tombol masuk; footer memuat catatan kepatuhan.
--}}
@props(['title' => null])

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

    <header class="border-b border-line bg-card">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-6 py-4">
            <div class="flex flex-col">
                <span class="text-base font-semibold text-brand">PT ABC — Personalia</span>
                <span class="text-xs text-ink-secondary">Subsistem Informasi SDM</span>
            </div>

            <nav aria-label="Navigasi Halaman Utama" class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('oprec.index') }}" class="hover:text-brand">Lowongan Kerja</a>
                <a href="{{ route('login') }}" class="border border-brand px-4 py-2 font-medium text-brand hover:bg-brand-subtle">
                    Masuk ke Sistem
                </a>
            </nav>
        </div>
    </header>

    <main id="main-content">
        {{ $slot }}
    </main>

    <footer class="border-t border-line bg-card">
        <div class="mx-auto flex max-w-5xl flex-col gap-2 px-6 py-6 text-xs text-ink-secondary">
            <p>PT ABC — Subsistem Informasi Personalia. Bagian dari Sistem Informasi Penggajian.</p>
            <p>
                Data pribadi diproses sesuai UU PDP No. 27 Tahun 2022; kontrol akses mengikuti
                OWASP ASVS 5.0 Level 2 dan WCAG 2.2 AA.
            </p>
            <p class="font-mono">© 2026 PT ABC — Tim IT Internal</p>
        </div>
    </footer>

    @livewireScripts
</body>
</html>

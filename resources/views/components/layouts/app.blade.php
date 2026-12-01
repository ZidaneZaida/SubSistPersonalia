{{--
    Shell aplikasi internal (HRD, Pimpinan, Penggajian, Admin).
    Struktur: sidebar tetap 248px + topbar 56px (DESIGN.md Bagian 4.1).
    Slot `sidebar` diisi menu per peran; slot default berisi konten layar.
    Layar internal dirancang untuk desktop 1440px dan tablet 1024px (ASM-02).
--}}
@props([
    'title' => null,
    'role' => null,
    'roleLabel' => null,
    'mfaVerified' => false,
    'breadcrumb' => [],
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

    <div class="flex min-h-screen">
        <aside class="no-print hidden w-sidebar shrink-0 border-r border-line bg-card lg:block">
            <div class="flex flex-col gap-1 border-b border-line px-4 py-3">
                <span class="text-base font-semibold text-brand">PT ABC — Personalia</span>
                <span class="text-xs text-ink-secondary">Subsistem Informasi SDM</span>
            </div>

            <nav aria-label="Navigasi Utama" class="flex min-h-[calc(100vh-var(--spacing-topbar)-64px)] flex-col justify-between">
                <div>{{ $sidebar ?? '' }}</div>
            </nav>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="no-print flex min-h-topbar shrink-0 flex-wrap items-center justify-between gap-3 border-b border-line bg-card px-4 py-2">
                <div class="min-w-0">
                    @if ($breadcrumb !== [])
                        <x-ui.breadcrumb :items="$breadcrumb" />
                    @else
                        <h1 class="truncate text-sm text-ink-secondary">{{ $title ?? '' }}</h1>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-3 text-xs text-ink-secondary">
                    @if ($roleLabel)
                        <span>{{ $roleLabel }}</span>
                        <span aria-hidden="true">•</span>
                    @endif
                    <span>{{ $mfaVerified ? 'MFA: Terverifikasi' : 'MFA: Belum' }}</span>
                    <span aria-hidden="true">•</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="underline underline-offset-2 hover:text-brand">Keluar Sesi</button>
                    </form>
                </div>
            </header>

            <main id="main-content" class="flex-1 px-6 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>


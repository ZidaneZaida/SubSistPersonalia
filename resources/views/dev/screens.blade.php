{{--
    Indeks layar untuk QA manual (hanya lokal/pengujian).
    Menautkan seluruh SCR yang sudah dibangun beserta status guard-nya menggunakan data basis data nyata.
--}}
<x-layouts.app title="Indeks Layar (Dev)" :role="'sys_admin'" role-label="Admin Sistem" :breadcrumb="['Alat Pengembangan', 'Indeks Layar']">
    <x-slot:sidebar>
        <x-ui.sidebar-nav role="sys_admin" active="beranda" />
    </x-slot:sidebar>

    <div class="flex max-w-6xl flex-col gap-6">
        <header class="flex flex-col gap-1">
            <h2 class="text-2xl font-semibold">Indeks Layar — QA Manual</h2>
            <p class="text-sm text-ink-secondary">
                Halaman ini hanya terdaftar pada lingkungan lokal/pengujian. Gunakan tombol
                &ldquo;Masuk sebagai&rdquo; untuk berpindah peran tanpa mengetik kata sandi.
            </p>
        </header>

        <section class="flex flex-col gap-3">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">Masuk sebagai peran</h3>

            <div class="flex flex-wrap gap-2">
                @foreach ($roles as $role)
                    <form method="POST" action="{{ route('dev.login-as', ['role' => $role->value]) }}">
                        @csrf
                        <button
                            type="submit"
                            class="min-h-11 border border-line bg-card px-3 text-sm hover:bg-subtle"
                        >
                            Masuk sebagai {{ $role->label() }}
                        </button>
                    </form>
                @endforeach
            </div>

            <p class="text-xs text-ink-secondary">
                Akun awal berasal dari <span class="font-mono">DemoUserSeeder</span>.
                Bila tombol gagal, jalankan <span class="font-mono">php artisan db:seed</span>.
            </p>
        </section>

        <section class="flex flex-col gap-3">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">Tautan bertanda tangan</h3>
            <p class="text-sm text-ink-secondary">
                SCR-ONB-07 hanya dapat dibuka melalui URL bertanda tangan setelah SK Penerimaan terbit:
            </p>
            @if ($signedDossier)
                <a href="{{ $signedDossier }}" class="break-all font-mono text-xs text-brand underline underline-offset-2">
                    {{ $signedDossier }}
                </a>
            @else
                <p class="text-xs text-ink-secondary">
                    Belum ada SK Penerimaan yang diterbitkan. Terbitkan SK di <span class="font-mono">/onboarding/sk-penerimaan</span> untuk menghasilkan tautan bertanda tangan nyata.
                </p>
            @endif
        </section>

        <section class="flex flex-col gap-3">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">Daftar 24 layar</h3>

            <div class="overflow-x-auto border border-line bg-card">
                <table class="w-full border-collapse text-sm">
                    <caption class="sr-only">Indeks layar beserta peran dan guard</caption>
                    <thead>
                        <tr class="bg-subtle text-left">
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">ID</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Nama Layar</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Peran</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Guard</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Buka</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($screens as $screen)
                            <tr>
                                <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $screen['screen'] }}</td>
                                <td class="border-b border-line px-3 py-2">{{ $screen['name'] }}</td>
                                <td class="border-b border-line px-3 py-2 text-xs">{{ $screen['roles'] }}</td>
                                <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $screen['guard'] }}</td>
                                <td class="border-b border-line px-3 py-2">
                                    @php
                                        $url = match ($screen['route']) {
                                            'oprec.form' => $sampleLowongan
                                                ? route('oprec.form', ['lowongan' => $sampleLowongan])
                                                : route('oprec.index'),
                                            'pegawai.profil' => $sampleNip
                                                ? route('pegawai.profil', ['nip' => $sampleNip])
                                                : route('pegawai.buku-induk'),
                                            default => route($screen['route']),
                                        };
                                    @endphp
                                    <a href="{{ $url }}" class="text-brand underline underline-offset-2">Buka</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>

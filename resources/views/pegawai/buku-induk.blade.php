{{--
    SCR-EMP-01 — Daftar Buku Induk Pegawai (maks. 200 pegawai aktif).
    Filter golongan/jabatan memakai <form method="GET"> agar hasil dapat dibagikan.
--}}
<x-layouts.app
    title="Buku Induk Pegawai"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'Buku Induk Pegawai (s/d 200)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="pegawai.buku-induk" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <h2 class="text-xl font-semibold">
                Daftar Buku Induk Pegawai ({{ $aktif }} / 200 Pegawai Aktif)
            </h2>

            <x-ui.action-button variant="secondary" data-print-trigger>
                Cetak Laporan Buku Induk (Dok. 6)
            </x-ui.action-button>
        </div>

        <form method="GET" action="{{ route('pegawai.buku-induk') }}" class="flex flex-wrap items-end gap-3">
            <div class="min-w-56">
                <x-ui.select-field
                    name="golongan"
                    label="Filter Golongan"
                    :options="$golonganOptions"
                    :selected="$golongan"
                    placeholder="Semua Golongan"
                />
            </div>

            <div class="min-w-56">
                <x-ui.select-field
                    name="jabatan"
                    label="Filter Jabatan"
                    :options="$jabatanOptions"
                    :selected="$jabatan"
                    placeholder="Semua Jabatan"
                />
            </div>

            <x-ui.action-button type="submit" variant="secondary">Terapkan Filter</x-ui.action-button>

            @if ($golongan !== '' || $jabatan !== '')
                <a href="{{ route('pegawai.buku-induk') }}" class="text-sm text-brand underline underline-offset-2">
                    Bersihkan Filter
                </a>
            @endif
        </form>

        <p class="text-xs text-ink-secondary">
            Status: Aktif • Masa Kerja dihitung runtime dari Tgl Masuk Kerja; Pendidikan &amp; Tingkatan Jabatan menjadi dasar modul Kompensasi.
        </p>

        @php
            $profilUrl = fn (string $nip): string => route('pegawai.profil', ['nip' => $nip]);
        @endphp

        <x-ui.ledger-table
            caption="Daftar pegawai aktif pada Buku Induk"
            :summary="'Total '.count($rows).' baris tersaring • Data [CONTOH FIKTIF] sampai modul Pegawai terhubung.'"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'pendidikan' => ['label' => 'Pendidikan'],
                'golongan' => ['label' => 'Gol.', 'mono' => true],
                'jabatan' => ['label' => 'Jabatan'],
                'tingkatan_jabatan' => ['label' => 'Tingkatan Jabatan'],
                'masa_kerja' => ['label' => 'Masa Kerja'],
            ]"
            :rows="$rows"
        />

        <div class="border border-t-0 border-line bg-card px-3 py-2">
            <p class="text-xs text-ink-secondary">
                Buka profil pegawai:
                @foreach ($rows as $row)
                    <a href="{{ $profilUrl($row['nip']) }}" class="font-mono text-brand underline underline-offset-2">{{ $row['nip'] }}</a>@unless ($loop->last){{ ' • ' }}@endunless
                @endforeach
            </p>
        </div>

        <x-ui.pagination-bar
            :current="1"
            :last-page="1"
            :total="count($rows)"
            :per-page="$perPage"
        />

        <p class="text-xs text-ink-secondary">
            Data gaji pokok tidak ditampilkan pada layar ini; aksesnya dibatasi guard U-25 pada modul Kompensasi.
        </p>
    </div>
</x-layouts.app>

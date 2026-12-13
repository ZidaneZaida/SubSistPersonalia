{{--
    SCR-KOM-05 — Distribusi & Arsip Rekap di-ACC (Rangkap 1 — Bag. Penggajian).
    Guard U-25: rekap berstatus Draf dilarang dikirim ke Bagian Penggajian
    sebelum mendapat ACC Pimpinan. Dokumen hanya dirender bila sudah Di-ACC.
--}}
<x-layouts.app
    title="Distribusi Rekap di-ACC"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Distribusi Rekap di-ACC (1/2 Rangkap)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.distribusi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        @if (session('status'))
            <x-ui.toast variant="success" :message="session('status')" />
        @endif

        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Akses Ditolak (Guard U-25)"
                description="Rekap Gaji berstatus Draf / Menunggu ACC dilarang dikirim ke Bagian Penggajian sebelum mendapat ACC Pimpinan."
            />

            @if ($role === 'hr_staff')
                <div>
                    <x-ui.action-button :href="route('kompensasi.draf-rekap')" variant="secondary">
                        Kembali ke Draf Rekap
                    </x-ui.action-button>
                </div>
            @endif
        @else
            <x-ui.step-bar :steps="$tahapan" :current="5" />

            <h2 class="text-xl font-semibold">
                Distribusi &amp; Arsip Rekap di-ACC
                ({{ $role === 'payroll_staff' ? 'Rangkap 1 — Bag. Penggajian' : 'Rangkap 1 & 2' }})
            </h2>

            <div class="max-w-5xl">
                <x-ui.doc-frame
                    title="Rekapitulasi Gaji Pokok & Tunjangan Jabatan (3 Bulan)"
                    :rangkap="$role === 'payroll_staff' ? 'RANGKAP 1 — BAG. PENGGAJIAN' : 'RANGKAP 1 (PENGGAJIAN) & RANGKAP 2 (ARSIP HRD)'"
                    :metadata="['ID Rekap' => $rekap['id'], 'Periode' => $rekap['periode'], 'Status' => $rekap['status'].' (Terkunci)']"
                    :total-label="'Total Keseluruhan ('.$rekap['pegawai'].' Pegawai Demo) [CONTOH FIKTIF]'"
                    :total="'Rp'.number_format($rekap['total'], 0, ',', '.')"
                    disusun-pada="30/11/2026 10:15 WIB"
                    disahkan-pada="30/11/2026 11:30 WIB"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse text-xs">
                            <thead>
                                <tr class="bg-subtle text-left">
                                    <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">NIP</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Nama Pegawai</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Gol.</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Jabatan &amp; Tingkatan</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Gaji Pokok 3 Bln</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Tunjangan 3 Bln</th>
                                    <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Total 3 Bln</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $row)
                                    <tr>
                                        <td class="border-b border-line px-2 py-1.5 font-mono font-tabular">{{ $row['nip'] }}</td>
                                        <td class="border-b border-line px-2 py-1.5">{{ $row['nama'] }}</td>
                                        <td class="border-b border-line px-2 py-1.5 font-mono">{{ $row['golongan'] }}</td>
                                        <td class="border-b border-line px-2 py-1.5">{{ $row['jabatan'] }} ({{ $row['tingkatan_jabatan'] }})</td>
                                        <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format($row['gaji_pokok_3bln'], 0, ',', '.') }}</td>
                                        <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format($row['tunjangan_3bln'], 0, ',', '.') }}</td>
                                        <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular font-semibold">{{ number_format($row['total_3bln'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </x-ui.doc-frame>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('kompensasi.distribusi.arsipkan') }}">
                    @csrf
                    <x-ui.action-button type="submit">
                        Unduh &amp; Tandai Diarsipkan (Rangkap 1)
                    </x-ui.action-button>
                </form>

                <x-ui.action-button variant="secondary" data-print-trigger>
                    Cetak Pratinjau A4
                </x-ui.action-button>

                @if ($diarsipkan)
                    <x-ui.status-badge status="Terverifikasi" />
                @endif

                <p class="text-xs text-ink-secondary">
                    Rangkap 2 (HRD) diarsipkan terpisah; pratinjau PDF dicetak A4 lanskap (DESIGN.md Bagian 6).
                </p>
            </div>
        @endif
    </div>
</x-layouts.app>

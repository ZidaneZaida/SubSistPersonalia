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
        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Akses Ditolak (Guard U-25)"
                description="Rekap Gaji berstatus Draf dilarang dikirim ke Bagian Penggajian sebelum mendapat ACC Pimpinan."
            />
        @else
            <x-ui.step-bar :steps="$tahapan" :current="5" />

            <h2 class="text-xl font-semibold">Distribusi &amp; Arsip Rekap di-ACC (Rangkap 1 — Bag. Penggajian)</h2>

            <div class="max-w-4xl">
                <x-ui.doc-frame
                    title="Rekapitulasi Gaji Pokok & Tunjangan Jabatan (3 Bulan)"
                    rangkap="RANGKAP 1 — BAG. PENGGAJIAN"
                    :metadata="['ID Rekap' => $rekap['id'], 'Periode' => $rekap['periode'], 'Status' => $rekap['status'].' (Terkunci)']"
                    total-label="Total Keseluruhan ({{ $rekap['pegawai'] }} Pegawai Aktif)"
                    total="Rp1.932.000.000"
                    disusun-pada="30/11/2026 10:15 WIB"
                    disahkan-pada="30/11/2026 11:30 WIB"
                >
                    <p class="text-sm text-ink-secondary">
                        [Slot Konten Dokumen: rincian gaji pokok &amp; tunjangan jabatan per pegawai]
                    </p>
                </x-ui.doc-frame>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-ui.action-button>Unduh &amp; Tandai Diarsipkan (Rangkap 1)</x-ui.action-button>

                <p class="text-xs text-ink-secondary">
                    Rangkap 2 (HRD) diarsipkan terpisah; pratinjau PDF dicetak A4 lanskap (DESIGN.md Bagian 6).
                </p>
            </div>
        @endif
    </div>
</x-layouts.app>

{{--
    SCR-ONB-05 — Laporan Hasil Seleksi & ACC Pimpinan (Dok. 3).
    Setelah di-ACC, nilai seleksi terkunci (U-04): tidak ada kontrol ubah di layar ini.
--}}
<x-layouts.app
    title="Laporan & ACC Seleksi"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Onboarding', 'Laporan & ACC Seleksi (Dok. 3)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.laporan-seleksi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.document-lock-banner
            variant="approved-locked"
            title="Laporan Hasil Seleksi (SEL-901) telah di-ACC Pimpinan pada 20/11/2026 14:10 WIB. Nilai seleksi terkunci (U-04)."
        />

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <x-ui.doc-frame
                title="Laporan Hasil Seleksi Pelamar (Dok. 3)"
                rangkap="RANGKAP 1 — BAG. PENGGAJIAN"
                :metadata="['ID Seleksi' => 'SEL-901', 'Lowongan' => 'LWK-901', 'Status' => 'Di-ACC (Terkunci)']"
                total-label="Total Keseluruhan (184 Pegawai Aktif)"
                total="Rp1.932.000.000"
                disusun-pada="30/11/2026 10:15 WIB"
                disahkan-pada="30/11/2026 11:30 WIB"
            >
                <p class="text-sm text-ink-secondary">
                    [Slot Konten Dokumen: Daftar pelamar lulus, peringkat nilai, dan rekomendasi penerimaan]
                </p>
            </x-ui.doc-frame>

            <x-ui.audit-timeline
                :events="[
                    ['at' => '30/11/2026 11:30 WIB', 'actor' => 'Pimpinan', 'description' => 'ACC Rekap Gaji Nov 2026 – Jan 2027', 'locked' => true],
                    ['at' => '30/11/2026 10:15 WIB', 'actor' => 'HRD', 'description' => 'Ajukan Draf Rekap (184 pegawai) ke Pimpinan'],
                    ['at' => '30/11/2026 09:40 WIB', 'actor' => 'HRD', 'description' => 'Proses Golongan & Gaji Pokok (1,8 dtk)'],
                ]"
            />
        </div>

        <p class="text-xs text-ink-secondary">
            Linimasa di atas adalah [CONTOH FIKTIF]; sumber nyata adalah tabel audit append-only pada Milestone M10.
        </p>
    </div>
</x-layouts.app>

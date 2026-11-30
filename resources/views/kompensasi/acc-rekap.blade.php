{{--
    SCR-KOM-04 — Persetujuan (ACC) Rekap Gaji — Dokumen Terkunci (RB-04).
    Setelah di-ACC, rekap bersifat baca-saja; perubahan tidak diizinkan.
--}}
<x-layouts.app
    title="ACC Rekap Gaji"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Persetujuan (ACC) Rekap Gaji']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.acc-rekap" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.document-lock-banner
            variant="approved-locked"
            title="Dokumen Terkunci (Baca-Saja)"
            description="Rekap Periode {{ $rekap['periode'] }} telah di-ACC Pimpinan pada 30/11/2026 11:30 WIB. Perubahan tidak diizinkan (RB-04)."
        />

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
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

            <x-ui.audit-timeline
                :events="[
                    ['at' => '30/11/2026 11:30 WIB', 'actor' => 'Pimpinan', 'description' => 'ACC Rekap Gaji '.$rekap['periode'], 'locked' => true],
                    ['at' => '30/11/2026 10:15 WIB', 'actor' => 'HRD', 'description' => 'Ajukan Draf Rekap ('.$rekap['pegawai'].' pegawai) ke Pimpinan'],
                    ['at' => '30/11/2026 09:40 WIB', 'actor' => 'HRD', 'description' => 'Proses Golongan & Gaji Pokok (1,8 dtk)'],
                ]"
            />
        </div>

        <div>
            <x-ui.action-button :href="route('kompensasi.distribusi', ['role' => 'payroll_staff'])">
                Lanjut Distribusi 1/2 Rangkap
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

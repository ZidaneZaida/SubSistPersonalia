{{--
    SCR-ONB-04 — Daftar Pelamar & Penilaian Seleksi.
    Nilai seleksi hanya dapat diisi HRD; status memakai badge berikon + teks.
--}}
<x-layouts.app
    title="Pelamar & Penilaian Seleksi"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Onboarding', 'Penilaian Seleksi (SEL-901)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.seleksi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <h2 class="text-xl font-semibold">Daftar Pelamar &amp; Penilaian Seleksi (LWK-901)</h2>

        <x-ui.ledger-table
            caption="Daftar pelamar beserta status verifikasi berkas, hasil seleksi, dan nilai"
            :summary="'Menampilkan '.count($pelamar).' pelamar • Data [CONTOH FIKTIF].'"
            :columns="[
                'nama' => ['label' => 'Nama Pelamar'],
                'pendidikan' => ['label' => 'Pendidikan'],
                'berkas' => ['label' => 'Berkas'],
                'status' => ['label' => 'Status Seleksi'],
                'nilai' => ['label' => 'Nilai', 'align' => 'right', 'mono' => true],
            ]"
            :rows="$pelamar"
        />

        <p class="text-xs text-ink-secondary">
            Nilai di atas adalah [CONTOH FIKTIF]. Ambang kelulusan (KNF-03) belum disahkan HRD,
            sehingga kolom Nilai tidak dapat diubah pada sprint ini.
        </p>

        <div class="flex flex-wrap gap-3">
            <x-ui.action-button :href="route('onboarding.laporan-seleksi', ['role' => $role])">
                Susun Laporan Seleksi
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

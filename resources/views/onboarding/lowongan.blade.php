{{--
    SCR-ONB-03 — Kelola Informasi Oprec / Lowongan Kerja (HRD).
    Alur 5 tahap ditampilkan di puncak layar agar HRD selalu tahu posisi proses.
--}}
<x-layouts.app
    title="Kelola Lowongan (Oprec)"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Onboarding', 'Kelola Lowongan (Oprec)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.lowongan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="1" />

        <h2 class="text-xl font-semibold">Kelola Informasi Oprec / Lowongan Kerja (HRD)</h2>

        <div class="flex flex-wrap gap-3">
            <x-ui.sensitive-dialog
                id="dlg-publikasi"
                title="Publikasikan Lowongan Baru?"
                description="Lowongan akan langsung tampil pada portal Oprec publik. Pastikan kualifikasi pendidikan dan deskripsi jabatan sudah final."
                confirm-label="Publikasikan Lowongan"
                trigger-label="Publikasikan Lowongan"
            />
        </div>

        <x-ui.ledger-table
            caption="Daftar lowongan yang dikelola HRD"
            :summary="'Menampilkan '.count($lowongan).' lowongan • Data [CONTOH FIKTIF] sampai modul Onboarding terhubung.'"
            :columns="[
                'kode' => ['label' => 'Kode', 'mono' => true],
                'judul' => ['label' => 'Posisi'],
                'divisi' => ['label' => 'Divisi'],
                'dibuka' => ['label' => 'Dibuka', 'mono' => true],
                'pendidikan' => ['label' => 'Pendidikan'],
            ]"
            :rows="$lowongan"
        />

        <div>
            <x-ui.action-button :href="route('oprec.index')" variant="secondary">
                Pratinjau Portal Oprec Publik
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

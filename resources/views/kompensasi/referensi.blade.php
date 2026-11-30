{{--
    SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & Skala Golongan.
    Hanya memuat referensi; nominal gaji pokok tidak ditampilkan pada layar ini.
--}}
<x-layouts.app
    title="SK Jabatan & Golongan"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Referensi SK Jabatan & Golongan']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.referensi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="1" />

        <h2 class="text-xl font-semibold">Referensi SK Jabatan (Dok. 10) &amp; Skala Golongan</h2>

        <x-ui.ledger-table
            caption="Skala gaji pokok per kode golongan"
            :summary="'Total '.count($skala).' golongan aktif • Nominal [CONTOH FIKTIF] karena matriks golongan (KNF-02) belum disahkan.'"
            :columns="[
                'kode' => ['label' => 'Kode Golongan', 'mono' => true],
                'gaji_pokok' => ['label' => 'Gaji Pokok / Bulan (Rp)', 'align' => 'right', 'mono' => true],
                'status' => ['label' => 'Status'],
            ]"
            :rows="collect($skala)->map(fn ($row) => [
                'kode' => $row['kode'],
                'gaji_pokok' => number_format($row['gaji_pokok'], 0, ',', '.'),
                'status' => $row['status'],
            ])->all()"
        />

        <div class="flex flex-wrap gap-3">
            <x-ui.sensitive-dialog
                id="dlg-sk-jabatan"
                title="Tambah SK Jabatan Baru?"
                description="SK Jabatan menjadi rujukan perhitungan tunjangan jabatan. Verifikasi nomor dan kode jabatan sebelum disimpan."
                confirm-label="Simpan SK Jabatan"
                trigger-label="Tambah SK Jabatan Baru"
            />

            <x-ui.action-button :href="route('kompensasi.gaji-pokok', ['role' => $role])" variant="secondary">
                Lanjut ke Proses Gaji Pokok
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

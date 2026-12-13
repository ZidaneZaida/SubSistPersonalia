{{--
    SCR-KOM-03 — Tunjangan Jabatan & Draf Rekap 3 Bulan (Dok. 12).
    Tunjangan diambil dari Tingkatan Jabatan pada SK Jabatan;
    draf belum dapat didistribusikan ke Bagian Penggajian sebelum Di-ACC (U-25).
--}}
<x-layouts.app
    title="Tunjangan & Draf Rekap"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Tunjangan & Draf Rekap 3 Bulan']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.draf-rekap" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="3" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Tunjangan Jabatan &amp; Draf Rekap 3 Bulan (Dok. 12)</h2>
            <x-ui.status-badge :status="$statusRekap" />
        </div>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-4 md:grid-cols-3">
            <x-ui.summary-card
                variant="currency"
                label="Total Gaji Pokok 3 Bln"
                :value="'Rp'.number_format($totalGajiPokok, 0, ',', '.')"
                meta="Dari Pendidikan × Masa Kerja [CONTOH FIKTIF]"
            />
            <x-ui.summary-card
                variant="currency"
                label="Total Tunjangan Jabatan 3 Bln"
                :value="'Rp'.number_format($totalTunjangan, 0, ',', '.')"
                meta="Dari Tingkatan Jabatan (SK Jabatan) [CONTOH FIKTIF]"
            />
            <x-ui.summary-card
                variant="currency"
                label="Total Draf Rekap 3 Bln"
                :value="'Rp'.number_format($total, 0, ',', '.')"
                :meta="count($rows).' pegawai demo [CONTOH FIKTIF]'"
            />
        </div>

        <x-ui.financial-table
            caption="Gaji pokok, tunjangan tingkatan jabatan, dan total 3 bulan per pegawai"
            total-label="Total Keseluruhan ({{ count($rows) }} Pegawai Demo)"
            :total="$total"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'golongan' => ['label' => 'Gol.', 'mono' => true],
                'jabatan' => ['label' => 'Jabatan'],
                'tingkatan_jabatan' => ['label' => 'Tingkatan Jabatan'],
                'no_sk_jabatan' => ['label' => 'No. SK', 'mono' => true],
                'gaji_pokok_3bln' => ['label' => 'Gaji Pokok 3 Bln (Rp)', 'type' => 'currency'],
                'tunjangan_3bln' => ['label' => 'Tunjangan 3 Bln (Rp)', 'type' => 'currency'],
                'total_3bln' => ['label' => 'Total 3 Bln (Rp)', 'type' => 'currency'],
                'status' => ['label' => 'Status'],
            ]"
            :rows="$rows"
        />

        <div class="flex flex-wrap gap-3">
            <x-ui.sensitive-dialog
                id="dlg-ajukan-rekap"
                title="Ajukan Draf Rekap ke Pimpinan?"
                description="Setelah diajukan, draf masuk ke antrean ACC Pimpinan dan belum dapat dikirim ke Bagian Penggajian sebelum disahkan (guard U-25)."
                confirm-label="Ajukan Draf Rekap"
                trigger-label="Ajukan Draf Rekap ke Pimpinan"
                :action="route('kompensasi.draf-rekap.ajukan')"
            />

            <x-ui.action-button :href="route('kompensasi.distribusi')" variant="secondary">
                Buka Distribusi Rekap (Cek Guard U-25)
            </x-ui.action-button>
        </div>

        <p class="text-xs text-ink-secondary">
            Tahap berikutnya: masuk sebagai <strong>Pimpinan / Atasan</strong> pada layar <strong>Persetujuan (ACC) Rekap</strong> untuk mengesahkan rekap.
            Draf rekap dilarang dikirim ke Bagian Penggajian sebelum di-ACC Pimpinan (guard U-25).
        </p>
    </div>
</x-layouts.app>

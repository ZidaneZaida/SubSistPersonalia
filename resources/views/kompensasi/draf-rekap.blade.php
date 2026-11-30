{{--
    SCR-KOM-03 — Tunjangan Jabatan & Draf Rekap 3 Bulan (Dok. 12).
    Tunjangan diambil dari SK Jabatan; draf belum dapat didistribusikan (U-25).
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

        <h2 class="text-xl font-semibold">Tunjangan Jabatan &amp; Draf Rekap 3 Bulan (Dok. 12)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <x-ui.financial-table
            caption="Gaji pokok, tunjangan jabatan, dan total 3 bulan per pegawai"
            total-label="Total Keseluruhan ({{ count($rows) }} Baris)"
            :total="$total"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'golongan' => ['label' => 'Gol.', 'mono' => true],
                'jabatan' => ['label' => 'Jabatan'],
                'gaji_pokok_3bln' => ['label' => 'Gaji Pokok 3 Bln (Rp)', 'type' => 'currency'],
                'tunjangan_3bln' => ['label' => 'Tunjangan Jabatan 3 Bln (Rp)', 'type' => 'currency'],
                'total_3bln' => ['label' => 'Total 3 Bln (Rp)', 'type' => 'currency'],
                'status' => ['label' => 'Status'],
            ]"
            :rows="$rows"
        />

        <div class="flex flex-wrap gap-3">
            <x-ui.sensitive-dialog
                id="dlg-ajukan-rekap"
                title="Ajukan Draf Rekap ke Pimpinan?"
                description="Setelah diajukan, draf tidak dapat diubah sampai Pimpinan memberi keputusan ACC."
                confirm-label="Ajukan Draf Rekap"
                trigger-label="Ajukan Draf Rekap ke Pimpinan"
            />

            <x-ui.action-button :href="route('kompensasi.acc-rekap', ['role' => 'executive'])" variant="secondary">
                Lihat Dokumen ACC Pimpinan
            </x-ui.action-button>
        </div>

        <p class="text-xs text-ink-secondary">
            Draf rekap tidak dapat dikirim ke Bagian Penggajian sebelum di-ACC Pimpinan (guard U-25).
        </p>
    </div>
</x-layouts.app>

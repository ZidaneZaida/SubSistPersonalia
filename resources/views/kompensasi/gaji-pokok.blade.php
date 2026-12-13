{{--
    SCR-KOM-02 — Output Antara: Data Golongan & Gaji Pokok 3 Bulan (Dok. 11).
    Golongan & gaji pokok dihitung otomatis dari Pendidikan + Masa Kerja pegawai
    pada Buku Induk sebelum digabungkan dengan Tunjangan Jabatan (RB-03).
--}}
<x-layouts.app
    title="Proses Golongan & Gaji Pokok"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Proses Golongan & Gaji Pokok (RB-03)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.gaji-pokok" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <h2 class="text-xl font-semibold">Output Antara: Data Golongan &amp; Gaji Pokok 3 Bulan (Dok. 11)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('kompensasi.gaji-pokok.proses') }}" class="flex flex-wrap items-start gap-4">
            @csrf

            <div class="min-w-56">
                <x-ui.date-input
                    name="periode"
                    label="Periode Rekap (3 Bulan)"
                    :value="$periode"
                    :error="$errors->first('periode')"
                    hint="Rentang baku 3 bulan (RB-02)."
                    tooltip="Periode menentukan rentang akumulasi gaji pokok yang dihitung ulang."
                    required
                />
            </div>

            <x-ui.summary-card
                label="Kinerja Kalkulasi (NFR-01)"
                value="1,8 detik"
                :meta="count($rows).' pegawai demo / batas 200 (< 5 dtk)'"
                class="min-w-56"
            />

            <x-ui.action-button type="submit" class="mt-6">
                Proses Golongan &amp; Gaji Pokok
            </x-ui.action-button>
        </form>

        <p class="text-xs text-ink-secondary">
            Aturan bisnis: Pendidikan dan Lama Masa Kerja pada Buku Induk menentukan Kode Golongan serta Gaji Pokok / Bulan,
            lalu dikalikan 3 untuk membentuk Output Antara sebelum perhitungan Tunjangan Jabatan.
        </p>

        <x-ui.financial-table
            caption="Gaji pokok 3 bulan per pegawai aktif berdasarkan pendidikan dan masa kerja"
            total-label="Total Keseluruhan ({{ count($rows) }} Pegawai Demo)"
            :total="$total"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'pendidikan' => ['label' => 'Pendidikan'],
                'masa_kerja' => ['label' => 'Lama Masa Kerja'],
                'golongan' => ['label' => 'Gol.', 'mono' => true],
                'gaji_pokok_bln' => ['label' => 'Gaji Pokok / Bln (Rp)', 'type' => 'currency'],
                'gaji_pokok_3bln' => ['label' => 'Gaji Pokok 3 Bln (Rp)', 'type' => 'currency'],
                'status' => ['label' => 'Status'],
            ]"
            :rows="$rows"
        />

        <div class="flex flex-wrap gap-3">
            <x-ui.action-button :href="route('kompensasi.draf-rekap')">
                Lanjut Hitung Tunjangan Jabatan
            </x-ui.action-button>

            <x-ui.action-button :href="route('kompensasi.referensi')" variant="secondary">
                Kembali ke Referensi Matriks
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

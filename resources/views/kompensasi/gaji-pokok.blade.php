{{--
    SCR-KOM-02 — Output Antara: Data Golongan & Gaji Pokok 3 Bulan (Dok. 11).
    Target kinerja kalkulasi < 5 detik untuk 200 pegawai (NFR-01) ditampilkan
    sebagai metrik; nilai pada sprint ini adalah data contoh.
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
            <input type="hidden" name="role" value="{{ $role }}">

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
                meta="184 / 200 pegawai (< 5 dtk)"
                class="min-w-56"
            />

            <x-ui.action-button type="submit" class="mt-6">
                Proses Golongan &amp; Gaji Pokok
            </x-ui.action-button>
        </form>

        <x-ui.financial-table
            caption="Gaji pokok 3 bulan per pegawai aktif"
            total-label="Total Keseluruhan ({{ count($rows) }} Baris)"
            :total="$total"
            :columns="[
                'nip' => ['label' => 'NIP', 'mono' => true],
                'nama' => ['label' => 'Nama Pegawai'],
                'golongan' => ['label' => 'Gol.', 'mono' => true],
                'jabatan' => ['label' => 'Jabatan'],
                'gaji_pokok_3bln' => ['label' => 'Gaji Pokok 3 Bln (Rp)', 'type' => 'currency'],
                'status' => ['label' => 'Status'],
            ]"
            :rows="$rows"
        />

        <div>
            <x-ui.action-button :href="route('kompensasi.draf-rekap', ['role' => $role])">
                Lanjut Hitung Tunjangan Jabatan
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

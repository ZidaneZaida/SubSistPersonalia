{{--
    SCR-KOM-02 — Output Antara: Data Golongan & Gaji Pokok 1 Bulan (Dok. 11).
    Pendidikan menentukan golongan awal dan tiap 1 tahun masa kerja menaikkan golongan 1 tingkat.
--}}
<x-layouts.app
    title="Proses Golongan & Gaji Pokok"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Kompensasi', 'Proses Golongan & Gaji Pokok (1 Bulan)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.gaji-pokok" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <h2 class="text-xl font-semibold">Output Antara: Data Golongan &amp; Gaji Pokok 1 Bulan (Dok. 11)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('kompensasi.gaji-pokok.proses') }}" class="grid gap-4 border border-line bg-card p-4 md:grid-cols-2" novalidate>
            @csrf

            <x-ui.date-input
                name="periode"
                label="Periode Gaji (1 Bulan)"
                :value="old('periode', $periode)"
                :error="$errors->first('periode')"
                hint="Format YYYY-MM, satu rekap per bulan (RB-06)."
                tooltip="Menghitung golongan (+1 tingkat per tahun kerja), gaji pokok, dan tunjangan jabatan seluruh pegawai Aktif."
                required
            />

            <div class="flex items-end">
                <x-ui.action-button type="submit">
                    Proses Golongan &amp; Gaji Pokok
                </x-ui.action-button>
            </div>
        </form>

        @if ($rekap)
            <x-ui.doc-frame
                title="Data Golongan & Gaji Pokok Pegawai"
                rangkap="DOKUMEN ANTARA — DOK. 11"
                signature-mode="hrd"
                :metadata="[
                    'Periode' => $rekap->periode.' (1 bln)',
                    'Total Pegawai' => $details->count().' orang',
                    'Status Rekap' => $rekap->status_acc_rekap,
                ]"
                :total-label="'Total Gaji Pokok Seluruh Pegawai ('.$details->count().' Pegawai)'"
                :total="'Rp'.number_format($totalGajiPokok, 0, ',', '.')"
                disusun-status-label="DISUSUN SECARA ELEKTRONIK"
                :disusun-pada="$rekap->created_at?->format('d/m/Y H:i')"
                footnote="Aturan golongan: pendidikan menentukan golongan awal (SMA/SMK=1A, D3=2A, S1=3A, S2=4A); naik 1 tingkat setiap 1 tahun masa kerja."
            >
                <x-ui.financial-table
                    caption="Gaji pokok 1 bulan per pegawai aktif berdasarkan pendidikan dan masa kerja runtime"
                    :total-label="'Total Gaji Pokok 1 Bulan ('.$details->count().' Pegawai • '.$rekap->id_rekap.')'"
                    :total="$totalGajiPokok"
                    :columns="[
                        'nip' => ['label' => 'NIP', 'mono' => true],
                        'nama' => ['label' => 'Nama Pegawai'],
                        'pendidikan' => ['label' => 'Pend.'],
                        'masa_kerja' => ['label' => 'MK (th)'],
                        'golongan' => ['label' => 'Gol.', 'mono' => true],
                        'gaji_pokok' => ['label' => 'Gaji Pokok (Rp)', 'type' => 'currency'],
                    ]"
                    :rows="$details->map(fn ($row) => [
                        'nip' => $row->nip,
                        'nama' => $row->pegawai?->nama_pegawai ?? '—',
                        'pendidikan' => $row->pegawai?->pendidikan ?? '—',
                        'masa_kerja' => ($row->pegawai?->masaKerjaTahun($periodEnd) ?? 0).' tahun',
                        'golongan' => $row->kode_golongan,
                        'gaji_pokok' => (float) $row->gaji_pokok,
                    ])->all()"
                />

                <div class="mt-4 flex flex-wrap gap-3 border-t border-line pt-3">
                    <x-ui.action-button :href="route('kompensasi.gaji-pokok.pdf', ['periode' => $rekap->periode])" size="sm" variant="secondary">
                        Unduh PDF Data Gaji Pokok (Dok. 11)
                    </x-ui.action-button>
                </div>
            </x-ui.doc-frame>
        @else
            <x-ui.state-feedback
                variant="empty"
                title="Belum ada kalkulasi rekap untuk periode ini"
                description="Pilih periode YYYY-MM dan tekan Proses Golongan & Gaji Pokok untuk menghitung otomatis dari Buku Induk."
            />
        @endif

        <div class="flex flex-wrap gap-3">
            <x-ui.action-button :href="route('kompensasi.draf-rekap', ['periode' => $periode])">
                Lanjut ke Tunjangan &amp; Draf Rekap
            </x-ui.action-button>

            <x-ui.action-button :href="route('kompensasi.referensi')" variant="secondary">
                Kembali ke Referensi Golongan &amp; SK Jabatan
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

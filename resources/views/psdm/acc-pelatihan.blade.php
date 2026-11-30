{{--
    SCR-PSD-02 — ACC Rencana Pelatihan (Dok. 7).
    Setelah Di-ACC, penerbitan Surat Tugas terbuka (U-12); dokumen bersifat baca-saja.
--}}
<x-layouts.app
    title="ACC Rencana Pelatihan (Dok. 7)"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'ACC Rencana Pelatihan (Dok. 7)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.pelatihan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.document-lock-banner
            variant="approved-locked"
            title="Rencana Pelatihan (PLT-901) telah di-ACC Pimpinan pada 25/11/2026 09:30 WIB. Penerbitan Surat Tugas terbuka (U-12)."
        />

        <x-ui.step-bar :steps="$tahapan" :current="3" />

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <x-ui.doc-frame
                title="Usulan Rencana Pelatihan PSDM (Dok. 7)"
                rangkap="RANGKAP 1 — BAG. PENGGAJIAN"
                :metadata="['ID Pelatihan' => $usulan['id'], 'Tanggal' => $usulan['tanggal'], 'Status' => $usulan['status']]"
                total-label="Total Peserta"
                total="4 peserta"
                disusun-pada="30/11/2026 10:15 WIB"
                disahkan-pada="30/11/2026 11:30 WIB"
            >
                <p class="text-sm font-medium">{{ $usulan['program'] }}</p>

                <ol class="mt-2 flex list-decimal flex-col gap-1 pl-5 text-sm text-ink-secondary">
                    @foreach ($usulan['peserta'] as $peserta)
                        <li class="font-mono">{{ $peserta }}</li>
                    @endforeach
                </ol>
            </x-ui.doc-frame>

            <x-ui.audit-timeline
                :events="[
                    ['at' => '25/11/2026 09:30 WIB', 'actor' => 'Pimpinan', 'description' => 'ACC Rencana Pelatihan PLT-901', 'locked' => true],
                    ['at' => '24/11/2026 15:10 WIB', 'actor' => 'HRD', 'description' => 'Ajukan usulan pelatihan (4 peserta)'],
                    ['at' => '24/11/2026 14:02 WIB', 'actor' => 'HRD', 'description' => 'Simpan draf usulan dari Buku Induk Aktif'],
                ]"
            />
        </div>

        <div>
            <x-ui.action-button :href="route('psdm.surat-tugas', ['role' => $role])">
                Terbitkan Surat Tugas Pelatihan
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

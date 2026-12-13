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
        @if ($rekap['acc'])
            <x-ui.document-lock-banner
                variant="approved-locked"
                title="Dokumen Terkunci (Baca-Saja)"
                description="Rekap Periode {{ $rekap['periode'] }} telah di-ACC Pimpinan pada 30/11/2026 11:30 WIB. Perubahan tidak diizinkan (RB-04)."
            />
        @else
            <x-ui.document-lock-banner
                variant="pending-approval"
                title="Menunggu Persetujuan (ACC) Pimpinan"
                description="Rekap Periode {{ $rekap['periode'] }} masih menunggu pengesahan. Sebelum Di-ACC, distribusi ke Bagian Penggajian diblokir (Guard U-25)."
            />
        @endif

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <x-ui.doc-frame
                title="Rekapitulasi Gaji Pokok & Tunjangan Jabatan (3 Bulan)"
                rangkap="RANGKAP 1 — BAG. PENGGAJIAN"
                :metadata="['ID Rekap' => $rekap['id'], 'Periode' => $rekap['periode'], 'Status' => $rekap['acc'] ? $rekap['status'].' (Terkunci)' : $rekap['status']]"
                :total-label="'Total Keseluruhan ('.$rekap['pegawai'].' Pegawai Demo) [CONTOH FIKTIF]'"
                :total="'Rp'.number_format($rekap['total'], 0, ',', '.')"
                disusun-pada="30/11/2026 10:15 WIB"
                :disahkan-pada="$rekap['acc'] ? '30/11/2026 11:30 WIB' : 'Menunggu ACC Pimpinan'"
            >
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-xs">
                        <thead>
                            <tr class="bg-subtle text-left">
                                <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">NIP</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Nama &amp; Pendidikan</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Gol.</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Jabatan &amp; Tingkatan</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Gaji Pokok 3 Bln</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Tunjangan 3 Bln</th>
                                <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Total 3 Bln</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    <td class="border-b border-line px-2 py-1.5 font-mono font-tabular">{{ $row['nip'] }}</td>
                                    <td class="border-b border-line px-2 py-1.5">
                                        {{ $row['nama'] }}
                                        <span class="block text-ink-secondary">{{ $row['pendidikan'] }} • {{ $row['masa_kerja'] }}</span>
                                    </td>
                                    <td class="border-b border-line px-2 py-1.5 font-mono">{{ $row['golongan'] }}</td>
                                    <td class="border-b border-line px-2 py-1.5">
                                        {{ $row['jabatan'] }}
                                        <span class="block text-ink-secondary">{{ $row['tingkatan_jabatan'] }}</span>
                                    </td>
                                    <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format($row['gaji_pokok_3bln'], 0, ',', '.') }}</td>
                                    <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format($row['tunjangan_3bln'], 0, ',', '.') }}</td>
                                    <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular font-semibold">{{ number_format($row['total_3bln'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-ui.doc-frame>

            <x-ui.audit-timeline
                :events="[
                    ['at' => $rekap['acc'] ? '30/11/2026 11:30 WIB' : 'Menunggu', 'actor' => 'Pimpinan', 'description' => $rekap['acc'] ? 'ACC Rekap Gaji '.$rekap['periode'] : 'Meninjau Draf Rekap '.$rekap['periode'], 'locked' => $rekap['acc']],
                    ['at' => '30/11/2026 10:15 WIB', 'actor' => 'HRD', 'description' => 'Ajukan Draf Rekap ('.$rekap['pegawai'].' pegawai demo) ke Pimpinan'],
                    ['at' => '30/11/2026 09:40 WIB', 'actor' => 'HRD', 'description' => 'Proses Golongan & Gaji Pokok (1,8 dtk)'],
                ]"
            />
        </div>

        <div class="flex flex-wrap items-center gap-3">
            @if (! $rekap['acc'])
                <x-ui.sensitive-dialog
                    id="dlg-acc-rekap"
                    title="Sahkan (ACC) Rekap Gaji Periode Ini?"
                    description="Setelah disahkan, seluruh baris gaji pokok dan tunjangan jabatan terkunci permanen (RB-04) dan siap didistribusikan 1/2 rangkap."
                    confirm-label="Sahkan (ACC) Rekap Periode Ini"
                    trigger-label="Sahkan (ACC) Rekap Periode Ini"
                    :action="route('kompensasi.acc-rekap.sahkan')"
                />
            @else
                <form method="POST" action="{{ route('kompensasi.acc-rekap.simulasi-draf') }}">
                    @csrf
                    <x-ui.action-button type="submit" variant="secondary">
                        Simulasikan Status Menunggu ACC
                    </x-ui.action-button>
                </form>
            @endif

            <x-ui.action-button :href="route('kompensasi.referensi')" variant="secondary">
                Periksa Referensi Matriks &amp; SK Jabatan
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

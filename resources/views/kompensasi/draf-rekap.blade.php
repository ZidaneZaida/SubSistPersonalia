{{--
    SCR-KOM-03 — Tunjangan Jabatan & Draf Rekap 1 Bulan (Dok. 12).
--}}
<x-layouts.app
    title="Tunjangan & Draf Rekap"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Kompensasi', 'Tunjangan & Draf Rekap Bulanan']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.draf-rekap" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="3" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold">Tunjangan Jabatan &amp; Draf Rekap 1 Bulan (Dok. 12)</h2>
                @if ($rekap)
                    <p class="mt-1 font-mono text-xs text-ink-secondary">
                        {{ $rekap->id_rekap }} • Periode {{ $rekap->periode }}
                    </p>
                @endif
            </div>

            @if ($rekap)
                <x-ui.status-badge :status="$rekap->status_acc_rekap" />
            @endif
        </div>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @if ($rekap?->catatan_acc)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Catatan Revisi / Penolakan Pimpinan"
                :description="$rekap->catatan_acc"
            />
        @endif

        @if ($rekap)
            <div class="grid gap-4 md:grid-cols-3">
                <x-ui.summary-card
                    variant="currency"
                    label="Total Gaji Pokok (1 Bulan)"
                    :value="'Rp'.number_format($totalGajiPokok, 0, ',', '.')"
                    meta="Berdasarkan pendidikan & masa kerja (+1 tingkat/tahun)"
                />
                <x-ui.summary-card
                    variant="currency"
                    label="Total Tunjangan Jabatan (1 Bulan)"
                    :value="'Rp'.number_format($totalTunjangan, 0, ',', '.')"
                    meta="Dari SK Jabatan (Rp0 untuk Non-Struktural)"
                />
                <x-ui.summary-card
                    variant="currency"
                    label="Total Draf Rekap (1 Bulan)"
                    :value="'Rp'.number_format($totalAll, 0, ',', '.')"
                    :meta="$details->count().' pegawai aktif'"
                />
            </div>

            <x-ui.doc-frame
                title="Rekap Gaji Pokok & Tunjangan Jabatan"
                :rangkap="'DOKUMEN DIGITAL — '.$rekap->status_acc_rekap"
                signature-mode="three-col"
                :metadata="[
                    'ID Rekap' => $rekap->id_rekap,
                    'Periode' => $rekap->periode.' (1 bulan)',
                    'Status' => $rekap->status_acc_rekap,
                    'Tgl ACC' => $rekap->tgl_acc_rekap?->format('d/m/Y') ?? '—',
                    'Tgl Serah' => $rekap->tgl_serah_penggajian?->format('d/m/Y') ?? '—',
                    'Jumlah' => $details->count().' pegawai',
                ]"
                :total-label="'Grand Total (1 Bulan — '.$details->count().' Pegawai)'"
                :total="'Rp'.number_format($totalAll, 0, ',', '.')"
                :approver-name="$rekap->disetujui_oleh ?? 'Pimpinan'"
                :approver-signed="$rekap->isApproved()"
                :approver-pending-label="$rekap->status_acc_rekap === 'Revisi' ? 'Dikembalikan untuk Revisi HRD' : 'Menunggu ACC Pimpinan'"
                :disusun-pada="$rekap->created_at?->format('d/m/Y H:i')"
                :disahkan-pada="$rekap->isApproved() ? $rekap->tgl_acc_rekap?->format('d/m/Y') : null"
                :recipient-signed="$rekap->tgl_serah_penggajian !== null"
                :diterima-pada="$rekap->tgl_serah_penggajian?->format('d/m/Y')"
                :recipient-pending-label="$rekap->isApproved() ? 'Menunggu Konfirmasi Terima Penggajian' : 'Terkunci — Menunggu ACC Pimpinan'"
                footnote="* Tersedia dalam layar web, lembar kerja (.csv), & PDF digital resmi PT ABC."
            >
                <x-ui.financial-table
                    caption="Rincian gaji pokok, tunjangan jabatan, dan total 1 bulan per pegawai"
                    :total-label="'Total Keseluruhan 1 Bulan ('.$details->count().' Pegawai)'"
                    :total="$totalAll"
                    :columns="[
                        'nip' => ['label' => 'NIP', 'mono' => true],
                        'nama' => ['label' => 'Nama Pegawai'],
                        'golongan' => ['label' => 'Gol.', 'mono' => true],
                        'jabatan' => ['label' => 'Jabatan'],
                        'gaji_pokok' => ['label' => 'Gaji Pokok (Rp)', 'type' => 'currency'],
                        'tunjangan' => ['label' => 'Tunjangan (Rp)', 'type' => 'currency'],
                        'total' => ['label' => 'Total (Rp)', 'type' => 'currency'],
                    ]"
                    :rows="$details->map(fn ($row) => [
                        'nip' => $row->nip,
                        'nama' => $row->pegawai?->nama_pegawai ?? '—',
                        'golongan' => $row->kode_golongan,
                        'jabatan' => $row->jabatan?->nama_jabatan ?? 'Non-Struktural',
                        'gaji_pokok' => (float) $row->gaji_pokok,
                        'tunjangan' => (float) $row->tunjangan_jabatan,
                        'total' => (float) $row->total_gaji_dan_tunjangan,
                    ])->all()"
                />

                <div class="mt-3 border-t border-line pt-3 text-xs">
                    <p class="font-mono">Status Kunci ACC: [{{ $rekap->isApproved() ? 'Ya' : 'Belum' }}]</p>
                    <p class="mt-1 text-ink-secondary">Catatan ACC: {{ $rekap->catatan_acc ?: '—' }}</p>
                </div>
            </x-ui.doc-frame>

            <div class="flex flex-wrap items-center gap-3">
                @if ($canSubmit)
                    <x-ui.sensitive-dialog
                        id="dlg-ajukan-rekap"
                        title="Ajukan Draf Rekap ke Pimpinan?"
                        :description="'Setelah diajukan, draf '.$rekap->id_rekap.' masuk ke antrean ACC Pimpinan dan tetap diblokir untuk Bagian Penggajian sebelum disahkan (Guard U-25).'"
                        confirm-label="Ajukan Draf Rekap"
                        trigger-label="Ajukan Draf Rekap ke Pimpinan"
                        :action="route('kompensasi.draf-rekap.ajukan', $rekap)"
                    />
                @else
                    <x-ui.action-button :disabled="true">
                        Ajukan Draf Rekap ke Pimpinan
                    </x-ui.action-button>
                @endif

                <x-ui.action-button :href="route('kompensasi.distribusi')" variant="secondary">
                    Buka Distribusi Rekap (Cek Guard U-25)
                </x-ui.action-button>
            </div>
        @else
            <x-ui.state-feedback
                variant="empty"
                title="Belum ada draf rekap gaji"
                description="Jalankan Proses Golongan & Gaji Pokok terlebih dahulu untuk membentuk draf rekap bulanan."
                action-label="Proses Golongan & Gaji Pokok"
                :action-href="route('kompensasi.gaji-pokok')"
            />
        @endif
    </div>
</x-layouts.app>

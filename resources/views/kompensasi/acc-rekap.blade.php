{{--
    SCR-KOM-04 — Evaluasi, ACC, & Tolak Revisi Rekap Gaji oleh Pimpinan (RB-08).
--}}
<x-layouts.app
    title="ACC Rekap Gaji"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Kompensasi', 'Persetujuan (ACC) Rekap Gaji']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.acc-rekap" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <h2 class="text-xl font-semibold">Persetujuan (ACC) Rekap Gaji (Pimpinan)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="flex flex-col gap-6">
                @forelse ($recaps as $rekap)
                    @php
                        $sumAll = $rekap->details->sum(fn ($d) => (float) $d->total_gaji_dan_tunjangan);
                    @endphp

                    @if ($rekap->isApproved())
                        <x-ui.document-lock-banner
                            variant="approved-locked"
                            :title="'Dokumen Terkunci ACC ('.$rekap->id_rekap.')'"
                            :description="'Disahkan Pimpinan pada '.($rekap->tgl_acc_rekap?->format('d/m/Y') ?? '—').'. Nominal terkunci permanen (RB-08).'"
                        />
                    @elseif ($rekap->status_acc_rekap === 'Diajukan')
                        <x-ui.document-lock-banner
                            variant="pending-approval"
                            :title="'Menunggu Pengesahan Pimpinan — '.$rekap->id_rekap"
                            :description="'Periode '.$rekap->periode.' • '.$rekap->details->count().' pegawai aktif.'"
                        />
                    @endif

                    <x-ui.doc-frame
                        title="Rekap Gaji Pokok & Tunjangan Jabatan"
                        :rangkap="'DOKUMEN DIGITAL RESMI — '.$rekap->status_acc_rekap"
                        signature-mode="three-col"
                        :metadata="[
                            'ID Rekap' => $rekap->id_rekap,
                            'Periode' => $rekap->periode.' (1 bulan)',
                            'Status' => $rekap->status_acc_rekap,
                            'Tgl ACC' => $rekap->tgl_acc_rekap?->format('d/m/Y') ?? '—',
                            'Tgl Serah' => $rekap->tgl_serah_penggajian?->format('d/m/Y') ?? '—',
                            'Jumlah' => $rekap->details->count().' pegawai',
                        ]"
                        :total-label="'Grand Total (1 Bulan — '.$rekap->details->count().' Pegawai)'"
                        :total="'Rp'.number_format($sumAll, 0, ',', '.')"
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
                        <p class="mb-3 font-mono text-xs text-ink-secondary">
                            Status Kunci ACC: [{{ $rekap->isApproved() ? 'Ya' : 'Belum' }}]
                        </p>

                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse text-xs">
                                <thead>
                                    <tr class="bg-subtle text-left">
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">NIP</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Nama Pegawai</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Gol.</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Jabatan</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Gaji Pokok (Rp)</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Tunjangan (Rp)</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Total (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rekap->details->take(50) as $row)
                                        <tr>
                                            <td class="border-b border-line px-2 py-1.5 font-mono font-tabular">{{ $row->nip }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->pegawai?->nama_pegawai ?? '—' }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">{{ $row->kode_golongan }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                                            <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format((float) $row->gaji_pokok, 0, ',', '.') }}</td>
                                            <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">{{ number_format((float) $row->tunjangan_jabatan, 0, ',', '.') }}</td>
                                            <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular font-semibold">{{ number_format((float) $row->total_gaji_dan_tunjangan, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        @if ($rekap->details->count() > 50)
                            <p class="mt-2 text-xs text-ink-secondary">
                                Menampilkan 50 baris pertama dari {{ $rekap->details->count() }} pegawai.
                            </p>
                        @endif

                        @if ($rekap->status_acc_rekap === 'Diajukan')
                            <div class="mt-4 flex flex-col gap-4 border-t border-line pt-4">
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.sensitive-dialog
                                        :id="'dlg-acc-rekap-'.$rekap->id_rekap"
                                        title="Sahkan (ACC) Rekap Gaji Bulanan?"
                                        :description="'Setelah disahkan, '.$rekap->id_rekap.' terkunci snapshot-nya (RB-08) dan terbuka bagi Bagian Penggajian.'"
                                        confirm-label="Sahkan (ACC) Rekap"
                                        trigger-label="Sahkan (ACC) Rekap"
                                        :action="route('kompensasi.acc-rekap.sahkan', $rekap)"
                                    />
                                </div>

                                <form method="POST" action="{{ route('kompensasi.acc-rekap.tolak', $rekap) }}" class="flex flex-col gap-3 border border-line bg-card p-3" novalidate>
                                    @csrf
                                    <x-ui.text-input
                                        name="catatan_acc"
                                        :id="'tolak-rekap-'.$rekap->id_rekap"
                                        label="Alasan Penolakan (Jika Dikembalikan untuk Revisi)"
                                        type="textarea"
                                        maxlength="1000"
                                        :error="$errors->first('catatan_acc')"
                                        required
                                    />
                                    <div>
                                        <x-ui.action-button type="submit" variant="danger" size="sm">
                                            Tolak &amp; Kembalikan ke HRD
                                        </x-ui.action-button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </x-ui.doc-frame>
                @empty
                    <x-ui.state-feedback
                        variant="empty"
                        title="Belum ada draf rekap diajukan"
                        description="HRD harus memproses gaji bulanan dan mengajukannya terlebih dahulu sebelum disahkan Pimpinan."
                    />
                @endforelse
            </div>

            <x-ui.audit-timeline
                :events="$auditEvents->map(fn ($entry) => [
                    'at' => $entry->waktu->format('d/m/Y H:i'),
                    'actor' => $entry->oleh,
                    'description' => $entry->aksi.' — '.$entry->id_baris,
                    'locked' => $entry->aksi === 'REKAP_ACC',
                ])->all()"
            />
        </div>
    </div>
</x-layouts.app>

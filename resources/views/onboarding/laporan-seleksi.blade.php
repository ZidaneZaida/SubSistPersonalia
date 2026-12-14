{{--
    SCR-ONB-05 — Laporan Hasil Seleksi & ACC / Tolak Pimpinan (Dok. 3, FR-06).
    Setelah di-ACC, nilai seleksi terkunci (Guard U-04). Penolakan mewajibkan catatan perbaikan ke HRD.
--}}
<x-layouts.app
    title="Laporan & ACC Seleksi"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Onboarding', 'Laporan & ACC Seleksi (Dok. 3)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.laporan-seleksi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="3" />

        <h2 class="text-xl font-semibold">Laporan Hasil Seleksi &amp; Pengesahan Pimpinan (Dok. 3)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="flex flex-col gap-6">
                @forelse ($groupedLowongan as $group)
                    @php
                        $lowongan = $group['lowongan'];
                        $rows = $group['rows'];
                        $dinilaiCount = $rows->filter(fn ($p) => $p->nilai_tes_wawancara !== null || $p->status_seleksi !== 'Proses')->count();
                        $lulusCount = $rows->where('status_seleksi', 'Lulus')->count();
                        $gagalCount = $rows->where('status_seleksi', 'Gagal')->count();
                        $approvedRow = $rows->where('status_acc_seleksi', 'ACC')->sortByDesc('tgl_acc_seleksi')->first();
                        $rejectedRow = $rows->where('status_acc_seleksi', 'Tolak')->sortByDesc('updated_at')->first();
                        $statusAcc = $approvedRow !== null ? 'ACC' : ($rejectedRow !== null ? 'Tolak' : ($lulusCount > 0 ? 'Pending' : 'Proses'));
                    @endphp

                    @if ($approvedRow)
                        <x-ui.document-lock-banner
                            variant="approved-locked"
                            :title="'Hasil Seleksi '.$approvedRow->id_pelamar.' telah Di-ACC Pimpinan pada '.($approvedRow->tgl_acc_seleksi?->format('d/m/Y') ?? '—').'. Nilai seleksi terkunci (U-04).'"
                        />
                    @endif

                    <x-ui.doc-frame
                        title="Laporan Hasil Seleksi Penerimaan Pegawai"
                        rangkap="DOKUMEN DIGITAL RESMI — DOK. 3"
                        :metadata="[
                            'ID Lowongan' => $lowongan?->id_lowongan ?? '—',
                            'Tgl Laporan' => now()->format('d/m/Y'),
                            'Posisi' => $lowongan?->posisi ?? '—',
                            'Tgl ACC' => $approvedRow?->tgl_acc_seleksi?->format('d/m/Y') ?? '—',
                            'Divisi' => $lowongan?->divisi?->nama_divisi ?? ($lowongan?->id_divisi ?? '—'),
                            'Status ACC' => $statusAcc,
                        ]"
                        :approver-name="$approvedRow?->disetujui_oleh ?? 'Pimpinan'"
                        :approver-signed="$statusAcc === 'ACC'"
                        :approver-pending-label="$statusAcc === 'Tolak' ? 'Ditolak — Perlu Revisi HRD' : 'Menunggu ACC Pimpinan'"
                        :disusun-pada="now()->format('d/m/Y H:i')"
                        :disahkan-pada="$approvedRow?->tgl_acc_seleksi?->format('d/m/Y')"
                    >
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse text-xs">
                                <thead>
                                    <tr class="bg-subtle text-left">
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">No</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">ID Pelamar</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Nama Pelamar</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Pend.</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Adm.</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Wawancara</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 text-right font-medium">Nilai</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Status</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">ACC</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($rows as $row)
                                        <tr>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">{{ $loop->iteration }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">{{ $row->id_pelamar }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-medium">{{ $row->nama_pelamar }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->pendidikan_pelamar }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->status_administrasi }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">
                                                {{ $row->status_wawancara }}
                                                @if ($row->tgl_wawancara)
                                                    ({{ $row->tgl_wawancara->format('d/m/Y') }})
                                                @endif
                                            </td>
                                            <td class="border-b border-line px-2 py-1.5 text-right font-mono font-tabular">
                                                {{ $row->nilai_tes_wawancara !== null ? number_format((float) $row->nilai_tes_wawancara, 2, ',', '.') : '—' }}
                                            </td>
                                            <td class="border-b border-line px-2 py-1.5">
                                                <x-ui.status-badge :status="$row->status_seleksi" />
                                            </td>
                                            <td class="border-b border-line px-2 py-1.5">
                                                <x-ui.status-badge :status="$row->status_acc_seleksi" />
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 border-t border-line pt-3 text-xs">
                            <p class="font-mono">
                                Total Pelamar Dinilai: {{ $dinilaiCount }} orang | Lulus: {{ $lulusCount }} | Gagal: {{ $gagalCount }}
                            </p>
                            <p class="mt-1 text-ink-secondary">
                                Catatan Pimpinan: {{ $rejectedRow?->catatan_acc_seleksi ?? ($approvedRow?->catatan_acc_seleksi ?? '—') }}
                            </p>
                        </div>

                        @if ($lowongan)
                            <div class="mt-4 flex flex-wrap gap-3 border-t border-line pt-3">
                                <x-ui.action-button :href="route('onboarding.laporan-seleksi.pdf', $lowongan)" size="sm" variant="secondary">
                                    Unduh PDF Laporan Seleksi (Dok. 3)
                                </x-ui.action-button>
                            </div>
                        @endif

                        @if ($isExecutive)
                            @foreach ($rows->where('status_seleksi', 'Lulus')->where('status_acc_seleksi', 'Pending') as $row)
                                <div class="mt-4 flex flex-col gap-3 border border-line bg-subtle p-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <p class="text-xs font-semibold">
                                            Keputusan Pimpinan — <span class="font-mono">{{ $row->id_pelamar }}</span> ({{ $row->nama_pelamar }})
                                        </p>

                                        <x-ui.sensitive-dialog
                                            :id="'dlg-acc-'.$row->id_pelamar"
                                            title="ACC Hasil Seleksi Pelamar?"
                                            :description="'Pengesahan untuk '.$row->nama_pelamar.' ('.$row->id_pelamar.') akan mengunci nilai seleksi (U-04) dan membuka penerbitan SK Penerimaan.'"
                                            confirm-label="Sahkan (ACC) Hasil Seleksi"
                                            trigger-label="ACC Hasil Seleksi"
                                            :action="route('onboarding.laporan-seleksi.acc', $row)"
                                        />
                                    </div>

                                    <form method="POST" action="{{ route('onboarding.laporan-seleksi.tolak', $row) }}" class="flex flex-col gap-3 border-t border-line pt-3" novalidate>
                                        @csrf
                                        <x-ui.text-input
                                            name="catatan_acc_seleksi"
                                            :id="'tolak-catatan-'.$row->id_pelamar"
                                            label="Catatan Penolakan (Jika Ditolak / Perlu Revisi)"
                                            type="textarea"
                                            maxlength="1000"
                                            :error="$errors->first('catatan_acc_seleksi')"
                                            tooltip="Wajib diisi jika Pimpinan menolak dan mengembalikan berkas seleksi ke HRD."
                                            required
                                        />

                                        <div>
                                            <x-ui.action-button type="submit" variant="danger" size="sm">
                                                Tolak &amp; Kembalikan ke HRD
                                            </x-ui.action-button>
                                        </div>
                                    </form>
                                </div>
                            @endforeach
                        @endif
                    </x-ui.doc-frame>
                @empty
                    <x-ui.state-feedback
                        variant="empty"
                        title="Belum ada pelamar siap ACC"
                        description="HRD harus menilai dan meluluskan pelamar terlebih dahulu pada layar Penilaian Seleksi."
                    />
                @endforelse
            </div>

            <x-ui.audit-timeline
                :events="$auditEvents->map(fn ($entry) => [
                    'at' => $entry->waktu->format('d/m/Y H:i'),
                    'actor' => $entry->oleh,
                    'description' => $entry->aksi.' — '.$entry->id_baris,
                    'locked' => $entry->aksi === 'SELEKSI_ACC',
                ])->all()"
            />
        </div>
    </div>
</x-layouts.app>

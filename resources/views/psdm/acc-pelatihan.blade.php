{{--
    SCR-PSD-02 — ACC / Tolak Rencana Pelatihan Pimpinan (Dok. 7, FR-11).
    Setelah Di-ACC, penerbitan Surat Tugas terbuka (U-12) dan dokumen terkunci.
--}}
<x-layouts.app
    title="ACC Rencana Pelatihan (Dok. 7)"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'ACC Rencana Pelatihan (Dok. 7)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.acc-pelatihan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="3" />

        <h2 class="text-xl font-semibold">Usulan Rencana Pelatihan &amp; Pengesahan Pimpinan (Dok. 7)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="flex flex-col gap-6">
                @forelse ($programs as $program)
                    @if ($program->isApproved())
                        <x-ui.document-lock-banner
                            variant="approved-locked"
                            :title="'Rencana Pelatihan ('.$program->id_pelatihan.') telah di-ACC Pimpinan pada '.($program->tgl_acc_pelatihan?->format('d/m/Y') ?? '—').'. Penerbitan Surat Tugas terbuka (U-12).'"
                        />
                    @endif

                    <x-ui.doc-frame
                        title="Usulan Rencana Pelatihan Pegawai (PSDM)"
                        rangkap="DOKUMEN DIGITAL RESMI — DOK. 7"
                        :metadata="[
                            'ID Pelatihan' => $program->id_pelatihan,
                            'Tgl Pelatihan' => $program->tgl_pelatihan->format('d/m/Y'),
                            'Nama Program' => $program->usulan_program_pelatihan,
                            'Status ACC' => $program->status_acc_pelatihan,
                            'Tgl ACC' => $program->tgl_acc_pelatihan?->format('d/m/Y') ?? '—',
                        ]"
                        :approver-name="$program->disetujui_oleh ?? 'Pimpinan'"
                        :approver-signed="$program->isApproved()"
                        :approver-pending-label="$program->status_acc_pelatihan === 'Tolak' ? 'Ditolak — Perlu Revisi HRD' : 'Menunggu ACC Pimpinan'"
                        :disusun-pada="$program->created_at?->format('d/m/Y H:i')"
                        :disahkan-pada="$program->isApproved() ? $program->tgl_acc_pelatihan?->format('d/m/Y') : null"
                    >
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse text-xs">
                                <thead>
                                    <tr class="bg-subtle text-left">
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">No</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">NIP</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Nama Pegawai</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Divisi</th>
                                        <th scope="col" class="border-b border-line px-2 py-1.5 font-medium">Jabatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($program->riwayatSertifikasi as $row)
                                        <tr>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">{{ $loop->iteration }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-mono">{{ $row->nip }}</td>
                                            <td class="border-b border-line px-2 py-1.5 font-medium">{{ $row->pegawai?->nama_pegawai ?? '—' }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->pegawai?->divisi?->nama_divisi ?? '—' }}</td>
                                            <td class="border-b border-line px-2 py-1.5">{{ $row->pegawai?->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3 border-t border-line pt-3 text-xs">
                            <p class="font-mono">Total Peserta Diusulkan: {{ $program->riwayatSertifikasi->count() }} orang</p>
                            <p class="mt-1 text-ink-secondary">Catatan Pimpinan: {{ $program->catatan_acc ?: '—' }}</p>
                        </div>

                        @if ($program->catatan_acc)
                            <p class="mt-3 border border-danger-text bg-danger-bg p-3 text-xs text-danger-text">
                                Catatan Penolakan Pimpinan: {{ $program->catatan_acc }}
                            </p>
                        @endif

                        <div class="mt-4 flex flex-wrap gap-3 border-t border-line pt-3">
                            <x-ui.action-button :href="route('psdm.acc-pelatihan.pdf', $program)" size="sm" variant="secondary">
                                Unduh PDF Usulan Pelatihan (Dok. 7)
                            </x-ui.action-button>
                        </div>

                        @if ($isExecutive && ! $program->isApproved())
                            <div class="mt-4 flex flex-col gap-4 border-t border-line pt-4">
                                <div class="flex flex-wrap gap-3">
                                    <x-ui.sensitive-dialog
                                        :id="'dlg-acc-pelatihan-'.$program->id_pelatihan"
                                        title="ACC Usulan Rencana Pelatihan?"
                                        :description="'Pengesahan '.$program->id_pelatihan.' membuka penerbitan Surat Tugas PDF digital bagi '.$program->riwayatSertifikasi->count().' peserta.'"
                                        confirm-label="Sahkan (ACC) Rencana Pelatihan"
                                        trigger-label="ACC Rencana Pelatihan"
                                        :action="route('psdm.acc-pelatihan.acc', $program)"
                                    />
                                </div>

                                <form method="POST" action="{{ route('psdm.acc-pelatihan.tolak', $program) }}" class="flex flex-col gap-3 border border-line bg-subtle p-3" novalidate>
                                    @csrf
                                    <x-ui.text-input
                                        name="catatan_acc"
                                        :id="'tolak-catatan-'.$program->id_pelatihan"
                                        label="Catatan Penolakan (Jika Ditolak)"
                                        type="textarea"
                                        maxlength="1000"
                                        :error="$errors->first('catatan_acc')"
                                        tooltip="Wajib diisi jika Pimpinan menolak usulan pelatihan ini."
                                        required
                                    />

                                    <div>
                                        <x-ui.action-button type="submit" variant="danger" size="sm">
                                            Tolak Usulan Pelatihan
                                        </x-ui.action-button>
                                    </div>
                                </form>
                            </div>
                        @endif
                    </x-ui.doc-frame>
                @empty
                    <x-ui.state-feedback
                        variant="empty"
                        title="Belum ada usulan rencana pelatihan"
                        description="HRD dapat mengajukan usulan rencana pelatihan dari daftar pegawai Buku Induk Aktif."
                    />
                @endforelse
            </div>

            <x-ui.audit-timeline
                :events="$auditEvents->map(fn ($entry) => [
                    'at' => $entry->waktu->format('d/m/Y H:i'),
                    'actor' => $entry->oleh,
                    'description' => $entry->aksi.' — '.$entry->id_baris,
                    'locked' => $entry->aksi === 'PELATIHAN_ACC',
                ])->all()"
            />
        </div>

        @if ($isHr)
            <div>
                <x-ui.action-button :href="route('psdm.surat-tugas')">
                    Buka Penerbitan Surat Tugas Pelatihan
                </x-ui.action-button>
            </div>
        @endif
    </div>
</x-layouts.app>

{{--
    SCR-PSD-03 — Surat Tugas Pelatihan PDF Digital Ber-QR (Dok. 8, Guard U-13).
    Surat Tugas hanya boleh terbit setelah usulan Di-ACC Pimpinan; pegawai hanya melihat miliknya sendiri.
--}}
<x-layouts.app
    title="Surat Tugas Pelatihan (Dok. 8)"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'Surat Tugas Pelatihan (Dok. 8)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.surat-tugas" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Blokir Surat Tugas (Guard U-13)"
                description="Usulan pelatihan yang belum berstatus Di-ACC Pimpinan tidak dapat diterbitkan Surat Tugasnya."
            />
        @endif

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <h2 class="text-xl font-semibold">Surat Tugas Pelatihan (PDF Digital Ber-QR)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @if ($isHr)
            @forelse ($programs as $program)
                @php
                    $isApproved = $program->isApproved();
                @endphp

                <section class="flex flex-col gap-4 border border-line bg-card p-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-mono text-xs text-ink-secondary">{{ $program->id_pelatihan }} • {{ $program->tgl_pelatihan->format('d/m/Y') }}</p>
                            <h3 class="text-base font-semibold">{{ $program->usulan_program_pelatihan }}</h3>
                        </div>
                        <x-ui.status-badge :status="$program->status_acc_pelatihan" />
                    </div>

                    @if ($isApproved)
                        @if ($program->riwayatSertifikasi->contains(fn ($r) => $r->no_surat_tugas === null))
                            <div>
                                <x-ui.sensitive-dialog
                                    :id="'dlg-terbit-st-'.$program->id_pelatihan"
                                    title="Terbitkan Surat Tugas PDF Digital?"
                                    :description="'Nomor Surat Tugas atomik dan hash QR akan diterbitkan untuk seluruh peserta pada '.$program->id_pelatihan.'.'"
                                    confirm-label="Terbitkan Surat Tugas &amp; QR"
                                    trigger-label="Terbitkan Surat Tugas &amp; QR"
                                    :action="route('psdm.surat-tugas.terbitkan', $program)"
                                />
                            </div>
                        @endif
                    @else
                        <div class="flex flex-wrap items-center gap-3">
                            <x-ui.action-button :disabled="true">Terbitkan Surat Tugas &amp; QR</x-ui.action-button>
                            <p class="text-xs text-danger-text">
                                Tunggu keputusan ACC Pimpinan pada layar ACC Rencana Pelatihan (Dok. 7).
                            </p>
                        </div>
                    @endif

                    <div class="overflow-x-auto border border-line">
                        <table class="w-full border-collapse text-sm">
                            <caption class="sr-only">Daftar Surat Tugas peserta program pelatihan</caption>
                            <thead>
                                <tr class="bg-subtle text-left">
                                    <th scope="col" class="border-b border-line px-3 py-2 font-medium">NIP &amp; Pegawai</th>
                                    <th scope="col" class="border-b border-line px-3 py-2 font-medium">No. Surat Tugas</th>
                                    <th scope="col" class="border-b border-line px-3 py-2 font-medium">QR Verifikasi</th>
                                    <th scope="col" class="border-b border-line px-3 py-2 font-medium">Unduh PDF</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($program->riwayatSertifikasi as $row)
                                    <tr>
                                        <td class="border-b border-line px-3 py-2">
                                            <span class="font-mono text-xs">{{ $row->nip }}</span> — {{ $row->pegawai?->nama_pegawai ?? '—' }}
                                        </td>
                                        <td class="border-b border-line px-3 py-2 font-mono text-xs">
                                            {{ $row->no_surat_tugas ?? 'Belum diterbitkan' }}
                                        </td>
                                        <td class="border-b border-line px-3 py-2">
                                            @if ($row->st_qr_hash && isset($qrPreviews[$row->id_riwayat]))
                                                <div class="flex items-center gap-2">
                                                    <img src="{{ $qrPreviews[$row->id_riwayat] }}" alt="QR {{ $row->no_surat_tugas }}" class="size-12 border border-line bg-card p-1" />
                                                    <a href="{{ route('dokumen.verifikasi', ['hash' => $row->st_qr_hash]) }}" class="text-xs text-brand underline">
                                                        Cek QR
                                                    </a>
                                                </div>
                                            @else
                                                <span class="text-xs text-ink-secondary">—</span>
                                            @endif
                                        </td>
                                        <td class="border-b border-line px-3 py-2">
                                            @if ($row->no_surat_tugas)
                                                <x-ui.action-button :href="route('psdm.surat-tugas.pdf', $row)" size="sm" variant="secondary">
                                                    Unduh PDF A4
                                                </x-ui.action-button>
                                            @else
                                                <span class="text-xs text-ink-secondary">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <x-ui.state-feedback
                    variant="empty"
                    title="Belum ada program pelatihan"
                    description="Buat usulan rencana pelatihan terlebih dahulu untuk menerbitkan Surat Tugas."
                />
            @endforelse
        @else
            @forelse ($assignments as $row)
                <x-ui.doc-frame
                    title="Surat Tugas Pelatihan"
                    :nomor="$row->no_surat_tugas"
                    rangkap="DOKUMEN DIGITAL RESMI — AKUN PEGAWAI"
                    signature-mode="letter"
                    approver-name="Bagian Personalia / HRD"
                    approver-label="Staf Personalia"
                    :approver-signed="$row->no_surat_tugas !== null"
                    approver-status-label="DITERBITKAN SECARA ELEKTRONIK"
                    approver-pending-label="Menunggu Penerbitan Surat Tugas"
                    :disahkan-pada="$row->tgl_surat_tugas?->format('d/m/Y')"
                    right-heading="Bagian Personalia / HRD"
                    :letter-date="$row->tgl_surat_tugas?->format('d/m/Y') ?? now()->format('d/m/Y')"
                    :qr-data-uri="$qrPreviews[$row->id_riwayat] ?? null"
                    :qr-hash="$row->st_qr_hash"
                    footnote="* Dokumen dikirim digital ke akun pegawai tanpa cetak fisik."
                >
                    <div class="flex flex-col gap-3 text-sm leading-relaxed">
                        <p>Bagian Personalia / HRD menugaskan pegawai di bawah ini:</p>

                        <dl class="grid gap-2 pl-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-ink-secondary">NIP</dt>
                                <dd class="font-mono">{{ $row->nip }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-ink-secondary">Nama Pegawai</dt>
                                <dd class="font-semibold">{{ $row->pegawai?->nama_pegawai ?? '—' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-ink-secondary">Divisi / Jabatan</dt>
                                <dd>{{ $row->pegawai?->divisi?->nama_divisi ?? '—' }} / {{ $row->pegawai?->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</dd>
                            </div>
                        </dl>

                        <p>untuk mengikuti program pelatihan dan uji sertifikasi:</p>

                        <dl class="grid gap-2 pl-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-ink-secondary">ID Pelatihan</dt>
                                <dd class="font-mono">{{ $row->id_pelatihan }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-ink-secondary">Tanggal Pelaksanaan</dt>
                                <dd class="font-mono">{{ $row->pelatihan?->tgl_pelatihan?->format('d/m/Y') ?? '—' }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-xs text-ink-secondary">Program Pelatihan</dt>
                                <dd class="font-medium">{{ $row->pelatihan?->usulan_program_pelatihan ?? '—' }}</dd>
                            </div>
                        </dl>

                        <p>
                            Setelah kegiatan selesai, pegawai wajib mengunggah sertifikat atau bukti pelatihan melalui portal pegawai.
                        </p>
                    </div>

                    <div class="mt-4 flex flex-wrap gap-3 border-t border-line pt-4">
                        <x-ui.action-button :href="route('psdm.surat-tugas.pdf', $row)">
                            Unduh Surat Tugas (PDF A4)
                        </x-ui.action-button>
                        <x-ui.action-button :href="route('psdm.arsip-sertifikat')" variant="secondary">
                            Unggah Bukti &amp; Sertifikat
                        </x-ui.action-button>
                    </div>
                </x-ui.doc-frame>
            @empty
                <x-ui.state-feedback
                    variant="empty"
                    title="Belum ada Surat Tugas aktif untuk akun Anda"
                    description="Surat Tugas muncul otomatis di sini setelah HRD menerbitkannya."
                />
            @endforelse
        @endif
    </div>
</x-layouts.app>

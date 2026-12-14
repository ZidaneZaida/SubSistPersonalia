{{--
    SCR-ONB-06 — Penerbitan & Arsip SK Penerimaan PDF Digital Ber-QR (Dok. 4).
    Guard U-06: SK hanya boleh terbit bila pelamar Lulus DAN sudah Di-ACC Pimpinan.
--}}
<x-layouts.app
    title="SK Penerimaan (PDF Digital)"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Onboarding', 'SK Penerimaan (PDF Digital)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.sk-penerimaan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Blokir Penerbitan SK (Guard U-06)"
                description="Pelamar Tidak Lulus atau belum Di-ACC Pimpinan dilarang diterbitkan SK Penerimaan."
            />
        @endif

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <h2 class="text-xl font-semibold">Penerbitan SK Penerimaan (PDF Digital Ber-QR)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @forelse ($candidates as $candidate)
            @php
                $canIssue = $candidate->canIssueSk();
                $issued = $candidate->no_sk_penerimaan !== null;
            @endphp

            <x-ui.doc-frame
                title="Surat Keputusan Penerimaan Pegawai"
                :nomor="$candidate->no_sk_penerimaan ?? 'DRAF — BELUM DITERBITKAN'"
                rangkap="DOKUMEN DIGITAL RESMI — PDF A4 BER-QR"
                signature-mode="letter"
                :approver-name="$candidate->disetujui_oleh ?? 'Pimpinan'"
                :approver-signed="$issued"
                approver-status-label="DISAHKAN SECARA ELEKTRONIK"
                :approver-pending-label="$canIssue ? 'Siap Diterbitkan — Belum Terbit' : 'Menunggu ACC Pimpinan'"
                :disahkan-pada="$candidate->tgl_sk_penerimaan?->format('d/m/Y') ?? $candidate->tgl_acc_seleksi?->format('d/m/Y')"
                approver-label="Pimpinan"
                right-heading="Disetujui oleh,"
                :letter-date="$candidate->tgl_sk_penerimaan?->format('d/m/Y') ?? now()->format('d/m/Y')"
                :qr-data-uri="$issued ? ($qrPreviews[$candidate->id_pelamar] ?? null) : null"
                :qr-hash="$candidate->sk_qr_hash"
                footnote="* Dokumen diterbitkan secara digital; arsip tersimpan di basis data."
            >
                <div class="flex flex-col gap-3 text-sm leading-relaxed">
                    <p>
                        Berdasarkan Laporan Hasil Seleksi yang disetujui Pimpinan pada tanggal
                        <span class="font-mono">{{ $candidate->tgl_acc_seleksi?->format('d/m/Y') ?? '—' }}</span>,
                        dengan ini menyatakan bahwa:
                    </p>

                    <dl class="grid gap-2 pl-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-ink-secondary">ID Pelamar</dt>
                            <dd class="font-mono">{{ $candidate->id_pelamar }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Nama Lengkap</dt>
                            <dd class="font-semibold">{{ $candidate->nama_pelamar }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Pendidikan</dt>
                            <dd>{{ $candidate->pendidikan_pelamar }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Posisi / Divisi</dt>
                            <dd>{{ $candidate->lowongan?->posisi ?? '—' }} / {{ $candidate->lowongan?->divisi?->nama_divisi ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Status Seleksi / ACC</dt>
                            <dd class="flex flex-wrap gap-2">
                                <x-ui.status-badge :status="$candidate->status_seleksi" />
                                <x-ui.status-badge :status="$candidate->status_acc_seleksi" />
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Prasyarat SK (Guard U-06)</dt>
                            <dd class="font-mono text-xs">{{ $canIssue ? 'Memenuhi Guard U-06' : 'Menunggu Lulus & ACC' }}</dd>
                        </div>
                    </dl>

                    <p>
                        dinyatakan <strong>DITERIMA</strong> sebagai pegawai PT ABC. Yang bersangkutan wajib mengunduh SK ini dan melengkapi berkas pegawai (nomor ijazah, riwayat kerja, dan pindaian dokumen) melalui portal pegawai.
                    </p>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-line pt-4">
                    @if ($issued)
                        <x-ui.action-button :href="route('onboarding.sk-penerimaan.pdf', $candidate)">
                            Unduh PDF SK (A4)
                        </x-ui.action-button>

                        <x-ui.action-button :href="route('dokumen.verifikasi', ['hash' => $candidate->sk_qr_hash])" variant="secondary">
                            Cek Verifikasi QR Publik
                        </x-ui.action-button>

                        @if (isset($signedUploadUrls[$candidate->id_pelamar]))
                            <x-ui.action-button :href="$signedUploadUrls[$candidate->id_pelamar]" variant="secondary">
                                Buka Portal Berkas Lengkap (Signed URL)
                            </x-ui.action-button>
                        @endif
                    @elseif ($canIssue)
                        <x-ui.sensitive-dialog
                            :id="'dlg-terbit-sk-'.$candidate->id_pelamar"
                            title="Terbitkan SK Penerimaan PDF Digital?"
                            :description="'Nomor SK atomik dan hash QR verifikasi akan diterbitkan untuk '.$candidate->nama_pelamar.' ('.$candidate->id_pelamar.').'"
                            confirm-label="Terbitkan SK PDF Digital"
                            trigger-label="Terbitkan SK PDF Digital"
                            :action="route('onboarding.sk-penerimaan.terbitkan', $candidate)"
                        />
                    @else
                        <x-ui.action-button :disabled="true">
                            Terbitkan SK PDF Digital
                        </x-ui.action-button>

                        <p class="text-xs text-danger-text">
                            Tombol dinonaktifkan sampai status pelamar Lulus dan Laporan Seleksi Di-ACC.
                        </p>
                    @endif
                </div>
            </x-ui.doc-frame>
        @empty
            <div class="flex flex-col gap-3 border border-line bg-card p-6">
                <p class="text-sm text-ink-secondary">Belum ada kandidat aktif yang siap diterbitkan SK.</p>
                <div>
                    <x-ui.action-button :disabled="true">Terbitkan SK PDF Digital</x-ui.action-button>
                    <p class="mt-2 text-xs text-danger-text">
                        Tombol dinonaktifkan sampai status pelamar Lulus dan Laporan Seleksi Di-ACC.
                    </p>
                </div>
            </div>
        @endforelse
    </div>
</x-layouts.app>

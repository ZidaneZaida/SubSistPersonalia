{{--
    SCR-KOM-05 — Distribusi & Arsip Rekap Gaji Berstatus ACC (PDF A4 & Lembar Kerja CSV).
    Guard U-25: Bagian Penggajian hanya dapat melihat dan mengunduh rekap berstatus ACC.
--}}
<x-layouts.app
    title="Distribusi Rekap di-ACC"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Kompensasi', 'Distribusi Rekap di-ACC (PDF / CSV)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.distribusi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="5" />

        <h2 class="text-xl font-semibold">Distribusi &amp; Pengarsipan Rekap Gaji Resmi (Di-ACC)</h2>

        @if (session('status'))
            <x-ui.toast variant="success" :message="session('status')" />
        @endif

        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Akses Ditolak (Guard U-25)"
                description="Belum ada Rekap Gaji yang berstatus Di-ACC Pimpinan. Rekap berstatus Draf atau Revisi dilarang dikirim ke Bagian Penggajian."
            />

            @if ($role === 'hr_staff')
                <div>
                    <x-ui.action-button :href="route('kompensasi.draf-rekap')" variant="secondary">
                        Kembali ke Draf Rekap
                    </x-ui.action-button>
                </div>
            @endif
        @else
            @foreach ($approvedRecaps as $rekap)
                @php
                    $sumAll = $rekap->details->sum(fn ($d) => (float) $d->total_gaji_dan_tunjangan);
                @endphp

                <x-ui.doc-frame
                    title="Rekap Gaji Pokok & Tunjangan Jabatan"
                    rangkap="DOKUMEN DIGITAL RESMI — DI-ACC"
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
                    <p class="mb-2 font-mono text-xs text-ink-secondary">
                        Status Kunci ACC: [{{ $rekap->isApproved() ? 'Ya' : 'Belum' }}]
                    </p>
                    <p class="mb-3 text-xs text-ink-secondary">
                        Status Penyerahan:
                        <strong>{{ $rekap->tgl_serah_penggajian ? 'Diserahkan & Diarsipkan ('.$rekap->tgl_serah_penggajian->format('d/m/Y').')' : 'Siap Diunduh Bagian Penggajian' }}</strong>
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

                    <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-line pt-4">
                        <x-ui.action-button :href="route('kompensasi.distribusi.pdf', $rekap)">
                            Unduh PDF Rekap (A4)
                        </x-ui.action-button>

                        <x-ui.action-button :href="route('kompensasi.distribusi.csv', $rekap)" variant="secondary">
                            Unduh Lembar Kerja (CSV)
                        </x-ui.action-button>

                        @if ($rekap->tgl_serah_penggajian === null)
                            <form method="POST" action="{{ route('kompensasi.distribusi.arsipkan', $rekap) }}">
                                @csrf
                                <x-ui.action-button type="submit" variant="secondary">
                                    Tandai Diterima &amp; Diarsipkan
                                </x-ui.action-button>
                            </form>
                        @else
                            <x-ui.status-badge status="Terverifikasi" />
                        @endif
                    </div>
                </x-ui.doc-frame>
            @endforeach
        @endif
    </div>
</x-layouts.app>

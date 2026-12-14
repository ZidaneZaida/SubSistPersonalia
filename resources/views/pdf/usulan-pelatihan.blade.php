<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Usulan Rencana Pelatihan — {{ $program->id_pelatihan }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading">
        <h1 class="doc-title">Usulan Rencana Pelatihan Pegawai (PSDM)</h1>
    </section>

    <table class="meta-grid">
        <tr>
            <td class="label">ID Pelatihan</td>
            <td class="val">{{ $program->id_pelatihan }}</td>
            <td class="label">Tgl Pelatihan</td>
            <td class="val">{{ $program->tgl_pelatihan->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Program</td>
            <td colspan="3" class="val" style="font-family: DejaVu Sans, sans-serif; font-weight: bold;">{{ $program->usulan_program_pelatihan }}</td>
        </tr>
        <tr>
            <td class="label">Status ACC</td>
            <td class="val">{{ $program->status_acc_pelatihan }}</td>
            <td class="label">Tgl ACC</td>
            <td class="val">{{ $program->tgl_acc_pelatihan?->format('d/m/Y') ?? '—' }}</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Divisi</th>
                <th>Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($program->riwayatSertifikasi as $row)
                <tr>
                    <td class="mono">{{ $loop->iteration }}</td>
                    <td class="mono">{{ $row->nip }}</td>
                    <td>{{ $row->pegawai?->nama_pegawai ?? '—' }}</td>
                    <td>{{ $row->pegawai?->divisi?->nama_divisi ?? '—' }}</td>
                    <td>{{ $row->pegawai?->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada peserta terdaftar.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-strip">
        <div><strong>Total Peserta Diusulkan:</strong> <span class="mono">{{ $program->riwayatSertifikasi->count() }}</span> orang</div>
        <div style="margin-top: 4px;"><strong>Catatan Pimpinan:</strong> {{ $program->catatan_acc ?: '—' }}</div>
    </div>

    <table class="sign-grid">
        <tr>
            <td style="width: 50%;">
                <div>Dibuat oleh,</div>
                <div>Bagian Personalia / HRD</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => true,
                    'statusLabel' => 'DISUSUN SECARA ELEKTRONIK',
                    'signer' => 'Bagian Personalia / HRD',
                    'role' => 'Staf Personalia',
                    'signedAt' => $program->created_at?->format('d/m/Y H:i'),
                ])
                <div class="sign-name">( Bagian Personalia / HRD )</div>
                <div class="sign-role">Staf Personalia</div>
            </td>
            <td style="width: 50%;">
                <div>Disetujui oleh,</div>
                <div>Pimpinan</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => $program->isApproved(),
                    'statusLabel' => 'DI-ACC SECARA ELEKTRONIK',
                    'signer' => $program->disetujui_oleh ?? 'Pimpinan',
                    'role' => 'Pimpinan',
                    'signedAt' => $program->isApproved() ? $program->tgl_acc_pelatihan?->format('d/m/Y') : null,
                    'pendingLabel' => $program->status_acc_pelatihan === 'Tolak' ? 'Ditolak — Perlu Revisi HRD' : 'Menunggu ACC Pimpinan',
                ])
                <div class="sign-name">( {{ $program->disetujui_oleh ?? 'Pimpinan' }} )</div>
                <div class="sign-role">Pimpinan</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Dokumen digital Usulan Rencana Pelatihan PSDM PT ABC (Dok. 7); peserta dipilih dari Buku Induk Pegawai Aktif (RB-01).
    </div>
</body>
</html>

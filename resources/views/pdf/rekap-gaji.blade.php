<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Gaji Pokok &amp; Tunjangan — {{ $rekap->id_rekap }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading">
        <h1 class="doc-title">Rekap Gaji Pokok &amp; Tunjangan Jabatan</h1>
    </section>

    @php
        $sumPokok = $details->sum(fn ($d) => (float) $d->gaji_pokok);
        $sumTunj = $details->sum(fn ($d) => (float) $d->tunjangan_jabatan);
        $sumAll = $details->sum(fn ($d) => (float) $d->total_gaji_dan_tunjangan);
        $lockedAcc = $rekap->isApproved();
    @endphp

    <table class="meta-grid">
        <tr>
            <td class="label">ID Rekap</td>
            <td class="val">{{ $rekap->id_rekap }}</td>
            <td class="label">Periode</td>
            <td class="val">{{ $rekap->periode }} (1 bulan)</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="val">{{ $rekap->status_acc_rekap }}</td>
            <td class="label">Jumlah</td>
            <td class="val">{{ $details->count() }} pegawai</td>
        </tr>
        <tr>
            <td class="label">Tgl ACC</td>
            <td class="val">{{ $rekap->tgl_acc_rekap?->format('d/m/Y') ?? '—' }}</td>
            <td class="label">Tgl Serah</td>
            <td class="val">{{ $rekap->tgl_serah_penggajian?->format('d/m/Y') ?? '—' }}</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Gol</th>
                <th>Jabatan</th>
                <th class="num">Gaji Pokok (Rp)</th>
                <th class="num">Tunjangan (Rp)</th>
                <th class="num">Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $row)
                <tr>
                    <td class="mono">{{ $loop->iteration }}</td>
                    <td class="mono">{{ $row->nip }}</td>
                    <td>{{ $row->pegawai?->nama_pegawai ?? '—' }}</td>
                    <td class="mono">{{ $row->kode_golongan }}</td>
                    <td>{{ $row->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                    <td class="num">{{ number_format((float) $row->gaji_pokok, 2, ',', '.') }}</td>
                    <td class="num">{{ number_format((float) $row->tunjangan_jabatan, 2, ',', '.') }}</td>
                    <td class="num"><strong>{{ number_format((float) $row->total_gaji_dan_tunjangan, 2, ',', '.') }}</strong></td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5">TOTAL KESELURUHAN ({{ $details->count() }} PEGAWAI)</th>
                <th class="num">{{ number_format($sumPokok, 2, ',', '.') }}</th>
                <th class="num">{{ number_format($sumTunj, 2, ',', '.') }}</th>
                <th class="num">{{ number_format($sumAll, 2, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="summary-strip">
        <div>
            <strong>Grand Total (1 Bulan):</strong>
            <span class="mono">Rp{{ number_format($sumAll, 2, ',', '.') }}</span>
        </div>
        <div style="margin-top: 3px;">
            <strong>Status Kunci ACC:</strong> [{{ $lockedAcc ? 'Ya' : 'Belum' }}]
        </div>
        <div style="margin-top: 3px;">
            <strong>Catatan ACC:</strong> {{ $rekap->catatan_acc ?: '—' }}
        </div>
    </div>

    <table class="sign-grid">
        <tr>
            <td style="width: 33.3%;">
                <div>Dibuat oleh,</div>
                <div>Bag. Personalia / HRD</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => true,
                    'statusLabel' => 'DISUSUN SECARA ELEKTRONIK',
                    'signer' => 'Bagian Personalia / HRD',
                    'role' => 'Staf Personalia',
                    'signedAt' => $rekap->created_at?->format('d/m/Y H:i'),
                ])
                <div class="sign-name">( Bagian Personalia / HRD )</div>
                <div class="sign-role">Staf Personalia</div>
            </td>
            <td style="width: 33.3%;">
                <div>Disetujui (ACC),</div>
                <div>Pimpinan</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => $rekap->isApproved(),
                    'statusLabel' => 'DI-ACC SECARA ELEKTRONIK',
                    'signer' => $rekap->disetujui_oleh ?? 'Pimpinan',
                    'role' => 'Pimpinan',
                    'signedAt' => $rekap->isApproved() ? $rekap->tgl_acc_rekap?->format('d/m/Y') : null,
                    'pendingLabel' => $rekap->status_acc_rekap === 'Revisi' ? 'Dikembalikan untuk Revisi HRD' : 'Menunggu ACC Pimpinan',
                ])
                <div class="sign-name">( {{ $rekap->disetujui_oleh ?? 'Pimpinan' }} )</div>
                <div class="sign-role">Pimpinan</div>
            </td>
            <td style="width: 33.3%;">
                <div>Diterima / Diunduh oleh,</div>
                <div>Bagian Penggajian</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => $rekap->tgl_serah_penggajian !== null,
                    'statusLabel' => 'DITERIMA & DIARSIPKAN',
                    'signer' => 'Bagian Penggajian',
                    'role' => 'Staf Penggajian',
                    'signedAt' => $rekap->tgl_serah_penggajian?->format('d/m/Y'),
                    'pendingLabel' => $rekap->isApproved() ? 'Menunggu Konfirmasi Terima Penggajian' : 'Terkunci — Menunggu ACC Pimpinan',
                ])
                <div class="sign-name">( Bagian Penggajian )</div>
                <div class="sign-role">Staf Penggajian</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Tersedia dalam layar web, lembar kerja (.csv), &amp; PDF digital resmi PT ABC.
    </div>
</body>
</html>

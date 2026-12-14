<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Seleksi — {{ $lowongan->id_lowongan }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading">
        <h1 class="doc-title">Laporan Hasil Seleksi Penerimaan Pegawai</h1>
    </section>

    <table class="meta-grid">
        <tr>
            <td class="label">ID Lowongan</td>
            <td class="val">{{ $lowongan->id_lowongan }}</td>
            <td class="label">Tgl Laporan</td>
            <td class="val">{{ now()->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td class="label">Posisi</td>
            <td class="val">{{ $lowongan->posisi }}</td>
            <td class="label">Tgl ACC</td>
            <td class="val">{{ $tglAcc }}</td>
        </tr>
        <tr>
            <td class="label">Divisi</td>
            <td class="val">{{ $lowongan->divisi?->nama_divisi ?? $lowongan->id_divisi }}</td>
            <td class="label">Status ACC</td>
            <td class="val">{{ $statusAcc }}</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>No</th>
                <th>ID Pelamar</th>
                <th>Nama Pelamar</th>
                <th>Pend.</th>
                <th>Adm.</th>
                <th>Wawancara</th>
                <th class="num">Nilai</th>
                <th>Sts</th>
                <th>ACC</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td class="mono">{{ $loop->iteration }}</td>
                    <td class="mono">{{ $row->id_pelamar }}</td>
                    <td>{{ $row->nama_pelamar }}</td>
                    <td>{{ $row->pendidikan_pelamar }}</td>
                    <td>{{ $row->status_administrasi }}</td>
                    <td class="mono">{{ $row->status_wawancara }}{{ $row->tgl_wawancara ? ' ('.$row->tgl_wawancara->format('d/m/Y').')' : '' }}</td>
                    <td class="num">{{ $row->nilai_tes_wawancara !== null ? number_format((float) $row->nilai_tes_wawancara, 2, ',', '.') : '—' }}</td>
                    <td>{{ $row->status_seleksi }}</td>
                    <td>{{ $row->status_acc_seleksi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data pelamar pada lowongan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary-strip">
        <div>
            <strong>Total Pelamar Dinilai:</strong> <span class="mono">{{ $dinilaiCount }}</span> orang |
            <strong>Lulus:</strong> <span class="mono">{{ $lulusCount }}</span> |
            <strong>Gagal:</strong> <span class="mono">{{ $gagalCount }}</span>
        </div>
        <div style="margin-top: 4px;">
            <strong>Catatan Pimpinan:</strong> {{ $catatanPimpinan ?: '—' }}
        </div>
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
                    'signedAt' => now()->format('d/m/Y'),
                ])
                <div class="sign-name">( Bagian Personalia / HRD )</div>
                <div class="sign-role">Staf Personalia</div>
            </td>
            <td style="width: 50%;">
                <div>Disetujui oleh,</div>
                <div>Pimpinan</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => $statusAcc === 'ACC',
                    'statusLabel' => 'DI-ACC SECARA ELEKTRONIK',
                    'signer' => $disetujuiOleh,
                    'role' => 'Pimpinan',
                    'signedAt' => $statusAcc === 'ACC' ? $tglAcc : null,
                    'pendingLabel' => $statusAcc === 'Tolak' ? 'Ditolak — Perlu Revisi HRD' : 'Menunggu ACC Pimpinan',
                ])
                <div class="sign-name">( {{ $disetujuiOleh }} )</div>
                <div class="sign-role">Pimpinan</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Dokumen diterbitkan secara digital oleh Subsistem Informasi Personalia PT ABC; arsip tersimpan di basis data.
    </div>
</body>
</html>

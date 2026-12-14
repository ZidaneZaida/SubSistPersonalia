<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Buku Induk Pegawai — PT ABC</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading">
        <h1 class="doc-title">Laporan Buku Induk Pegawai</h1>
    </section>

    <table class="meta-grid">
        <tr>
            <td class="label">Filter Divisi</td>
            <td class="val">{{ $filterDivisiLabel ?? ($filters['divisi'] !== '' ? $filters['divisi'] : 'Semua Divisi') }}</td>
            <td class="label">Dicetak</td>
            <td class="val">{{ now()->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="label">Filter Status</td>
            <td class="val">{{ $filterStatusLabel ?? ($filters['status'] !== '' ? $filters['status'] : 'Semua Status') }}</td>
            <td class="label">Jumlah Pegawai</td>
            <td class="val">{{ $rows->count() }} orang</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Divisi</th>
                <th>Pend.</th>
                <th>Tgl Masuk</th>
                <th>Gol / Sts</th>
                <th>Nama Jabatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <td class="mono">{{ $loop->iteration }}</td>
                    <td class="mono">{{ $row->nip }}</td>
                    <td>{{ $row->nama_pegawai }}</td>
                    <td>{{ $row->divisi?->nama_divisi ?? $row->id_divisi }}</td>
                    <td>{{ $row->pendidikan }}</td>
                    <td class="mono">{{ $row->tgl_masuk_kerja->format('d/m/Y') }}</td>
                    <td class="mono">{{ $row->kode_golongan }} / {{ $row->status_pegawai }}</td>
                    <td>{{ $row->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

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
                    'signedAt' => now()->format('d/m/Y H:i'),
                ])
                <div class="sign-name">( Bagian Personalia / HRD )</div>
                <div class="sign-role">Staf Personalia</div>
            </td>
            <td style="width: 50%;">
                <div>Diketahui oleh,</div>
                <div>Pimpinan</div>
                @include('pdf.partials.digital-stamp', [
                    'signed' => true,
                    'statusLabel' => 'DIKETAHUI SECARA ELEKTRONIK',
                    'signer' => 'Pimpinan PT ABC',
                    'role' => 'Pimpinan',
                    'signedAt' => now()->format('d/m/Y'),
                ])
                <div class="sign-name">( Pimpinan PT ABC )</div>
                <div class="sign-role">Pimpinan</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Dokumen Buku Induk tanpa kolom nominal gaji (Guard U-25); masa kerja dihitung dinamis dari tanggal masuk kerja (RB-05).
    </div>
</body>
</html>

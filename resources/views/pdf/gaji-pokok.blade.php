<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Golongan &amp; Gaji Pokok — {{ $rekap->periode }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading">
        <h1 class="doc-title">Data Golongan &amp; Gaji Pokok Pegawai</h1>
    </section>

    <table class="meta-grid">
        <tr>
            <td class="label">Periode</td>
            <td class="val">{{ $rekap->periode }} (1 bulan)</td>
            <td class="label">Total Pegawai</td>
            <td class="val">{{ $details->count() }} orang</td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th>No</th>
                <th>NIP</th>
                <th>Nama Pegawai</th>
                <th>Pend.</th>
                <th class="num">MK (th)</th>
                <th>Gol</th>
                <th class="num">Gaji Pokok (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details as $row)
                <tr>
                    <td class="mono">{{ $loop->iteration }}</td>
                    <td class="mono">{{ $row->nip }}</td>
                    <td>{{ $row->pegawai?->nama_pegawai ?? '—' }}</td>
                    <td>{{ $row->pegawai?->pendidikan ?? '—' }}</td>
                    <td class="num">{{ $row->pegawai?->masaKerjaTahun($periodEnd) ?? 0 }}</td>
                    <td class="mono">{{ $row->kode_golongan }}</td>
                    <td class="num">{{ number_format((float) $row->gaji_pokok, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-strip">
        <div>Aturan golongan: pendidikan menentukan golongan awal (SMA/SMK=1A, D3=2A, S1=3A, S2=4A); naik 1 tingkat tiap 1 tahun masa kerja dari <span class="mono">Tgl_Masuk_Kerja</span>.</div>
        <div style="margin-top: 4px;">
            <strong>Total Gaji Pokok Seluruh Pegawai:</strong>
            <span class="mono">Rp{{ number_format($totalGajiPokok, 2, ',', '.') }}</span>
        </div>
    </div>

    <table class="sign-grid">
        <tr>
            <td style="width: 100%;">
                <div>Disusun oleh,</div>
                <div>Bagian Personalia / HRD</div>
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
        </tr>
    </table>
</body>
</html>

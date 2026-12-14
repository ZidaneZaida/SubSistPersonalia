<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SK Penerimaan Pegawai — {{ $pelamar->no_sk_penerimaan }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading center">
        <h1 class="doc-title">Surat Keputusan Penerimaan Pegawai</h1>
        <div class="doc-number">Nomor: {{ $pelamar->no_sk_penerimaan }}</div>
    </section>

    <section class="letter-box">
        <p style="margin: 0 0 8px 0;">
            Berdasarkan Laporan Hasil Seleksi yang disetujui Pimpinan pada tanggal
            <span class="mono">{{ $pelamar->tgl_acc_seleksi?->format('d/m/Y') ?? '—' }}</span>,
            dengan ini menyatakan bahwa:
        </p>

        <table class="bio">
            <tr>
                <td class="label">ID Pelamar</td>
                <td class="mono">: {{ $pelamar->id_pelamar }}</td>
            </tr>
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>: <strong>{{ $pelamar->nama_pelamar }}</strong></td>
            </tr>
            <tr>
                <td class="label">Pendidikan</td>
                <td>: {{ $pelamar->pendidikan_pelamar }}</td>
            </tr>
            <tr>
                <td class="label">Posisi / Divisi</td>
                <td>: {{ $pelamar->lowongan?->posisi ?? '—' }} / {{ $pelamar->lowongan?->divisi?->nama_divisi ?? '—' }}</td>
            </tr>
        </table>

        <p style="margin: 8px 0 0 0;">
            dinyatakan <strong>DITERIMA</strong> sebagai pegawai PT ABC. Yang bersangkutan wajib mengunduh SK ini dan melengkapi berkas pegawai (nomor ijazah, riwayat kerja, dan pindaian dokumen) melalui portal pegawai.
        </p>
    </section>

    <table class="sign-grid">
        <tr>
            <td style="width: 55%;">
                <img src="{{ $qrDataUri }}" alt="QR Verifikasi SK Penerimaan" width="88" height="88">
                <div class="qr-caption">
                    <div><strong>[ QR VERIFIKASI ]</strong></div>
                    <div class="mono">Hash: {{ substr((string) $pelamar->sk_qr_hash, 0, 32) }}</div>
                    <div>Verifikasi via portal resmi PT ABC</div>
                </div>
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="mono">{{ config('company.city', 'Padang') }}, {{ $pelamar->tgl_sk_penerimaan?->format('d/m/Y') ?? now()->format('d/m/Y') }}</div>
                <div>Disetujui oleh,</div>
                <div>
                    @include('pdf.partials.digital-stamp', [
                        'signed' => true,
                        'statusLabel' => 'DISAHKAN SECARA ELEKTRONIK',
                        'signer' => $pelamar->disetujui_oleh ?? 'Pimpinan',
                        'role' => 'Pimpinan',
                        'signedAt' => $pelamar->tgl_sk_penerimaan?->format('d/m/Y') ?? $pelamar->tgl_acc_seleksi?->format('d/m/Y'),
                    ])
                </div>
                <div class="sign-name">( {{ $pelamar->disetujui_oleh ?? 'Pimpinan' }} )</div>
                <div class="sign-role">Pimpinan</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Dokumen diterbitkan secara digital; arsip tersimpan di basis data.
    </div>
</body>
</html>

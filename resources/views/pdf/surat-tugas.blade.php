<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Tugas Pelatihan — {{ $riwayat->no_surat_tugas }}</title>
    @include('pdf.partials.styles')
</head>
<body>
    @include('pdf.partials.kop')

    <section class="doc-heading center">
        <h1 class="doc-title">Surat Tugas Pelatihan</h1>
        <div class="doc-number">Nomor: {{ $riwayat->no_surat_tugas }}</div>
    </section>

    <section class="letter-box">
        <p style="margin: 0 0 8px 0;">
            Bagian Personalia / HRD menugaskan pegawai di bawah ini:
        </p>

        <table class="bio">
            <tr>
                <td class="label">NIP</td>
                <td class="mono">: {{ $riwayat->nip }}</td>
            </tr>
            <tr>
                <td class="label">Nama Pegawai</td>
                <td>: <strong>{{ $riwayat->pegawai?->nama_pegawai ?? '—' }}</strong></td>
            </tr>
            <tr>
                <td class="label">Divisi / Jabatan</td>
                <td>: {{ $riwayat->pegawai?->divisi?->nama_divisi ?? '—' }} / {{ $riwayat->pegawai?->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
            </tr>
        </table>

        <p style="margin: 8px 0;">
            untuk mengikuti program pelatihan dan uji sertifikasi:
        </p>

        <table class="bio">
            <tr>
                <td class="label">ID Pelatihan</td>
                <td class="mono">: {{ $riwayat->id_pelatihan }}</td>
            </tr>
            <tr>
                <td class="label">Program Pelatihan</td>
                <td>: {{ $riwayat->pelatihan?->usulan_program_pelatihan ?? '—' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Pelaksanaan</td>
                <td class="mono">: {{ $riwayat->pelatihan?->tgl_pelatihan?->format('d/m/Y') ?? '—' }}</td>
            </tr>
        </table>

        <p style="margin: 8px 0 0 0;">
            Setelah kegiatan selesai, pegawai wajib mengunggah sertifikat atau bukti pelatihan melalui portal pegawai.
        </p>
    </section>

    <table class="sign-grid">
        <tr>
            <td style="width: 55%;">
                <img src="{{ $qrDataUri }}" alt="QR Verifikasi Surat Tugas" width="88" height="88">
                <div class="qr-caption">
                    <div><strong>[ QR VERIFIKASI ]</strong></div>
                    <div class="mono">Hash: {{ substr((string) $riwayat->st_qr_hash, 0, 32) }}</div>
                    <div>Verifikasi via portal resmi PT ABC</div>
                </div>
            </td>
            <td style="width: 45%; text-align: right;">
                <div class="mono">{{ config('company.city', 'Padang') }}, {{ $riwayat->tgl_surat_tugas?->format('d/m/Y') ?? now()->format('d/m/Y') }}</div>
                <div>Bagian Personalia / HRD</div>
                <div>
                    @include('pdf.partials.digital-stamp', [
                        'signed' => true,
                        'statusLabel' => 'DITERBITKAN SECARA ELEKTRONIK',
                        'signer' => 'Bagian Personalia / HRD',
                        'role' => 'Staf Personalia',
                        'signedAt' => $riwayat->tgl_surat_tugas?->format('d/m/Y') ?? now()->format('d/m/Y'),
                    ])
                </div>
                <div class="sign-name">( Bagian Personalia / HRD )</div>
                <div class="sign-role">Staf Personalia</div>
            </td>
        </tr>
    </table>

    <div class="footnote">
        * Dokumen dikirim digital ke akun pegawai tanpa cetak fisik.
    </div>
</body>
</html>

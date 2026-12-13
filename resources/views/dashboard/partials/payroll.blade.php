{{--
    Beranda Penggajian: hanya rekap yang sudah Di-ACC (guard U-25).
    Tidak pernah menampilkan draf, gaji pokok per pegawai, atau tunjangan default.
--}}

<x-ui.document-lock-banner
    variant="approved-locked"
    title="Akses terbatas pada rekap yang telah disahkan"
    description="Bagian Penggajian hanya dapat melihat rekap berstatus Di-ACC Pimpinan. Draf dan usulan tidak ditampilkan pada subsistem ini."
/>

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Rekap Siap Diarsipkan" value="1 Periode" meta="RKP-2026-Q4 • Di-ACC 30/11/2026" />
    <x-ui.summary-card label="Pegawai Tercakup" value="6 Pegawai Demo" meta="Periode Nov 2026 – Jan 2027" />
    <x-ui.summary-card
        variant="currency"
        label="Total Rekap Terdistribusi"
        value="Rp115.350.000"
        meta="[CONTOH FIKTIF]"
    />
</div>

<x-ui.action-button :href="route('kompensasi.distribusi')">Unduh &amp; Arsipkan Rekap Di-ACC (Rangkap 1)</x-ui.action-button>

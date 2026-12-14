{{--
    Beranda Penggajian: hanya rekap yang sudah Di-ACC (guard U-25).
    Tidak pernah menampilkan draf, gaji pokok per pegawai, atau tunjangan default.
--}}

<x-ui.document-lock-banner
    variant="approved-locked"
    title="Akses terbatas pada rekap yang telah disahkan"
    description="Bagian Penggajian hanya dapat melihat rekap berstatus Di-ACC Pimpinan. Draf dan usulan tidak ditampilkan pada subsistem ini."
/>

<div class="grid gap-4 md:grid-cols-2">
    <x-ui.summary-card
        label="Rekap Resmi Berstatus Di-ACC"
        :value="($metrics['rekap_acc_count'] ?? 0).' Periode'"
        meta="Rekap gaji bulanan yang sudah disahkan Pimpinan"
    />
    <x-ui.summary-card
        label="Pegawai Aktif Tercatat"
        :value="($metrics['pegawai_aktif'] ?? 0).' Pegawai'"
        meta="Referensi jumlah pegawai aktif pada Buku Induk"
    />
</div>

<x-ui.action-button :href="route('kompensasi.distribusi')">Unduh &amp; Arsipkan Rekap Di-ACC (PDF Digital)</x-ui.action-button>

{{--
    Beranda Pimpinan: antrean persetujuan resmi (ACC) lintas modul.
    Setiap nomor mewakili dokumen yang benar-benar menunggu keputusan.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card variant="queue" label="Laporan Seleksi (ACC)" value="1 Menunggu" meta="Event 1 — LWK-901" />
    <x-ui.summary-card variant="queue" label="Usulan Pelatihan PSDM" value="1 Diusulkan" meta="Event 2 — PLT-901" />
    <x-ui.summary-card variant="queue" label="Draf Rekap Kompensasi" value="1 Menunggu" meta="Event 3 — RKP-2026-Q4" />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Dokumen Menunggu Keputusan ACC Pimpinan</h3>

    <ol class="flex list-decimal flex-col gap-2 pl-5 text-sm">
        <li>
            <span class="font-mono text-xs text-ink-secondary">[Kompensasi]</span>
            Draf Rekap Gaji 3 Bln (RKP-2026-Q4 • 184 pegawai)
            <x-ui.status-badge status="Menunggu" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[PSDM]</span>
            Usulan Rencana Pelatihan (PLT-901 • 4 peserta)
            <x-ui.status-badge status="Diusulkan" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[Onboarding]</span>
            Laporan Hasil Seleksi (SEL-901 • LWK-901)
            <x-ui.status-badge status="Menunggu" class="ml-2" />
        </li>
    </ol>

    <div>
        <x-ui.action-button>Tinjau &amp; ACC Dokumen</x-ui.action-button>
    </div>
</section>

<p class="text-xs text-ink-secondary">
    Nominal dan jumlah peserta di atas adalah [CONTOH FIKTIF] sampai modul domain terhubung.
</p>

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
            <a href="{{ route('kompensasi.acc-rekap') }}" class="text-brand underline underline-offset-2">
                Draf Rekap Gaji 3 Bln (RKP-2026-Q4 • 6 pegawai demo)
            </a>
            <x-ui.status-badge status="Menunggu" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[PSDM]</span>
            <a href="{{ route('psdm.acc-pelatihan') }}" class="text-brand underline underline-offset-2">
                Usulan Rencana Pelatihan (PLT-901 • 4 peserta)
            </a>
            <x-ui.status-badge status="Diusulkan" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[Onboarding]</span>
            <a href="{{ route('onboarding.laporan-seleksi') }}" class="text-brand underline underline-offset-2">
                Laporan Hasil Seleksi (SEL-901 • LWK-901)
            </a>
            <x-ui.status-badge status="Menunggu" class="ml-2" />
        </li>
    </ol>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('kompensasi.acc-rekap')">
            Tinjau &amp; ACC Rekap Kompensasi
        </x-ui.action-button>

        <x-ui.action-button :href="route('kompensasi.referensi')" variant="secondary">
            Lihat Referensi Golongan &amp; SK Jabatan
        </x-ui.action-button>
    </div>
</section>

<p class="text-xs text-ink-secondary">
    Nominal dan jumlah peserta di atas adalah [CONTOH FIKTIF] sampai modul domain terhubung.
</p>

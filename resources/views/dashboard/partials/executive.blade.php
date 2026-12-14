{{--
    Beranda Pimpinan: antrean persetujuan resmi (ACC) lintas modul langsung dari basis data.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card
        variant="queue"
        label="Laporan Seleksi (ACC)"
        :value="$metrics['seleksi_menunggu_acc'].' Menunggu'"
        meta="Event 1 — Onboarding"
    />
    <x-ui.summary-card
        variant="queue"
        label="Usulan Pelatihan PSDM"
        :value="$metrics['pelatihan_menunggu_acc'].' Menunggu'"
        meta="Event 2 — Pengembangan SDM"
    />
    <x-ui.summary-card
        variant="queue"
        label="Draf Rekap Kompensasi"
        :value="($metrics['rekap_menunggu_acc'] ?? 0).' Menunggu'"
        meta="Event 3 — Rekap Gaji Bulanan"
    />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Dokumen Menunggu Keputusan ACC Pimpinan</h3>

    <ol class="flex list-decimal flex-col gap-2 pl-5 text-sm">
        <li>
            <span class="font-mono text-xs text-ink-secondary">[Onboarding]</span>
            <a href="{{ route('onboarding.laporan-seleksi') }}" class="text-brand underline underline-offset-2">
                Laporan Hasil Seleksi Pelamar ({{ $metrics['seleksi_menunggu_acc'] }} menunggu ACC)
            </a>
            <x-ui.status-badge :status="$metrics['seleksi_menunggu_acc'] > 0 ? 'Menunggu' : 'Di-ACC'" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[PSDM]</span>
            <a href="{{ route('psdm.acc-pelatihan') }}" class="text-brand underline underline-offset-2">
                Usulan Rencana Pelatihan ({{ $metrics['pelatihan_menunggu_acc'] }} menunggu ACC)
            </a>
            <x-ui.status-badge :status="$metrics['pelatihan_menunggu_acc'] > 0 ? 'Menunggu' : 'Di-ACC'" class="ml-2" />
        </li>
        <li>
            <span class="font-mono text-xs text-ink-secondary">[Kompensasi]</span>
            <a href="{{ route('kompensasi.acc-rekap') }}" class="text-brand underline underline-offset-2">
                Persetujuan Rekap Gaji Bulanan
            </a>
        </li>
    </ol>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('onboarding.laporan-seleksi')">
            Tinjau &amp; ACC Laporan Seleksi
        </x-ui.action-button>

        <x-ui.action-button :href="route('psdm.acc-pelatihan')" variant="secondary">
            Tinjau &amp; ACC Pelatihan
        </x-ui.action-button>

        <x-ui.action-button :href="route('governance.audit-log')" variant="secondary">
            Lihat Log Audit
        </x-ui.action-button>
    </div>
</section>

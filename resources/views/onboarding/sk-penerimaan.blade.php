{{--
    SCR-ONB-06 — Penerbitan & Arsip SK Penerimaan 1/2 Rangkap (Dok. 4).
    Guard U-06: SK hanya boleh terbit bila pelamar Lulus DAN Laporan Seleksi sudah
    Di-ACC. Bila prasyarat belum terpenuhi, tombol terbit dinonaktifkan (bukan disembunyikan).
--}}
<x-layouts.app
    title="SK Penerimaan (1/2 Rangkap)"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Onboarding', 'SK Penerimaan (1/2 Rangkap)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.sk-penerimaan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        @if ($guardBlocked)
            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="Blokir Penerbitan SK (Guard U-06)"
                description="Pelamar Tidak Lulus atau belum Di-ACC Pimpinan dilarang diterbitkan SK."
            />
        @endif

        <x-ui.step-bar :steps="$tahapan" :current="4" />

        <h2 class="text-xl font-semibold">Penerbitan &amp; Arsip SK Penerimaan (1/2 Rangkap)</h2>

        <x-ui.doc-frame
            title="Surat Keputusan Penerimaan Pegawai (Dok. 4)"
            rangkap="RANGKAP 1 — BAG. PENGGAJIAN"
            :metadata="['No. SK' => $sk['nomor'], 'Pelamar' => $sk['pelamar']]"
            total-label="Total Keseluruhan (184 Pegawai Aktif)"
            total="Rp1.932.000.000"
            disusun-pada="30/11/2026 10:15 WIB"
            disahkan-pada="30/11/2026 11:30 WIB"
        >
            <dl class="grid gap-2 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-ink-secondary">Status Pelamar</dt>
                    <dd><x-ui.status-badge :status="$sk['status_pelamar']" /></dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">ACC Pimpinan</dt>
                    <dd>
                        <x-ui.status-badge :status="$sk['acc'] ? 'Di-ACC' : 'Menunggu'" />
                    </dd>
                </div>
            </dl>
        </x-ui.doc-frame>

        <div class="flex flex-wrap items-center gap-3">
            <x-ui.action-button :disabled="$guardBlocked" :href="$guardBlocked ? null : '#'">
                Terbitkan SK &amp; Arsipkan 2 Rangkap
            </x-ui.action-button>

            @if ($guardBlocked)
                <p class="text-xs text-danger-text">
                    Tombol dinonaktifkan sampai status pelamar Lulus dan Laporan Seleksi Di-ACC.
                </p>
            @endif
        </div>

        <p class="text-xs text-ink-secondary">
            Nomor SK dan data pelamar di atas adalah [CONTOH FIKTIF]; penomoran nyata mengikuti pola
            <span class="font-mono">001/SK-PEN/&lt;kode&gt;/&lt;tahun&gt;</span> pada Milestone M4.
        </p>
    </div>
</x-layouts.app>

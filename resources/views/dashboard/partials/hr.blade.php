{{--
    Beranda HRD: antrean operasional nyata Onboarding + ringkasan menuju Buku Induk & Kompensasi.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card
        label="Pegawai Aktif (Buku Induk)"
        :value="$metrics['pegawai_aktif'].' Pegawai'"
        meta="Tercatat pada Buku Induk PT ABC"
    />
    <x-ui.summary-card
        label="Pelamar Sedang Diproses"
        :value="$metrics['pelamar_menunggu'].' Pelamar'"
        meta="Event 1 — Tahap seleksi Onboarding"
    />
    <x-ui.summary-card
        label="Lowongan Oprec Aktif"
        :value="$metrics['lowongan_aktif'].' Lowongan'"
        meta="Tayang pada portal Oprec publik"
    />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Pintasan Kerja Bagian Personalia (HRD)</h3>

    <p class="text-sm text-ink-secondary">
        Kelola pembukaan lowongan, seleksi pelamar, penerbitan SK PDF digital, verifikasi berkas menjadi NIP pegawai,
        serta rujukan Buku Induk dan Matriks Kompensasi.
    </p>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('onboarding.lowongan')">
            Kelola Lowongan (Oprec)
        </x-ui.action-button>

        <x-ui.action-button :href="route('onboarding.seleksi')" variant="secondary">
            Pelamar &amp; Penilaian Seleksi
        </x-ui.action-button>

        <x-ui.action-button :href="route('pegawai.buku-induk')" variant="secondary">
            Buka Buku Induk Pegawai
        </x-ui.action-button>

        <x-ui.action-button :href="route('kompensasi.referensi')" variant="secondary">
            Lihat Matriks Gaji &amp; SK Jabatan
        </x-ui.action-button>
    </div>
</section>

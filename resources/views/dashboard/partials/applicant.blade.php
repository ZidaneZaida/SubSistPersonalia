{{--
    Beranda Calon Pegawai: ringkasan lamaran & akses portal publik tanpa data internal/gaji.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Lowongan Aktif" value="2 Posisi" meta="Portal Oprec Publik" />
    <x-ui.summary-card label="Status Lamaran Demo" value="Terverifikasi" meta="LWK-901 — Staf Administrasi" />
    <x-ui.summary-card label="Kelengkapan Berkas" value="SK Rangkap 1" meta="Siap isi berkas lengkap" />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Langkah Berikutnya — Calon Pegawai</h3>

    <p class="text-sm text-ink-secondary">
        Gunakan portal lowongan publik untuk melamar posisi terbuka, atau periksa pengaturan keamanan akun Anda.
        Data pelamar lain dan informasi kompensasi internal tidak ditampilkan pada akun Calon Pegawai.
    </p>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('oprec.index')">
            Lihat Lowongan Kerja (Oprec)
        </x-ui.action-button>

        <x-ui.action-button :href="route('akun.keamanan')" variant="secondary">
            Keamanan Akun
        </x-ui.action-button>
    </div>
</section>

<p class="text-xs text-ink-secondary">
    Status lamaran di atas adalah [CONTOH FIKTIF] untuk pengujian alur Onboarding.
</p>

{{--
    Landing page publik — titik masuk sebelum layar masuk.
    Bahasa Indonesia baku, tanpa angka internal atau nominal gaji.
--}}
<x-layouts.landing title="Subsistem Informasi Personalia">
    <section class="mx-auto max-w-5xl px-6 py-12">
        <p class="text-xs font-semibold tracking-wide text-brand uppercase">Sistem Informasi Penggajian PT ABC</p>

        <h1 class="mt-3 max-w-3xl text-2xl font-semibold leading-tight">
            Administrasi Personalia PT ABC — dari rekrutmen sampai rekap gaji, dalam satu tempat.
        </h1>

        <p class="mt-4 max-w-2xl text-sm text-ink-secondary">
            Sistem ini memindahkan Buku Induk fisik, map berkas lamaran, dan rekap gaji manual ke
            satu basis data terpusat. Kapasitas yang ditangani hingga 200 pegawai aktif per periode
            rekapitulasi tiga bulanan.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <x-ui.action-button :href="route('login')">Masuk ke Sistem</x-ui.action-button>
            <x-ui.action-button :href="route('oprec.index')" variant="secondary">Lihat Lowongan Kerja</x-ui.action-button>
        </div>

        <p class="mt-3 text-xs text-ink-secondary">
            {{ $lowonganAktif }} lowongan kerja sedang dibuka untuk pelamar umum.
        </p>
    </section>

    <section class="border-t border-line bg-card">
        <div class="mx-auto max-w-5xl px-6 py-12">
            <h2 class="text-lg font-semibold">Tiga proses yang ditangani</h2>

            <div class="mt-6 grid gap-4 md:grid-cols-3">
                <article class="flex flex-col gap-2 border border-line p-4">
                    <p class="text-xs font-mono text-ink-secondary">EVENT 1</p>
                    <h3 class="text-base font-semibold">Penerimaan Pegawai</h3>
                    <p class="text-sm text-ink-secondary">
                        Pengumuman Oprec, lamaran PDF, penilaian seleksi, ACC Pimpinan, SK Penerimaan
                        dua rangkap, hingga pencatatan ke Buku Induk.
                    </p>
                </article>

                <article class="flex flex-col gap-2 border border-line p-4">
                    <p class="text-xs font-mono text-ink-secondary">EVENT 2</p>
                    <h3 class="text-base font-semibold">Pengembangan SDM</h3>
                    <p class="text-sm text-ink-secondary">
                        Usulan pelatihan dari data Buku Induk, ACC rencana, Surat Tugas, dan arsip
                        sertifikat yang tertaut ke profil pegawai.
                    </p>
                </article>

                <article class="flex flex-col gap-2 border border-line p-4">
                    <p class="text-xs font-mono text-ink-secondary">EVENT 3</p>
                    <h3 class="text-base font-semibold">Kompensasi</h3>
                    <p class="text-sm text-ink-secondary">
                        Referensi SK Jabatan dan skala golongan, perhitungan gaji pokok tiga bulan,
                        tunjangan jabatan, ACC rekap, dan distribusi ke Bagian Penggajian.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="border-t border-line">
        <div class="mx-auto grid max-w-5xl gap-8 px-6 py-12 md:grid-cols-2">
            <div class="flex flex-col gap-3">
                <h2 class="text-lg font-semibold">Bagi Pelamar</h2>
                <p class="text-sm text-ink-secondary">
                    Lowongan yang dibuka HRD dapat dilihat tanpa akun. Lamaran dikirim dalam bentuk
                    PDF dan disimpan di penyimpanan privat, bukan folder publik.
                </p>
                <div>
                    <x-ui.action-button :href="route('oprec.index')" variant="secondary">Buka Portal Lowongan</x-ui.action-button>
                </div>
            </div>

            <div class="flex flex-col gap-3">
                <h2 class="text-lg font-semibold">Bagi Pegawai PT ABC</h2>
                <p class="text-sm text-ink-secondary">
                    Akun internal dibuat oleh Admin Sistem. Peran HRD, Pimpinan, Penggajian, dan Admin
                    wajib melewati verifikasi dua faktor sebelum membuka data kepegawaian.
                </p>
                <div>
                    <x-ui.action-button :href="route('login')" variant="secondary">Masuk sebagai Pegawai</x-ui.action-button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.landing>

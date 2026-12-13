{{--
    Beranda Pegawai: penugasan & sertifikasi milik sendiri (Akses Terbatas).
    Tidak ada navigasi ke data pegawai lain.
--}}

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card label="Surat Tugas Aktif" value="1 Tugas" meta="Berlaku s/d 15/12/2026" />
    <x-ui.summary-card label="Sertifikat Terverifikasi" value="3 Berkas" meta="PSDM — riwayat pelatihan" />
    <x-ui.summary-card label="Pelatihan Diikuti" value="2 Kegiatan" meta="1 usulan menunggu ACC" />
</div>

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Penugasan Terdekat</h3>

    <dl class="grid gap-3 text-sm sm:grid-cols-2">
        <div>
            <dt class="text-xs text-ink-secondary">Nomor Surat Tugas</dt>
            <dd class="font-mono font-tabular">ST-DEMO-0001</dd>
        </div>
        <div>
            <dt class="text-xs text-ink-secondary">Kegiatan</dt>
            <dd>Pendampingan Pelatihan Internal</dd>
        </div>
        <div>
            <dt class="text-xs text-ink-secondary">Periode</dt>
            <dd class="font-mono font-tabular">01/12/2026 – 15/12/2026</dd>
        </div>
        <div>
            <dt class="text-xs text-ink-secondary">Status</dt>
            <dd><x-ui.status-badge status="Aktif" /></dd>
        </div>
    </dl>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('psdm.surat-tugas')">
            Lihat Surat Tugas
        </x-ui.action-button>

        <x-ui.action-button :href="route('psdm.arsip-sertifikat')" variant="secondary">
            Unggah Bukti &amp; Sertifikat
        </x-ui.action-button>

        <x-ui.action-button href="{{ route('akun.keamanan') }}" variant="secondary">
            Periksa Keamanan Akun
        </x-ui.action-button>
    </div>
</section>

<p class="text-xs text-ink-secondary">
    Data penugasan di atas adalah [CONTOH FIKTIF] sampai modul PSDM terhubung.
</p>

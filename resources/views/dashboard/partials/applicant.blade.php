{{--
    Beranda Calon Pegawai: ringkasan status lamaran pribadi & akses portal Oprec tanpa data internal/gaji.
--}}

@php
    $latest = $metrics['applicant_latest'] ?? null;
    $uploadUrl = $metrics['applicant_upload_url'] ?? null;
@endphp

<div class="grid gap-4 md:grid-cols-3">
    <x-ui.summary-card
        label="Lowongan Aktif"
        :value="$metrics['lowongan_aktif'].' Posisi'"
        meta="Portal Oprec Publik"
    />
    <x-ui.summary-card
        label="Status Seleksi Terakhir"
        :value="$latest ? $latest->status_seleksi : 'Belum Melamar'"
        :meta="$latest ? 'Adm: '.$latest->status_administrasi.' · Wawancara: '.$latest->status_wawancara : 'Silakan pilih posisi di Portal Oprec'"
    />
    <x-ui.summary-card
        label="Status SK & Berkas Lengkap"
        :value="$latest && $latest->no_sk_penerimaan ? 'SK PDF Terbit' : 'Menunggu Proses'"
        :meta="$latest && $latest->file_berkas_lengkap ? 'Berkas lengkap telah diunggah' : 'Unggah berkas lewat tautan bertanda tangan'"
    />
</div>

@if ($latest && $latest->status_administrasi === 'Lulus' && $latest->tgl_wawancara)
    <x-ui.document-lock-banner
        variant="pending-approval"
        :title="'Undangan & Jadwal Wawancara — '.$latest->posisi"
        :description="'Status Administrasi: Lulus • Jadwal: '.\Carbon\Carbon::parse($latest->tgl_wawancara)->format('d/m/Y H:i').' • Lokasi: '.($latest->lokasi_wawancara ?? 'Menunggu konfirmasi HRD').' • Status Wawancara: '.$latest->status_wawancara"
    />
@endif

<section class="flex flex-col gap-4 border border-line bg-card p-4">
    <h3 class="text-base font-semibold">Status Lamaran &amp; Berkas Saya</h3>

    <p class="text-sm text-ink-secondary">
        Gunakan portal lowongan publik untuk melamar posisi terbuka. Data pelamar lain dan informasi kompensasi internal
        tidak pernah ditampilkan pada akun Calon Pegawai.
    </p>

    <div class="flex flex-wrap gap-3">
        <x-ui.action-button :href="route('oprec.index')">
            Lihat Lowongan Kerja (Oprec)
        </x-ui.action-button>

        @if ($uploadUrl)
            <x-ui.action-button :href="$uploadUrl" variant="secondary">
                Unggah Berkas Lengkap Calon Pegawai
            </x-ui.action-button>
        @endif

        <x-ui.action-button :href="route('akun.keamanan')" variant="secondary">
            Keamanan Akun
        </x-ui.action-button>
    </div>
</section>

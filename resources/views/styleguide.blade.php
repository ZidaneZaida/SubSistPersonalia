{{--
    Styleguide internal (hanya lokal/pengujian) — pembanding terhadap
    export/components/02-core-components.png dan 03-domain-security-components.png.
    Setiap komponen ditampilkan pada seluruh varian & state wajibnya.
--}}
<x-layouts.app
    title="Styleguide Komponen"
    role="sys_admin"
    role-label="Admin Sistem"
    :mfa-verified="true"
    :breadcrumb="['Styleguide']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav role="sys_admin" active="beranda" />
    </x-slot:sidebar>

    <div class="flex max-w-5xl flex-col gap-10">
        <header class="flex flex-col gap-2">
            <h2 class="text-2xl font-semibold">Pustaka Komponen — CMP-01 s.d. CMP-19</h2>
            <p class="text-sm text-ink-secondary">
                Swiss / Documentary Functional · Light mode · IBM Plex Sans &amp; Mono · WCAG 2.2 AA.
            </p>
        </header>

        {{-- 1. Tipografi --}}
        <section id="tipografi" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">Tipografi</h3>

            <div class="flex flex-col gap-2">
                <p class="text-2xl font-semibold">28/36 — Judul halaman &amp; kop dokumen</p>
                <p class="text-xl font-semibold">22/30 — Judul layar</p>
                <p class="text-lg font-semibold">18/26 — Subjudul bagian</p>
                <p class="text-base">16/24 — Paragraf isi</p>
                <p class="text-sm">14/20 — Sel tabel &amp; input</p>
                <p class="text-xs text-ink-secondary">12/16 — Catatan &amp; metadata</p>
                <p class="font-mono font-tabular text-sm">9000001 · Rp9.000.000 · 001/SK-PEN/DEMO/2026</p>
            </div>
        </section>

        {{-- 2. Token warna --}}
        <section id="warna" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">Token Warna Semantik</h3>

            @php
                $swatches = [
                    'surface.canvas' => 'bg-canvas',
                    'surface.card' => 'bg-card',
                    'surface.subtle' => 'bg-subtle',
                    'surface.locked' => 'bg-locked',
                    'brand.primary' => 'bg-brand',
                    'status.success' => 'bg-success-bg',
                    'status.warning' => 'bg-warning-bg',
                    'status.danger' => 'bg-danger-bg',
                    'status.info' => 'bg-info-bg',
                ];
            @endphp

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                @foreach ($swatches as $token => $class)
                    <div class="border border-line">
                        <div class="h-12 {{ $class }}"></div>
                        <p class="p-2 font-mono text-xs text-ink-secondary">{{ $token }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 3. CMP-01 ActionButton --}}
        <section id="tombol" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-01 ActionButton</h3>

            <div class="flex flex-wrap items-center gap-3">
                <x-ui.action-button>Publikasikan Lowongan</x-ui.action-button>
                <x-ui.action-button variant="secondary">Simpan Draf</x-ui.action-button>
                <x-ui.action-button variant="danger">Nonaktifkan Akun</x-ui.action-button>
                <x-ui.action-button variant="ghost">Lihat Detail</x-ui.action-button>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <x-ui.action-button size="sm" variant="secondary">Ubah</x-ui.action-button>
                <x-ui.action-button loading>Memproses Golongan</x-ui.action-button>
                <x-ui.action-button disabled>ACC Laporan Seleksi</x-ui.action-button>
            </div>
        </section>


        {{-- 4. CMP-02 TextInputField --}}
        <section id="input" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-02 TextInputField</h3>

            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.text-input name="nip" label="NIP" hint="7 digit angka." tooltip="NIP diberikan Bagian Personalia saat pencatatan Buku Induk." required />
                <x-ui.text-input name="nama" label="Nama Pegawai" value="Raka Pratama — Demo" />
                <x-ui.text-input name="no_ijazah" label="No. Ijazah" value="IJZ-DEMO-0001" mono readonly hint="Data terkunci setelah verifikasi." />
                <x-ui.text-input name="nominal" label="Gaji Pokok per Bulan" value="3000000" type="number" mono hint="Rupiah tanpa pemisah ribuan." />
                <x-ui.text-input name="email" label="Email Perusahaan" value="salah@" error="Format email tidak valid. Contoh: nama@pt-abc.co.id" />
                <x-ui.text-input name="catatan" label="Catatan Revisi" type="textarea" hint="Opsional, maksimal 500 karakter." />
            </div>
        </section>

        {{-- 5. CMP-03 DateInputField & CMP-04 SelectField --}}
        <section id="pilihan" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-03 &amp; CMP-04 DateInputField / SelectField</h3>

            <div class="grid gap-4 md:grid-cols-3">
                <x-ui.select-field
                    name="kode_golongan"
                    label="Kode Golongan"
                    :options="['1A' => '1A — Rp3.000.000', '1B' => '1B — Rp3.200.000']"
                    selected="1A"
                    tooltip="Skala golongan dikelola HRD pada layar Referensi SK Jabatan & Skala Golongan."
                />
                <x-ui.select-field
                    name="pendidikan"
                    label="Kualifikasi Pendidikan"
                    :options="['SMA' => 'SMA', 'SMK' => 'SMK', 'D3' => 'D3', 'S1' => 'S1']"
                    error="Kualifikasi pendidikan wajib dipilih."
                    required
                />
                <x-ui.date-input name="tgl_masuk_kerja" label="Tanggal Masuk Kerja" value="2025-01-15" />
            </div>
        </section>

        {{-- 6. CMP-08 StatusBadge --}}
        <section id="status" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-08 StatusBadge — 10 status baku</h3>

            <div class="flex flex-wrap gap-2">
                @foreach (['Draf', 'Menunggu', 'Diusulkan', 'Lulus', 'Tidak Lulus', 'Terverifikasi', 'Di-ACC', 'Terkunci', 'Aktif', 'Nonaktif'] as $status)
                    <x-ui.status-badge :status="$status" />
                @endforeach
            </div>
        </section>

        {{-- 7. CMP-09 DocumentLockBanner --}}
        <section id="banner" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-09 DocumentLockBanner</h3>

            <x-ui.document-lock-banner
                variant="approved-locked"
                title="Rekap Gaji Pokok &amp; Tunjangan terkunci"
                description="Di-ACC oleh Pimpinan pada 30/11/2026 14:20 WIB. Seluruh data rekap bersifat baca-saja."
            />

            <x-ui.document-lock-banner
                variant="pending-approval"
                title="Menunggu persetujuan Pimpinan"
                description="Draf Rekap periode Nov 2026 – Jan 2027 sudah diajukan dan belum dapat didistribusikan."
            />

            <x-ui.document-lock-banner
                variant="guard-blocked"
                title="SK Penerimaan belum dapat diterbitkan"
                description="Pelamar harus berstatus Lulus dan Laporan Seleksi sudah Di-ACC Pimpinan."
            />
        </section>

        {{-- 8. CMP-10 SensitiveActionDialog --}}
        <section id="dialog" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-10 SensitiveActionDialog</h3>

            <div class="flex flex-wrap gap-3">
                <x-ui.sensitive-dialog
                    id="dlg-acc"
                    title="Sahkan Rekap Gaji &amp; Tunjangan?"
                    description="Periode Nov 2026 – Jan 2027 · 184 pegawai · total Rp1.932.000.000 [CONTOH FIKTIF]. Setelah disahkan, data terkunci permanen."
                    confirm-label="Sahkan Rekap Periode Ini"
                    trigger-label="ACC Rekap Gaji &amp; Tunjangan"
                />

                <x-ui.sensitive-dialog
                    id="dlg-nonaktif"
                    variant="destructive-confirm"
                    title="Nonaktifkan Akun?"
                    description="Akun tidak dapat dipakai masuk lagi. Riwayat audit tetap tersimpan."
                    confirm-label="Nonaktifkan Akun"
                    trigger-label="Nonaktifkan Akun"
                    trigger-variant="danger"
                />
            </div>
        </section>

        {{-- 9. CMP-14 StateFeedbackPanel --}}
        <section id="state" class="flex flex-col gap-4">
            <h3 class="border-b border-line pb-2 text-lg font-semibold">CMP-14 StateFeedbackPanel</h3>

            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.state-feedback
                    variant="empty"
                    title="Belum ada lowongan dipublikasikan"
                    description="Buat Informasi Oprec pertama untuk membuka rekrutmen."
                    action-label="Buat Lowongan"
                />
                <x-ui.state-feedback variant="error" />
                <x-ui.state-feedback variant="loading" />
                <x-ui.state-feedback variant="unauthorized" />
            </div>
        </section>
    </div>
</x-layouts.app>


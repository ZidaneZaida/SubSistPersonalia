{{--
    SCR-ONB-08 — Verifikasi Silang Arsip SK (Rangkap 2) & Pencatatan Buku Induk.
    Nomor ijazah adalah PII tersamar: tampil penuh maksimal 30 detik setelah
    tombol ditekan, dan setiap penampakan dicatat pada log audit.
--}}
<x-layouts.app
    title="Verifikasi Berkas → Buku Induk"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Onboarding', 'Verifikasi Berkas → Buku Induk']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.verifikasi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="5" />

        <h2 class="text-xl font-semibold">Verifikasi Silang Arsip SK (Rangkap 2) &amp; Pencatatan Buku Induk</h2>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="flex flex-col gap-4 border border-line bg-card p-4">
                <h3 class="text-base font-semibold">Rujukan Silang: Arsip SK Penerimaan (Rangkap 2)</h3>

                <div>
                    <x-ui.status-badge status="Terverifikasi" />
                </div>

                <x-ui.text-input
                    name="no_sk"
                    label="No. SK Penerimaan (Arsip)"
                    :value="$berkas['sk']"
                    hint="Baca-saja setelah tercatat di Buku Induk."
                    mono
                    readonly
                />

                <dl class="grid gap-1 text-sm text-ink-secondary">
                    <div class="flex gap-2">
                        <dt>Pelamar:</dt>
                        <dd class="text-ink-primary">{{ $berkas['pelamar'] }}</dd>
                    </div>
                    <div class="flex gap-2">
                        <dt>Jabatan:</dt>
                        <dd class="text-ink-primary">{{ $berkas['jabatan'] }} ({{ $berkas['lowongan'] }})</dd>
                    </div>
                    <div class="flex gap-2">
                        <dt>Status ACC:</dt>
                        <dd class="text-ink-primary">Di-ACC Pimpinan (20/11/2026)</dd>
                    </div>
                </dl>
            </section>

            <section class="flex flex-col gap-4 border border-line bg-card p-4">
                <h3 class="text-base font-semibold">Berkas Lengkap (PII Tersamar) &amp; Penetapan NIP</h3>

                <x-ui.sensitive-field
                    label="No. Ijazah (PII Sensitif — UU PDP)"
                    masked="IJZ-•••••-8912"
                    :value="$berkas['no_ijazah']"
                />

                <x-ui.text-input
                    name="nip_baru"
                    label="Penetapan NIP Baru"
                    :value="$berkas['nip_baru']"
                    hint="7 digit angka, unik, tanpa duplikasi."
                    mono
                    required
                />

                <div>
                    <x-ui.sensitive-dialog
                        id="dlg-verifikasi"
                        title="Simpan ke Buku Induk?"
                        description="Pencatatan bersifat final: NIP tidak dapat diubah dan data induk pegawai langsung aktif."
                        confirm-label="Verifikasi &amp; Simpan ke Buku Induk"
                        trigger-label="Verifikasi &amp; Simpan ke Buku Induk"
                    />
                </div>
            </section>
        </div>

        <p class="text-xs text-ink-secondary">
            Seluruh nilai di atas adalah [CONTOH FIKTIF]. Penulisan Buku Induk aktif pada Milestone M5.
        </p>
    </div>
</x-layouts.app>

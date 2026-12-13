{{--
    SCR-EMP-02 — Profil Buku Induk Pegawai (detail).
    Tab "Ringkasan Induk" aktif; tab lain menunggu modul terkait.
    Nomor ijazah adalah PII tersamar (UU PDP) dengan batas tampil 30 detik.
--}}
<x-layouts.app
    :title="'Profil '.$pegawai['nama']"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'Profil Detail — '.$pegawai['nip']]"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="pegawai.buku-induk" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">
            Profil Buku Induk: {{ $pegawai['nama'] }} (NIP {{ $pegawai['nip'] }})
        </h2>

        <x-ui.tab-nav :items="$tabs" active="1" label="Bagian profil pegawai" />

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <section class="flex flex-col gap-4 border border-line bg-card p-4">
                <dl class="grid gap-1 font-mono text-sm text-ink-secondary">
                    <div class="flex flex-wrap gap-2">
                        <dt>NIP:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['nip'] }}</dd>
                        <dt aria-hidden="true">•</dt>
                        <dt>Status:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['status'] }}</dd>
                        <dt aria-hidden="true">•</dt>
                        <dt>Pendidikan:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['pendidikan'] }}</dd>
                        <dt aria-hidden="true">•</dt>
                        <dt>Golongan:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['golongan'] }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt>Jabatan:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['jabatan'] }} ({{ $pegawai['kode_jabatan'] }})</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt>Tingkatan Jabatan:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['tingkatan_jabatan'] }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt>Tgl Masuk:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['tgl_masuk'] }}</dd>
                        <dt aria-hidden="true">•</dt>
                        <dt>Masa Kerja:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['masa_kerja'] }}</dd>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <dt>Sertifikasi Tercatat:</dt>
                        <dd class="text-ink-primary">{{ $pegawai['sertifikasi'] }}</dd>
                    </div>
                </dl>

                <x-ui.sensitive-field
                    label="No. Ijazah (PII Sensitif — UU PDP)"
                    masked="IJZ-•••••-8912"
                    :value="$pegawai['no_ijazah']"
                />

                @if ($sertifikasi !== [])
                    <x-ui.ledger-table
                        caption="Sertifikasi yang tercatat pada Buku Induk pegawai ini"
                        :summary="'Total '.count($sertifikasi).' sertifikat • Data [CONTOH FIKTIF].'"
                        :columns="[
                            'kode' => ['label' => 'Kode', 'mono' => true],
                            'program' => ['label' => 'Program'],
                            'tanggal' => ['label' => 'Tanggal', 'mono' => true],
                        ]"
                        :rows="$sertifikasi"
                    />
                @else
                    <x-ui.state-feedback
                        variant="empty"
                        title="Belum ada sertifikasi tercatat"
                        description="Sertifikat muncul di sini setelah usulan pelatihan Di-ACC dan bukti diunggah."
                        :action-label="$role === 'hr_staff' ? 'Buat Usulan Pelatihan' : null"
                        :action-href="$role === 'hr_staff' ? route('psdm.pelatihan') : null"
                    />
                @endif
            </section>

            <x-ui.audit-timeline
                :events="[
                    ['at' => '02/12/2026 14:20 WIB', 'actor' => 'HRD', 'description' => 'Catat sertifikasi PSDM pada profil '.$pegawai['nip'], 'locked' => true],
                    ['at' => '25/11/2026 09:30 WIB', 'actor' => 'Pimpinan', 'description' => 'ACC Rencana Pelatihan PLT-901'],
                    ['at' => $pegawai['tgl_masuk'], 'actor' => 'HRD', 'description' => 'Pencatatan awal Buku Induk & verifikasi Arsip SK'],
                ]"
            />
        </div>

        <p class="text-xs text-ink-secondary">
            Masa kerja &amp; status pada tampilan ini adalah [CONTOH FIKTIF]; perhitungan nyata dilakukan runtime
            dari Tgl Masuk Kerja (RB-01) pada Milestone M6.
        </p>
    </div>
</x-layouts.app>

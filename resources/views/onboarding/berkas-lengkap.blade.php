{{--
    SCR-ONB-07 — Formulir Berkas Lengkap Calon Pegawai (Dok. 5).
    Portal Calon Pegawai via tautan bertanda tangan: tanpa data anggota keluarga/KK (RB-10).
--}}
<x-layouts.public
    title="Formulir Berkas Lengkap Calon Pegawai"
    brand="PT ABC — Portal Calon Pegawai"
    :meta="'SK: '.$pelamar->no_sk_penerimaan.' • '.$pelamar->nama_pelamar"
>
    <div class="mx-auto max-w-2xl border border-line-strong bg-card p-6">
        <x-ui.company-kop
            document-title="FORM INPUT BERKAS LENGKAP PEGAWAI"
            :document-number="$pelamar->no_sk_penerimaan"
            subtitle="Dok. 5 — Kelengkapan Berkas Pelamar Diterima (Tanpa Data Keluarga / RB-10)"
        />

        <dl class="mt-4 grid gap-3 border border-line bg-subtle p-3 text-xs sm:grid-cols-2">
            <div>
                <dt class="text-ink-secondary">No. SK Penerimaan</dt>
                <dd class="font-mono font-semibold text-ink-primary">{{ $pelamar->no_sk_penerimaan ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-ink-secondary">ID Pelamar / Nama</dt>
                <dd class="font-mono font-semibold text-ink-primary">{{ $pelamar->id_pelamar }} — {{ $pelamar->nama_pelamar }}</dd>
            </div>
        </dl>

        <h1 class="mt-4 text-xl font-semibold">Formulir Berkas Lengkap Calon Pegawai (Dok. 5)</h1>
        <p class="mt-1 text-sm text-ink-secondary">
            {{ $pelamar->lowongan?->posisi ?? '—' }} — {{ $pelamar->lowongan?->divisi?->nama_divisi ?? '—' }}
        </p>

        @if (session('status'))
            <div class="mt-4">
                <x-ui.toast variant="info" :message="session('status')" />
            </div>
        @endif

        <form method="POST" action="{{ $submitUrl }}" enctype="multipart/form-data" class="mt-6 flex flex-col gap-4" novalidate>
            @csrf

            <x-ui.text-input
                name="no_ijazah"
                label="No. Ijazah Pendidikan Terakhir"
                maxlength="50"
                :value="old('no_ijazah', $pelamar->no_ijazah)"
                :error="$errors->first('no_ijazah')"
                hint="Nomor ijazah sesuai dokumen asli, maksimal 50 karakter (X(50))."
                tooltip="Digunakan HRD untuk verifikasi silang sebelum penetapan NIP pada Buku Induk."
                mono
                required
            />

            <x-ui.text-input
                name="riwayat_kerja_awal"
                label="Riwayat Kerja Awal (Opsional)"
                type="textarea"
                maxlength="2000"
                :value="old('riwayat_kerja_awal', $pelamar->riwayat_kerja_awal)"
                :error="$errors->first('riwayat_kerja_awal')"
                hint="Kosongkan bila lulusan baru (fresh graduate)."
                tooltip="Ringkasan pengalaman kerja relevan sebelum bergabung dengan PT ABC."
            />

            <x-ui.upload-field
                name="berkas"
                label="Berkas Lengkap Calon Pegawai (PDF)"
                :error="$errors->first('berkas')"
                hint="Maks. 5 MB • Hanya PDF • Scan ijazah asli & dokumen kelengkapan kerja."
                tooltip="Disimpan pada private storage PT ABC dan hanya diakses HRD berwenang."
            />

            <div>
                <x-ui.action-button type="submit">Kirim Berkas Lengkap</x-ui.action-button>
            </div>
        </form>

        <p class="mt-4 border-t border-line pt-3 text-xs text-ink-secondary">
            Tautan ini bersifat pribadi dan bertanda tangan (UU PDP No. 27 Tahun 2022). Data anggota keluarga dikelola terpisah pada Subsistem Keluarga.
        </p>
    </div>
</x-layouts.public>

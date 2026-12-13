{{--
    SCR-ONB-07 — Formulir Berkas Lengkap Calon Pegawai (Dok. 5).
    Portal Calon Pegawai: hanya dapat dibuka lewat tautan bertanda tangan,
    tidak menampilkan data pelamar lain.
--}}
<x-layouts.public
    title="Formulir Berkas Lengkap Calon Pegawai"
    brand="PT ABC — Portal Calon Pegawai"
    :meta="'SK: '.$berkas['sk'].' (Rangkap 1) • '.$berkas['pelamar']"
>
    <div class="mx-auto max-w-2xl border border-line bg-card p-6">
        <h1 class="text-xl font-semibold">Formulir Berkas Lengkap Pegawai (Dok. 5)</h1>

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
                :value="old('no_ijazah')"
                :error="$errors->first('no_ijazah')"
                hint="Nomor ijazah sesuai dokumen asli."
                mono
                required
            />

            <x-ui.text-input
                name="nama_keluarga"
                label="Nama Anggota Keluarga (Suami/Istri/Anak)"
                :value="old('nama_keluarga')"
                :error="$errors->first('nama_keluarga')"
                hint="Tuliskan hubungan dalam tanda kurung, mis. (Istri)."
                required
            />

            <x-ui.upload-field
                name="berkas"
                label="Berkas Lengkap Calon Pegawai (PDF)"
                :error="$errors->first('berkas')"
            />

            <div>
                <x-ui.action-button type="submit">Kirim Berkas Lengkap</x-ui.action-button>
            </div>
        </form>

        <p class="mt-4 border-t border-line pt-3 text-xs text-ink-secondary">
            Tautan ini bersifat pribadi dan bertanda tangan. Jangan bagikan kepada pihak lain (UU PDP No. 27 Tahun 2022).
        </p>
    </div>
</x-layouts.public>

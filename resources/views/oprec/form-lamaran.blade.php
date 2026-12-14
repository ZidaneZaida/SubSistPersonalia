{{--
    SCR-ONB-02 — Formulir Berkas Lamaran Kerja (Dok. 2).
    Berkas disimpan di disk `private` (<= 5 MB) dan disaring otomatis berdasarkan kualifikasi pendidikan.
--}}
<x-layouts.public :title="'Formulir Lamaran '.$lowongan->id_lowongan">
    <x-slot:nav>
        <a href="{{ route('oprec.index') }}" class="hover:text-brand">← Kembali ke Daftar Lowongan</a>
    </x-slot:nav>

    <div class="mx-auto max-w-2xl border border-line-strong bg-card p-6">
        <x-ui.company-kop
            document-title="FORM INPUT BERKAS LAMARAN KERJA"
            :document-number="$lowongan->id_lowongan"
            subtitle="Dok. 2 — Formulir Pendaftaran Calon Pegawai PT ABC (Tanggal Lamar otomatis tanggal server)"
        />

        <h1 class="mt-4 text-xl font-semibold">Formulir Berkas Lamaran Kerja ({{ $lowongan->id_lowongan }})</h1>
        <p class="mt-1 text-sm text-ink-secondary">
            {{ $lowongan->posisi }} — {{ $lowongan->divisi?->nama_divisi ?? $lowongan->id_divisi }}
            • Kualifikasi minimal: <strong>{{ $lowongan->kualifikasi_pendidikan }}</strong>
            • Tutup: <span class="font-mono">{{ $lowongan->tgl_tutup_oprec->format('d/m/Y') }}</span>
        </p>

        @if (session('status'))
            <div class="mt-4">
                <x-ui.toast variant="info" :message="session('status')" />
            </div>
        @endif

        @if (session('error'))
            <div class="mt-4">
                <x-ui.toast variant="warning" :message="session('error')" />
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('oprec.submit', ['lowongan' => $lowongan->id_lowongan]) }}"
            enctype="multipart/form-data"
            class="mt-6 flex flex-col gap-4"
            novalidate
        >
            @csrf

            <x-ui.text-input
                name="nama_lengkap"
                label="Nama Lengkap Pelamar"
                maxlength="100"
                :value="old('nama_lengkap')"
                :error="$errors->first('nama_lengkap')"
                hint="Sesuai KTP/ijazah, maksimal 100 karakter (X(100))."
                tooltip="Digunakan pada SK Penerimaan dan Buku Induk Pegawai bila Anda dinyatakan lulus."
                autocomplete="name"
                required
            />

            <x-ui.select-field
                name="pendidikan"
                label="Pendidikan Terakhir"
                :options="['SMA' => 'SMA', 'SMK' => 'SMK', 'D3' => 'D3 — Diploma', 'S1' => 'S1 — Sarjana', 'S2' => 'S2 — Magister']"
                :selected="old('pendidikan')"
                :error="$errors->first('pendidikan')"
                tooltip="Sistem menyaring otomatis jenjang pendidikan terhadap syarat minimal {{ $lowongan->kualifikasi_pendidikan }}."
                required
            />

            <x-ui.upload-field
                name="cv"
                label="Curriculum Vitae / CV (PDF)"
                :error="$errors->first('cv')"
                hint="Maks. 5 MB • Hanya PDF • Disimpan di private storage terenkripsi."
                tooltip="CV digunakan HRD sebagai dasar evaluasi awal dan penilaian seleksi pelamar."
            />

            <x-ui.upload-field
                name="berkas"
                label="Berkas Lamaran Kerja &amp; Dokumen Pendukung (PDF)"
                :error="$errors->first('berkas')"
                hint="Maks. 5 MB • Hanya PDF • Surat lamaran, ijazah, dan transkrip digabung dalam satu PDF."
                tooltip="Gabungkan surat lamaran dan salinan ijazah/transkrip dalam satu berkas PDF."
            />

            <div>
                <x-ui.action-button type="submit">Kirim Lamaran</x-ui.action-button>
            </div>
        </form>

        <p class="mt-4 border-t border-line pt-3 text-xs text-ink-secondary">
            Sesuai UU PDP No. 27 Tahun 2022, berkas pelamar yang tidak lolos seleksi disimpan maksimal 90 hari lalu dihapus permanen.
        </p>
    </div>
</x-layouts.public>

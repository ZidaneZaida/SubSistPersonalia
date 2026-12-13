{{--
    SCR-ONB-02 — Formulir Berkas Lamaran Kerja.
    Data pelamar tidak ditampilkan ke publik; hanya formulir lamaran satu lowongan.
--}}
<x-layouts.public :title="'Formulir Lamaran '.$lowongan['kode']">
    <x-slot:nav>
        <a href="{{ route('oprec.index') }}" class="hover:text-brand">← Kembali ke Daftar Lowongan</a>
    </x-slot:nav>

    <div class="mx-auto max-w-xl border border-line bg-card p-6">
        <h1 class="text-xl font-semibold">Formulir Berkas Lamaran Kerja ({{ $lowongan['kode'] }})</h1>
        <p class="mt-1 text-sm text-ink-secondary">
            {{ $lowongan['judul'] }} — {{ $lowongan['divisi'] }}
        </p>

        @if (session('status'))
            <div class="mt-4">
                <x-ui.toast variant="info" :message="session('status')" />
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('oprec.submit', ['lowongan' => $lowongan['kode']]) }}"
            enctype="multipart/form-data"
            class="mt-6 flex flex-col gap-4"
            novalidate
        >
            @csrf

            <x-ui.text-input
                name="nama_lengkap"
                label="Nama Lengkap Pelamar"
                :value="old('nama_lengkap')"
                :error="$errors->first('nama_lengkap')"
                hint="Sesuai kartu identitas."
                autocomplete="name"
                required
            />

            <x-ui.select-field
                name="pendidikan"
                label="Pendidikan Terakhir"
                :options="['SMA' => 'SMA', 'SMK' => 'SMK', 'D3' => 'D3 — Diploma', 'S1' => 'S1 — Sarjana', 'S2' => 'S2 — Magister']"
                :selected="old('pendidikan')"
                :error="$errors->first('pendidikan')"
                tooltip="Pilihan mengikuti kualifikasi yang disyaratkan pada lowongan {{ $lowongan['kode'] }}."
                required
            />

            <x-ui.upload-field
                name="cv"
                label="Curriculum Vitae / CV (PDF)"
                :error="$errors->first('cv')"
                hint="Maks. 5 MB • Hanya PDF • Wajib melampirkan CV terbaru (riwayat pendidikan & pengalaman kerja). Disimpan di private storage terenkripsi."
                tooltip="CV digunakan HRD sebagai syarat evaluasi awal dan penilaian seleksi pelamar."
            />

            <x-ui.upload-field
                name="berkas"
                label="Berkas Lamaran Kerja & Dokumen Pendukung (PDF)"
                :error="$errors->first('berkas')"
                tooltip="Gabungkan surat lamaran, ijazah/transkrip, dan dokumen pendukung dalam satu berkas PDF."
            />

            <div>
                <x-ui.action-button type="submit">Kirim Lamaran</x-ui.action-button>
            </div>
        </form>
    </div>
</x-layouts.public>

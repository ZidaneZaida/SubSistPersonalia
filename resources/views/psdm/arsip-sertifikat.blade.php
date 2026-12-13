{{--
    SCR-PSD-04 — Bukti Pelatihan & Arsip Map Sertifikasi (Dok. 9).
    Nomor Surat Tugas mengikat sertifikat ke satu NIP & satu program;
    berkas disimpan di private storage terenkripsi (UU PDP).
--}}
<x-layouts.app
    title="Bukti & Arsip Sertifikat (Dok. 9)"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Pegawai & PSDM', 'Bukti & Arsip Sertifikat (Dok. 9)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="psdm.arsip-sertifikat" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="5" />

        <h2 class="text-xl font-semibold">Bukti Pelatihan &amp; Arsip Map Sertifikasi (Dok. 9)</h2>

        @if (session('status'))
            <x-ui.toast variant="success" :message="session('status')" />
        @endif

        <form method="POST" action="{{ route('psdm.arsip-sertifikat.store') }}" enctype="multipart/form-data" class="flex max-w-2xl flex-col gap-4" novalidate>
            @csrf

            <x-ui.text-input
                name="no_surat_tugas"
                label="No. Surat Tugas Pelatihan"
                :value="old('no_surat_tugas', $nomorSuratTugas)"
                :error="$errors->first('no_surat_tugas')"
                hint="Terhubung otomatis ke NIP 9000001 & Program PLT-901."
                tooltip="Nomor harus merujuk pada Surat Tugas yang sudah diterbitkan (U-13)."
                mono
                required
            />

            <x-ui.upload-field
                name="sertifikat"
                label="Unggah Bukti Pelatihan & Sertifikat (PDF / JPG)"
                :error="$errors->first('sertifikat')"
                hint="Maks. 5 MB • PDF atau JPG • Disimpan di private storage terenkripsi."
            />

            <div>
                <x-ui.action-button type="submit">Catat Sertifikat ke Buku Induk</x-ui.action-button>
            </div>
        </form>

        <div class="max-w-2xl">
            @if ($sertifikasi !== [])
                <x-ui.ledger-table
                    caption="Sertifikat yang sudah tercatat pada Buku Induk"
                    :summary="'Total '.count($sertifikasi).' sertifikat • Data [CONTOH FIKTIF].'"
                    :columns="[
                        'kode' => ['label' => 'Kode Sertifikat', 'mono' => true],
                        'program' => ['label' => 'Program'],
                        'tanggal' => ['label' => 'Tanggal', 'mono' => true],
                        'berkas' => ['label' => 'Berkas', 'mono' => true],
                    ]"
                    :rows="$sertifikasi"
                />
            @else
                <x-ui.state-feedback
                    variant="empty"
                    title="Belum ada sertifikat tercatat"
                    description="Sertifikat yang diunggah akan muncul di sini dan pada profil Buku Induk pegawai."
                />
            @endif
        </div>

        <p class="text-xs text-ink-secondary">
            Lampiran di atas adalah [CONTOH FIKTIF]; penyimpanan berkas & pencatatan Buku Induk aktif pada Milestone M6.
        </p>
    </div>
</x-layouts.app>

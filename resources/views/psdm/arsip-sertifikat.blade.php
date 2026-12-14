{{--
    SCR-PSD-04 — Bukti Pelatihan & Arsip Map Sertifikasi (Dok. 9, FR-13..14).
    Berkas PDF/JPG/PNG (maks. 5 MB) disimpan pada disk `private` dan diverifikasi HRD.
--}}
<x-layouts.app
    title="Bukti & Arsip Sertifikat (Dok. 9)"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'Bukti & Arsip Sertifikat (Dok. 9)']"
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

        <section class="border border-line-strong bg-card p-6">
            <x-ui.company-kop
                document-title="FORM INPUT BUKTI PELATIHAN & SERTIFIKAT"
                subtitle="Dok. 9 — Unggah Bukti Sertifikat Pelatihan (Disk Privat) & Verifikasi HRD"
            />

            <h3 class="mt-4 text-base font-semibold">Unggah Bukti Pelatihan &amp; Sertifikat (Disk Privat)</h3>

            <form method="POST" action="{{ route('psdm.arsip-sertifikat.store') }}" enctype="multipart/form-data" class="mt-4 flex max-w-2xl flex-col gap-4" novalidate>
                @csrf

                <x-ui.select-field
                    name="id_riwayat"
                    label="Surat Tugas Pelatihan"
                    :options="$uploadableOptions"
                    :selected="old('id_riwayat')"
                    :error="$errors->first('id_riwayat')"
                    placeholder="— Pilih Surat Tugas —"
                    tooltip="Hanya Surat Tugas yang sudah terbit dan belum diverifikasi Lulus yang dapat menerima unggahan."
                    required
                />

                <div class="grid gap-4 md:grid-cols-2">
                    <x-ui.text-input
                        name="no_sertifikat"
                        label="No. Sertifikat"
                        maxlength="50"
                        :value="old('no_sertifikat')"
                        :error="$errors->first('no_sertifikat')"
                        hint="Maksimal 50 karakter (X(50))."
                        mono
                        required
                    />

                    <x-ui.text-input
                        name="tgl_sertifikat"
                        label="Tanggal Sertifikat"
                        type="date"
                        :value="old('tgl_sertifikat', now()->toDateString())"
                        :error="$errors->first('tgl_sertifikat')"
                        required
                    />
                </div>

                <x-ui.text-input
                    name="nama_sertifikasi"
                    label="Nama Sertifikasi / Kompetensi"
                    maxlength="100"
                    :value="old('nama_sertifikasi')"
                    :error="$errors->first('nama_sertifikasi')"
                    hint="Maksimal 100 karakter (X(100))."
                    required
                />

                <x-ui.upload-field
                    name="sertifikat"
                    label="Unggah Bukti Pelatihan &amp; Sertifikat (PDF / JPG / PNG)"
                    :error="$errors->first('sertifikat')"
                    hint="Maks. 5 MB • PDF, JPG, atau PNG • Disimpan di private storage terenkripsi."
                    tooltip="Berkas hanya dapat dibuka oleh pemilik NIP, HRD, dan Pimpinan."
                />

                <div>
                    <x-ui.action-button type="submit">Kirim &amp; Simpan Sertifikat</x-ui.action-button>
                </div>
            </form>
        </section>

        <div class="overflow-x-auto border border-line bg-card">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Daftar riwayat sertifikat peserta pelatihan</caption>
                <thead>
                    <tr class="bg-subtle text-left">
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Surat Tugas &amp; NIP</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Sertifikat &amp; Program</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status Verifikasi</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Berkas</th>
                        @if ($isHr)
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Verifikasi HRD</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $row)
                        <tr>
                            <td class="border-b border-line px-3 py-2 align-top">
                                <p class="font-mono text-xs">{{ $row->no_surat_tugas }}</p>
                                <p class="font-mono text-xs text-ink-secondary">{{ $row->nip }} — {{ $row->pegawai?->nama_pegawai ?? '—' }}</p>
                            </td>
                            <td class="border-b border-line px-3 py-2 align-top">
                                <p class="font-medium">{{ $row->nama_sertifikasi ?? ($row->pelatihan?->usulan_program_pelatihan ?? '—') }}</p>
                                <p class="font-mono text-xs text-ink-secondary">
                                    {{ $row->no_sertifikat ? 'No: '.$row->no_sertifikat : 'Belum diunggah' }}
                                </p>
                                @if ($row->catatan_verifikasi)
                                    <p class="mt-1 text-xs text-danger-text">Catatan HRD: {{ $row->catatan_verifikasi }}</p>
                                @endif
                            </td>
                            <td class="border-b border-line px-3 py-2 align-top">
                                <x-ui.status-badge :status="$row->status_kelulusan" />
                            </td>
                            <td class="border-b border-line px-3 py-2 align-top">
                                @if ($row->file_sertifikat)
                                    <a href="{{ route('psdm.sertifikat.download', $row) }}" class="text-xs text-brand underline">
                                        Unduh Berkas Privat
                                    </a>
                                @else
                                    <span class="text-xs text-ink-secondary">—</span>
                                @endif
                            </td>
                            @if ($isHr)
                                <td class="border-b border-line px-3 py-2 align-top">
                                    @if ($row->file_sertifikat)
                                        <form method="POST" action="{{ route('psdm.arsip-sertifikat.verifikasi', $row) }}" class="flex flex-col gap-2">
                                            @csrf

                                            <select
                                                name="status_kelulusan"
                                                aria-label="Keputusan verifikasi {{ $row->id_riwayat }}"
                                                class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                                required
                                            >
                                                <option value="Lulus" @selected($row->status_kelulusan === 'Lulus')>Lulus</option>
                                                <option value="Unggah Ulang" @selected($row->status_kelulusan === 'Unggah Ulang')>Minta Unggah Ulang</option>
                                                <option value="Tidak Lulus" @selected($row->status_kelulusan === 'Tidak Lulus')>Tidak Lulus</option>
                                            </select>

                                            <input
                                                type="text"
                                                name="catatan_verifikasi"
                                                maxlength="1000"
                                                value="{{ old('catatan_verifikasi', $row->catatan_verifikasi) }}"
                                                placeholder="Alasan (wajib bila Unggah Ulang/Tidak Lulus)"
                                                class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                            >

                                            <x-ui.action-button type="submit" size="sm" variant="secondary">
                                                Simpan Verifikasi
                                            </x-ui.action-button>
                                        </form>
                                    @else
                                        <span class="text-xs text-ink-secondary">Menunggu unggahan</span>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isHr ? 5 : 4 }}" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                Belum ada Surat Tugas atau bukti sertifikat tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>

{{--
    SCR-ONB-08 — Verifikasi Silang Arsip SK PDF & Pencatatan NIP ke Buku Induk (Dok. 6).
    Nomor ijazah dirender tersamar (x-ui.sensitive-field) sesuai prinsip minimisasi UU PDP.
--}}
<x-layouts.app
    title="Verifikasi Berkas → Buku Induk"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Onboarding', 'Verifikasi Berkas → Buku Induk']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.verifikasi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="5" />

        <h2 class="text-xl font-semibold">Verifikasi Silang Arsip SK Digital &amp; Penetapan NIP Buku Induk</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @forelse ($candidates as $candidate)
            @php
                $hasCompleteDocs = $candidate->file_berkas_lengkap !== null;
                $alreadyIssued = $candidate->bukuInduk !== null;
            @endphp

            <div class="grid gap-6 border border-line bg-card p-4 lg:grid-cols-2">
                <section class="flex flex-col gap-3">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold">Rujukan Silang: Arsip SK Digital</h3>
                        <x-ui.status-badge :status="$alreadyIssued ? 'Terkunci' : ($hasCompleteDocs ? 'Terverifikasi' : 'Menunggu')" />
                    </div>

                    <x-ui.text-input
                        name="no_sk_{{ $candidate->id_pelamar }}"
                        label="No. SK Penerimaan"
                        :value="$candidate->no_sk_penerimaan"
                        mono
                        readonly
                    />

                    <dl class="grid gap-1 text-sm text-ink-secondary">
                        <div class="flex gap-2">
                            <dt>ID / Pelamar:</dt>
                            <dd class="text-ink-primary">{{ $candidate->id_pelamar }} — {{ $candidate->nama_pelamar }}</dd>
                        </div>
                        <div class="flex gap-2">
                            <dt>Divisi / Posisi:</dt>
                            <dd class="text-ink-primary">{{ $candidate->lowongan?->posisi ?? '—' }} ({{ $candidate->lowongan?->divisi?->nama_divisi ?? '—' }})</dd>
                        </div>
                        <div class="flex gap-2">
                            <dt>Disetujui Oleh:</dt>
                            <dd class="text-ink-primary">{{ $candidate->disetujui_oleh ?? 'Pimpinan' }} ({{ $candidate->tgl_acc_seleksi?->format('d/m/Y') ?? '—' }})</dd>
                        </div>
                    </dl>

                    @if ($hasCompleteDocs)
                        <div>
                            <x-ui.action-button :href="route('onboarding.berkas.download', [$candidate, 'lengkap'])" size="sm" variant="secondary">
                                Unduh Berkas Lengkap Calon Pegawai (PDF)
                            </x-ui.action-button>
                        </div>
                    @else
                        <p class="text-xs text-danger-text">
                            Calon pegawai belum mengunggah berkas lengkap melalui portal signed URL.
                        </p>
                    @endif
                </section>

                <section class="flex flex-col gap-4 border-t border-line pt-4 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-6">
                    <h3 class="text-base font-semibold">Berkas Lengkap (PII Tersamar) &amp; Penetapan NIP</h3>

                    <x-ui.sensitive-field
                        label="No. Ijazah (PII Sensitif — UU PDP)"
                        :masked="$candidate->maskedNoIjazah()"
                        :value="$candidate->no_ijazah"
                    />

                    @if ($alreadyIssued)
                        <x-ui.document-lock-banner
                            variant="approved-locked"
                            :title="'NIP '.$candidate->bukuInduk->nip.' Telah Tercatat di Buku Induk'"
                            description="Akun calon pegawai terkait telah ditransisikan menjadi Pegawai Aktif."
                        />
                    @elseif ($hasCompleteDocs)
                        <form method="POST" action="{{ route('onboarding.verifikasi.terbitkan-nip', $candidate) }}" class="flex flex-col gap-3" novalidate>
                            @csrf

                            <x-ui.text-input
                                name="nip"
                                :id="'nip-'.$candidate->id_pelamar"
                                label="Penetapan NIP Baru"
                                maxlength="20"
                                :value="old('nip', $suggestedNip)"
                                :error="$errors->first('nip')"
                                hint="Unik, maksimal 20 karakter (X(20))."
                                tooltip="Menjadi kunci primer pada Buku Induk Pegawai dan dapat dipakai pegawai untuk masuk ke sistem."
                                mono
                                required
                            />

                            <x-ui.select-field
                                name="kode_golongan"
                                :id="'gol-'.$candidate->id_pelamar"
                                label="Golongan Awal"
                                :options="$golonganOptions"
                                :selected="old('kode_golongan', '3A')"
                                :error="$errors->first('kode_golongan')"
                                placeholder="— Pilih golongan —"
                                required
                            />

                            <x-ui.select-field
                                name="id_jabatan"
                                :id="'jab-'.$candidate->id_pelamar"
                                label="Jabatan Struktural (Opsional)"
                                :options="$jabatanOptions"
                                :selected="old('id_jabatan')"
                                :error="$errors->first('id_jabatan')"
                                placeholder="— Tanpa Jabatan Struktural —"
                            />

                            <x-ui.text-input
                                name="tgl_masuk_kerja"
                                :id="'tgl-'.$candidate->id_pelamar"
                                label="Tanggal Masuk Kerja"
                                type="date"
                                :value="old('tgl_masuk_kerja', now()->toDateString())"
                                :error="$errors->first('tgl_masuk_kerja')"
                                required
                            />

                            <div>
                                <x-ui.action-button type="submit">
                                    Verifikasi &amp; Simpan ke Buku Induk
                                </x-ui.action-button>
                            </div>
                        </form>
                    @else
                        <x-ui.action-button :disabled="true">
                            Verifikasi &amp; Simpan ke Buku Induk
                        </x-ui.action-button>
                    @endif
                </section>
            </div>
        @empty
            <x-ui.state-feedback
                variant="empty"
                title="Belum ada SK Penerimaan yang terbit"
                description="Terbitkan SK Penerimaan terlebih dahulu pada tahap 4 sebelum menetapkan NIP ke Buku Induk."
            />
        @endforelse
    </div>
</x-layouts.app>

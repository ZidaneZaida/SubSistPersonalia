{{--
    SCR-EMP-02 — Profil Buku Induk Pegawai (detail, mutasi HRD, & riwayat sertifikasi).
    Nomor ijazah disamarkan sesuai UU PDP; data kompensasi dan data keluarga tidak dimuat di layar ini.
--}}
<x-layouts.app
    :title="'Profil '.$pegawai->nama_pegawai"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'Profil Detail — '.$pegawai->nip]"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="pegawai.buku-induk" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <h2 class="text-xl font-semibold">
            Profil Buku Induk: {{ $pegawai->nama_pegawai }} (NIP {{ $pegawai->nip }})
        </h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
            <div class="flex flex-col gap-6">
                <section class="flex flex-col gap-4 border border-line bg-card p-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-semibold">Ringkasan Data Induk Pegawai</h3>
                        <x-ui.status-badge :status="$pegawai->status_pegawai === 'Aktif' ? 'Aktif' : 'Nonaktif'" />
                    </div>

                    <dl class="grid gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-ink-secondary">NIP</dt>
                            <dd class="font-mono font-semibold">{{ $pegawai->nip }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Divisi</dt>
                            <dd>{{ $pegawai->divisi?->nama_divisi ?? $pegawai->id_divisi }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Pendidikan Terakhir</dt>
                            <dd>{{ $pegawai->pendidikan }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Golongan</dt>
                            <dd class="font-mono">{{ $pegawai->kode_golongan }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Jabatan Struktural</dt>
                            <dd>{{ $pegawai->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-ink-secondary">Tanggal Masuk &amp; Masa Kerja (Runtime)</dt>
                            <dd class="font-mono">{{ $pegawai->tgl_masuk_kerja->format('d/m/Y') }} ({{ $pegawai->masaKerjaTahun() }} tahun)</dd>
                        </div>
                    </dl>

                    @if ($pegawai->pelamar?->no_ijazah)
                        <x-ui.sensitive-field
                            label="No. Ijazah Asal Onboarding (PII Sensitif — UU PDP)"
                            :masked="$pegawai->pelamar->maskedNoIjazah()"
                            :value="$pegawai->pelamar->no_ijazah"
                        />
                    @endif
                </section>

                <section class="flex flex-col gap-4 border border-line bg-card p-4">
                    <h3 class="text-base font-semibold">Riwayat Sertifikasi Pelatihan Terverifikasi (Lulus)</h3>

                    @if ($lulusSertifikat->isNotEmpty())
                        <div class="overflow-x-auto border border-line">
                            <table class="w-full border-collapse text-sm">
                                <caption class="sr-only">Daftar sertifikat lulus milik pegawai</caption>
                                <thead>
                                    <tr class="bg-subtle text-left">
                                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">No. Sertifikat</th>
                                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Sertifikasi &amp; Program</th>
                                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Tanggal</th>
                                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Berkas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($lulusSertifikat as $cert)
                                        <tr>
                                            <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $cert->no_sertifikat }}</td>
                                            <td class="border-b border-line px-3 py-2">
                                                <p class="font-medium">{{ $cert->nama_sertifikasi }}</p>
                                                <p class="text-xs text-ink-secondary">{{ $cert->pelatihan?->usulan_program_pelatihan ?? $cert->id_pelatihan }}</p>
                                            </td>
                                            <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $cert->tgl_sertifikat?->format('d/m/Y') ?? '—' }}</td>
                                            <td class="border-b border-line px-3 py-2">
                                                @if ($cert->file_sertifikat)
                                                    <a href="{{ route('psdm.sertifikat.download', $cert) }}" class="text-xs text-brand underline">
                                                        Unduh Berkas
                                                    </a>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <x-ui.state-feedback
                            variant="empty"
                            title="Belum ada sertifikasi tercatat"
                            description="Sertifikat muncul di sini setelah usulan pelatihan Di-ACC, Surat Tugas terbit, dan bukti diverifikasi Lulus."
                            :action-label="$isHr ? 'Buat Usulan Pelatihan' : null"
                            :action-href="$isHr ? route('psdm.pelatihan') : null"
                        />
                    @endif
                </section>

                @if ($isHr)
                    <section class="border border-line bg-card p-4">
                        <h3 class="text-base font-semibold">Mutasi &amp; Pembaruan Data Master Pegawai (HRD)</h3>

                        <form method="POST" action="{{ route('pegawai.update', ['nip' => $pegawai->nip]) }}" class="mt-4 grid gap-4 md:grid-cols-2" novalidate>
                            @csrf
                            @method('PATCH')

                            <x-ui.select-field
                                name="id_divisi"
                                label="Divisi Penempatan"
                                :options="$divisiOptions"
                                :selected="old('id_divisi', $pegawai->id_divisi)"
                                :error="$errors->first('id_divisi')"
                                required
                            />

                            <x-ui.select-field
                                name="kode_golongan"
                                label="Kode Golongan"
                                :options="$golonganOptions"
                                :selected="old('kode_golongan', $pegawai->kode_golongan)"
                                :error="$errors->first('kode_golongan')"
                                required
                            />

                            <x-ui.select-field
                                name="id_jabatan"
                                label="Jabatan Struktural (Opsional)"
                                :options="$jabatanOptions"
                                :selected="old('id_jabatan', $pegawai->id_jabatan)"
                                :error="$errors->first('id_jabatan')"
                                placeholder="— Non-Struktural —"
                            />

                            <x-ui.select-field
                                name="pendidikan"
                                label="Pendidikan Terakhir"
                                :options="['SMA/SMK' => 'SMA/SMK', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2']"
                                :selected="old('pendidikan', $pegawai->pendidikan)"
                                :error="$errors->first('pendidikan')"
                                required
                            />

                            <x-ui.select-field
                                name="status_pegawai"
                                label="Status Pegawai"
                                :options="['Aktif' => 'Aktif', 'Non-Aktif' => 'Non-Aktif']"
                                :selected="old('status_pegawai', $pegawai->status_pegawai)"
                                :error="$errors->first('status_pegawai')"
                                tooltip="Pegawai Non-Aktif otomatis dikecualikan dari usulan pelatihan baru (RB-01)."
                                required
                            />

                            <div class="flex items-end">
                                <x-ui.action-button type="submit">Simpan Mutasi Pegawai</x-ui.action-button>
                            </div>
                        </form>
                    </section>
                @endif
            </div>

            <x-ui.audit-timeline
                :events="$auditEvents->map(fn ($entry) => [
                    'at' => $entry->waktu->format('d/m/Y H:i'),
                    'actor' => $entry->oleh,
                    'description' => $entry->aksi.($entry->nilai_baru ? ' — '.$entry->nilai_baru : ''),
                    'locked' => $entry->aksi === 'PEGAWAI_MUTASI' || $entry->aksi === 'NIP_ISSUED',
                ])->all()"
            />
        </div>
    </div>
</x-layouts.app>

{{--
    SCR-ONB-03 — Kelola Informasi Oprec / Lowongan Kerja (Dok. 1, HRD).
    Menyertakan field Divisi dan Tanggal Tutup sesuai ERD v2 serta aksi Buka/Tutup lowongan.
--}}
<x-layouts.app
    title="Kelola Lowongan (Oprec)"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Onboarding', 'Kelola Lowongan (Oprec)']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.lowongan" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="1" />

        <h2 class="text-xl font-semibold">Kelola Informasi Oprec / Lowongan Kerja (HRD)</h2>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <section class="border border-line-strong bg-card p-6">
            <x-ui.company-kop
                document-title="FORM INPUT INFORMASI OPREC / LOWONGAN KERJA"
                subtitle="Dok. 1 — Formulir Pembukaan Lowongan Kerja PT ABC (FR-01 / FR-02)"
            />

            <h3 class="mt-4 text-base font-semibold">Buat &amp; Publikasikan Lowongan Baru (Dok. 1)</h3>

            <form method="POST" action="{{ route('onboarding.lowongan.store') }}" class="mt-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3" novalidate>
                @csrf

                <x-ui.select-field
                    name="id_divisi"
                    label="Divisi Penempatan"
                    :options="$divisiOptions"
                    :selected="old('id_divisi')"
                    :error="$errors->first('id_divisi')"
                    placeholder="— Pilih divisi —"
                    tooltip="Pilih satu dari 6 divisi resmi PT ABC."
                    required
                />

                <x-ui.text-input
                    name="posisi"
                    label="Posisi Jabatan"
                    maxlength="50"
                    :value="old('posisi')"
                    :error="$errors->first('posisi')"
                    hint="Maksimal 50 karakter (X(50))."
                    tooltip="Nama posisi yang ditayangkan di Portal Oprec publik."
                    required
                />

                <x-ui.select-field
                    name="kualifikasi_pendidikan"
                    label="Kualifikasi Pendidikan Minimal"
                    :options="['SMA/SMK' => 'SMA/SMK', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2']"
                    :selected="old('kualifikasi_pendidikan')"
                    :error="$errors->first('kualifikasi_pendidikan')"
                    placeholder="— Pilih kualifikasi —"
                    tooltip="Pelamar dengan pendidikan di bawah syarat ini otomatis disaring sistem (FR-04)."
                    required
                />

                <x-ui.text-input
                    name="tgl_buka_oprec"
                    label="Tanggal Buka Oprec"
                    type="date"
                    :value="old('tgl_buka_oprec', now()->toDateString())"
                    :error="$errors->first('tgl_buka_oprec')"
                    required
                />

                <x-ui.text-input
                    name="tgl_tutup_oprec"
                    label="Tanggal Tutup Oprec"
                    type="date"
                    :value="old('tgl_tutup_oprec', now()->addDays(14)->toDateString())"
                    :error="$errors->first('tgl_tutup_oprec')"
                    tooltip="Setelah tanggal ini terlewati, lowongan tidak tampil pada portal publik."
                    required
                />

                <div class="md:col-span-2 lg:col-span-3">
                    <x-ui.text-input
                        name="info_oprec"
                        label="Ringkasan Deskripsi &amp; Persyaratan Oprec"
                        type="textarea"
                        maxlength="3000"
                        :value="old('info_oprec')"
                        :error="$errors->first('info_oprec')"
                        tooltip="Tampil langsung pada portal lowongan kerja publik PT ABC."
                        required
                    />
                </div>

                <div>
                    <x-ui.action-button type="submit">Publikasikan Lowongan</x-ui.action-button>
                </div>
            </form>
        </section>

        <div class="overflow-x-auto border border-line bg-card">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Daftar lowongan kerja yang dikelola HRD</caption>
                <thead>
                    <tr class="bg-subtle text-left">
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Kode</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Posisi &amp; Divisi</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Pendidikan</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Periode Oprec</th>
                        <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Pelamar</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lowongan as $item)
                        <tr>
                            <td class="border-b border-line px-3 py-2 font-mono font-tabular">{{ $item->id_lowongan }}</td>
                            <td class="border-b border-line px-3 py-2">
                                <p class="font-medium">{{ $item->posisi }}</p>
                                <p class="text-xs text-ink-secondary">{{ $item->divisi?->nama_divisi ?? $item->id_divisi }}</p>
                            </td>
                            <td class="border-b border-line px-3 py-2">{{ $item->kualifikasi_pendidikan }}</td>
                            <td class="border-b border-line px-3 py-2 font-mono text-xs font-tabular">
                                {{ $item->tgl_buka_oprec->format('d/m/Y') }} – {{ $item->tgl_tutup_oprec->format('d/m/Y') }}
                            </td>
                            <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">{{ $item->pelamar_count }}</td>
                            <td class="border-b border-line px-3 py-2">
                                <x-ui.status-badge :status="$item->status_lowongan" />
                            </td>
                            <td class="border-b border-line px-3 py-2">
                                <form method="POST" action="{{ route('onboarding.lowongan.toggle-status', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <x-ui.action-button type="submit" size="sm" variant="secondary">
                                        {{ $item->status_lowongan === 'Buka' ? 'Tutup Lowongan' : 'Buka Lowongan' }}
                                    </x-ui.action-button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                Belum ada lowongan yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            <x-ui.action-button :href="route('oprec.index')" variant="secondary">
                Pratinjau Portal Oprec Publik
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

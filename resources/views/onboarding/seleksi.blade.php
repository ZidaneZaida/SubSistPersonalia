{{--
    SCR-ONB-04 — Daftar Pelamar, Seleksi Administrasi, Jadwal & Nilai Wawancara (FR-05).
    Tahap 1: HRD menetapkan Lulus/Gagal Administrasi & jadwal wawancara.
    Tahap 2: HRD mengisi nilai & kelulusan wawancara (hanya terbuka setelah Lulus Administrasi).
    Nilai otomatis terkunci setelah di-ACC Pimpinan (Guard U-04).
--}}
<x-layouts.app
    title="Pelamar & Penilaian Seleksi"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Onboarding', 'Seleksi Administrasi & Wawancara']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="onboarding.seleksi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="2" />

        <div>
            <h2 class="text-xl font-semibold">Seleksi Administrasi, Jadwal &amp; Nilai Wawancara</h2>
            <p class="mt-1 text-sm text-ink-secondary">
                Alur wajib: <strong>1. Verifikasi Administrasi</strong> &rarr; <strong>2. Jadwalkan &amp; Laksanakan Wawancara</strong> &rarr; <strong>3. Catat Nilai &amp; Nyatakan Lulus</strong> sebelum diajukan ke Pimpinan.
            </p>
        </div>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        @if ($errors->any())
            <x-ui.toast variant="danger" :message="$errors->first()" />
        @endif

        <form method="GET" action="{{ route('onboarding.seleksi') }}" class="flex flex-wrap items-end gap-3 border border-line bg-card p-4">
            <div class="min-w-64">
                <x-ui.select-field
                    name="lowongan"
                    id="filter-lowongan"
                    label="Filter Lowongan"
                    :options="$lowonganOptions"
                    :selected="$filterLowongan"
                    placeholder="Semua Lowongan"
                />
            </div>

            <x-ui.action-button type="submit" variant="secondary">Saring Pelamar</x-ui.action-button>
            <x-ui.action-button :href="route('onboarding.seleksi')" variant="ghost">Atur Ulang</x-ui.action-button>
        </form>

        <div class="overflow-x-auto border border-line bg-card">
            <table class="w-full border-collapse text-sm">
                <caption class="sr-only">Daftar pelamar beserta seleksi administrasi, jadwal wawancara, dan penilaian HRD</caption>
                <thead>
                    <tr class="bg-subtle text-left">
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">ID &amp; Pelamar</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Lowongan &amp; Berkas</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Status 3 Tahap</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Tahap 1: Administrasi &amp; Jadwal Wawancara</th>
                        <th scope="col" class="border-b border-line px-3 py-2 font-medium">Tahap 2: Nilai &amp; Hasil Wawancara</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelamar as $row)
                        @php
                            $passedAdmin = $row->passedAdministration();
                            $canEvaluateInterview = $row->canBeEvaluatedForInterview();
                        @endphp
                        <tr>
                            <td class="border-b border-line px-3 py-2 align-top">
                                <p class="font-mono text-xs text-ink-secondary">{{ $row->id_pelamar }}</p>
                                <p class="font-medium">{{ $row->nama_pelamar }}</p>
                                <p class="font-mono text-xs text-ink-secondary">Lamar: {{ $row->tgl_lamar->format('d/m/Y') }}</p>
                            </td>

                            <td class="border-b border-line px-3 py-2 align-top">
                                <p class="font-mono text-xs">{{ $row->id_lowongan }}</p>
                                <p class="text-xs">{{ $row->pendidikan_pelamar }}</p>
                                @if ($row->lowongan && ! $row->lowongan->meetsQualification($row->pendidikan_pelamar))
                                    <p class="text-xs text-danger-text">Di bawah syarat ({{ $row->lowongan->kualifikasi_pendidikan }})</p>
                                @endif
                                <div class="mt-1 flex flex-col gap-0.5 text-xs">
                                    @if ($row->file_cv)
                                        <a href="{{ route('onboarding.berkas.download', [$row, 'cv']) }}" class="text-brand underline">Unduh CV (PDF)</a>
                                    @endif
                                    @if ($row->berkas_lamaran && $row->berkas_lamaran !== '[DIHAPUS-RETENSI]')
                                        <a href="{{ route('onboarding.berkas.download', [$row, 'lamaran']) }}" class="text-brand underline">Unduh Lamaran (PDF)</a>
                                    @elseif ($row->berkas_lamaran === '[DIHAPUS-RETENSI]')
                                        <span class="text-ink-secondary">Dihapus (Retensi UU PDP)</span>
                                    @endif
                                </div>
                            </td>

                            <td class="border-b border-line px-3 py-2 align-top">
                                <div class="flex flex-col gap-1.5 text-xs">
                                    <div>
                                        <span class="text-ink-secondary">Adm:</span>
                                        <x-ui.status-badge :status="$row->status_administrasi" />
                                    </div>
                                    <div>
                                        <span class="text-ink-secondary">Wawancara:</span>
                                        <span class="font-mono font-semibold">{{ $row->status_wawancara }}</span>
                                        @if ($row->tgl_wawancara)
                                            <p class="font-mono text-[11px] text-ink-secondary">
                                                {{ $row->tgl_wawancara->format('d/m/Y H:i') }} ({{ $row->lokasi_wawancara }})
                                            </p>
                                        @endif
                                    </div>
                                    <div class="flex flex-wrap gap-1">
                                        <x-ui.status-badge :status="$row->status_seleksi" />
                                        <x-ui.status-badge :status="$row->status_acc_seleksi" />
                                    </div>
                                    @if ($row->catatan_acc_seleksi)
                                        <p class="max-w-52 text-xs text-danger-text">Catatan Pimpinan: {{ $row->catatan_acc_seleksi }}</p>
                                    @endif
                                </div>
                            </td>

                            <td class="border-b border-line px-3 py-2 align-top">
                                @if ($row->status_acc_seleksi === 'ACC')
                                    <p class="text-xs text-ink-secondary">
                                        Administrasi: <strong>{{ $row->status_administrasi }}</strong><br>
                                        Jadwal: <span class="font-mono">{{ $row->tgl_wawancara?->format('d/m/Y H:i') ?? '—' }}</span>
                                    </p>
                                @else
                                    <form method="POST" action="{{ route('onboarding.seleksi.administrasi', $row) }}" class="flex flex-col gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <select
                                            name="status_administrasi"
                                            aria-label="Keputusan administrasi {{ $row->nama_pelamar }}"
                                            class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                            required
                                        >
                                            <option value="Lulus" @selected($row->status_administrasi === 'Lulus')>Lulus Administrasi</option>
                                            <option value="Gagal" @selected($row->status_administrasi === 'Gagal')>Tidak Lolos Administrasi</option>
                                        </select>

                                        <input
                                            type="datetime-local"
                                            name="tgl_wawancara"
                                            value="{{ old('tgl_wawancara', $row->tgl_wawancara?->format('Y-m-d\TH:i') ?? now()->addDays(3)->setTime(10, 0)->format('Y-m-d\TH:i')) }}"
                                            aria-label="Jadwal wawancara {{ $row->nama_pelamar }}"
                                            class="min-h-9 border border-line-strong bg-card px-2 font-mono text-xs"
                                        >

                                        <input
                                            type="text"
                                            name="lokasi_wawancara"
                                            maxlength="150"
                                            value="{{ old('lokasi_wawancara', $row->lokasi_wawancara ?? 'Ruang Rapat HRD Lt. 2') }}"
                                            placeholder="Ruang / tautan wawancara"
                                            aria-label="Lokasi wawancara {{ $row->nama_pelamar }}"
                                            class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                        >

                                        <x-ui.action-button type="submit" size="sm" variant="secondary">
                                            Simpan Administrasi &amp; Jadwal
                                        </x-ui.action-button>
                                    </form>
                                @endif
                            </td>

                            <td class="border-b border-line px-3 py-2 align-top">
                                @if ($row->status_acc_seleksi === 'ACC')
                                    <p class="font-mono font-semibold">{{ $row->nilai_tes_wawancara ?? '—' }} (Terkunci U-04)</p>
                                    @if ($row->catatan_wawancara)
                                        <p class="mt-1 text-xs text-ink-secondary">{{ $row->catatan_wawancara }}</p>
                                    @endif
                                @elseif (! $canEvaluateInterview)
                                    <div class="border border-line bg-subtle p-2 text-xs text-ink-secondary">
                                        @if ($row->status_administrasi === 'Gagal')
                                            Tidak lolos tahap administrasi; tidak mengikuti wawancara.
                                        @elseif (! $passedAdmin)
                                            Terkunci: Selesaikan <strong>Tahap 1 (Lulus Administrasi + Jadwal Wawancara)</strong> terlebih dahulu.
                                        @else
                                            Jadwal wawancara belum diisi pada Tahap 1.
                                        @endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('onboarding.seleksi.nilai', $row) }}" class="flex flex-col gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <div class="flex flex-wrap items-center gap-2">
                                            <input
                                                type="number"
                                                name="nilai_tes_wawancara"
                                                min="0"
                                                max="100"
                                                step="0.01"
                                                value="{{ old('nilai_tes_wawancara', $row->nilai_tes_wawancara) }}"
                                                aria-label="Nilai tes dan wawancara {{ $row->nama_pelamar }}"
                                                placeholder="Nilai 0-100"
                                                class="min-h-9 w-24 border border-line-strong bg-card px-2 font-mono text-xs"
                                                required
                                            >

                                            <select
                                                name="status_seleksi"
                                                aria-label="Status seleksi {{ $row->nama_pelamar }}"
                                                class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                                required
                                            >
                                                <option value="Proses" @selected($row->status_seleksi === 'Proses')>Proses</option>
                                                <option value="Lulus" @selected($row->status_seleksi === 'Lulus')>Lulus</option>
                                                <option value="Gagal" @selected($row->status_seleksi === 'Gagal')>Gagal</option>
                                            </select>
                                        </div>

                                        <input
                                            type="text"
                                            name="catatan_wawancara"
                                            maxlength="1000"
                                            value="{{ old('catatan_wawancara', $row->catatan_wawancara) }}"
                                            placeholder="Catatan hasil wawancara (opsional)"
                                            aria-label="Catatan hasil wawancara {{ $row->nama_pelamar }}"
                                            class="min-h-9 border border-line-strong bg-card px-2 text-xs"
                                        >

                                        <x-ui.action-button type="submit" size="sm" variant="secondary">
                                            Simpan Nilai &amp; Hasil Wawancara
                                        </x-ui.action-button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                Belum ada pelamar pada filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="flex flex-wrap gap-3">
            <x-ui.action-button :href="route('onboarding.laporan-seleksi')">
                Buka Laporan &amp; ACC Seleksi
            </x-ui.action-button>
        </div>
    </div>
</x-layouts.app>

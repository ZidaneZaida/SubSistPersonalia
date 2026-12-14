{{--
    SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & Matriks Skala Golongan 1 Bulan.
    Menyediakan CRUD referensi bagi HRD; baca-saja bagi Pimpinan.
--}}
<x-layouts.app
    title="SK Jabatan & Golongan"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Kompensasi', 'Referensi SK Jabatan & Golongan']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.referensi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="1" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Referensi SK Jabatan (Dok. 10) &amp; Skala Golongan</h2>

            @if (! $isHr)
                <x-ui.status-badge status="Terkunci" />
            @endif
        </div>

        @if (session('status'))
            <x-ui.toast variant="info" :message="session('status')" />
        @endif

        <div class="border border-line-strong bg-card p-6">
            <x-ui.company-kop
                document-title="DAFTAR REFERENSI SK JABATAN & SKALA GOLONGAN"
                subtitle="Dok. 10 — Acuan Gaji Pokok per Golongan & Tunjangan Jabatan per Divisi (1 Bulan)"
            />
        </div>

        <p class="text-sm text-ink-secondary">
            Pendidikan menentukan golongan awal (<strong>SMA/SMK = 1A</strong>, <strong>D3 = 2A</strong>, <strong>S1 = 3A</strong>, <strong>S2 = 4A</strong>) dan setiap
            <strong>1 tahun masa kerja</strong> menaikkan golongan <strong>1 tingkat</strong> berurutan hingga <strong>4D</strong>; tunjangan jabatan mengikuti <strong>SK Jabatan</strong> per divisi (0 untuk non-struktural).
        </p>

        <section class="flex flex-col gap-3">
            <h3 class="text-base font-semibold">1. Matriks Skala Golongan &amp; Gaji Pokok (1 Bulan)</h3>

            <div class="overflow-x-auto border border-line bg-card">
                <table class="w-full border-collapse text-sm">
                    <caption class="sr-only">Matriks skala gaji pokok per kode golongan dan pendidikan awal</caption>
                    <thead>
                        <tr class="bg-subtle text-left">
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Kode Gol.</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Pendidikan Awal</th>
                            <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Gaji Pokok / Bln (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skala as $row)
                            <tr>
                                <td class="border-b border-line px-3 py-2 font-mono">{{ $row->kode_golongan }}</td>
                                <td class="border-b border-line px-3 py-2">{{ $row->pendidikan_acuan }}</td>
                                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">{{ number_format((float) $row->gaji_pokok_golongan, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($isHr)
                <form method="POST" action="{{ route('kompensasi.referensi.golongan.store') }}" class="grid gap-3 border border-line bg-card p-4 md:grid-cols-2 lg:grid-cols-4" novalidate>
                    @csrf
                    <x-ui.text-input
                        name="kode_golongan"
                        label="Kode Gol."
                        maxlength="5"
                        :value="old('kode_golongan')"
                        :error="$errors->first('kode_golongan')"
                        tooltip="Kode tingkat golongan resmi (1A sampai 4D)."
                        mono
                        required
                    />
                    <x-ui.select-field
                        name="pendidikan_acuan"
                        label="Pendidikan Awal"
                        :options="['SMA/SMK' => 'SMA/SMK', 'D3' => 'D3', 'S1' => 'S1', 'S2' => 'S2']"
                        :selected="old('pendidikan_acuan')"
                        :error="$errors->first('pendidikan_acuan')"
                        required
                    />
                    <x-ui.text-input
                        name="gaji_pokok_golongan"
                        label="Gaji Pokok / Bln"
                        type="number"
                        step="1000"
                        :value="old('gaji_pokok_golongan')"
                        :error="$errors->first('gaji_pokok_golongan')"
                        mono
                        required
                    />
                    <div class="flex items-end">
                        <x-ui.action-button type="submit" variant="secondary">Simpan Skala Golongan</x-ui.action-button>
                    </div>
                </form>
            @endif
        </section>

        <section class="flex flex-col gap-3">
            <h3 class="text-base font-semibold">2. Referensi SK Jabatan &amp; Tunjangan Jabatan (Dok. 10)</h3>

            <div class="overflow-x-auto border border-line bg-card">
                <table class="w-full border-collapse text-sm">
                    <caption class="sr-only">Daftar SK Jabatan, divisi, dan tunjangan bulanan</caption>
                    <thead>
                        <tr class="bg-subtle text-left">
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">ID Jabatan</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Divisi</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">No. SK Jabatan</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Nama Jabatan</th>
                            <th scope="col" class="border-b border-line px-3 py-2 text-right font-medium">Tunjangan / Bln (Rp)</th>
                            <th scope="col" class="border-b border-line px-3 py-2 font-medium">Berlaku</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jabatan as $row)
                            <tr>
                                <td class="border-b border-line px-3 py-2 font-mono">{{ $row->id_jabatan }}</td>
                                <td class="border-b border-line px-3 py-2">{{ $row->divisi?->nama_divisi ?? $row->id_divisi }}</td>
                                <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $row->no_sk_jabatan }}</td>
                                <td class="border-b border-line px-3 py-2 font-medium">{{ $row->nama_jabatan }}</td>
                                <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">{{ number_format((float) $row->nominal_tunjangan_jabatan, 0, ',', '.') }}</td>
                                <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $row->tgl_berlaku->format('d/m/Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($isHr)
                <form method="POST" action="{{ route('kompensasi.referensi.jabatan.store') }}" class="grid gap-3 border border-line bg-card p-4 md:grid-cols-3 lg:grid-cols-7" novalidate>
                    @csrf
                    <x-ui.text-input name="id_jabatan" label="ID Jabatan" maxlength="10" :value="old('id_jabatan')" :error="$errors->first('id_jabatan')" mono required />
                    <x-ui.select-field name="id_divisi" label="Divisi" :options="$divisiOptions" :selected="old('id_divisi')" :error="$errors->first('id_divisi')" required />
                    <x-ui.text-input name="no_sk_jabatan" label="No. SK Jabatan" maxlength="30" :value="old('no_sk_jabatan')" :error="$errors->first('no_sk_jabatan')" mono required />
                    <x-ui.text-input name="nama_jabatan" label="Nama Jabatan" maxlength="50" :value="old('nama_jabatan')" :error="$errors->first('nama_jabatan')" required />
                    <x-ui.text-input name="nominal_tunjangan_jabatan" label="Tunjangan / Bln" type="number" step="1000" :value="old('nominal_tunjangan_jabatan')" :error="$errors->first('nominal_tunjangan_jabatan')" mono required />
                    <x-ui.text-input name="tgl_berlaku" label="Tgl Berlaku" type="date" :value="old('tgl_berlaku', now()->toDateString())" :error="$errors->first('tgl_berlaku')" required />
                    <div class="flex items-end">
                        <x-ui.action-button type="submit" variant="secondary">Simpan SK Jabatan</x-ui.action-button>
                    </div>
                </form>
            @endif
        </section>

        @if ($isHr)
            <div>
                <x-ui.action-button :href="route('kompensasi.gaji-pokok')">
                    Lanjut ke Proses Gaji Pokok Bulanan
                </x-ui.action-button>
            </div>
        @endif
    </div>
</x-layouts.app>

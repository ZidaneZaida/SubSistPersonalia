{{--
    SCR-KOM-01 — Referensi SK Jabatan (Dok. 10) & Skala Golongan.
    Menampilkan matriks Gaji Pokok (Pendidikan x Masa Kerja), referensi
    Tunjangan Jabatan per Tingkatan Jabatan, serta simulator interaktif.
--}}
<x-layouts.app
    title="SK Jabatan & Golongan"
    :role="$role"
    :role-label="$roleLabel"
    :mfa-verified="true"
    :breadcrumb="['Beranda', 'Modul Kompensasi', 'Referensi SK Jabatan & Golongan']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="kompensasi.referensi" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.step-bar :steps="$tahapan" :current="1" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Referensi SK Jabatan (Dok. 10) &amp; Matriks Golongan</h2>

            @if ($role !== 'hr_staff')
                <x-ui.status-badge status="Terkunci" />
            @endif
        </div>

        <p class="text-sm text-ink-secondary">
            Gaji pokok diturunkan otomatis dari kombinasi <strong>Pendidikan</strong> dan <strong>Lama Masa Kerja</strong>,
            sedangkan tunjangan jabatan mengikuti <strong>Tingkatan Jabatan</strong> pada SK Jabatan resmi.
        </p>

        <section class="flex flex-col gap-3">
            <h3 class="text-base font-semibold">1. Matriks Golongan &amp; Gaji Pokok (Pendidikan × Lama Masa Kerja)</h3>

            <x-ui.ledger-table
                caption="Matriks skala gaji pokok per pendidikan dan lama masa kerja"
                :summary="'Total '.count($skala).' golongan aktif • Nominal [CONTOH FIKTIF] (standar industri sementara sebelum KNF-02 disahkan).'"
                :columns="[
                    'pendidikan' => ['label' => 'Pendidikan'],
                    'rentang_masa_kerja' => ['label' => 'Lama Masa Kerja'],
                    'kode' => ['label' => 'Kode Gol.', 'mono' => true],
                    'gaji_pokok' => ['label' => 'Gaji Pokok / Bln (Rp)', 'align' => 'right', 'mono' => true],
                    'gaji_pokok_3bln' => ['label' => 'Akumulasi 3 Bln (Rp)', 'align' => 'right', 'mono' => true],
                    'status' => ['label' => 'Status'],
                ]"
                :rows="collect($skala)->map(fn ($row) => [
                    'pendidikan' => $row['pendidikan'],
                    'rentang_masa_kerja' => $row['rentang_masa_kerja'],
                    'kode' => $row['kode'],
                    'gaji_pokok' => number_format($row['gaji_pokok'], 0, ',', '.'),
                    'gaji_pokok_3bln' => number_format($row['gaji_pokok_3bln'], 0, ',', '.'),
                    'status' => $row['status'],
                ])->all()"
            />
        </section>

        <section class="flex flex-col gap-3">
            <h3 class="text-base font-semibold">2. Referensi SK Jabatan &amp; Tunjangan per Tingkatan Jabatan (Dok. 10)</h3>

            <x-ui.ledger-table
                caption="Daftar SK Jabatan, tingkatan jabatan, dan nominal tunjangan"
                :summary="'Total '.count($jabatan).' SK Jabatan aktif (Tingkat 1–4) • Nominal [CONTOH FIKTIF].'"
                :columns="[
                    'no_sk' => ['label' => 'No. SK Jabatan', 'mono' => true],
                    'jabatan' => ['label' => 'Nama Jabatan'],
                    'tingkatan' => ['label' => 'Tingkatan Jabatan'],
                    'tunjangan_bln' => ['label' => 'Tunjangan / Bln (Rp)', 'align' => 'right', 'mono' => true],
                    'tunjangan_3bln' => ['label' => 'Tunjangan 3 Bln (Rp)', 'align' => 'right', 'mono' => true],
                    'status' => ['label' => 'Status'],
                ]"
                :rows="collect($jabatan)->map(fn ($row) => [
                    'no_sk' => $row['no_sk'],
                    'jabatan' => $row['jabatan'],
                    'tingkatan' => $row['tingkatan'],
                    'tunjangan_bln' => number_format($row['tunjangan_bln'], 0, ',', '.'),
                    'tunjangan_3bln' => number_format($row['tunjangan_3bln'], 0, ',', '.'),
                    'status' => $row['status'],
                ])->all()"
            />
        </section>

        <section
            class="flex flex-col gap-4 border border-line bg-card p-4"
            data-compensation-simulator
            data-golongan-matrix="{{ json_encode($skala, JSON_THROW_ON_ERROR) }}"
            data-jabatan-matrix="{{ json_encode($jabatan, JSON_THROW_ON_ERROR) }}"
        >
            <div>
                <h3 class="text-base font-semibold">Simulasi Perhitungan Gaji Pokok &amp; Tunjangan Jabatan</h3>
                <p class="text-xs text-ink-secondary">
                    Ubah pendidikan, lama masa kerja, dan jabatan untuk menguji hasil penetapan golongan serta total 3 bulan secara langsung [CONTOH FIKTIF].
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-3">
                <div class="flex flex-col gap-1.5">
                    <label for="sim-pendidikan" class="text-sm font-medium">Pendidikan Terakhir</label>
                    <select id="sim-pendidikan" data-sim-pendidikan class="min-h-11 border border-line bg-card px-3 text-sm">
                        <option value="SMA/SMK">SMA/SMK</option>
                        <option value="D3">D3</option>
                        <option value="S1" selected>S1</option>
                        <option value="S2">S2</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sim-masa-kerja" class="text-sm font-medium">Lama Masa Kerja (Tahun)</label>
                    <input
                        id="sim-masa-kerja"
                        data-sim-masa-kerja
                        type="number"
                        min="0"
                        max="40"
                        value="4"
                        class="min-h-11 border border-line bg-card px-3 font-mono font-tabular text-sm"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="sim-jabatan" class="text-sm font-medium">Jabatan &amp; Tingkatan</label>
                    <select id="sim-jabatan" data-sim-jabatan class="min-h-11 border border-line bg-card px-3 text-sm">
                        @foreach ($jabatan as $item)
                            <option value="{{ $item['jabatan'] }}" @selected($item['jabatan'] === 'Koordinator Operasional')>
                                {{ $item['jabatan'] }} ({{ $item['tingkatan'] }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <dl class="grid gap-3 border-t border-line pt-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <dt class="text-xs text-ink-secondary">Golongan Terpilih</dt>
                    <dd class="font-mono font-semibold" data-sim-out="golongan">3B (3–5 tahun)</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Gaji Pokok / Bln → 3 Bln</dt>
                    <dd class="font-mono font-tabular">
                        <span data-sim-out="gaji_pokok_bln">Rp5.400.000</span> →
                        <span class="font-semibold" data-sim-out="gaji_pokok_3bln">Rp16.200.000</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Tingkatan &amp; Tunjangan 3 Bln</dt>
                    <dd class="font-mono font-tabular">
                        <span data-sim-out="tingkatan">Tingkat 2 — Supervisor / Koordinator</span>
                        (<span data-sim-out="no_sk">SK/JBT/2026/003</span>) •
                        <span data-sim-out="tunjangan_bln">Rp1.250.000</span>/bln →
                        <span class="font-semibold" data-sim-out="tunjangan_3bln">Rp3.750.000</span>
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-secondary">Estimasi Total 3 Bulan</dt>
                    <dd class="font-mono font-tabular text-base font-semibold text-brand" data-sim-out="total_3bln">
                        Rp19.950.000
                    </dd>
                </div>
            </dl>
        </section>

        @if ($role === 'hr_staff')
            <div class="flex flex-wrap gap-3">
                <x-ui.sensitive-dialog
                    id="dlg-sk-jabatan"
                    title="Tambah SK Jabatan Baru?"
                    description="SK Jabatan dan Tingkatan Jabatan menjadi rujukan perhitungan tunjangan. Verifikasi nomor dan kode jabatan sebelum disimpan."
                    confirm-label="Simpan SK Jabatan"
                    trigger-label="Tambah SK Jabatan Baru"
                />

                <x-ui.action-button :href="route('kompensasi.gaji-pokok')" variant="secondary">
                    Lanjut ke Proses Gaji Pokok
                </x-ui.action-button>
            </div>
        @endif
    </div>
</x-layouts.app>

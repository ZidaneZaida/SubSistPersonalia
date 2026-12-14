{{--
    SCR-EMP-01 — Daftar & Laporan Buku Induk Pegawai (Dok. 6).
    Disajikan dalam bingkai dokumen resmi PT ABC, mendukung paginasi server tanpa batas 200 baris,
    masa kerja dihitung runtime (RB-05), serta bebas kolom kompensasi (Guard U-25).
--}}
<x-layouts.app
    title="Buku Induk Pegawai"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Pegawai & PSDM', 'Buku Induk Pegawai']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="pegawai.buku-induk" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <div class="flex flex-wrap items-start justify-between gap-4 print:hidden">
            <div>
                <h2 class="text-xl font-semibold">
                    Daftar Buku Induk Pegawai ({{ $aktifCount }} Pegawai Aktif)
                </h2>
                <p class="mt-1 text-xs text-ink-secondary">
                    Menampilkan {{ $rows->total() }} pegawai sesuai filter ({{ $perPage }} / halaman).
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <x-ui.action-button :href="route('pegawai.buku-induk.pdf', array_filter($filters))" variant="secondary">
                    Unduh PDF Buku Induk (Dok. 6)
                </x-ui.action-button>

                <button
                    type="button"
                    data-print-trigger
                    class="inline-flex min-h-11 items-center justify-center border border-line bg-card px-4 text-sm font-medium text-ink-primary hover:bg-subtle"
                >
                    Cetak Halaman
                </button>
            </div>
        </div>

        <form method="GET" action="{{ route('pegawai.buku-induk') }}" class="flex flex-wrap items-end gap-3 border border-line bg-card p-4 print:hidden">
            <div class="min-w-48 flex-1">
                <x-ui.text-input
                    name="q"
                    id="filter-q"
                    label="Cari NIP atau Nama"
                    maxlength="100"
                    :value="$filters['q']"
                />
            </div>

            <div class="min-w-48">
                <x-ui.select-field
                    name="divisi"
                    id="filter-divisi"
                    label="Divisi"
                    :options="$divisiOptions"
                    :selected="$filters['divisi']"
                    placeholder="Semua Divisi"
                />
            </div>

            <div class="min-w-36">
                <x-ui.select-field
                    name="golongan"
                    id="filter-golongan"
                    label="Golongan"
                    :options="$golonganOptions"
                    :selected="$filters['golongan']"
                    placeholder="Semua Gol."
                />
            </div>

            <div class="min-w-36">
                <x-ui.select-field
                    name="status"
                    id="filter-status"
                    label="Status"
                    :options="['Aktif' => 'Aktif', 'Non-Aktif' => 'Non-Aktif']"
                    :selected="$filters['status']"
                    placeholder="Semua Status"
                />
            </div>

            <div class="min-w-28">
                <x-ui.select-field
                    name="per_page"
                    id="filter-per-page"
                    label="Per Halaman"
                    :options="['25' => '25', '50' => '50', '100' => '100', '200' => '200']"
                    :selected="(string) $perPage"
                    placeholder="50"
                />
            </div>

            <div class="flex gap-2">
                <x-ui.action-button type="submit" variant="secondary">Terapkan Filter</x-ui.action-button>
                <x-ui.action-button :href="route('pegawai.buku-induk')" variant="ghost">Atur Ulang</x-ui.action-button>
            </div>
        </form>

        <x-ui.doc-frame
            title="Laporan Buku Induk Pegawai"
            rangkap="DOKUMEN DIGITAL RESMI — DOK. 6"
            signature-mode="two-col"
            right-heading="Diketahui oleh,"
            approver-name="Pimpinan PT ABC"
            approver-label="Pimpinan"
            :approver-signed="true"
            approver-status-label="DIKETAHUI SECARA ELEKTRONIK"
            :disusun-pada="now()->format('d/m/Y H:i')"
            :disahkan-pada="now()->format('d/m/Y')"
            :metadata="[
                'Filter Divisi' => $filterDivisiLabel,
                'Hal' => $rows->currentPage().' dari '.$rows->lastPage(),
                'Filter Status' => $filterStatusLabel,
                'Dicetak' => now()->format('d/m/Y H:i'),
                'Filter Golongan' => $filterGolonganLabel,
                'Jumlah Pegawai' => $rows->total().' orang ('.$aktifCount.' aktif)',
            ]"
            :total-label="'Total Pegawai Sesuai Filter'"
            :total="$rows->total().' orang'"
            footnote="* Masa kerja dihitung dinamis dari Tanggal Masuk Kerja (RB-05). Data nominal kompensasi tidak ditampilkan pada dokumen ini (Guard U-25)."
        >
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-xs">
                    <caption class="sr-only">Daftar pegawai pada Laporan Buku Induk Pegawai PT ABC</caption>
                    <thead>
                        <tr class="bg-subtle text-left">
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">No</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">NIP</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Nama Pegawai</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Divisi</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Pend.</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Tgl Masuk</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">MK (th)</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Gol.</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Jabatan</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium">Status</th>
                            <th scope="col" class="border-b border-line px-2 py-2 font-medium print:hidden">Profil</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $row)
                            <tr>
                                <td class="border-b border-line px-2 py-2 font-mono font-tabular">{{ ($rows->firstItem() ?? 1) + $loop->index }}</td>
                                <td class="border-b border-line px-2 py-2 font-mono font-tabular">{{ $row->nip }}</td>
                                <td class="border-b border-line px-2 py-2 font-medium">{{ $row->nama_pegawai }}</td>
                                <td class="border-b border-line px-2 py-2">{{ $row->divisi?->nama_divisi ?? $row->id_divisi }}</td>
                                <td class="border-b border-line px-2 py-2">{{ $row->pendidikan }}</td>
                                <td class="border-b border-line px-2 py-2 font-mono">{{ $row->tgl_masuk_kerja->format('d/m/Y') }}</td>
                                <td class="border-b border-line px-2 py-2 font-mono font-tabular">{{ $row->masaKerjaTahun() }} tahun</td>
                                <td class="border-b border-line px-2 py-2 font-mono">{{ $row->kode_golongan }}</td>
                                <td class="border-b border-line px-2 py-2">{{ $row->jabatan?->nama_jabatan ?? 'Non-Struktural' }}</td>
                                <td class="border-b border-line px-2 py-2">
                                    <x-ui.status-badge :status="$row->status_pegawai === 'Aktif' ? 'Aktif' : 'Nonaktif'" />
                                </td>
                                <td class="border-b border-line px-2 py-2 print:hidden">
                                    <a href="{{ route('pegawai.profil', ['nip' => $row->nip]) }}" class="text-brand underline underline-offset-2">
                                        Lihat Profil
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="border-b border-line px-2 py-6 text-center text-ink-secondary">
                                    Tidak ada pegawai pada Buku Induk yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4 flex flex-wrap gap-3 border-t border-line pt-3 print:hidden">
                <x-ui.action-button :href="route('pegawai.buku-induk.pdf', array_filter($filters))" size="sm" variant="secondary">
                    Unduh PDF Buku Induk (Dok. 6)
                </x-ui.action-button>
            </div>
        </x-ui.doc-frame>

        @if ($rows->hasPages())
            <div class="print:hidden">
                {{ $rows->links() }}
            </div>
        @endif
    </div>
</x-layouts.app>

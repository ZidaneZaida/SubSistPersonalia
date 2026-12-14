{{--
    SCR-GOV-01 — Log Audit & Jejak Akses Sensitif (append-only / immutable).
    Log tidak menampilkan nilai PII mentah, hanya jenis peristiwa dan ID sasaran.
--}}
<x-layouts.app
    title="Log Audit & Akses Sensitif"
    :role="$role"
    :role-label="$roleLabel"
    :breadcrumb="['Beranda', 'Keamanan & Audit', 'Log Audit & Jejak Akses Sensitif']"
>
    <x-slot:sidebar>
        <x-ui.sidebar-nav :role="$role" active="governance.audit-log" />
    </x-slot:sidebar>

    <div class="flex flex-col gap-6">
        <x-ui.document-lock-banner
            variant="approved-locked"
            title="Log Audit Baca-Saja (Immutable)"
            description="Mencatat autentikasi, pengelolaan akun, proses seleksi, penerbitan SK/NIP, dan ekspor audit — tanpa menyimpan PII mentah."
        />

        <h2 class="text-xl font-semibold">Log Audit &amp; Jejak Akses PII (Append-Only / Immutable)</h2>

        <form method="GET" action="{{ route('governance.audit-log') }}" class="flex flex-wrap items-end gap-3 border border-line bg-card p-4">
            <div class="min-w-44">
                <x-ui.select-field
                    name="tabel"
                    id="filter-tabel"
                    label="Tabel Terdampak"
                    :options="$tableOptions"
                    :selected="$filters['tabel']"
                    placeholder="Semua Tabel"
                />
            </div>

            <div class="min-w-44">
                <x-ui.select-field
                    name="aksi"
                    id="filter-aksi"
                    label="Jenis Aksi"
                    :options="$actionOptions"
                    :selected="$filters['aksi']"
                    placeholder="Semua Aksi"
                />
            </div>

            <div class="min-w-40">
                <x-ui.text-input
                    name="dari"
                    id="filter-dari"
                    label="Dari Tanggal"
                    type="date"
                    :value="$filters['dari']"
                />
            </div>

            <div class="min-w-40">
                <x-ui.text-input
                    name="sampai"
                    id="filter-sampai"
                    label="Sampai Tanggal"
                    type="date"
                    :value="$filters['sampai']"
                />
            </div>

            <div class="flex flex-wrap gap-2">
                <x-ui.action-button type="submit" variant="secondary">Saring Log Audit</x-ui.action-button>
                <x-ui.action-button :href="route('governance.audit-log')" variant="ghost">Atur Ulang</x-ui.action-button>
                <x-ui.action-button :href="route('governance.audit-log.export', array_filter($filters))" variant="primary">
                    Ekspor Log CSV (Tercatat)
                </x-ui.action-button>
            </div>
        </form>

        <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_22rem]">
            <div class="flex flex-col gap-3">
                <div class="overflow-x-auto border border-line bg-card">
                    <table class="w-full border-collapse text-sm">
                        <caption class="sr-only">Peristiwa audit terbaru dari tabel audit_perubahan</caption>
                        <thead>
                            <tr class="bg-subtle text-left">
                                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Waktu</th>
                                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Oleh</th>
                                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Aksi</th>
                                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Tabel / ID</th>
                                <th scope="col" class="border-b border-line px-3 py-2 font-medium">Ringkasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $entry)
                                <tr>
                                    <td class="border-b border-line px-3 py-2 font-mono text-xs font-tabular">
                                        {{ $entry->waktu->format('d/m/Y H:i:s') }}
                                    </td>
                                    <td class="border-b border-line px-3 py-2">{{ $entry->oleh }}</td>
                                    <td class="border-b border-line px-3 py-2 font-mono text-xs">{{ $entry->aksi }}</td>
                                    <td class="border-b border-line px-3 py-2 font-mono text-xs">
                                        {{ $entry->tabel_terdampak }}#{{ $entry->id_baris }}
                                    </td>
                                    <td class="border-b border-line px-3 py-2 text-xs text-ink-secondary">
                                        @if ($entry->nilai_lama || $entry->nilai_baru)
                                            {{ $entry->nilai_lama ? $entry->nilai_lama.' -> ' : '' }}{{ $entry->nilai_baru }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                                        Belum ada peristiwa audit yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div>
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

            <div class="flex flex-col gap-4">
                <x-ui.audit-timeline
                    :events="$logs->take(5)->map(fn ($entry) => [
                        'at' => $entry->waktu->format('d/m/Y H:i'),
                        'actor' => $entry->oleh,
                        'description' => $entry->aksi.' — '.$entry->tabel_terdampak.'#'.$entry->id_baris,
                        'locked' => str_contains($entry->aksi, 'ACC') || str_contains($entry->aksi, 'SK_'),
                    ])->all()"
                />
            </div>
        </div>

        <p class="text-xs text-ink-secondary">
            Log audit tidak menyediakan operasi ubah atau hapus (UU PDP No. 27 Tahun 2022 &amp; OWASP ASVS 5.0 L2).
        </p>
    </div>
</x-layouts.app>

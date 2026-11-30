{{--
    CMP-05 DataLedgerTable — tabel data baku (DESIGN.md Bagian 8).
    Varian `directory`: daftar orang/berkas; `queue`: antrean kerja.
    Kepala tabel memakai `bg-subtle`, sel 14px, angka rata kanan dengan tabular numerals.
    Kolom aksi menyediakan satu tautan spesifik per baris (bukan aksi massal tanpa konfirmasi).
--}}
@props([
    'columns' => [],
    'rows' => [],
    'caption' => null,
    'emptyMessage' => 'Belum ada data pada tabel ini.',
    'summary' => null,
])

<div class="overflow-x-auto border border-line bg-card">
    <table class="w-full border-collapse text-sm">
        @if ($caption)
            <caption class="sr-only">{{ $caption }}</caption>
        @endif

        <thead>
            <tr class="bg-subtle text-left">
                @foreach ($columns as $column)
                    <th
                        scope="col"
                        class="border-b border-line px-3 py-2 font-medium {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : '' }}"
                    >
                        {{ $column['label'] }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($columns as $key => $column)
                        <td class="border-b border-line px-3 py-2 align-top {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : '' }} {{ ($column['mono'] ?? false) ? 'font-mono font-tabular' : '' }}">
                            {{ data_get($row, $key) }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                        {{ $emptyMessage }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if ($summary)
        <p class="border-t border-line bg-subtle px-3 py-2 text-xs text-ink-secondary">{{ $summary }}</p>
    @endif
</div>

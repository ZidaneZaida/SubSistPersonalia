{{--
    CMP-23 DataLedgerTable · varian financial — dokumen rekap 3 bulan.
    Nominal rata kanan, IBM Plex Mono + tabular numerals, total di kaki tabel.
    Seluruh angka wajib bertanda [CONTOH FIKTIF] sampai KNF-02 disahkan.
--}}
@props([
    'columns' => [],
    'rows' => [],
    'caption' => null,
    'totalLabel' => 'Total',
    'total' => null,
])

<div class="overflow-x-auto border border-line bg-card">
    <table class="w-full min-w-[64rem] border-collapse text-sm">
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
                        @if (($column['type'] ?? 'text') === 'currency')
                            <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">
                                {{ number_format((int) data_get($row, $key), 0, ',', '.') }}
                            </td>
                        @else
                            <td class="border-b border-line px-3 py-2 {{ ($column['align'] ?? 'left') === 'right' ? 'text-right' : '' }} {{ ($column['mono'] ?? false) ? 'font-mono font-tabular' : '' }}">
                                {{ data_get($row, $key) }}
                            </td>
                        @endif
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="border-b border-line px-3 py-6 text-center text-ink-secondary">
                        Belum ada baris pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>

        @if ($total !== null)
            <tfoot>
                <tr class="bg-subtle font-semibold">
                    <td colspan="{{ count($columns) - 1 }}" class="border-b border-line px-3 py-2">
                        {{ $totalLabel }} <span class="text-xs font-normal text-ink-secondary">[CONTOH FIKTIF]</span>
                    </td>
                    <td class="border-b border-line px-3 py-2 text-right font-mono font-tabular">
                        {{ number_format((int) $total, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        @endif
    </table>
</div>

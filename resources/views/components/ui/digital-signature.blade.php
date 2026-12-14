{{--
    Stempel Tanda Tangan Elektronik Resmi PT ABC (Opsi 1) untuk bingkai dokumen layar.
    Menampilkan cap pengesahan elektronik ketika aksi telah dilakukan, atau kotak
    status menunggu bila pihak terkait belum menyetujui/menerima.
--}}
@props([
    'signed' => false,
    'signer' => null,
    'role' => null,
    'signedAt' => null,
    'statusLabel' => 'SAH SECARA ELEKTRONIK',
    'pendingLabel' => 'Menunggu Pengesahan',
    'align' => 'left',
])

<div @class(['my-2', 'sm:ml-auto' => $align === 'right'])>
    @if ($signed)
        <div class="max-w-xs rounded-xs border border-dashed border-brand bg-brand-subtle px-3 py-2 text-left">
            <div class="flex items-center gap-1.5 font-mono text-[10px] font-bold tracking-wider text-brand uppercase">
                <svg class="size-3 shrink-0" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 8.5L6.5 11.5L12.5 4.5" />
                </svg>
                <span>{{ $statusLabel }}</span>
            </div>
            <p class="mt-1 text-[11px] font-semibold text-ink-primary">
                Ditandatangani secara elektronik oleh {{ $signer ?? $role ?? 'Pejabat Berwenang' }}
            </p>
            <p class="mt-0.5 font-mono text-[10px] text-ink-secondary">
                {{ $role }}@if ($signedAt) &bull; {{ $signedAt }}@endif
            </p>
        </div>
    @else
        <div class="max-w-xs rounded-xs border border-dashed border-line bg-subtle px-3 py-2.5 text-center text-[11px] italic text-ink-secondary">
            {{ $pendingLabel }}
        </div>
    @endif
</div>

{{--
    CMP-11 OfficialDocumentFrame — bingkai dokumen/surat resmi PT ABC sesuai
    rancangan Dokumen Input & Output (Kop resmi, judul & nomor, metadata 2 kolom,
    konten bersih, total/keterangan, pengesahan 1/2/3 kolom atau format surat ber-QR).
--}}
@props([
    'title',
    'kop' => null,
    'rangkap' => null,
    'nomor' => null,
    'metadata' => [],
    'total' => null,
    'totalLabel' => 'Total Seluruhnya',
    'signatureMode' => 'two-col',
    'disusunOleh' => 'Bagian Personalia / HRD',
    'disusunLabel' => 'Staf Personalia',
    'disusunPada' => null,
    'disusunSigned' => true,
    'disusunStatusLabel' => 'DISUSUN SECARA ELEKTRONIK',
    'disahkanPada' => null,
    'approverSigned' => null,
    'approverStatusLabel' => 'DI-ACC SECARA ELEKTRONIK',
    'approverPendingLabel' => 'Menunggu ACC Pimpinan',
    'approverName' => null,
    'approverLabel' => 'Pimpinan',
    'rightHeading' => 'Disetujui oleh,',
    'letterDate' => null,
    'qrDataUri' => null,
    'qrHash' => null,
    'recipientName' => 'Bagian Penggajian',
    'recipientLabel' => 'Staf Penggajian',
    'diterimaPada' => null,
    'recipientSigned' => null,
    'recipientStatusLabel' => 'DITERIMA & DIARSIPKAN',
    'recipientPendingLabel' => 'Menunggu Konfirmasi Penggajian',
    'footnote' => null,
    'fictional' => false,
])

@php
    $companyName = config('company.name', 'PT ABC');
    $companyUnit = $kop ?? config('company.unit', 'Bagian Personalia / HRD - Sistem Informasi Penggajian');
    $companyAddress = config('company.address', 'Jl. Khatib Sulaiman No. 48, Padang, Sumatera Barat');
    $companyPhone = config('company.phone', '(0751) 7054321');
    $city = config('company.city', 'Padang');
    $isLetter = $signatureMode === 'letter';
    $isApproverSigned = $approverSigned ?? ($disahkanPada !== null);
    $isRecipientSigned = $recipientSigned ?? ($diterimaPada !== null);
@endphp

<article class="border border-line-strong bg-card p-6 text-ink-primary" aria-labelledby="doc-title-{{ md5($title.($nomor ?? '')) }}">
    <header class="border-b-4 border-double border-brand pb-3">
        <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
                <p class="text-base font-bold tracking-wide text-brand uppercase">{{ $companyName }}</p>
                <p class="text-xs font-medium text-ink-primary">{{ $companyUnit }}</p>
            </div>

            @if ($rangkap)
                <p class="font-mono text-[11px] font-semibold text-brand uppercase">[{{ $rangkap }}]</p>
            @endif
        </div>

        <div class="mt-1 flex flex-wrap items-center justify-between gap-2 text-xs text-ink-secondary">
            <span>Alamat: {{ $companyAddress }}</span>
            <span class="font-mono">Telp: {{ $companyPhone }}</span>
        </div>
    </header>

    <div @class(['mt-5', 'text-center' => $isLetter])>
        <h2
            id="doc-title-{{ md5($title.($nomor ?? '')) }}"
            @class([
                'text-lg font-bold tracking-wide uppercase',
                'underline underline-offset-4' => $isLetter,
            ])
        >
            {{ $title }}
        </h2>

        @if ($nomor)
            <p class="mt-1 font-mono text-xs font-semibold text-ink-primary">
                Nomor: {{ $nomor }}
            </p>
        @endif
    </div>

    @if ($metadata !== [])
        <dl class="mt-4 grid gap-x-6 gap-y-1.5 border border-line bg-subtle px-4 py-3 text-xs sm:grid-cols-2">
            @foreach ($metadata as $label => $value)
                <div class="flex items-baseline justify-between gap-2 border-b border-line/50 pb-1 last:border-b-0">
                    <dt class="text-ink-secondary">{{ $label }}</dt>
                    <dd class="font-mono font-medium text-ink-primary">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    @endif

    <div class="mt-4 border border-line bg-card p-4">
        {{ $slot }}
    </div>

    @if ($total)
        <p class="mt-4 border-y border-line bg-subtle px-4 py-2 font-mono text-sm font-semibold">
            {{ $totalLabel }}: {{ $total }}@if ($fictional) <span class="text-xs text-ink-secondary">[CONTOH FIKTIF]</span>@endif
        </p>
    @endif

    @if ($signatureMode === 'letter')
        <footer class="mt-6 grid gap-6 border-t border-line pt-4 text-xs sm:grid-cols-2">
            <div class="flex items-start gap-3">
                @if ($qrDataUri)
                    <img
                        src="{{ $qrDataUri }}"
                        alt="QR Verifikasi {{ $nomor ?? $title }}"
                        class="size-24 shrink-0 border border-line bg-card p-1"
                    />
                @endif

                <div class="flex flex-col gap-1 text-ink-secondary">
                    <p class="font-semibold text-ink-primary">[ QR VERIFIKASI ]</p>
                    @if ($qrHash)
                        <p class="font-mono break-all">Hash: {{ substr((string) $qrHash, 0, 32) }}</p>
                    @endif
                    <p>Verifikasi via portal resmi PT ABC</p>
                </div>
            </div>

            <div class="flex flex-col sm:items-end sm:text-right">
                <p class="font-mono text-ink-primary">{{ $city }}, {{ $letterDate ?? ($disahkanPada ?? ($disusunPada ?? now()->format('d/m/Y'))) }}</p>
                <p class="mt-1 text-ink-secondary">{{ $rightHeading }}</p>
                <x-ui.digital-signature
                    :signed="$isApproverSigned"
                    :signer="$approverName ?? $approverLabel"
                    :role="$approverLabel"
                    :signed-at="$disahkanPada ?? $letterDate"
                    :status-label="$approverStatusLabel"
                    :pending-label="$approverPendingLabel"
                    align="right"
                />
                <p class="font-semibold text-ink-primary">( {{ $approverName ?? $approverLabel }} )</p>
                <p class="text-ink-secondary">{{ $approverLabel }}</p>
            </div>
        </footer>
    @elseif ($signatureMode === 'hrd')
        <footer class="mt-6 border-t border-line pt-4 text-xs text-ink-secondary">
            <div>
                <p>Disusun oleh,</p>
                <p class="font-semibold text-ink-primary">{{ $disusunOleh }}</p>
                <x-ui.digital-signature
                    :signed="$disusunSigned"
                    :signer="$disusunOleh"
                    :role="$disusunLabel"
                    :signed-at="$disusunPada"
                    :status-label="$disusunStatusLabel"
                    pending-label="Belum Disusun"
                />
                <p class="font-medium text-ink-primary">( {{ $disusunLabel }} )</p>
            </div>
        </footer>
    @elseif ($signatureMode === 'three-col')
        <footer class="mt-6 grid gap-4 border-t border-line pt-4 text-xs text-ink-secondary sm:grid-cols-3">
            <div>
                <p>Dibuat oleh,</p>
                <p class="font-semibold text-ink-primary">{{ $disusunOleh }}</p>
                <x-ui.digital-signature
                    :signed="$disusunSigned"
                    :signer="$disusunOleh"
                    :role="$disusunLabel"
                    :signed-at="$disusunPada"
                    :status-label="$disusunStatusLabel"
                    pending-label="Belum Disusun"
                />
                <p class="font-medium text-ink-primary">( {{ $disusunLabel }} )</p>
            </div>

            <div>
                <p>Disetujui (ACC),</p>
                <p class="font-semibold text-ink-primary">{{ $approverLabel }}</p>
                <x-ui.digital-signature
                    :signed="$isApproverSigned"
                    :signer="$approverName ?? $approverLabel"
                    :role="$approverLabel"
                    :signed-at="$disahkanPada"
                    :status-label="$approverStatusLabel"
                    :pending-label="$approverPendingLabel"
                />
                <p class="font-medium text-ink-primary">( {{ $approverName ?? $approverLabel }} )</p>
            </div>

            <div>
                <p>Diterima / Diunduh oleh,</p>
                <p class="font-semibold text-ink-primary">{{ $recipientName }}</p>
                <x-ui.digital-signature
                    :signed="$isRecipientSigned"
                    :signer="$recipientName"
                    :role="$recipientLabel"
                    :signed-at="$diterimaPada"
                    :status-label="$recipientStatusLabel"
                    :pending-label="$recipientPendingLabel"
                />
                <p class="font-medium text-ink-primary">( {{ $recipientLabel }} )</p>
            </div>
        </footer>
    @else
        <footer class="mt-6 grid gap-4 border-t border-line pt-4 text-xs text-ink-secondary sm:grid-cols-2">
            <div>
                <p>Dibuat oleh,</p>
                <p class="font-semibold text-ink-primary">{{ $disusunOleh }}</p>
                <x-ui.digital-signature
                    :signed="$disusunSigned"
                    :signer="$disusunOleh"
                    :role="$disusunLabel"
                    :signed-at="$disusunPada"
                    :status-label="$disusunStatusLabel"
                    pending-label="Belum Disusun"
                />
                <p class="font-medium text-ink-primary">( {{ $disusunLabel }} )</p>
            </div>

            <div>
                <p>{{ $rightHeading }}</p>
                <p class="font-semibold text-ink-primary">{{ $approverLabel }}</p>
                <x-ui.digital-signature
                    :signed="$isApproverSigned"
                    :signer="$approverName ?? $approverLabel"
                    :role="$approverLabel"
                    :signed-at="$disahkanPada"
                    :status-label="$approverStatusLabel"
                    :pending-label="$approverPendingLabel"
                />
                <p class="font-medium text-ink-primary">( {{ $approverName ?? $approverLabel }} )</p>
            </div>
        </footer>
    @endif

    @if ($footnote)
        <p class="mt-4 border-t border-line pt-2 text-[11px] text-ink-secondary">
            {{ $footnote }}
        </p>
    @endif
</article>

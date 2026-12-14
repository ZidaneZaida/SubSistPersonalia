@if ($signed)
    <div class="esign-box">
        <div class="esign-title">✓ {{ $statusLabel }}</div>
        <div class="esign-signer">Ditandatangani secara elektronik oleh {{ $signer }}</div>
        <div class="esign-meta">{{ $role }}@if (! empty($signedAt)) &bull; {{ $signedAt }}@endif</div>
    </div>
@else
    <div class="esign-pending">{{ $pendingLabel ?? 'Menunggu Pengesahan' }}</div>
@endif

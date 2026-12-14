<?php

namespace App\Support;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

/**
 * Pembantu pembuatan hash verifikasi dokumen (SHA-256) dan QR Code SVG data-URI.
 *
 * Output berupa data-URI agar dapat disematkan melalui atribut `src="..."` pada
 * tag `<img>` di Blade maupun DomPDF tanpa memerlukan `{!! !!}`.
 */
final class QrVerification
{
    /**
     * Hitung hash HMAC SHA-256 sepanjang 64 karakter hex untuk verifikasi QR publik.
     */
    public static function hash(string $documentType, string $documentNumber, string $subjectId): string
    {
        $payload = "{$documentType}|{$documentNumber}|{$subjectId}";

        return hash_hmac('sha256', $payload, (string) config('app.key'));
    }

    /**
     * Render payload teks/URL menjadi SVG data-URI (`data:image/svg+xml;base64,...`).
     */
    public static function svgDataUri(string $payload, int $size = 160): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size, 1),
            new SvgImageBackEnd,
        );

        $svg = (new Writer($renderer))->writeString($payload);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}

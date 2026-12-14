<?php

namespace Tests\Unit;

use App\Modules\Governance\Models\AuditPerubahan;
use App\Modules\Governance\Services\AuditLogger;
use App\Support\QrVerification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

/**
 * Verifikasi unit untuk layanan AuditLogger (append-only) dan helper QrVerification.
 */
class AuditAndQrTest extends TestCase
{
    use RefreshDatabase;

    /**
     * AuditLogger mencatat baris ke database dan model menolak ubah/hapus.
     */
    public function test_audit_logger_writes_immutable_record(): void
    {
        $logger = new AuditLogger;

        $entry = $logger->record(
            tabelTerdampak: 'users',
            idBaris: '1',
            aksi: 'TEST_RECORD',
            nilaiLama: 'A',
            nilaiBaru: 'B',
            actorLabel: 'Unit Test',
        );

        $this->assertDatabaseHas('audit_perubahan', [
            'id_audit' => $entry->id_audit,
            'tabel_terdampak' => 'users',
            'aksi' => 'TEST_RECORD',
        ]);

        $fresh = AuditPerubahan::query()->findOrFail($entry->id_audit);

        $this->expectException(LogicException::class);
        $fresh->update(['aksi' => 'TAMPERED']);
    }

    /**
     * Delete pada model AuditPerubahan ditolak.
     */
    public function test_audit_model_rejects_delete(): void
    {
        $entry = (new AuditLogger)->record('users', '2', 'TEST_DEL', actorLabel: 'Unit Test');

        $this->expectException(LogicException::class);
        $entry->delete();
    }

    /**
     * QrVerification menghasilkan hash 64 karakter dan SVG data-URI valid.
     */
    public function test_qr_verification_generates_sha256_hash_and_svg_data_uri(): void
    {
        $hash = QrVerification::hash('SK_PENERIMAAN', 'SK/ONB/2026/0001', 'PLM-2026-0001');
        $uri = QrVerification::svgDataUri('https://personalia.test/verifikasi/contoh');

        $this->assertSame(64, strlen($hash));
        $this->assertStringStartsWith('data:image/svg+xml;base64,', $uri);
        $decoded = base64_decode(substr($uri, strlen('data:image/svg+xml;base64,')), true);
        $this->assertIsString($decoded);
        $this->assertStringContainsString('<svg', $decoded);
    }
}

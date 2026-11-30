<?php

namespace Tests\Feature\Frontend;

use Tests\TestCase;

/**
 * Verifikasi Sprint FE-5: layar Governance (log audit immutable & RBAC),
 * kemudian audit QA lintas seluruh layar FE-0 s.d. FE-5.
 */
class GovernanceFrontendTest extends TestCase
{
    /**
     * Dua layar Governance dirender tanpa galat.
     */
    public function test_governance_screens_render(): void
    {
        $this->get('/governance/audit-log/sys_admin')->assertOk();
        $this->get('/governance/pengguna/sys_admin')->assertOk();
    }

    /**
     * Log audit dinyatakan baca-saja dan tidak menyediakan operasi ubah/hapus.
     */
    public function test_audit_log_is_declared_immutable(): void
    {
        $response = $this->get('/governance/audit-log/sys_admin');

        $response->assertSee('Log Audit Baca-Saja (Immutable)', escape: false);
        $response->assertSee('Append-Only / Immutable', escape: false);
        $response->assertDontSee('Hapus Log', escape: false);
        $response->assertDontSee('Ubah Log', escape: false);
    }

    /**
     * Log audit hanya mencatat ID sasaran, bukan nilai PII mentah.
     */
    public function test_audit_log_does_not_expose_raw_pii(): void
    {
        $response = $this->get('/governance/audit-log/sys_admin');

        $response->assertSee('Klik Tampilkan PII', escape: false);
        $response->assertSee('Pegawai 9000001', escape: false);
        $response->assertDontSee('IJZ-DEMO', escape: false);
    }

    /**
     * NIP tidak valid ditolak saat menambah akun internal.
     */
    public function test_add_user_rejects_invalid_nip_and_role(): void
    {
        $this->from('/governance/pengguna/sys_admin')
            ->post('/governance/pengguna', ['nip' => '90', 'peran' => 'root'])
            ->assertSessionHasErrors([
                'nip' => 'NIP harus terdiri dari 7 digit angka.',
                'peran' => 'Peran yang dipilih tidak dikenal sistem.',
            ]);
    }

    /**
     * Penambahan akun valid tercatat dan mengembalikan notifikasi.
     */
    public function test_add_user_with_valid_input_is_accepted(): void
    {
        $this->post('/governance/pengguna', [
            'nip' => '9000005',
            'peran' => 'hr_staff',
            'role' => 'sys_admin',
        ])
            ->assertRedirect(route('governance.pengguna', ['role' => 'sys_admin']))
            ->assertSessionHas('status');
    }
}

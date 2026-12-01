<?php

namespace Tests\Feature\Frontend;

use App\Support\Role;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint FE-5: layar Governance (log audit immutable & RBAC),
 * kemudian audit QA lintas seluruh layar FE-0 s.d. FE-5.
 */
class GovernanceFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Dua layar Governance dirender tanpa galat.
     */
    public function test_governance_screens_render(): void
    {
        $this->getAs(Role::SysAdmin, '/governance/audit-log')->assertOk();
        $this->getAs(Role::SysAdmin, '/governance/pengguna')->assertOk();
    }

    /**
     * Log audit dinyatakan baca-saja dan tidak menyediakan operasi ubah/hapus.
     */
    public function test_audit_log_is_declared_immutable(): void
    {
        $response = $this->getAs(Role::SysAdmin, '/governance/audit-log');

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
        $response = $this->getAs(Role::SysAdmin, '/governance/audit-log');

        $response->assertSee('Klik Tampilkan PII', escape: false);
        $response->assertSee('Pegawai 9000001', escape: false);
        $response->assertDontSee('IJZ-DEMO', escape: false);
    }

    /**
     * NIP tidak valid ditolak saat menambah akun internal.
     */
    public function test_add_user_rejects_invalid_nip_and_role(): void
    {
        $this->actingAs($this->userWithRole(Role::SysAdmin))->withSession(['mfa_verified' => true])->from('/governance/pengguna')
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
        $this->actingAs($this->userWithRole(Role::SysAdmin))->withSession(['mfa_verified' => true])->post('/governance/pengguna', [
            'nip' => '9000005',
            'peran' => 'hr_staff',
            'role' => 'sys_admin',
        ])
            ->assertRedirect(route('governance.pengguna'))
            ->assertSessionHas('status');
    }
}

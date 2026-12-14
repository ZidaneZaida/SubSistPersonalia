<?php

namespace Tests\Feature\Frontend;

use App\Models\User;
use App\Modules\Governance\Services\AuditLogger;
use App\Support\Role;
use Illuminate\Support\Facades\Hash;
use Tests\Support\ActsAsRole;
use Tests\TestCase;

/**
 * Verifikasi Sprint 1 Governance: manajemen akun RBAC nyata, toggle aktif/nonaktif,
 * log audit append-only, filter & ekspor CSV tercatat, serta SoD 403.
 */
class GovernanceFrontendTest extends TestCase
{
    use ActsAsRole;

    /**
     * Dua layar Governance dirender tanpa galat dan menampilkan status immutable.
     */
    public function test_governance_screens_render_with_immutable_declaration(): void
    {
        $logResponse = $this->getAs(Role::SysAdmin, '/governance/audit-log');
        $logResponse->assertOk();
        $logResponse->assertSee('Log Audit Baca-Saja (Immutable)', escape: false);
        $logResponse->assertSee('Append-Only / Immutable', escape: false);
        $logResponse->assertDontSee('Hapus Log', escape: false);
        $logResponse->assertDontSee('Ubah Log', escape: false);

        $this->getAs(Role::SysAdmin, '/governance/pengguna')->assertOk();
    }

    /**
     * Validasi menolak pembuatan akun dengan email, NIP, peran, atau kata sandi tidak sah.
     */
    public function test_add_user_validates_fields(): void
    {
        $admin = $this->userWithRole(Role::SysAdmin);

        $this->actingAs($admin)
            ->from('/governance/pengguna')
            ->post('/governance/pengguna', [
                'name' => '',
                'email' => 'bukan-email',
                'nip' => 'nip salah!',
                'role' => 'root',
                'password' => 'pendek',
            ])
            ->assertSessionHasErrors(['name', 'email', 'nip', 'role', 'password']);
    }

    /**
     * Admin Sistem dapat membuat akun RBAC nyata dan perubahannya tercatat di audit.
     */
    public function test_sys_admin_can_create_user_and_audit(): void
    {
        $admin = $this->userWithRole(Role::SysAdmin);

        $this->actingAs($admin)
            ->post('/governance/pengguna', [
                'name' => 'Budi Santoso',
                'email' => 'budi.hrd@pt-abc.test',
                'nip' => '2026099',
                'role' => Role::HrStaff->value,
                'password' => 'RahasiaBudi#2026',
            ])
            ->assertRedirect(route('governance.pengguna'))
            ->assertSessionHas('status');

        $created = User::query()->where('email', 'budi.hrd@pt-abc.test')->firstOrFail();
        $this->assertSame('2026099', $created->nip);
        $this->assertSame(Role::HrStaff, $created->roleEnum());
        $this->assertTrue(Hash::check('RahasiaBudi#2026', $created->password));

        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'users',
            'id_baris' => (string) $created->id,
            'aksi' => 'USER_CREATED',
        ]);
    }

    /**
     * Admin dapat menonaktifkan/mengaktifkan pengguna lain, tetapi dilarang menonaktifkan dirinya sendiri.
     */
    public function test_sys_admin_can_toggle_other_user_and_cannot_deactivate_self(): void
    {
        $admin = $this->userWithRole(Role::SysAdmin);
        $target = $this->userWithRole(Role::HrStaff);

        $this->actingAs($admin)
            ->patch("/governance/pengguna/{$admin->id}/toggle-active")
            ->assertRedirect(route('governance.pengguna'))
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);

        $this->actingAs($admin)
            ->patch("/governance/pengguna/{$target->id}/toggle-active")
            ->assertRedirect(route('governance.pengguna'))
            ->assertSessionHas('status');

        $this->assertFalse($target->fresh()->is_active);
        $this->assertDatabaseHas('audit_perubahan', [
            'id_baris' => (string) $target->id,
            'aksi' => 'USER_DEACTIVATED',
        ]);
    }

    /**
     * Log audit dapat difilter berdasarkan aksi serta diekspor ke CSV yang juga tercatat di audit.
     */
    public function test_audit_log_filters_and_csv_export_work(): void
    {
        $admin = $this->userWithRole(Role::SysAdmin);
        $logger = new AuditLogger;
        $logger->record('users', '77', 'USER_CREATED', null, 'role:employee', $admin);
        $logger->record('users', '88', 'USER_DEACTIVATED', 'Aktif', 'Nonaktif', $admin);

        $filtered = $this->actingAs($admin)
            ->get('/governance/audit-log?aksi=USER_CREATED');

        $filtered->assertOk();
        $filtered->assertSee('users#77', escape: false);
        $filtered->assertDontSee('users#88', escape: false);

        $export = $this->actingAs($admin)
            ->get('/governance/audit-log/export?aksi=USER_CREATED');

        $export->assertOk();
        $export->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $csv = $export->streamedContent();
        $this->assertStringContainsString('USER_CREATED', $csv);
        $this->assertStringNotContainsString('USER_DEACTIVATED', $csv);

        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'audit_perubahan',
            'aksi' => 'AUDIT_EXPORTED',
        ]);
    }

    /**
     * Pemisahan tugas (SoD): Admin Sistem ditolak saat mengakses Kompensasi/ACC,
     * dan HRD ditolak saat memanggil aksi Governance.
     */
    public function test_separation_of_duties_is_enforced_across_governance_and_domain(): void
    {
        $admin = $this->userWithRole(Role::SysAdmin);
        $hr = $this->userWithRole(Role::HrStaff);

        $this->actingAs($admin)
            ->get('/kompensasi/acc-rekap')
            ->assertForbidden();

        $this->actingAs($hr)
            ->get('/governance/pengguna')
            ->assertForbidden();

        $this->actingAs($hr)
            ->get('/governance/audit-log/export')
            ->assertForbidden();
    }
}

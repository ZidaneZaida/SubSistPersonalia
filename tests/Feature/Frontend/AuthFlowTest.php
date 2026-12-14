<?php

namespace Tests\Feature\Frontend;

use App\Models\User;
use App\Support\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Verifikasi alur autentikasi nyata: login Email/NIP -> Beranda -> Keamanan Akun -> Audit Log.
 */
class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat akun HRD contoh untuk pengujian autentikasi.
     */
    private function hrUser(): User
    {
        return User::factory()->role(Role::HrStaff)->create([
            'email' => 'hrd@pt-abc.test',
            'password' => Hash::make('Personalia#2026'),
        ]);
    }

    /**
     * Kredensial salah ditolak dengan pesan generik tanpa membocorkan akun serta tercatat di audit.
     */
    public function test_wrong_password_is_rejected_with_generic_message(): void
    {
        $this->hrUser();

        $response = $this->from('/login')->post('/login', [
            'identity' => 'hrd@pt-abc.test',
            'password' => 'SandiYangSalah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([
            'identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.',
        ]);
        $this->assertGuest();

        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'users',
            'aksi' => 'LOGIN_FAILED',
        ]);
    }

    /**
     * Email tidak dikenal menghasilkan pesan galat yang sama (anti enumerasi).
     */
    public function test_unknown_email_returns_identical_error(): void
    {
        $this->hrUser();

        $this->from('/login')->post('/login', [
            'identity' => 'tidak-ada@pt-abc.test',
            'password' => 'Personalia#2026',
        ])->assertSessionHasErrors([
            'identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.',
        ]);

        $this->assertGuest();
    }

    /**
     * Kredensial benar langsung mengarahkan ke beranda tanpa tantangan kedua.
     */
    public function test_valid_credentials_redirect_to_beranda(): void
    {
        $user = $this->hrUser();

        $this->post('/login', [
            'identity' => 'hrd@pt-abc.test',
            'password' => 'Personalia#2026',
        ])->assertRedirect(route('beranda'));

        $this->assertAuthenticated();
        $this->get('/beranda')->assertOk();
        $this->assertDatabaseHas('audit_perubahan', [
            'tabel_terdampak' => 'users',
            'id_baris' => (string) $user->id,
            'aksi' => 'LOGIN_SUCCESS',
        ]);
    }

    /**
     * Pegawai dapat masuk menggunakan NIP maupun email.
     */
    public function test_employee_can_login_using_nip(): void
    {
        $employee = User::factory()->role(Role::Employee)->create([
            'email' => 'pegawai@pt-abc.test',
            'nip' => '2026001',
            'password' => Hash::make('Personalia#2026'),
        ]);

        $this->post('/login', [
            'identity' => '2026001',
            'password' => 'Personalia#2026',
        ])->assertRedirect(route('beranda'));

        $this->assertAuthenticatedAs($employee);
        $this->get('/beranda')->assertOk();
    }

    /**
     * Halaman login bersih dari akun demo/placeholder maupun referensi MFA, dan rute MFA tidak terdaftar.
     */
    public function test_login_page_does_not_expose_demo_credentials_or_mfa(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertDontSee('pt-abc.test', escape: false);
        $response->assertDontSee('Akun demo', escape: false);
        $response->assertDontSee('Personalia#2026', escape: false);
        $response->assertDontSee('MFA', escape: false);

        $this->actingAs($this->hrUser())->get('/mfa/challenge')->assertNotFound();
    }

    /**
     * Logout mematikan sesi, mengembalikan pengguna ke landing page, dan mencatat LOGOUT.
     */
    public function test_logout_invalidates_session(): void
    {
        $user = $this->hrUser();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('landing'));

        $this->assertGuest();
        $this->assertDatabaseHas('audit_perubahan', [
            'id_baris' => (string) $user->id,
            'aksi' => 'LOGOUT',
        ]);
    }

    /**
     * Akun nonaktif tidak dapat masuk meskipun kata sandinya benar.
     */
    public function test_inactive_account_cannot_login(): void
    {
        $user = $this->hrUser();
        $user->forceFill(['is_active' => false])->save();

        $this->from('/login')->post('/login', [
            'identity' => 'hrd@pt-abc.test',
            'password' => 'Personalia#2026',
        ])->assertSessionHasErrors(['identity' => 'Kredensial tidak cocok. Periksa kembali identitas dan kata sandi Anda.']);

        $this->assertGuest();
    }

    /**
     * Pengguna dapat mengubah kata sandinya di layar Keamanan Akun.
     */
    public function test_authenticated_user_can_update_password(): void
    {
        $employee = User::factory()->role(Role::Employee)->create([
            'password' => Hash::make('Personalia#2026'),
        ]);

        $this->actingAs($employee)->post('/akun/keamanan/password', [
            'current_password' => 'Personalia#2026',
            'password' => 'PersonaliaBaru#2027',
            'password_confirmation' => 'PersonaliaBaru#2027',
        ])->assertRedirect(route('akun.keamanan'))
            ->assertSessionHas('status');

        $employee->refresh();
        $this->assertTrue(Hash::check('PersonaliaBaru#2027', $employee->password));
        $this->assertDatabaseHas('audit_perubahan', [
            'id_baris' => (string) $employee->id,
            'aksi' => 'PASSWORD_CHANGED',
        ]);
    }

    /**
     * Tamu yang membuka layar internal diarahkan ke halaman masuk.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/beranda')->assertRedirect(route('login'));
        $this->get('/kompensasi/draf-rekap')->assertRedirect(route('login'));
    }
}

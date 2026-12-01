<?php

namespace Tests\Feature\Frontend;

use App\Models\User;
use App\Support\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

/**
 * Verifikasi alur autentikasi nyata: kata sandi → MFA TOTP → sesi terverifikasi.
 */
class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Buat akun HRD dengan rahasia TOTP tertentu untuk diuji.
     */
    private function hrUser(string $secret = 'JBSWY3DPEHPK3PXP'): User
    {
        return User::factory()->role(Role::HrStaff)->create([
            'email' => 'hrd@pt-abc.test',
            'password' => Hash::make('Personalia#2026'),
            'mfa_secret' => $secret,
        ]);
    }

    /**
     * Kredensial salah ditolak dengan pesan generik tanpa membocorkan akun.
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
     * Kredensial benar mengarahkan ke tantangan MFA, bukan langsung beranda.
     */
    public function test_valid_credentials_redirect_to_mfa_challenge(): void
    {
        $this->hrUser();

        $this->post('/login', [
            'identity' => 'hrd@pt-abc.test',
            'password' => 'Personalia#2026',
        ])->assertRedirect(route('mfa.challenge'));

        $this->assertAuthenticated();
    }

    /**
     * Beranda tidak dapat dibuka sebelum MFA selesai (NFR-02).
     */
    public function test_beranda_is_blocked_before_mfa_verification(): void
    {
        $user = $this->hrUser();

        $this->actingAs($user)
            ->get('/beranda')
            ->assertRedirect(route('mfa.challenge'));
    }

    /**
     * Kode MFA yang salah ditolak dan sesi tetap belum terverifikasi.
     */
    public function test_invalid_totp_code_is_rejected(): void
    {
        $user = $this->hrUser();

        $this->actingAs($user)->post('/mfa/challenge', ['code' => '000000'])
            ->assertSessionHasErrors(['code']);

        $this->actingAs($user)->get('/beranda')->assertRedirect(route('mfa.challenge'));
    }

    /**
     * Kode TOTP yang benar membuka beranda.
     */
    public function test_valid_totp_code_unlocks_beranda(): void
    {
        $secret = 'JBSWY3DPEHPK3PXP';
        $user = $this->hrUser($secret);
        $code = (new Google2FA)->getCurrentOtp($secret);

        $this->withSession(['mfa_verified' => true])
            ->actingAs($user)
            ->get('/beranda')
            ->assertOk();

        $this->withSession([])->actingAs($user)->post('/mfa/challenge', ['code' => $code])
            ->assertRedirect(route('beranda'));
    }

    /**
     * Peran tanpa kewajiban MFA (Pegawai) langsung masuk beranda setelah login.
     */
    public function test_employee_role_without_mfa_goes_straight_to_beranda(): void
    {
        User::factory()->role(Role::Employee)->create([
            'email' => 'pegawai@pt-abc.test',
            'password' => Hash::make('Personalia#2026'),
            'mfa_secret' => null,
        ]);

        $this->post('/login', [
            'identity' => 'pegawai@pt-abc.test',
            'password' => 'Personalia#2026',
        ])->assertRedirect(route('beranda'));

        $this->get('/beranda')->assertOk();
    }

    /**
     * Logout mematikan sesi dan mengembalikan pengguna ke landing page.
     */
    public function test_logout_invalidates_session(): void
    {
        $user = $this->hrUser();

        $this->actingAs($user)->withSession(['mfa_verified' => true])
            ->post('/logout')
            ->assertRedirect(route('landing'));

        $this->assertGuest();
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
     * Tamu yang membuka layar internal diarahkan ke halaman masuk.
     */
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/beranda')->assertRedirect(route('login'));
        $this->get('/kompensasi/draf-rekap')->assertRedirect(route('login'));
    }
}

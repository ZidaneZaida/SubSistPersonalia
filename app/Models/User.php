<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Support\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Akun pengguna subsistem Personalia.
 *
 * Kolom `role` disimpan sebagai string dan dibaca lewat `roleEnum()` agar
 * nilai lama yang tidak dikenal tidak menggagalkan seluruh layar internal.
 *
 * @property string $role Nilai mentah peran RBAC pada kolom `users.role`.
 * @property string|null $mfa_secret Rahasia TOTP terenkripsi (null bila MFA tidak wajib).
 * @property bool $is_active Status akun; akun nonaktif ditolak saat login.
 */
#[Fillable(['name', 'email', 'password', 'role', 'mfa_secret', 'is_active', 'last_login_at'])]
#[Hidden(['password', 'remember_token', 'mfa_secret'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
            'mfa_secret' => 'encrypted',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Peran RBAC pengguna; jatuh ke Pegawai bila nilai kolom tidak dikenal.
     *
     * Nilai dibaca dari kolom mentah sehingga baris lama dengan peran tidak
     * valid tidak menyebabkan galat 500 pada seluruh layar internal.
     */
    public function roleEnum(): Role
    {
        return Role::fromValue((string) $this->getRawOriginal('role')) ?? Role::Employee;
    }

    /**
     * Akun berisiko tinggi wajib menyelesaikan tantangan MFA sebelum masuk.
     */
    public function requiresMfa(): bool
    {
        return $this->roleEnum()->requiresMfa();
    }
}

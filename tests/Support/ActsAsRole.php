<?php

namespace Tests\Support;

use App\Models\User;
use App\Support\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;

/**
 * Bantuan bersama untuk test layar frontend: membuat akun per peran dan
 * membuka layar sebagai peran tersebut.
 */
trait ActsAsRole
{
    use RefreshDatabase;

    /**
     * Buat pengguna dengan peran tertentu.
     */
    protected function userWithRole(Role $role): User
    {
        return User::factory()->role($role)->create();
    }

    /**
     * Buka path sebagai peran tertentu dengan sesi terautentikasi.
     */
    protected function getAs(Role $role, string $path): TestResponse
    {
        return $this->actingAs($this->userWithRole($role))
            ->get($path);
    }
}

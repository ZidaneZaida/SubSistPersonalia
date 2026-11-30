<?php

namespace Tests\Feature;

use App\Modules\Governance\Providers\GovernanceServiceProvider;
use App\Modules\Kompensasi\Providers\KompensasiServiceProvider;
use App\Modules\Onboarding\Providers\OnboardingServiceProvider;
use App\Modules\PegawaiPsdm\Providers\PegawaiPsdmServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlatformBaselineTest extends TestCase
{
    use RefreshDatabase;

    public function test_postgresql_connection_and_no_key_update_lock_work(): void
    {
        $this->assertSame('pgsql', DB::connection()->getDriverName());

        $rows = DB::transaction(function () {
            return DB::table('users')->lockForNoKeyUpdate()->get();
        });

        $this->assertCount(0, $rows);
    }

    public function test_web_responses_include_security_headers(): void
    {
        $response = $this->get('/up');

        $response->assertOk();
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_session_and_private_storage_defaults_are_hardened(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));

        $privateDisk = config('filesystems.disks.private');
        $this->assertIsArray($privateDisk);
        $this->assertSame('private', $privateDisk['visibility']);
        $this->assertFalse($privateDisk['serve']);
        $this->assertNotSame(
            Storage::disk('public')->path(''),
            Storage::disk('private')->path('')
        );
    }

    public function test_all_four_modular_monolith_providers_are_loaded(): void
    {
        $providers = [
            GovernanceServiceProvider::class,
            OnboardingServiceProvider::class,
            PegawaiPsdmServiceProvider::class,
            KompensasiServiceProvider::class,
        ];

        foreach ($providers as $provider) {
            $this->assertTrue(
                app()->providerIsLoaded($provider),
                "Provider {$provider} is not loaded."
            );
        }
    }
}

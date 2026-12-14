<?php

namespace App\Modules\Onboarding\Providers;

use App\Modules\Onboarding\Models\PelamarOnboarding;
use App\Modules\Onboarding\Policies\PelamarPolicy;
use App\Modules\Support\ModuleServiceProvider;
use Illuminate\Support\Facades\Gate;

/**
 * Mendaftarkan rute, resource, dan Policy otorisasi untuk modul Onboarding (Event 1).
 */
class OnboardingServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleSlug(): string
    {
        return 'onboarding';
    }

    /**
     * Daftarkan rute modul dan Policy anti-IDOR pelamar.
     */
    public function boot(): void
    {
        parent::boot();

        Gate::policy(PelamarOnboarding::class, PelamarPolicy::class);
    }
}

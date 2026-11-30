<?php

namespace App\Modules\Onboarding\Providers;

use App\Modules\Support\ModuleServiceProvider;

/**
 * Registers routes and resources for the Onboarding module (Event 1).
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
}

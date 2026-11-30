<?php

namespace App\Modules\Governance\Providers;

use App\Modules\Support\ModuleServiceProvider;

/**
 * Registers routes and resources for the Governance module (Auth, MFA, RBAC, Audit).
 */
class GovernanceServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleSlug(): string
    {
        return 'governance';
    }
}

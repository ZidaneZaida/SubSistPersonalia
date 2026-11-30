<?php

namespace App\Modules\Kompensasi\Providers;

use App\Modules\Support\ModuleServiceProvider;

/**
 * Registers routes and resources for the Kompensasi module (Event 3).
 */
class KompensasiServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleSlug(): string
    {
        return 'kompensasi';
    }
}

<?php

namespace App\Modules\Kompensasi\Providers;

use App\Modules\Kompensasi\Models\RekapGaji;
use App\Modules\Kompensasi\Policies\RekapPolicy;
use App\Modules\Support\ModuleServiceProvider;
use Illuminate\Support\Facades\Gate;

/**
 * Mendaftarkan rute, resource, dan Policy Guard U-25 untuk modul Kompensasi (Event 3).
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

    /**
     * Daftarkan rute modul dan Policy pengesahan rekap gaji.
     */
    public function boot(): void
    {
        parent::boot();

        Gate::policy(RekapGaji::class, RekapPolicy::class);
    }
}

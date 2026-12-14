<?php

namespace App\Modules\PegawaiPsdm\Providers;

use App\Modules\PegawaiPsdm\Models\BukuIndukPegawai;
use App\Modules\PegawaiPsdm\Models\RiwayatSertifikasi;
use App\Modules\PegawaiPsdm\Policies\EmployeePolicy;
use App\Modules\PegawaiPsdm\Policies\RiwayatSertifikasiPolicy;
use App\Modules\Support\ModuleServiceProvider;
use Illuminate\Support\Facades\Gate;

/**
 * Mendaftarkan rute, resource, dan Policy otorisasi untuk modul Pegawai & PSDM (Event 2).
 */
class PegawaiPsdmServiceProvider extends ModuleServiceProvider
{
    protected function modulePath(): string
    {
        return dirname(__DIR__);
    }

    protected function moduleSlug(): string
    {
        return 'pegawai-psdm';
    }

    /**
     * Daftarkan rute modul serta Policy anti-IDOR Buku Induk & Sertifikasi.
     */
    public function boot(): void
    {
        parent::boot();

        Gate::policy(BukuIndukPegawai::class, EmployeePolicy::class);
        Gate::policy(RiwayatSertifikasi::class, RiwayatSertifikasiPolicy::class);
    }
}

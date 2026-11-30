<?php

namespace App\Modules\PegawaiPsdm\Providers;

use App\Modules\Support\ModuleServiceProvider;

/**
 * Registers routes and resources for the PegawaiPsdm module (Buku Induk & Event 2).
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
}

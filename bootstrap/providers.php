<?php

use App\Modules\Governance\Providers\GovernanceServiceProvider;
use App\Modules\Kompensasi\Providers\KompensasiServiceProvider;
use App\Modules\Onboarding\Providers\OnboardingServiceProvider;
use App\Modules\PegawaiPsdm\Providers\PegawaiPsdmServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AppServiceProvider::class,
    GovernanceServiceProvider::class,
    OnboardingServiceProvider::class,
    PegawaiPsdmServiceProvider::class,
    KompensasiServiceProvider::class,
];

<?php

namespace App\Modules\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Base service provider for isolated domain modules in the modular monolith.
 */
abstract class ModuleServiceProvider extends ServiceProvider
{
    /**
     * Return the absolute path to the module directory.
     */
    abstract protected function modulePath(): string;

    /**
     * Return the lowercase module identifier used for view namespaces.
     */
    abstract protected function moduleSlug(): string;

    /**
     * Register module routes and views if present.
     */
    public function boot(): void
    {
        $routesFile = $this->modulePath().'/routes.php';

        if (file_exists($routesFile)) {
            Route::middleware('web')->group($routesFile);
        }

        $viewsPath = $this->modulePath().'/Resources/views';

        if (is_dir($viewsPath)) {
            $this->loadViewsFrom($viewsPath, $this->moduleSlug());
        }
    }
}

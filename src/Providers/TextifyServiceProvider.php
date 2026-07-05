<?php

namespace Webkul\Textify\Providers;

use Illuminate\Support\ServiceProvider;
use Webkul\Textify\Services\TextifyManager;

class TextifyServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->registerConfig();

        $this->app->singleton(TextifyManager::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/admin-routes.php');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'textify');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'textify');

        $this->app->register(EventServiceProvider::class);

        /**
         * Bridge the admin panel settings into the live DevWizard Textify config.
         * All service providers finish register() before any boot() runs, so the
         * Textify package config is already merged by the time we override it here.
         */
        $this->app->make(TextifyManager::class)->applyConfig();
    }

    /**
     * Merge the package configuration into Bagisto's admin config trees.
     */
    protected function registerConfig(): void
    {
        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/system.php',
            'core'
        );

        $this->mergeConfigFrom(
            dirname(__DIR__).'/Config/acl.php',
            'acl'
        );
    }
}

<?php

namespace DbStudio;

use DbStudio\Services\DatabaseService;
use Illuminate\Support\ServiceProvider;

class DbStudioServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config/db-studio.php', 'db-studio');

        // Register DatabaseService as a singleton
        $this->app->singleton(DatabaseService::class, function ($app) {
            return new DatabaseService();
        });
    }

    public function boot()
    {
        // Only load routes if enabled
        if (config('db-studio.enabled', true)) {
            $this->loadRoutesFrom(__DIR__.'/routes/web.php');
        }

        $this->loadViewsFrom(__DIR__.'/resources/views', 'db-studio');

        // Publish config
        $this->publishes([
            __DIR__.'/config/db-studio.php' => config_path('db-studio.php'),
        ], 'db-studio-config');

        // Publish views (optional, for customization)
        $this->publishes([
            __DIR__.'/resources/views' => resource_path('views/vendor/db-studio'),
        ], 'db-studio-views');
    }
}

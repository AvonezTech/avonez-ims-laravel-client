<?php

declare(strict_types=1);

namespace AvonezImsClient\AvonezImsClient;

use Illuminate\Support\ServiceProvider;

class AvonezImsClientServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/avonez-ims-laravel-client.php', 'avonez-ims-laravel-client');

        $this->app->singleton(AvonezImsClient::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/avonez-ims-laravel-client.php');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/avonez-ims-laravel-client.php' => config_path('avonez-ims-laravel-client.php'),
        ], ['avonez-ims-laravel-client', 'avonez-ims-laravel-client-config']);
    }
}

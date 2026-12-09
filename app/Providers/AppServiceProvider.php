<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Carbon\Carbon::setLocale('pt_PT');
        \Carbon\CarbonImmutable::setLocale('pt_PT');
        if ($this->app->environment('production')) \Illuminate\Support\Facades\URL::forceScheme('https');

        // `php artisan serve` arranca o MySQL e prepara a base de dados (ver App\Support\DevBootstrap)
        \Illuminate\Support\Facades\Event::listen(\Illuminate\Console\Events\CommandStarting::class, function ($e) {
            if ($e->command === 'serve' && $this->app->isLocal()) \App\Support\DevBootstrap::run($e->output);
        });
    }
}

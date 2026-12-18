<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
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
        Schema::defaultStringLength(191);

        // Domaine officiel (APP_CANONICAL_URL) : tous les liens générés l'utilisent,
        // même si le site est ouvert par une autre adresse (adresse temporaire de l'hébergeur…).
        if ($canonical = config('app.canonical_url')) {
            \Illuminate\Support\Facades\URL::forceRootUrl(rtrim($canonical, '/'));
            if (str_starts_with($canonical, 'https://')) {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
        }
    }
}

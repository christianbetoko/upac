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

        // Backoffice : droits par rôle (App\Support\BackofficeRoles), vérifiés par Filament sur chaque rubrique et chaque action,
        // même pour les rubriques sans « policy ». Super-administrateur : tout ; autres : modification ou lecture seule selon le rôle.
        \Filament\Resources\Resource::checkPolicyExistence(false);
        \Illuminate\Support\Facades\Gate::before(function ($user, string $ability, array $arguments = []) {
            if (! $user instanceof \App\Models\User) {
                return null;
            }
            if ($user->isAdmin()) {
                return true;
            }
            $model = $arguments[0] ?? null;
            if ($model === null) {
                return false;
            }

            return in_array($ability, \App\Support\BackofficeRoles::READ_ABILITIES, true)
                ? $user->canRead($model)
                : $user->canManage($model);
        });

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

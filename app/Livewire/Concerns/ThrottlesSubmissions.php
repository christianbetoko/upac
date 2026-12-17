<?php

namespace App\Livewire\Concerns;

use Illuminate\Support\Facades\RateLimiter;

/**
 * Limite le nombre d'envois d'un formulaire public par connexion (adresse IP),
 * contre les robots, le spam et l'envoi d'emails en masse.
 */
trait ThrottlesSubmissions
{
    /** Renvoie true (et prévient l'utilisateur) si la limite est atteinte ; sinon compte la tentative. */
    protected function tooManySubmissions(string $action, int $maxAttempts, int $decaySeconds): bool
    {
        $key = 'form:' . $action . ':' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));
            $this->alertWarning('Un peu de patience…', "Trop d'envois depuis votre connexion. Réessayez dans {$minutes} minute" . ($minutes > 1 ? 's' : '') . '.');

            return true;
        }

        RateLimiter::hit($key, $decaySeconds);

        return false;
    }
}

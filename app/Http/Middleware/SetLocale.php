<?php

namespace App\Http\Middleware;

use App\Support\Locale;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Langue du site public d'après l'adresse : /en/… = anglais (le préfixe est retiré avant le routage,
 * les routes restent les mêmes), sinon français. Les requêtes Livewire suivent la page d'origine.
 * Le backoffice n'est pas concerné.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = trim($request->getPathInfo(), '/');

        if (str_starts_with($path, 'backoffice')) {
            return $next($request);
        }

        $locale = Locale::DEFAULT;

        if ($path === 'en' || str_starts_with($path, 'en/')) {
            $locale = 'en';
            $stripped = '/' . ltrim(substr($path, 2), '/');
            $query = $request->getQueryString();
            $request = $request->duplicate(null, null, null, null, null, array_merge($request->server->all(), [
                'REQUEST_URI' => $request->getBaseUrl() . $stripped . ($query ? '?' . $query : ''),
            ]));
            $request->attributes->set('locale_path', $stripped);
        } elseif (Locale::isExcluded($path)) {
            // Requêtes Livewire (mises à jour, envois de fichiers) : langue de la page d'où elles viennent
            $referer = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
            $base = rtrim($request->getBaseUrl(), '/');
            $refPath = '/' . ltrim(substr($referer, strlen($base)), '/');
            if ($refPath === '/en' || str_starts_with($refPath, '/en/')) {
                $locale = 'en';
            }
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);
        app()->instance('request', $request);

        if ($locale === 'en') {
            URL::formatPathUsing(function (string $path) {
                if ($path === '' || $path === '/') {
                    return '/en';
                }

                return Locale::isExcluded($path) || str_starts_with(ltrim($path, '/'), 'en/') ? $path : '/en/' . ltrim($path, '/');
            });
        } else {
            URL::formatPathUsing(fn (string $path) => $path); // français : adresses inchangées (utile si le processus est réutilisé)
        }

        return $next($request);
    }
}

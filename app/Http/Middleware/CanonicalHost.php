<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Redirige (301) les pages consultées par une autre adresse que le domaine officiel
 * (APP_CANONICAL_URL), par exemple l'adresse temporaire *.hostingersite.com.
 * Seules les lectures (GET/HEAD) sont redirigées : les envois de formulaires et les retours
 * de paiement ne sont jamais interrompus.
 */
class CanonicalHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $canonical = config('app.canonical_url');
        if ($canonical && in_array($request->getMethod(), ['GET', 'HEAD'], true)) {
            $host = parse_url($canonical, PHP_URL_HOST);
            if ($host && strcasecmp($request->getHost(), $host) !== 0 && ! in_array($request->getHost(), ['localhost', '127.0.0.1'], true)) {
                return redirect()->away(rtrim($canonical, '/') . $request->getRequestUri(), 301);
            }
        }

        return $next($request);
    }
}

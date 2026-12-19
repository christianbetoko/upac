<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use App\Support\Audience;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Enregistre les pages vues publiques pour le tableau de bord du backoffice.
 * Une seule requête INSERT, exécutée après l'envoi de la réponse (terminate),
 * sur la connexion MySQL déjà ouverte par la page : aucune connexion de plus.
 * Ni cookie, ni IP en clair, ni service externe.
 */
class TrackVisit
{
    /** Préfixes de chemins jamais comptés. */
    protected const EXCLUDED = [
        'backoffice', 'livewire', 'flexpay', 'paiements', 'sitemap.xml', 'robots.txt',
        'up', 'storage', 'build', 'vendor', 'css', 'js', 'images', 'img', 'assets', 'favicon',
        'filament', 'fonts', '.well-known', 'wp-', 'xmlrpc',
    ];

    /** Visite à écrire après l'envoi de la réponse (le middleware est un singleton « scoped »). */
    protected ?array $pending = null;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            if ($this->shouldTrack($request, $response)) {
                $now = Audience::now();
                $day = $now->toDateString();
                $ua = (string) $request->userAgent();

                $this->pending = [
                    'visited_on' => $day,
                    'hour' => (int) $now->format('G'),
                    'visitor' => Audience::fingerprint($request, $day),
                    'path' => mb_substr('/' . ltrim($request->path(), '/'), 0, 255),
                    'referrer_host' => Audience::referrerHost($request),
                    'device' => Audience::device($ua),
                    'browser' => Audience::browser($ua),
                    'created_at' => now(),
                ];
            }
        } catch (Throwable) {
            // La mesure d'audience ne doit jamais casser une page.
        }

        return $response;
    }

    /** Appelé après l'envoi de la réponse au visiteur. */
    public function terminate(Request $request, Response $response): void
    {
        if (! $this->pending) {
            return;
        }

        try {
            SiteVisit::query()->insert($this->pending);
        } catch (Throwable $e) {
            report($e);
        } finally {
            $this->pending = null;
        }
    }

    protected function shouldTrack(Request $request, Response $response): bool
    {
        if (! $request->isMethod('GET') || $request->ajax() || $request->prefetch()
            || $request->headers->has('X-Livewire') || $response->getStatusCode() !== 200) {
            return false;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return false;
        }

        $path = ltrim($request->path(), '/');
        foreach (self::EXCLUDED as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/') || ($prefix !== 'up' && str_starts_with($path, $prefix))) {
                return false;
            }
        }

        if (Audience::isBot($request->userAgent())) {
            return false;
        }

        // Les comptes du backoffice (super-administrateurs et rôles) qui consultent le site ne gonflent pas les chiffres.
        $user = $request->user();

        return ! ($user && ($user->is_admin || ! empty($user->roles)));
    }
}

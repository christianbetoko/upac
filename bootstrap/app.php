<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Langue du site public (/en/… = anglais), avant le routage
        $middleware->prepend(\App\Http\Middleware\SetLocale::class);
        // Adresse temporaire de l'hébergeur → domaine officiel (avant tout le reste)
        $middleware->prepend(\App\Http\Middleware\CanonicalHost::class);
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);

        // Mesure d'audience maison (pages publiques seulement, robots et backoffice exclus).
        $middleware->web(append: [\App\Http\Middleware\TrackVisit::class]);

        // Exclure la route de callback FlexPay du contrôle CSRF
        $middleware->validateCsrfTokens(except: [
            'flexpay/callback',
            // Ou avec un joker si besoin : 'flexpay/*'
        ]);
    })
    // Même instance pour handle() et terminate() : la visite est écrite après l'envoi de la page.
    ->withScopedSingletons([\App\Http\Middleware\TrackVisit::class])
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();

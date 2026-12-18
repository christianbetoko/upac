<?php

namespace App\Support;

/**
 * Langues du site public : français (par défaut, adresses actuelles) et anglais (mêmes adresses précédées de /en).
 */
class Locale
{
    public const DEFAULT = 'fr';

    public const SUPPORTED = ['fr' => 'Français', 'en' => 'English'];

    /** Chemins jamais préfixés par /en (fichiers, backoffice, appels techniques). */
    public const EXCLUDED = ['backoffice', 'livewire', 'storage', 'assets', 'build', 'vendor', 'flexpay', 'paiements', 'newsletter', 'sitemap.xml', 'sw.js', 'manifest.json', 'offline.html', 'favicon', 'filament', 'css', 'js', 'fonts', 'images'];

    public static function current(): string
    {
        return app()->getLocale() === 'en' ? 'en' : 'fr';
    }

    public static function isEn(): bool
    {
        return static::current() === 'en';
    }

    public static function isExcluded(string $path): bool
    {
        $first = explode('/', trim($path, '/'))[0] ?? '';

        return $first !== '' && (in_array($first, self::EXCLUDED, true) || str_starts_with($first, 'livewire'));
    }

    /** Adresse de la page affichée dans une autre langue (pour le bouton FR / EN et les balises hreflang). */
    public static function switchUrl(string $locale): string
    {
        $request = request();
        $path = '/' . ltrim($request->attributes->get('locale_path', $request->getPathInfo()), '/');
        if (static::isExcluded($path)) {
            $path = '/';
        }
        $query = $request->getQueryString();
        $prefix = $locale === 'en' ? '/en' : '';
        $target = $prefix . ($path === '/' && $prefix ? '' : $path);

        return rtrim($request->getSchemeAndHttpHost() . $request->getBaseUrl(), '/') . ($target === '' ? '/' : $target) . ($query ? '?' . $query : '');
    }
}

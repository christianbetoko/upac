<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/**
 * Outils de la mesure d'audience maison : détection des robots, de l'appareil,
 * du navigateur et classement des sources de trafic. Aucune donnée personnelle
 * n'est conservée : l'IP n'entre que dans une empreinte HMAC qui change chaque jour.
 */
class Audience
{
    /** Fragments de user-agent des robots, outils et aperçus de liens. */
    protected const BOT_PATTERN = '/bot|crawl|spider|slurp|scrap|fetch|preview|facebookexternalhit|meta-externalagent|whatsapp|telegram|discord|skype|embedly|quora link|pinterest|vkshare|bingpreview|lighthouse|pagespeed|headless|phantom|puppeteer|playwright|selenium|curl|wget|python|httpclient|okhttp|java\/|go-http|guzzle|axios|node-fetch|postman|insomnia|monitor|uptime|pingdom|statuscake|check|validator|feed|rss|archive|ahrefs|semrush|mj12|dotbot|petal|yandex|baidu|bytespider|gptbot|chatgpt|claude|anthropic|perplexity|ccbot|amazonbot|applebot|qwantify|seznam|sogou|exabot|ia_archiver|libwww|^mozilla\/5\.0$|^$/i';

    public const DEVICES = [
        'desktop' => 'Ordinateur',
        'mobile' => 'Mobile',
        'tablet' => 'Tablette',
    ];

    public const SOURCES = [
        'direct' => 'Accès direct',
        'search' => 'Moteurs de recherche',
        'social' => 'Réseaux sociaux',
        'referral' => 'Autres sites',
    ];

    public static function timezone(): string
    {
        return config('app.event_timezone', 'Africa/Kinshasa');
    }

    /** Maintenant, à l'heure de Kinshasa : les journées d'audience suivent l'heure locale. */
    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(static::timezone());
    }

    public static function today(): string
    {
        return static::now()->toDateString();
    }

    public static function isBot(?string $userAgent): bool
    {
        return (bool) preg_match(self::BOT_PATTERN, trim((string) $userAgent));
    }

    public static function device(string $ua): string
    {
        if (preg_match('/ipad|tablet|kindle|silk|playbook|(android(?!.*mobile))/i', $ua)) {
            return 'tablet';
        }

        return preg_match('/mobi|iphone|ipod|android|blackberry|opera mini|iemobile|windows phone/i', $ua) ? 'mobile' : 'desktop';
    }

    public static function browser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/edg(e|a|ios)?\//i', $ua) => 'Edge',
            (bool) preg_match('/opr\/|opera/i', $ua) => 'Opera',
            (bool) preg_match('/samsungbrowser/i', $ua) => 'Samsung Internet',
            (bool) preg_match('/ucbrowser/i', $ua) => 'UC Browser',
            (bool) preg_match('/firefox|fxios/i', $ua) => 'Firefox',
            (bool) preg_match('/chrome|crios|chromium/i', $ua) => 'Chrome',
            (bool) preg_match('/safari/i', $ua) => 'Safari',
            default => 'Autre',
        };
    }

    /** Domaine du référent, ou null s'il s'agit du site lui-même ou d'un accès direct. */
    public static function referrerHost(Request $request): ?string
    {
        $host = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST);
        if (! $host) {
            return null;
        }

        $host = strtolower(preg_replace('/^www\./i', '', $host));
        $own = strtolower(preg_replace('/^www\./i', '', $request->getHost()));

        return $host === $own ? null : mb_substr($host, 0, 120);
    }

    /** Empreinte anonyme du visiteur pour le jour donné (sel = clé de l'application). */
    public static function fingerprint(Request $request, string $day): string
    {
        return substr(hash_hmac('sha256', $request->ip() . '|' . $request->userAgent() . '|' . $day, (string) config('app.key')), 0, 32);
    }

    public static function sourceOf(?string $host): string
    {
        if (! $host || $host === 'direct') {
            return 'direct';
        }

        if (preg_match('/(^|\.)(google|bing|yahoo|duckduckgo|ecosia|qwant|yandex|baidu|startpage|brave|search)\./i', $host)) {
            return 'search';
        }

        if (preg_match('/(^|\.)(facebook|fb|instagram|t\.co|twitter|x\.com|linkedin|lnkd|youtube|youtu\.be|tiktok|whatsapp|wa\.me|telegram|t\.me|snapchat|pinterest|reddit|threads)/i', $host)) {
            return 'social';
        }

        return 'referral';
    }

    /** Libellé lisible d'un chemin : « / » devient « Accueil ». */
    public static function pageLabel(string $path): string
    {
        return $path === '/' ? 'Accueil' : $path;
    }
}

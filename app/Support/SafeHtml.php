<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Nettoie le HTML saisi dans le backoffice avant de l'afficher au public :
 * supprime scripts, gestionnaires d'événements (onclick…), liens javascript:, styles et iframes non autorisés.
 * Conserve la mise en forme éditoriale, les images, les tableaux et les vidéos YouTube / Vimeo / cartes Google.
 */
class SafeHtml
{
    /** Hôtes autorisés pour les contenus intégrés (iframe). */
    public const EMBED_HOSTS = [
        'www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'youtube-nocookie.com',
        'player.vimeo.com', 'www.google.com', 'maps.google.com', 'open.spotify.com',
    ];

    private static ?HtmlSanitizer $sanitizer = null;

    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $clean = self::sanitizer()->sanitize($html);

        // Iframes : uniquement depuis les plateformes de confiance, en HTTPS.
        return preg_replace_callback('/<iframe\b[^>]*>.*?<\/iframe>/is', function ($m) {
            if (! preg_match('/\ssrc="([^"]+)"/i', $m[0], $src)) {
                return '';
            }
            $url = html_entity_decode($src[1], ENT_QUOTES | ENT_HTML5);
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));

            return str_starts_with($url, 'https://') && in_array($host, self::EMBED_HOSTS, true) ? $m[0] : '';
        }, $clean) ?? '';
    }

    private static function sanitizer(): HtmlSanitizer
    {
        return self::$sanitizer ??= new HtmlSanitizer(
            (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowLinkSchemes(['https', 'http', 'mailto', 'tel'])
                ->allowAttribute('class', '*')
                ->allowAttribute('id', '*')
                ->allowAttribute('style', '*')
                ->allowAttribute('target', 'a')
                ->allowAttribute('width', ['img', 'iframe', 'td', 'th', 'col'])
                ->allowAttribute('height', ['img', 'iframe'])
                ->allowAttribute('colspan', ['td', 'th'])
                ->allowAttribute('rowspan', ['td', 'th'])
                ->allowElement('iframe', ['src', 'title', 'width', 'height', 'allow', 'allowfullscreen', 'frameborder', 'loading', 'referrerpolicy'])
                ->forceAttribute('a', 'rel', 'noopener noreferrer')
                ->withMaxInputLength(500000)
        );
    }
}

<?php

namespace App\Support;

/**
 * Reconnaît les liens de vidéos et d'audios (YouTube, Vimeo, Spotify, SoundCloud)
 * et fournit l'adresse du lecteur intégré et la miniature.
 */
class MediaEmbed
{
    /** @return array{provider: string, id: string}|null */
    public static function parse(?string $url): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        // YouTube : watch?v=, youtu.be/, shorts/, embed/, live/
        if (preg_match('~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return ['provider' => 'youtube', 'id' => $m[1]];
        }

        // Vimeo : vimeo.com/123456789 ou player.vimeo.com/video/123456789
        if (preg_match('~vimeo\.com/(?:video/|channels/[^/]+/|groups/[^/]+/videos/)?(\d{6,12})~', $url, $m)) {
            return ['provider' => 'vimeo', 'id' => $m[1]];
        }

        // Spotify : épisode ou émission
        if (preg_match('~open\.spotify\.com/(?:intl-[a-z]+/)?(episode|show)/([A-Za-z0-9]{22})~', $url, $m)) {
            return ['provider' => 'spotify', 'id' => $m[1] . '/' . $m[2]];
        }

        // SoundCloud : on garde l'adresse complète de la piste
        if (preg_match('~^https://(?:www\.|m\.)?soundcloud\.com/[^\s]+$~', $url)) {
            return ['provider' => 'soundcloud', 'id' => strtok($url, '?')];
        }

        return null;
    }

    public static function isSupported(?string $url): bool
    {
        return static::parse($url) !== null;
    }

    public static function embedUrl(string $provider, string $id, bool $autoplay = false): ?string
    {
        $auto = $autoplay ? 1 : 0;

        return match ($provider) {
            'youtube' => "https://www.youtube-nocookie.com/embed/{$id}?rel=0&modestbranding=1&playsinline=1&autoplay={$auto}",
            'vimeo' => "https://player.vimeo.com/video/{$id}?dnt=1&title=0&byline=0&portrait=0&autoplay={$auto}",
            'spotify' => "https://open.spotify.com/embed/{$id}?utm_source=generator&theme=0",
            'soundcloud' => 'https://w.soundcloud.com/player/?url=' . rawurlencode($id) . '&color=%23fdc72f&auto_play=' . ($autoplay ? 'true' : 'false') . '&visual=true&show_comments=false',
            default => null,
        };
    }

    /** Miniature publique quand le service en fournit une sans clé d'API (YouTube). */
    public static function thumbnailUrl(string $provider, string $id): ?string
    {
        return $provider === 'youtube' ? "https://i.ytimg.com/vi/{$id}/hqdefault.jpg" : null;
    }

    public static function providerLabel(string $provider): string
    {
        return ['youtube' => 'YouTube', 'vimeo' => 'Vimeo', 'spotify' => 'Spotify', 'soundcloud' => 'SoundCloud'][$provider] ?? ucfirst($provider);
    }

    /** Lecteur vidéo (16/9) ou audio (bandeau) ? */
    public static function isVideo(string $provider): bool
    {
        return in_array($provider, ['youtube', 'vimeo'], true);
    }
}

<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\MediaEmbed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Vidéo de la galerie (YouTube ou Vimeo). Le service et l'identifiant sont déduits du lien. */
class MediaVideo extends Model
{
    use Publishable;

    public const CATEGORIES = [
        'campus' => 'Vie du campus',
        'ceremonies' => 'Cérémonies',
        'conferences' => 'Conférences & débats',
        'cours' => 'Cours & tutoriels',
        'temoignages' => 'Témoignages',
        'institutionnel' => 'Films institutionnels',
    ];

    protected $fillable = [
        'user_id', 'title', 'slug', 'description', 'url', 'provider', 'video_id', 'thumbnail', 'category',
        'duration', 'is_featured', 'status', 'published_at', 'views_count',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (MediaVideo $video) {
            if ($video->isDirty('url') || ! $video->video_id) {
                $parsed = MediaEmbed::parse($video->url);
                $video->provider = $parsed['provider'] ?? 'youtube';
                $video->video_id = $parsed['id'] ?? '';
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function embedUrl(bool $autoplay = true): ?string
    {
        return MediaEmbed::embedUrl($this->provider, $this->video_id, $autoplay);
    }

    /** Miniature personnalisée, sinon celle de YouTube. */
    public function thumbnailUrl(): ?string
    {
        return $this->storageUrl($this->thumbnail) ?? MediaEmbed::thumbnailUrl($this->provider, $this->video_id);
    }

    public function providerLabel(): string
    {
        return MediaEmbed::providerLabel($this->provider);
    }

    public function excerpt(int $limit = 140): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->description))), $limit);
    }
}

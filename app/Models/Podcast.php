<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use App\Support\MediaEmbed;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Épisode de podcast ou interview : fichier audio téléversé et/ou lien YouTube, Spotify, SoundCloud. */
class Podcast extends Model
{
    use Publishable;

    public const TYPES = [
        'podcast' => 'Podcast',
        'interview' => 'Interview',
    ];

    protected $fillable = [
        'user_id', 'title', 'slug', 'type', 'episode_number', 'guest_name', 'guest_role', 'guest_photo',
        'host_name', 'summary', 'content', 'cover', 'audio_file', 'media_url', 'duration', 'is_featured',
        'status', 'published_at', 'plays_count',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'episode_number' => 'integer',
        'plays_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    public function coverUrl(): ?string
    {
        return $this->storageUrl($this->cover)
            ?? $this->storageUrl($this->guest_photo)
            ?? (($embed = $this->embed()) ? MediaEmbed::thumbnailUrl($embed['provider'], $embed['id']) : null);
    }

    public function guestPhotoUrl(): ?string
    {
        return $this->storageUrl($this->guest_photo);
    }

    public function audioUrl(): ?string
    {
        return $this->storageUrl($this->audio_file);
    }

    /** @return array{provider: string, id: string}|null */
    public function embed(): ?array
    {
        return MediaEmbed::parse($this->media_url);
    }

    public function embedUrl(bool $autoplay = false): ?string
    {
        $embed = $this->embed();

        return $embed ? MediaEmbed::embedUrl($embed['provider'], $embed['id'], $autoplay) : null;
    }

    public function isVideo(): bool
    {
        $embed = $this->embed();

        return ! $this->audio_file && $embed && MediaEmbed::isVideo($embed['provider']);
    }

    /** « Épisode 12 » ou le type. */
    public function label(): string
    {
        return $this->type === 'podcast' && $this->episode_number ? 'Épisode ' . $this->episode_number : $this->typeLabel();
    }

    public function excerpt(int $limit = 160): string
    {
        $text = $this->summary ?: strip_tags(preg_replace('/<\/(p|div|li|h[1-6])>|<br\s*\/?>/i', ' ', (string) $this->content));

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit);
    }
}

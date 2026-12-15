<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** Album de la galerie photos. */
class MediaAlbum extends Model
{
    use Publishable;

    public const CATEGORIES = [
        'campus' => 'Vie du campus',
        'ceremonies' => 'Cérémonies & collations',
        'evenements' => 'Événements & conférences',
        'academique' => 'Vie académique',
        'sport_culture' => 'Sport & culture',
        'partenariats' => 'Visites & partenariats',
    ];

    protected $fillable = [
        'user_id', 'title', 'slug', 'description', 'cover', 'category', 'event_date', 'location',
        'is_featured', 'status', 'published_at', 'views_count',
    ];

    protected $casts = [
        'event_date' => 'date',
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MediaAlbumPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    /** Couverture choisie, sinon la première photo de l'album. */
    public function coverUrl(): ?string
    {
        if ($this->cover) {
            return $this->storageUrl($this->cover);
        }

        $first = $this->relationLoaded('photos') ? $this->photos->first() : $this->photos()->first();

        return $first ? $this->storageUrl($first->image) : null;
    }

    public function excerpt(int $limit = 140): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->description))), $limit);
    }
}

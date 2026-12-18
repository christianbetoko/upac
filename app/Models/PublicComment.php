<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Commentaire d'un visiteur, visible sur le site seulement une fois approuvé au backoffice. */
class PublicComment extends Model
{
    /** Statuts du circuit de modération (le code s'appuie sur ces valeurs). */
    public const STATUSES = ['pending' => 'En attente', 'approved' => 'Publié', 'rejected' => 'Refusé'];

    /** Contenus commentables : alias utilisé sur le site => [modèle, libellé]. */
    public const TYPES = [
        'post' => [Post::class, 'Actualité'],
        'communique' => [Communique::class, 'Communiqué'],
        'publication' => [Publication::class, 'Publication / revue'],
        'event' => [Event::class, 'Événement'],
        'album' => [MediaAlbum::class, 'Album photos'],
        'video' => [MediaVideo::class, 'Vidéo'],
        'podcast' => [Podcast::class, 'Podcast'],
    ];

    protected $table = 'public_comments';

    protected $fillable = [
        'commentable_type', 'commentable_id', 'author_name', 'author_email', 'content',
        'status', 'admin_reply', 'approved_at', 'replied_at', 'visitor_hash', 'locale',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'replied_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (PublicComment $comment) {
            if ($comment->status === 'approved' && ! $comment->approved_at) {
                $comment->approved_at = now();
            }
            if ($comment->isDirty('admin_reply') && filled($comment->admin_reply)) {
                $comment->replied_at = now();
            }
        });
    }

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public static function classFor(string $alias): ?string
    {
        return self::TYPES[$alias][0] ?? null;
    }

    public function typeLabel(): string
    {
        foreach (self::TYPES as [$class, $label]) {
            if ($class === $this->commentable_type) {
                return $label;
            }
        }

        return class_basename((string) $this->commentable_type);
    }

    public function contentTitle(): string
    {
        return (string) ($this->commentable?->title ?? '—');
    }

    /** Adresse publique du contenu commenté. */
    public function contentUrl(): ?string
    {
        $c = $this->commentable;
        if (! $c) {
            return null;
        }

        return match ($this->commentable_type) {
            Post::class => $c->subCategory ? route('single-post', ['subCategory' => $c->subCategory->slug, 'slug' => $c->slug]) : null,
            Communique::class => route('communique-details', $c->slug),
            Publication::class => route('media.publication', $c->slug),
            Event::class => route('event-details', $c->slug),
            MediaAlbum::class => route('media.album', $c->slug),
            MediaVideo::class => route('media.videos') . '?video=' . urlencode($c->slug),
            Podcast::class => route('media.podcast', $c->slug),
            default => null,
        };
    }
}

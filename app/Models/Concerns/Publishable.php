<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Contenu publiable de la médiathèque : colonnes `status` (draft, published, archived)
 * et `published_at` (une date future programme la publication).
 */
trait Publishable
{
    public static function statuses(): array
    {
        return [
            'draft' => 'Brouillon',
            'published' => 'Publié',
            'archived' => 'Archivé',
        ];
    }

    /** Publiés et dont la date de publication est atteinte. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->whereDate('published_at', '<=', today());
    }

    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderByDesc('published_at')->orderByDesc('id');
    }

    /** URL publique d'un fichier du disque public (ou null). */
    protected function storageUrl(?string $path): ?string
    {
        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    }
}

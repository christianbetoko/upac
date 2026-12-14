<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Membre de l'UPAC (direction, personnel administratif, corps académique). Les alumni ont leur propre modèle (Alumnus).
 * Les blocs des pages statiques font référence aux membres : une modification ici se répercute partout.
 */
class Member extends Model
{
    public const CATEGORIES = [
        'direction' => 'Direction & gouvernance',
        'administration' => 'Personnel administratif',
        'academique' => 'Corps académique',
    ];

    protected $fillable = [
        'name', 'slug', 'category', 'role', 'department', 'country',
        'photo', 'headline', 'bio', 'status', 'sort',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Member $member) {
            if (blank($member->slug)) {
                $base = Str::slug($member->name) ?: 'membre';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($member->getKey())->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $member->slug = $slug;
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort')->orderBy('name');
    }

    public function categoryLabel(): ?string
    {
        return static::CATEGORIES[$this->category] ?? null;
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    /** Initiales sans les titres (Professeur, C.T, Madame...). */
    public function initials(): string
    {
        return Str::of($this->name)
            ->replaceMatches('/^((Prof\.?|Professeur|Émérite|C\.T\.?|Madame|Monsieur|SEM)\s+)+/iu', '')
            ->explode(' ')
            ->filter()
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->join('');
    }

    /** Éléments de la fiche affichée sur le site : [icône, libellé, valeur], seulement ceux qui sont renseignés. */
    public function facts(): array
    {
        return array_values(array_filter([
            ['ri-briefcase-4-line', 'Fonction', $this->role],
            ['ri-building-2-line', 'Service', $this->department],
            ['ri-group-line', 'Catégorie', $this->categoryLabel()],
            ['ri-map-pin-2-line', 'Pays', $this->country],
        ], fn ($fact) => filled($fact[2])));
    }

    /** Le membre a-t-il une présentation (accroche ou biographie) à afficher ? */
    public function hasProfile(): bool
    {
        return filled($this->headline) || filled($this->bio);
    }

    /** Données pour la fenêtre « fiche » des blocs équipe (Alpine). */
    public function toCard(): array
    {
        return [
            'name' => $this->name,
            'role' => $this->role,
            'photo' => $this->photoUrl(),
            'initials' => $this->initials(),
            'headline' => $this->headline,
            'bio' => $this->bio,
            'facts' => $this->facts(),
        ];
    }

    /** Liste pour les menus déroulants de l'administration : « Nom — fonction ». */
    public static function options(?string $category = null): array
    {
        return static::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->ordered()
            ->get(['id', 'name', 'role', 'status'])
            ->mapWithKeys(fn (Member $m) => [$m->id => $m->name . ($m->role ? ' — ' . $m->role : '') . ($m->status ? '' : ' (masqué)')])
            ->all();
    }

    /**
     * Membres d'un bloc de page : toute une catégorie, ou une sélection (dans l'ordre choisi).
     */
    public static function forBlock(array $data): Collection
    {
        if (($data['mode'] ?? 'category') === 'selection') {
            $ids = array_values(array_map('intval', (array) ($data['members'] ?? [])));

            return static::active()->whereIn('id', $ids)->get()
                ->sortBy(fn (Member $m) => array_search($m->id, $ids, true))
                ->values();
        }

        return filled($data['category'] ?? null)
            ? static::active()->where('category', $data['category'])->ordered()->get()
            : new Collection();
    }

    public static function findActive(mixed $id): ?self
    {
        return $id ? static::active()->find($id) : null;
    }
}

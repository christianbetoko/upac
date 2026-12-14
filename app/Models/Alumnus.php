<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Ancien étudiant de l'UPAC, affiché dans les blocs « Témoignages / alumni » des pages statiques.
 */
class Alumnus extends Model
{
    protected $table = 'alumni';

    protected $fillable = [
        'name', 'slug', 'photo', 'degree', 'faculty', 'graduation_year', 'country',
        'current_position', 'headline', 'testimony', 'is_featured', 'status', 'sort',
    ];

    protected $casts = [
        'graduation_year' => 'integer',
        'is_featured' => 'boolean',
        'status' => 'boolean',
        'sort' => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (Alumnus $alumnus) {
            if (blank($alumnus->slug)) {
                $base = Str::slug($alumnus->name) ?: 'alumni';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($alumnus->getKey())->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $alumnus->slug = $slug;
            }
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort')->orderBy('name');
    }

    public function photoUrl(): ?string
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    /** Ligne de présentation : « Maire de Parakou — Master en droit à l'UPAC (2015) ». */
    public function subtitle(): string
    {
        $degree = $this->degree
            ? $this->degree . ' à l\'UPAC' . ($this->graduation_year ? ' (' . $this->graduation_year . ')' : '')
            : null;

        return collect([$this->current_position, $degree])->filter()->join(' — ');
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->replaceMatches('/^((Prof\.?|Professeur|Dr\.?|Madame|Monsieur)\s+)+/iu', '')
            ->explode(' ')
            ->filter()
            ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->take(2)
            ->join('');
    }

    public static function options(): array
    {
        return static::query()->ordered()->get(['id', 'name', 'degree', 'status'])
            ->mapWithKeys(fn (Alumnus $a) => [$a->id => $a->name . ($a->degree ? ' — ' . $a->degree : '') . ($a->status ? '' : ' (masqué)')])
            ->all();
    }

    /** Alumni d'un bloc : tous, seulement ceux mis en avant, ou une sélection dans l'ordre choisi. */
    public static function forBlock(array $data): Collection
    {
        return match ($data['mode'] ?? 'all') {
            'selection' => (function () use ($data) {
                $ids = array_values(array_map('intval', (array) ($data['alumni'] ?? [])));

                return static::active()->whereIn('id', $ids)->get()
                    ->sortBy(fn (Alumnus $a) => array_search($a->id, $ids, true))
                    ->values();
            })(),
            'featured' => static::active()->where('is_featured', true)->ordered()->get(),
            default => static::active()->ordered()->get(),
        };
    }
}

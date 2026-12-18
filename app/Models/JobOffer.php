<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/** Offre de la rubrique Carrières (stage, emploi, recrutement de l'université…). */
class JobOffer extends Model
{
    use \App\Models\Concerns\HasTranslations;

    protected $fillable = [
        'title', 'slug', 'type', 'organization', 'location', 'contract', 'department_id',
        'summary', 'description', 'requirements', 'how_to_apply', 'apply_url', 'apply_email',
        'deadline', 'status', 'published_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'published_at' => 'datetime',
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (JobOffer $offer) {
            if (blank($offer->slug)) {
                $base = Str::slug($offer->title) ?: 'offre';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->whereKeyNot($offer->id)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $offer->slug = $slug;
            }
            if ($offer->status && ! $offer->published_at) {
                $offer->published_at = now();
            }
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** Offres publiées (les offres clôturées restent visibles, marquées comme telles). */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', true)->where(fn ($q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where(fn ($q) => $q->whereNull('deadline')->orWhereDate('deadline', '>=', today()));
    }

    public function isClosed(): bool
    {
        return $this->deadline !== null && $this->deadline->lt(today());
    }

    public function typeLabel(): string
    {
        return LookupOption::label('job_type', $this->type, (string) $this->type);
    }

    public function typeIcon(): string
    {
        return collect(LookupOption::grouped()['job_type'] ?? [])->firstWhere('value', $this->type)['icon'] ?? 'ri-briefcase-line';
    }
}

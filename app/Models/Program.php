<?php

namespace App\Models;

use App\Models\Concerns\HasDocument;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

/**
 * Parcours / diplôme d'une filière (ex. Licence en Génie Informatique).
 */
class Program extends Model
{
    use HasDocument;

    public const DEGREES = [
        'licence' => 'Licence',
        'master' => 'Master',
        'doctorat' => 'Doctorat',
        'certificat' => 'Certificat',
    ];

    protected $fillable = [
        'department_id', 'name', 'short_name', 'slug', 'degree', 'mention', 'diploma',
        'duration_years', 'credits', 'hours_label', 'summary', 'description',
        'skills', 'careers', 'key_courses', 'specialties', 'admission_requirements', 'apply_url',
        'image', 'document', 'document_name', 'document_title', 'downloads_count', 'sort', 'status',
    ];

    protected $casts = [
        'skills' => 'array',
        'careers' => 'array',
        'key_courses' => 'array',
        'specialties' => 'array',
        'status' => 'boolean',
        'duration_years' => 'integer',
        'credits' => 'integer',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(ProgramCourse::class)->orderBy('semester')->orderBy('sort')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function degreeLabel(): string
    {
        return self::DEGREES[$this->degree] ?? ucfirst((string) $this->degree);
    }

    /** Libellé court : « Licence », « Master »... */
    public function label(): string
    {
        return $this->short_name ?: $this->degreeLabel();
    }

    /** Préfixe des années : L pour Licence, M pour Master, D pour Doctorat. */
    public function yearPrefix(): string
    {
        return match ($this->degree) {
            'master' => 'M',
            'doctorat' => 'D',
            default => 'L',
        };
    }

    /** Liste de textes issue d'un champ répéteur simple. */
    public function listOf(string $field): Collection
    {
        return collect($this->{$field} ?? [])
            ->map(fn ($item) => is_array($item) ? ($item['text'] ?? null) : $item)
            ->filter()
            ->values();
    }

    /**
     * Cours groupés par semestre avec totaux :
     * [semestre => ['courses' => Collection, 'cm' =>, 'td' =>, 'tp' =>, 'hours' =>, 'credits' =>]]
     */
    public function semesters(): Collection
    {
        return $this->courses->groupBy('semester')->map(fn (Collection $courses, $semester) => [
            'number' => (int) $semester,
            'year' => (int) ceil($semester / 2),
            'courses' => $courses,
            'groups' => $courses->groupBy(fn ($c) => $c->unit_type ?: 'autre'),
            'cm' => $courses->sum('cm_hours'),
            'td' => $courses->sum('td_hours'),
            'tp' => $courses->sum('tp_hours'),
            'hours' => $courses->sum(fn ($c) => $c->totalHours()),
            'credits' => $courses->sum('credits'),
        ])->sortKeys();
    }

    public function totalHours(): int
    {
        return (int) $this->courses->sum(fn ($c) => $c->totalHours());
    }

    public function documentLabel(): string
    {
        return $this->document_title ?: 'Programme officiel — ' . $this->name;
    }

    protected function documentFilePrefix(): string
    {
        return 'programme';
    }

    /** Utilisé par HasDocument::downloadName(). */
    public function getTitleAttribute(): string
    {
        return $this->name;
    }
}

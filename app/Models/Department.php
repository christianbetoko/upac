<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Department extends Model
{
    use \App\Models\Concerns\HasTranslations;

    use HasFactory;


    protected $fillable = [
        'name', 'faculty_id', 'icon', 'image', 'slug', 'description', 'status',
        // Contenu de la page publique de la filière
        'tagline', 'content', 'key_figures', 'highlights', 'partners', 'gallery', 'admission_steps',
        'contact_phone', 'contact_email', 'location', 'meta_description', 'sort',
    ];

    protected $casts = [
        'status' => 'boolean',
        'key_figures' => 'array',
        'highlights' => 'array',
        'partners' => 'array',
        'gallery' => 'array',
        'admission_steps' => 'array',
    ];

    protected static function booted(): void
    {
        // Le menu liste les filières : on le rafraîchit quand une filière change
        static::saved(fn () => MenuItem::flush());
        static::deleted(fn () => MenuItem::flush());
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class)->orderBy('sort')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function coverUrl(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset('assets/upacvue.jpg');
    }

    /** La filière relève-t-elle du numérique (visuels « tech ») ? */
    public function isTech(): bool
    {
        return Str::contains((string) $this->slug, ['informatique', 'numerique', 'reseau']);
    }

    /**
     * Photos ajoutées depuis l'administration, éventuellement filtrées par section.
     *
     * @return Collection<int, array{url: string, caption: ?string, context: string}>
     */
    public function photos(?string $context = null): Collection
    {
        return collect($this->gallery ?? [])
            ->filter(fn ($item) => ! empty($item['image']))
            ->map(fn ($item) => [
                'url' => asset('storage/' . $item['image']),
                'caption' => filled($item['caption'] ?? null) ? $item['caption'] : null,
                'context' => \App\Models\LookupOption::has('department_photo_context', $item['context'] ?? null) ? $item['context'] : 'vie',
            ])
            ->when($context, fn ($photos) => $photos->where('context', $context))
            ->values();
    }

    /**
     * Photos d'une section, ou à défaut des photos du campus adaptées à la filière,
     * pour qu'aucune page ne reste purement textuelle tant que l'admin n'a rien ajouté.
     */
    public function photosOrDefault(string $context, int $limit = 3): Collection
    {
        $photos = $this->photos($context);
        if ($photos->isNotEmpty()) {
            return $photos->take($limit);
        }

        $defaults = [
            'salle-informatique' => 'Salle informatique de l\'UPAC',
            'salle-de-cours' => 'Une salle de cours de l\'UPAC',
            'bibliotheque' => 'La bibliothèque universitaire',
            'amphitheatre' => 'Cours en amphithéâtre',
            'facade-upac' => 'Le campus de l\'UPAC',
        ];
        $byContext = [
            'presentation' => $this->isTech() ? ['salle-informatique', 'salle-de-cours'] : ['amphitheatre', 'bibliotheque'],
            'pratique' => $this->isTech() ? ['salle-informatique', 'salle-de-cours', 'bibliotheque'] : ['salle-de-cours', 'bibliotheque', 'amphitheatre'],
            'debouches' => ['facade-upac'],
        ];

        return collect($byContext[$context] ?? [])
            ->filter(fn ($name) => is_file(public_path('storage/pages/seed/' . $name . '.jpg')))
            ->map(fn ($name) => [
                'url' => asset('storage/pages/seed/' . $name . '.jpg'),
                'caption' => $defaults[$name],
                'context' => $context,
                'default' => true,
            ])
            ->take($limit)
            ->values();
    }
}

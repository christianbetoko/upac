<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Page extends Model
{
    use \App\Models\Concerns\HasTranslations;

    /** Rubriques proposées dans l'administration (reprennent le menu du site). */
    public const GROUPS = [
        'universite' => "L'université",
        'gouvernance' => 'Gouvernance',
        'organisation' => 'Organisation',
        'campus' => 'Campus & vie étudiante',
        'formations' => 'Formations',
        'admissions' => 'Admissions',
        'recherche' => 'Recherche',
        'mediatheque' => 'Médiathèque',
        'autre' => 'Autre',
    ];

    protected $fillable = [
        'title', 'slug', 'menu_group', 'eyebrow', 'subtitle', 'hero_image',
        'sections', 'meta_description', 'status', 'sort',
    ];

    protected $casts = [
        'sections' => 'array',
        'status' => 'boolean',
        'sort' => 'integer',
    ];

    /** Slugs publiés, chargés une seule fois par requête (pour le menu). */
    protected static ?array $publishedSlugs = null;

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    /**
     * Lien vers une page statique, ou « # » tant qu'elle n'existe pas / n'est pas publiée.
     * Utilisé dans le menu : une page créée dans l'administration y apparaît automatiquement.
     */
    public static function link(string $slug): string
    {
        if (static::$publishedSlugs === null) {
            try {
                static::$publishedSlugs = Schema::hasTable('pages')
                    ? static::active()->pluck('slug')->flip()->all()
                    : [];
            } catch (\Throwable) {
                static::$publishedSlugs = [];
            }
        }

        return isset(static::$publishedSlugs[$slug]) ? route('page', $slug) : '#';
    }

    public static function flushLinks(): void
    {
        static::$publishedSlugs = null;
    }

    protected static function booted(): void
    {
        static::saved(function () {
            static::flushLinks();
            MenuItem::flush();
        });
        static::deleted(function () {
            static::flushLinks();
            MenuItem::flush();
        });
    }

    public function groupLabel(): ?string
    {
        return isset(static::GROUPS[$this->menu_group]) ? __(static::GROUPS[$this->menu_group]) : null;
    }

    public function heroUrl(): string
    {
        return $this->hero_image
            ? asset('storage/' . $this->hero_image)
            : asset('assets/images/bg/banner-bg-thumb-01.webp');
    }

    /** Blocs de contenu sous la forme [type, data], en ignorant les blocs vides. */
    public function blocks(): array
    {
        $sections = \App\Support\Locale::isEn() && filled(data_get($this->translations, 'en.sections')) ? data_get($this->translations, 'en.sections') : $this->sections;

        return collect($sections ?? [])
            ->filter(fn ($block) => is_array($block) && ! empty($block['type']))
            ->map(fn ($block) => ['type' => $block['type'], 'data' => $block['data'] ?? []])
            ->values()
            ->all();
    }

    /** Ancres du sommaire : les blocs qui ont un titre. */
    public function outline(): array
    {
        return collect($this->blocks())
            ->map(fn ($block, $i) => ['id' => 'section-' . ($i + 1), 'title' => $block['data']['title'] ?? null])
            ->filter(fn ($item) => filled($item['title']))
            ->values()
            ->all();
    }
}

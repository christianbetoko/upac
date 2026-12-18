<?php

namespace App\Support;

/**
 * Registre des listes de référence gérées dans le backoffice (menu « Listes de référence »).
 * Seules la définition des listes et les valeurs dont le code dépend (« protégées ») sont ici :
 * les options elles-mêmes vivent en base (table lookup_options) et se gèrent depuis le backoffice.
 */
class Lookups
{
    /**
     * clé => [libellé, [modèle, colonne] utilisant la liste, ajout de nouvelles options autorisé]
     */
    public const LISTS = [
        'communique_category' => ['label' => 'Catégories des communiqués', 'usage' => [\App\Models\Communique::class, 'category'], 'extensible' => true],
        'album_category' => ['label' => 'Catégories d\'albums photos', 'usage' => [\App\Models\MediaAlbum::class, 'category'], 'extensible' => true],
        'video_category' => ['label' => 'Catégories de vidéos', 'usage' => [\App\Models\MediaVideo::class, 'category'], 'extensible' => true],
        'brand_asset_category' => ['label' => 'Catégories des ressources de marque', 'usage' => [\App\Models\BrandAsset::class, 'category'], 'extensible' => true],
        'member_category' => ['label' => 'Catégories des membres', 'usage' => [\App\Models\Member::class, 'category'], 'extensible' => true],
        'publication_type' => ['label' => 'Types de publications', 'usage' => [\App\Models\Publication::class, 'type'], 'extensible' => true],
        'podcast_type' => ['label' => 'Types de podcasts', 'usage' => [\App\Models\Podcast::class, 'type'], 'extensible' => true],
        'program_degree' => ['label' => 'Diplômes des programmes', 'usage' => [\App\Models\Program::class, 'degree'], 'extensible' => true],
        'course_unit_type' => ['label' => 'Types d\'unités d\'enseignement', 'usage' => [\App\Models\ProgramCourse::class, 'unit_type'], 'extensible' => true],
        'speaker_role' => ['label' => 'Rôles des intervenants', 'usage' => [\App\Models\EventSpeakerRelation::class, 'role'], 'extensible' => true],
        'department_photo_context' => ['label' => 'Emplacements des photos de filière', 'usage' => null, 'extensible' => false],
        'event_currency' => ['label' => 'Devises des événements', 'usage' => [\App\Models\Event::class, 'money'], 'extensible' => true],
        'gender' => ['label' => 'Genres (formulaire d\'admission)', 'usage' => [\App\Models\Admission::class, 'gender'], 'extensible' => true],
        'job_type' => ['label' => 'Types d\'offres (Carrières)', 'usage' => [\App\Models\JobOffer::class, 'type'], 'extensible' => true],
        'document_type' => ['label' => 'Types de documents vérifiables', 'usage' => [\App\Models\Diploma::class, 'document_type'], 'extensible' => true],
    ];

    public static function label(string $list): string
    {
        return self::LISTS[$list]['label'] ?? $list;
    }

    public static function options(): array
    {
        return collect(self::LISTS)->map(fn ($d) => $d['label'])->sort()->all();
    }

    public static function isExtensible(string $list): bool
    {
        return (bool) (self::LISTS[$list]['extensible'] ?? true);
    }

    /** Nombre de contenus qui utilisent une option (une option utilisée ne peut pas être supprimée). */
    public static function usageCount(string $list, string $value): int
    {
        $usage = self::LISTS[$list]['usage'] ?? null;
        if (! $usage) {
            return 0;
        }
        [$model, $column] = $usage;

        try {
            return $model::query()->where($column, $value)->count();
        } catch (\Throwable) {
            return 0;
        }
    }
}

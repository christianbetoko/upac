<?php

namespace App\Support;

use App\Models;

/**
 * Rôles du backoffice : chaque rôle donne accès à des rubriques en modification (manage) ou en lecture seule (read).
 * Un compte peut cumuler plusieurs rôles. Le super-administrateur (users.is_admin) a accès à tout.
 * Rubriques réservées au super-administrateur : comptes, fiche Entreprise, menu, pages du site,
 * listes déroulantes, réseaux sociaux, newsletter et abonnés.
 */
class BackofficeRoles
{
    public const ROLES = [
        'communication' => [
            'label' => 'Communication',
            'description' => 'Actualités, événements, communiqués officiels et modération des commentaires',
            'color' => 'info',
            'manage' => [
                Models\Post::class, Models\Category::class, Models\SubCategory::class,
                Models\Event::class, Models\EventSpeaker::class, Models\EventSpeakerRelation::class, Models\EventParticipant::class,
                Models\Communique::class, Models\PublicComment::class,
            ],
            'read' => [],
        ],
        'medias' => [
            'label' => 'Médias',
            'description' => 'Albums photos, vidéos, podcasts, vie du campus, slides de l\'accueil et ressources de marque',
            'color' => 'primary',
            'manage' => [
                Models\MediaAlbum::class, Models\MediaAlbumPhoto::class, Models\MediaVideo::class, Models\Podcast::class,
                Models\CampusLifePhoto::class, Models\Slide::class, Models\BrandAsset::class,
            ],
            'read' => [],
        ],
        'admissions' => [
            'label' => 'Admissions',
            'description' => 'Dossiers de candidature et vérification des diplômes ; paiements en lecture seule',
            'color' => 'warning',
            'manage' => [Models\Admission::class, Models\Diploma::class],
            'read' => [Models\Payment::class],
        ],
        'finance' => [
            'label' => 'Finance',
            'description' => 'Paiements et comptes bancaires ; dossiers d\'admission en lecture seule',
            'color' => 'success',
            'manage' => [Models\Payment::class, Models\CompteBancaire::class],
            'read' => [Models\Admission::class],
        ],
        'academique' => [
            'label' => 'Académique',
            'description' => 'Facultés, filières, niveaux, parcours et programmes, collecte des programmes, revues et membres',
            'color' => 'danger',
            'manage' => [
                Models\Faculty::class, Models\Department::class, Models\Level::class,
                Models\Program::class, Models\ProgramCourse::class, Models\ProgramRequest::class,
                Models\Publication::class, Models\Member::class,
            ],
            'read' => [],
        ],
        'accueil' => [
            'label' => 'Accueil & information',
            'description' => 'FAQ et conversations de l\'assistant Will',
            'color' => 'gray',
            'manage' => [Models\Faq::class, Models\CategoryFaq::class, Models\ChatConversation::class],
            'read' => [],
        ],
        'carrieres' => [
            'label' => 'Carrières & Alumni',
            'description' => 'Offres d\'emploi et de stage, alumni et chiffres clés',
            'color' => 'gray',
            'manage' => [Models\JobOffer::class, Models\Alumnus::class, Models\Stat::class],
            'read' => [],
        ],
    ];

    /** Actions qui ne modifient rien : permises en lecture seule. */
    public const READ_ABILITIES = ['viewAny', 'view'];

    /** [clé => libellé] pour les formulaires. */
    public static function options(): array
    {
        return array_map(fn ($r) => $r['label'], self::ROLES);
    }

    /** [clé => description] pour l'aide sous les cases à cocher. */
    public static function descriptions(): array
    {
        return array_map(fn ($r) => $r['description'], self::ROLES);
    }

    public static function label(string $role): string
    {
        return self::ROLES[$role]['label'] ?? $role;
    }

    /** Rôles valides parmi ceux donnés. */
    public static function clean(?array $roles): array
    {
        return array_values(array_intersect(array_keys(self::ROLES), (array) $roles));
    }

    /** Ces rôles permettent-ils de modifier ce modèle ? */
    public static function canManage(array $roles, string $class): bool
    {
        foreach (self::clean($roles) as $role) {
            if (in_array($class, self::ROLES[$role]['manage'], true)) {
                return true;
            }
        }

        return false;
    }

    /** Ces rôles permettent-ils au moins de consulter ce modèle ? */
    public static function canRead(array $roles, string $class): bool
    {
        if (self::canManage($roles, $class)) {
            return true;
        }
        foreach (self::clean($roles) as $role) {
            if (in_array($class, self::ROLES[$role]['read'], true)) {
                return true;
            }
        }

        return false;
    }
}

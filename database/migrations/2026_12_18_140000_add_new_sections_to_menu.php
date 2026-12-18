<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Nouvelles rubriques du menu : Admissions, Recherche, Carrières, Plan d'accès, Vérification des diplômes.
 * « Médias » rejoint « Actualités » (méga-menu à deux colonnes) pour garder un menu lisible.
 * Ne touche qu'aux éléments encore dans leur état d'origine : les changements faits au backoffice sont respectés.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menu_items') || DB::table('menu_items')->whereNull('parent_id')->where('label', 'Admissions')->exists()) {
            return;
        }

        $now = now();
        $add = function (?int $parent, string $label, string $type, array $extra = [], int $sort = 0) use ($now): int {
            return DB::table('menu_items')->insertGetId(array_merge([
                'parent_id' => $parent, 'label' => $label, 'type' => $type, 'page_slug' => null, 'route' => null, 'url' => null,
                'icon' => null, 'new_tab' => false, 'is_active' => true, 'sort' => $sort, 'promo' => null,
                'created_at' => $now, 'updated_at' => $now,
            ], $extra));
        };
        $root = fn (string $label) => DB::table('menu_items')->whereNull('parent_id')->where('label', $label)->first();

        // Ordre des rubriques : Accueil, L'université, Formations, Admissions, Recherche, Actualités, Contact
        $order = ['Accueil' => 1, "L'université" => 2, 'Formations' => 3, 'Actualités' => 6, 'Médias' => 7, 'Contact' => 8];
        foreach ($order as $label => $sort) {
            DB::table('menu_items')->whereNull('parent_id')->where('label', $label)->update(['sort' => $sort]);
        }

        // Admissions (méga-menu)
        $adm = $add(null, 'Admissions', 'none', ['promo' => json_encode([
            'tag' => 'Inscriptions ouvertes', 'title' => 'Année académique {annee}', 'cta' => "Je m'inscris",
            'url' => '/admission', 'image' => 'pages/seed/facade-upac.jpg', 'style' => 'photo',
        ])], 4);
        $col = $add($adm, 'Candidater', 'none', ['icon' => 'ri-file-edit-line'], 1);
        $add($col, 'Déposer ma candidature', 'route', ['route' => 'admission'], 1);
        $add($col, 'Procédure d\'admission', 'page', ['page_slug' => 'procedure-admission'], 2);
        $add($col, 'Frais et bourses', 'page', ['page_slug' => 'frais-et-bourses'], 3);
        $add($col, 'Calendrier académique', 'page', ['page_slug' => 'calendrier-academique'], 4);
        $col = $add($adm, 'S\'informer', 'none', ['icon' => 'ri-compass-3-line'], 2);
        $add($col, 'Quelle filière pour moi ?', 'route', ['route' => 'orientation'], 1);
        $add($col, 'Étudiants internationaux', 'page', ['page_slug' => 'etudiants-internationaux'], 2);
        $add($col, 'Questions fréquentes', 'route', ['route' => 'faq'], 3);
        $add($col, 'Plan d\'accès', 'route', ['route' => 'access'], 4);
        $col = $add($adm, 'Services', 'none', ['icon' => 'ri-apps-2-line'], 3);
        $add($col, 'Carrières : stages et emplois', 'route', ['route' => 'careers'], 1);
        $add($col, 'Vérifier un diplôme', 'route', ['route' => 'verification'], 2);
        $add($col, 'Espace étudiant (ENT)', 'route', ['route' => 'ent', 'new_tab' => true], 3);

        // Formations : colonne « S'orienter »
        if ($form = $root('Formations')) {
            $col = $add($form->id, 'S\'orienter', 'none', ['icon' => 'ri-compass-3-line'], 5);
            $add($col, 'Quelle filière pour moi ?', 'route', ['route' => 'orientation'], 1);
            $add($col, 'Le système LMD', 'page', ['page_slug' => 'systeme-lmd'], 2);
            $add($col, 'Procédure d\'admission', 'page', ['page_slug' => 'procedure-admission'], 3);
        }

        // Recherche (menu déroulant)
        $rech = $add(null, 'Recherche', 'none', [], 5);
        $add($rech, 'La recherche à l\'UPAC', 'page', ['page_slug' => 'recherche'], 1);
        $add($rech, 'Publications & revues', 'route', ['route' => 'media.publications'], 2);
        $add($rech, 'Coopération internationale', 'page', ['page_slug' => 'ouverture-internationale'], 3);

        // Actualités + Médias : deux colonnes d'un même méga-menu
        $news = $root('Actualités');
        $media = $root('Médias');
        if ($news && $media && DB::table('menu_items')->where('parent_id', $news->id)->where('type', 'none')->doesntExist()) {
            $newsCol = $add($news->id, 'Actualités', 'none', ['icon' => 'ri-newspaper-line'], 1);
            DB::table('menu_items')->where('parent_id', $news->id)->where('id', '!=', $newsCol)->update(['parent_id' => $newsCol]);
            $mediaCol = $add($news->id, 'Médias', 'none', ['icon' => 'ri-gallery-line'], 2);
            DB::table('menu_items')->where('parent_id', $media->id)->update(['parent_id' => $mediaCol]);
            DB::table('menu_items')->where('id', $media->id)->update(['is_active' => false, 'label' => 'Médias (regroupé dans Actualités)']);
            DB::table('menu_items')->where('id', $news->id)->update(['label' => 'Actualités & médias']);
        }

        // L'université : plan d'accès dans la colonne Campus, encart « 15 ans » (l'encart inscriptions passe dans Admissions)
        $univ = $root("L'université");
        if ($univ) {
            $campus = DB::table('menu_items')->where('parent_id', $univ->id)->where('label', 'Campus')->first();
            if ($campus) {
                $add($campus->id, 'Plan d\'accès et visite', 'route', ['route' => 'access'], 0);
            }
            $promo = json_decode((string) $univ->promo, true);
            if (($promo['title'] ?? null) === 'Année académique {annee}') {
                DB::table('menu_items')->where('id', $univ->id)->update(['promo' => json_encode([
                    'tag' => 'Anniversaire', 'title' => '15 ans de l\'UPAC : Noces de cristal', 'cta' => 'Découvrir',
                    'url' => '/universite/upac-15-ans', 'image' => 'pages/seed/15ans-professeurs-collation.jpg', 'style' => 'photo',
                ])]);
            }
        }

        if (class_exists(\App\Models\MenuItem::class)) {
            \App\Models\MenuItem::flush();
        }
    }

    public function down(): void
    {
        // Les rubriques ajoutées se suppriment depuis le backoffice (Menu du site).
    }
};

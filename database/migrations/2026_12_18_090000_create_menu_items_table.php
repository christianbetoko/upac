<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('menu_items')->cascadeOnDelete();
            $table->string('label');
            $table->string('type', 20)->default('page');
            $table->string('page_slug')->nullable();
            $table->string('route', 60)->nullable();
            $table->string('url')->nullable();
            $table->string('icon', 60)->nullable();
            $table->boolean('new_tab')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->json('promo')->nullable();
            $table->timestamps();
            $table->index(['parent_id', 'sort']);
        });

        // Reprise du menu actuel, nettoyé : plus de liens « # » ni de doublons.
        // Les liens vers des pages pas encore créées (restaurant, logement…) restent masqués
        // jusqu'à ce que la page soit publiée dans « Pages du site ».
        $now = now();
        $sort = 0;
        $add = function (?int $parent, string $label, string $type = 'none', array $extra = []) use (&$sort, $now): int {
            return DB::table('menu_items')->insertGetId(array_merge([
                'parent_id' => $parent, 'label' => $label, 'type' => $type, 'page_slug' => null, 'route' => null,
                'url' => null, 'icon' => null, 'new_tab' => false, 'is_active' => true, 'sort' => ++$sort,
                'promo' => null, 'created_at' => $now, 'updated_at' => $now,
            ], $extra));
        };
        $page = fn (?int $parent, string $label, string $slug, array $extra = []) => $add($parent, $label, 'page', ['page_slug' => $slug] + $extra);
        $route = fn (?int $parent, string $label, string $name) => $add($parent, $label, 'route', ['route' => $name]);

        $route(null, 'Accueil', 'home');

        $univ = $add(null, "L'université", 'none', ['promo' => json_encode([
            'tag' => 'Inscriptions ouvertes', 'title' => 'Année académique {annee}', 'cta' => "Je m'inscris",
            'url' => '/admission', 'image' => 'pages/seed/facade-upac.jpg', 'style' => 'photo',
        ])]);
        $col = $add($univ, 'Qui sommes-nous ?', 'none', ['icon' => 'ri-government-line']);
        $page($col, 'À propos', 'a-propos');
        $page($col, 'Historique', 'historique');
        $page($col, "15 ans de l'UPAC", 'upac-15-ans');
        $page($col, 'Politique générale', 'politique-generale');
        $page($col, 'Symbolisme & identité', 'identite-visuelle');
        $page($col, 'Ouverture internationale', 'ouverture-internationale');
        $page($col, 'Nos alumni', 'alumni');
        $col = $add($univ, 'Organisation', 'none', ['icon' => 'ri-organization-chart']);
        $page($col, 'Organisation administrative', 'organisation-administrative');
        $page($col, 'Stratégies pédagogiques', 'strategies-pedagogiques');
        $page($col, 'Le système LMD', 'systeme-lmd');
        $col = $add($univ, 'Gouvernance', 'none', ['icon' => 'ri-shield-star-line']);
        $page($col, 'La présidence', 'mot-du-president');
        $page($col, 'Le Rectorat', 'mot-du-recteur');
        $page($col, 'Le Secrétariat général', 'secretariat-general');
        $page($col, 'Les Services académiques', 'services-academiques');
        $page($col, 'La Coopération internationale', 'cooperation-internationale');
        $col = $add($univ, 'Campus', 'none', ['icon' => 'ri-building-4-line']);
        $page($col, 'Bibliothèque & salles informatiques', 'infrastructures');
        $page($col, 'Restaurant universitaire', 'restaurant-universitaire');
        $page($col, 'Associations', 'associations');
        $page($col, 'Logement', 'logement');

        $form = $add(null, 'Formations', 'none', ['promo' => json_encode([
            'tag' => 'À la une', 'title' => 'Génie Informatique & Intelligence Artificielle', 'cta' => 'Découvrir la filière',
            'url' => '/formations/genie-informatique-ia', 'image' => null, 'style' => 'tech',
        ])]);
        $col = $add($form, 'Cursus LMD', 'none', ['icon' => 'ri-graduation-cap-line']);
        $add($col, 'Filières', 'departments');
        // Formations continues : masquées tant que leurs pages n'existent pas
        $col = $add($form, 'Formations continues', 'none', ['icon' => 'ri-lightbulb-flash-line']);
        $page($col, 'Séminaires & ateliers', 'seminaires-ateliers');
        $page($col, 'Certifications', 'certifications');
        $page($col, 'Formations professionnelles courtes', 'formations-courtes');
        $page($col, 'Cours de langues', 'cours-de-langues');

        $news = $add(null, 'Actualités');
        $route($news, 'À la une (toutes les infos)', 'blog');
        $route($news, 'Communiqués officiels', 'communiques');
        $route($news, 'Agenda & événements', 'events');

        $media = $add(null, 'Médias');
        $route($media, 'Galerie photos', 'media.photos');
        $route($media, 'Galerie vidéos', 'media.videos');
        $route($media, 'Ressources de marque', 'media.brand');
        $route($media, 'Publications & revues', 'media.publications');
        $route($media, 'Podcasts & interviews', 'media.podcasts');

        $route(null, 'Contact', 'contact');
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};

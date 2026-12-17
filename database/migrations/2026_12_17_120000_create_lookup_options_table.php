<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Listes de référence gérées dans le backoffice (catégories, types, rôles, devises…).
 * Reprend à l'identique les options qui étaient écrites dans le code : les contenus existants ne changent pas.
 */
return new class extends Migration
{
    /** liste => [valeur => [libellé, protégée]] ; « protégée » = le code s'appuie sur cette valeur. */
    private const SEED = [
        'communique_category' => ['academique' => ['Académique', false], 'administratif' => ['Administratif', false], 'admissions' => ['Admissions & Inscriptions', false], 'examens' => ['Examens & Délibérations', false], 'vie_etudiante' => ['Vie étudiante', false], 'autre' => ['Autre', false]],
        'album_category' => ['campus' => ['Vie du campus', false], 'ceremonies' => ['Cérémonies & collations', false], 'evenements' => ['Événements & conférences', false], 'academique' => ['Vie académique', false], 'sport_culture' => ['Sport & culture', false], 'partenariats' => ['Visites & partenariats', false]],
        'video_category' => ['campus' => ['Vie du campus', false], 'ceremonies' => ['Cérémonies', false], 'conferences' => ['Conférences & débats', false], 'cours' => ['Cours & tutoriels', false], 'temoignages' => ['Témoignages', false], 'institutionnel' => ['Films institutionnels', false]],
        'brand_asset_category' => ['logo' => ['Logos', false], 'charte' => ['Charte graphique', false], 'modele' => ['Modèles de documents', false], 'presentation' => ['Présentations', false], 'photo' => ['Photos officielles', false], 'autre' => ['Autres ressources', false]],
        'member_category' => ['direction' => ['Direction & gouvernance', true], 'administration' => ['Personnel administratif', true], 'academique' => ['Corps académique', true]],
        'publication_type' => ['article' => ['Article scientifique', false], 'revue' => ['Numéro de revue', false], 'ouvrage' => ['Ouvrage', false], 'chapitre' => ['Chapitre d\'ouvrage', false], 'actes' => ['Actes de colloque', false], 'rapport' => ['Rapport d\'étude', false], 'these' => ['Thèse & mémoire', false]],
        'podcast_type' => ['podcast' => ['Podcast', true], 'interview' => ['Interview', false]],
        'program_degree' => ['licence' => ['Licence', false], 'master' => ['Master', false], 'doctorat' => ['Doctorat', false], 'certificat' => ['Certificat', false]],
        'course_unit_type' => ['majeure' => ['UE majeures', true], 'mineure' => ['UE mineures', true], 'decouverte' => ['UE de découverte', true], 'stage' => ['Stages & projets', true]],
        'speaker_role' => ['keynote' => ['Orateur principal', true], 'panelist' => ['Panéliste', false], 'moderator' => ['Modérateur', false], 'guest' => ['Invité', true]],
        'department_photo_context' => ['presentation' => ['Présentation de la filière', true], 'pratique' => ['Cours, labos & travaux pratiques', true], 'debouches' => ['Stages, débouchés & carrières', true], 'vie' => ['Vie de la filière (galerie)', true]],
        'event_currency' => ['USD' => ['USD ($)', true], 'CDF' => ['CDF (FC)', true], 'EUR' => ['EUR (€)', false]],
        'gender' => ['M' => ['Masculin', false], 'F' => ['Féminin', false]],
    ];

    public function up(): void
    {
        Schema::create('lookup_options', function (Blueprint $table) {
            $table->id();
            $table->string('list', 60)->index();
            $table->string('value', 80);
            $table->string('label');
            $table->string('color', 20)->nullable();
            $table->string('icon', 60)->nullable();
            $table->unsignedInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_system')->default(false);
            $table->timestamps();
            $table->unique(['list', 'value']);
        });

        $now = now();
        $rows = [];
        foreach (self::SEED as $list => $options) {
            $sort = 0;
            foreach ($options as $value => [$label, $system]) {
                $rows[] = ['list' => $list, 'value' => $value, 'label' => $label, 'sort' => ++$sort, 'is_active' => true, 'is_system' => $system, 'created_at' => $now, 'updated_at' => $now];
            }
        }
        DB::table('lookup_options')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('lookup_options');
    }
};

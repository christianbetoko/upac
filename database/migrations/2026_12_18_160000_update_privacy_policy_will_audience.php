<?php

use App\Models\Page;
use App\Support\PrivacyPolicyUpdate;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/** Politique de confidentialité : ajout de l'assistant Will et de la mesure d'audience (FR et EN). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }
        Page::where('slug', 'politique-de-confidentialite')->get()->each(function (Page $page) {
            $page->sections = PrivacyPolicyUpdate::apply($page->sections ?? [], 'fr');
            if (Schema::hasColumn('pages', 'translations')) {
                $translations = $page->translations ?? [];
                if (! empty($translations['en']['sections'])) {
                    $translations['en']['sections'] = PrivacyPolicyUpdate::apply($translations['en']['sections'], 'en');
                    $page->translations = $translations;
                }
            }
            $page->saveQuietly();
        });
    }

    public function down(): void
    {
        // Contenu éditorial : à retirer depuis le backoffice si besoin.
    }
};

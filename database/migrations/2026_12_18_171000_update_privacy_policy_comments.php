<?php

use App\Models\Page;
use App\Support\PrivacyPolicyComments;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/** Politique de confidentialité : ajout des commentaires des visiteurs (FR et EN). */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pages')) {
            return;
        }
        Page::where('slug', 'politique-de-confidentialite')->get()->each(function (Page $page) {
            $page->sections = PrivacyPolicyComments::apply($page->sections ?? [], 'fr');
            if (Schema::hasColumn('pages', 'translations') && ! empty($page->translations['en']['sections'])) {
                $translations = $page->translations;
                $translations['en']['sections'] = PrivacyPolicyComments::apply($translations['en']['sections'], 'en');
                $page->translations = $translations;
            }
            $page->saveQuietly();
        });
    }

    public function down(): void
    {
    }
};

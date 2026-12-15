<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/**
 * Ajoute l'article « Conception, développement et webmaster » aux CGU déjà en base
 * (le seeder ne met jamais à jour une page existante). Sans effet si l'article est déjà présent.
 */
return new class extends Migration
{
    private const MARKER = 'christianbetoko.dev';

    public function up(): void
    {
        $page = Page::where('slug', 'conditions-d-utilisation')->first();
        if (! $page) {
            return; // La page sera créée par le seeder, article compris.
        }

        $sections = $page->sections ?? [];
        foreach ($sections as $section) {
            if (str_contains($section['data']['content'] ?? '', self::MARKER)) {
                return;
            }
        }

        $seed = require database_path('seeders/pages/conditions-d-utilisation.php');
        $article = collect($seed['sections'])->first(fn ($s) => str_contains($s['data']['content'] ?? '', self::MARKER));

        // Juste après « Éditeur du site », sinon en 3e position.
        $position = collect($sections)->search(fn ($s) => ($s['data']['title'] ?? null) === 'Éditeur du site');
        $position = $position === false ? min(2, count($sections)) : $position + 1;
        array_splice($sections, $position, 0, [$article]);

        $page->update(['sections' => $this->renumber($sections)]);
    }

    public function down(): void
    {
        $page = Page::where('slug', 'conditions-d-utilisation')->first();
        if (! $page) {
            return;
        }

        $sections = array_values(array_filter(
            $page->sections ?? [],
            fn ($s) => ! str_contains($s['data']['content'] ?? '', self::MARKER),
        ));

        $page->update(['sections' => $this->renumber($sections)]);
    }

    /** Renumérote les « Article N » et réalterne les fonds blanc / clair des blocs texte. */
    private function renumber(array $sections): array
    {
        $n = 0;
        foreach ($sections as &$section) {
            if (($section['type'] ?? null) !== 'text') {
                continue;
            }
            if (preg_match('/^Article \d+$/', $section['data']['eyebrow'] ?? '')) {
                $section['data']['eyebrow'] = 'Article ' . ($n + 1);
            }
            $section['data']['background'] = $n % 2 === 0 ? 'white' : 'light';
            $n++;
        }

        return $sections;
    }
};

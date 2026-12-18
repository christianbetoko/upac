<?php

namespace Database\Seeders;

use App\Models\CategoryFaq;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Faq;
use App\Models\LookupOption;
use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

/**
 * Version anglaise des contenus (menu, FAQ, filières, listes, pages Admissions et Recherche).
 * Ne remplit que les traductions vides : ce qui a été saisi dans le backoffice n'est jamais écrasé.
 *   php artisan db:seed --class=EnglishContentSeeder --force
 */
class EnglishContentSeeder extends Seeder
{
    protected int $count = 0;

    public function run(): void
    {
        foreach (EnglishContent::menu() as $fr => $en) {
            MenuItem::where('label', $fr)->get()->each(fn ($m) => $this->fill($m, ['label' => $en]));
        }
        foreach (EnglishContent::menuPromos() as $title => $promo) {
            MenuItem::whereNull('parent_id')->get()->filter(fn ($m) => ($m->promo['title'] ?? null) === $title)
                ->each(fn ($m) => $this->fill($m, ['promo' => $promo]));
        }
        foreach (EnglishContent::faqCategories() as $fr => $en) {
            CategoryFaq::where('name', $fr)->get()->each(fn ($c) => $this->fill($c, ['name' => $en]));
        }
        foreach (EnglishContent::faqs() as $fr => [$q, $a]) {
            Faq::where('question', $fr)->get()->each(fn ($f) => $this->fill($f, ['question' => $q, 'answer' => $a]));
        }
        foreach (EnglishContent::departments() as $slug => $fields) {
            Department::where('slug', $slug)->get()->each(fn ($d) => $this->fill($d, $fields));
        }
        foreach (EnglishContent::faculties() as $fr => $en) {
            Faculty::where('name', $fr)->get()->each(fn ($f) => $this->fill($f, ['name' => $en]));
        }
        foreach (EnglishContent::lookups() as $list => $labels) {
            foreach ($labels as $value => $en) {
                LookupOption::where('list', $list)->where('value', $value)->get()->each(fn ($o) => $this->fill($o, ['label' => $en]));
            }
        }
        foreach (glob(__DIR__ . '/pages-en/*.php') as $file) {
            $data = require $file;
            $slug = basename($file, '.php');
            $data['sections'] = $this->images($data['sections'] ?? []);
            Page::where('slug', $slug)->get()->each(fn ($p) => $this->fill($p, $data));
        }
        // Pages de l'université : blocs français traduits par correspondance exacte (translations/pages/{slug}.json)
        foreach (glob(__DIR__ . '/translations/pages/*.json') as $file) {
            $map = json_decode(file_get_contents($file), true) ?: [];
            Page::where('slug', basename($file, '.json'))->get()->each(function (Page $page) use ($map) {
                if (filled(data_get($page->translations, 'en.sections')) || empty($page->sections)) {
                    return;
                }
                $this->fill($page, ['sections' => $this->translate($page->sections, $map)]);
            });
        }

        // Filières et parcours : présentation, points forts, étapes, compétences, débouchés… (translations/filieres.json)
        $map = json_decode((string) @file_get_contents(__DIR__ . '/translations/filieres.json'), true) ?: [];
        if ($map) {
            foreach (Department::get() as $department) {
                $this->fill($department, $this->mapFields($department, ['content', 'highlights', 'admission_steps', 'key_figures', 'partners'], $map));
            }
            foreach (\App\Models\Program::get() as $program) {
                $this->fill($program, $this->mapFields($program, ['name', 'mention', 'diploma', 'summary', 'description', 'admission_requirements', 'skills', 'careers', 'key_courses', 'specialties', 'hours_label'], $map));
            }
        }

        foreach (EnglishContent::pageHeaders() as $slug => $fields) {
            Page::where('slug', $slug)->get()->each(fn ($p) => $this->fill($p, $fields));
        }

        MenuItem::flush();
        LookupOption::flush();
        $this->command?->info("Version anglaise : {$this->count} contenu(s) complété(s).");
    }

    /** Ajoute les champs anglais manquants, sans toucher aux champs déjà traduits. */
    protected function fill(Model $model, array $fields): void
    {
        $translations = $model->translations ?? [];
        $en = $translations['en'] ?? [];
        $changed = false;
        foreach ($fields as $key => $value) {
            if (blank($en[$key] ?? null) && filled($value)) {
                $en[$key] = $value;
                $changed = true;
            }
        }
        if ($changed) {
            $translations['en'] = $en;
            $model->translations = $translations;
            $model->saveQuietly();
            $this->count++;
        }
    }

    /** Version anglaise des champs dont au moins un texte est connu de la table de correspondance. */
    protected function mapFields(Model $model, array $fields, array $map): array
    {
        $out = [];
        foreach ($fields as $field) {
            $value = $model->getAttribute($field);
            if (blank($value)) {
                continue;
            }
            $translated = is_array($value) ? $this->translate($value, $map) : ($map[$value] ?? null);
            if ($translated !== null && $translated !== $value) {
                $out[$field] = $translated;
            }
        }

        return $out;
    }

    /** Remplace chaque texte connu par sa traduction (les codes, images et identifiants restent intacts). */
    protected function translate(array $data, array $map): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->translate($value, $map);
            } elseif (is_string($value) && isset($map[$value]) && filled($map[$value])) {
                $data[$key] = $map[$value];
            }
        }

        return $data;
    }

    /** Noms d'images (« facade-upac ») → chemin publié par StaticPagesSeeder. */
    protected function images(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->images($value);
            } elseif (in_array($key, ['image', 'photo'], true) && is_string($value) && $value !== '' && ! str_contains($value, '/')) {
                $data[$key] = 'pages/seed/' . $value . '.jpg';
            }
        }

        return $data;
    }
}

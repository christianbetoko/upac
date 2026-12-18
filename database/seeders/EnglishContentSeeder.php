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

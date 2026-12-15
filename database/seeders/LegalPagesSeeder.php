<?php

namespace Database\Seeders;

use App\Models\Page;

/**
 * Crée uniquement les pages légales (CGU, politique de confidentialité), sans toucher aux autres pages.
 * Une page déjà présente n'est jamais écrasée : les modifications faites dans l'administration sont conservées.
 *   php artisan db:seed --class=LegalPagesSeeder
 */
class LegalPagesSeeder extends StaticPagesSeeder
{
    public const SLUGS = ['conditions-d-utilisation', 'politique-de-confidentialite'];

    public function run(): void
    {
        foreach (self::SLUGS as $slug) {
            $data = require __DIR__ . "/pages/{$slug}.php";

            if (Page::where('slug', $slug)->exists()) {
                $this->command?->warn("Page « {$slug} » déjà présente : ignorée.");
                continue;
            }

            Page::create($this->resolveImages($data) + ['status' => true]);
            $this->command?->info("Page « {$slug} » créée.");
        }
    }
}

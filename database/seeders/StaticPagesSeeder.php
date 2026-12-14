<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Pages statiques (À propos, Historique, Gouvernance, Alumni...) inspirées de la brochure « UPAC Rayonnement ».
 * Les photos de database/seeders/assets/pages sont copiées sur le disque public (pages/seed).
 * Une page déjà présente n'est jamais écrasée : les modifications faites dans Filament sont conservées.
 *   php artisan db:seed --class=StaticPagesSeeder
 */
class StaticPagesSeeder extends Seeder
{
    protected const IMAGE_KEYS = ['image', 'photo', 'hero_image'];

    public function run(): void
    {
        foreach (glob(__DIR__ . '/pages/[!_]*.php') as $file) {
            $data = require $file;

            if (Page::where('slug', $data['slug'])->exists()) {
                $this->command?->warn("Page « {$data['slug']} » déjà présente : ignorée.");
                continue;
            }

            $data = $this->resolveImages($data);
            $data['sections'] = array_map(
                fn (array $block) => ['type' => $block['type'], 'data' => $this->resolveImages($block['data'])],
                $data['sections'] ?? []
            );

            Page::create($data + ['status' => true]);
            $this->command?->info("Page « {$data['slug']} » créée.");
        }
    }

    /** Remplace les noms d'images (« facade-upac ») par leur chemin sur le disque public. */
    protected function resolveImages(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->resolveImages($value);
            } elseif (in_array($key, self::IMAGE_KEYS, true) && is_string($value) && $value !== '' && ! str_contains($value, '/')) {
                $data[$key] = $this->publish($value);
            }
        }

        return $data;
    }

    protected function publish(string $name): ?string
    {
        $source = collect(['jpg', 'png', 'webp'])
            ->map(fn ($ext) => __DIR__ . "/assets/pages/{$name}.{$ext}")
            ->first(fn ($path) => is_file($path));

        if (! $source) {
            $this->command?->warn("Image introuvable : {$name}");

            return null;
        }

        $target = 'pages/seed/' . basename($source);
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return $target;
    }
}

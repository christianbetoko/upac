<?php

namespace Database\Seeders;

use App\Models\Alumnus;
use App\Models\Member;
use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Pages statiques (À propos, Historique, Gouvernance, Alumni...) inspirées de la brochure « UPAC Rayonnement ».
 * Les personnes affichées sont des membres (MembersSeeder), référencés par leur slug dans les fichiers de pages/.
 * Les photos de database/seeders/assets/pages sont copiées sur le disque public (pages/seed).
 * Une page déjà présente n'est jamais écrasée : les modifications faites dans Filament sont conservées.
 *   php artisan db:seed --class=StaticPagesSeeder
 */
class StaticPagesSeeder extends Seeder
{
    protected const IMAGE_KEYS = ['image', 'photo', 'hero_image'];

    public function run(): void
    {
        // Les pages font référence aux membres (direction, personnel, alumni...) : ils doivent exister avant.
        $this->call([MembersSeeder::class, AlumniSeeder::class]);

        foreach (glob(__DIR__ . '/pages/[!_]*.php') as $file) {
            $data = require $file;

            if (Page::where('slug', $data['slug'])->exists()) {
                $this->command?->warn("Page « {$data['slug']} » déjà présente : ignorée.");
                continue;
            }

            $data = $this->resolveImages($data);

            Page::create($data + ['status' => true]);
            $this->command?->info("Page « {$data['slug']} » créée.");
        }
    }

    /** Remplace les noms d'images (« facade-upac ») par leur chemin sur le disque public. */
    protected function resolveImages(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($key === 'member_id' && is_string($value)) {
                $data[$key] = $this->memberId($value);
            } elseif ($key === 'members' && is_array($value)) {
                $data[$key] = array_values(array_filter(array_map(fn ($slug) => $this->memberId($slug), $value)));
            } elseif ($key === 'alumni' && is_array($value)) {
                $data[$key] = array_values(array_filter(array_map(fn ($slug) => $this->alumnusId($slug), $value)));
            } elseif (is_array($value)) {
                $data[$key] = $this->resolveImages($value);
            } elseif (in_array($key, self::IMAGE_KEYS, true) && is_string($value) && $value !== '' && ! str_contains($value, '/')) {
                $data[$key] = $this->publish($value);
            }
        }

        return $data;
    }

    protected function memberId(string $slug): ?string
    {
        if (ctype_digit($slug)) {
            return $slug;
        }
        $id = Member::where('slug', $slug)->value('id');
        if (! $id) {
            $this->command?->warn("Membre introuvable : {$slug}");
        }

        return $id ? (string) $id : null;
    }

    protected function alumnusId(string $slug): ?string
    {
        if (ctype_digit($slug)) {
            return $slug;
        }
        $id = Alumnus::where('slug', $slug)->value('id');
        if (! $id) {
            $this->command?->warn("Alumni introuvable : {$slug}");
        }

        return $id ? (string) $id : null;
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

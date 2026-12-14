<?php

namespace Database\Seeders;

use App\Models\Alumnus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Alumni cités dans la brochure « UPAC Rayonnement » (pages 11 à 14).
 * Un alumni déjà présent (même slug) n'est jamais modifié : les changements faits dans Filament sont conservés.
 *   php artisan db:seed --class=AlumniSeeder
 */
class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->alumni() as $sort => $data) {
            if (Alumnus::where('slug', $data['slug'])->exists()) {
                continue;
            }

            $data['photo'] = $this->publish($data['photo'] ?? null);
            Alumnus::create($data + ['sort' => $sort + 1, 'status' => true]);
        }

        $this->command?->info(Alumnus::count() . ' alumni en base.');
    }

    protected function publish(?string $name): ?string
    {
        $source = $name ? __DIR__ . "/assets/pages/{$name}.jpg" : null;
        if (! $source || ! is_file($source)) {
            return null;
        }

        $target = "alumni/seed/{$name}.jpg";
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return $target;
    }

    protected function alumni(): array
    {
        return [
            // Avec témoignage (p. 11 et 12)
            ...require __DIR__ . '/pages/_alumni-temoignages.php',

            // Portraits (p. 13 et 14)
            ['slug' => 'emile-motanda', 'name' => 'Professeur Émile MOTANDA', 'degree' => 'Licence', 'current_position' => 'Professeur, Doctorat à University of London', 'country' => 'RD Congo', 'photo' => 'alumni-emile-motanda'],
            ['slug' => 'joseph-olengakoy', 'name' => 'Joseph OLENGAKOY', 'degree' => 'Licence en Droit', 'faculty' => 'Droit', 'current_position' => 'Ministre honoraire, Président du CNSA', 'country' => 'RD Congo', 'photo' => 'alumni-joseph-olengakoy'],
            ['slug' => 'emery-okundji', 'name' => 'Emery OKUNDJI', 'degree' => 'Master', 'current_position' => 'Ministre honoraire', 'country' => 'RD Congo', 'photo' => 'alumni-emery-okundji'],
            ['slug' => 'idouma', 'name' => 'Idouma', 'degree' => 'Licence en Architecture', 'faculty' => 'Architecture', 'country' => 'Congo-Brazzaville', 'photo' => 'alumni-idouma'],
            ['slug' => 'michel-mbongo', 'name' => 'Michel MBONGO', 'degree' => 'Master en Économie', 'faculty' => 'Économie', 'country' => 'Centrafrique', 'photo' => 'alumni-michel-mbongo'],
            ['slug' => 'alain-tchopologue', 'name' => 'Alain TCHOPOLOGUE', 'degree' => 'Master en Droit', 'faculty' => 'Droit', 'country' => 'Centrafrique', 'photo' => 'alumni-alain-tchopologue'],
            ['slug' => 'ronellyne-justine', 'name' => 'Ronellyne JUSTINE', 'degree' => 'Licence en sciences infirmières', 'faculty' => 'Sciences de santé', 'country' => 'Tchad', 'photo' => 'alumni-ronellyne-justine'],
            ['slug' => 'tedebe-kemnan', 'name' => 'Tedebe KEMNAN', 'degree' => 'Master en Droit', 'faculty' => 'Droit', 'current_position' => 'Diplomate tchadien', 'country' => 'Tchad', 'photo' => 'alumni-tedebe-kemnan'],
        ];
    }
}

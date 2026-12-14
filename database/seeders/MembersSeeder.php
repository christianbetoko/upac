<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Membres de l'UPAC (direction, personnel, corps académique) cités dans la brochure « UPAC Rayonnement ».
 * Les alumni sont dans AlumniSeeder.
 * Un membre déjà présent (même slug) n'est jamais modifié : les changements faits dans Filament sont conservés.
 *   php artisan db:seed --class=MembersSeeder
 */
class MembersSeeder extends Seeder
{
    public function run(): void
    {
        $sort = [];

        foreach ($this->members() as $data) {
            $data['slug'] ??= Str::slug($data['name']);
            $data['sort'] = $sort[$data['category']] = ($sort[$data['category']] ?? 0) + 1;

            if (Member::where('slug', $data['slug'])->exists()) {
                continue;
            }

            $data['photo'] = $this->publish($data['photo'] ?? null);
            Member::create($data + ['status' => true]);
        }

        $this->command?->info(Member::count() . ' membres en base.');
    }

    protected function publish(?string $name): ?string
    {
        $source = $name ? __DIR__ . "/assets/pages/{$name}.jpg" : null;
        if (! $source || ! is_file($source)) {
            return null;
        }

        $target = "members/seed/{$name}.jpg";
        if (! Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($source));
        }

        return $target;
    }

    protected function members(): array
    {
        $direction = fn (array $m) => $m + ['category' => 'direction'];
        $admin = fn (array $m) => $m + ['category' => 'administration'];
        $acad = fn (array $m) => $m + ['category' => 'academique'];

        return [
            // Direction & gouvernance (brochure p. 3 à 7 et 15)
            $direction(['slug' => 'william-makiala', 'name' => 'MAKIALA MATOMA William', 'role' => 'Président du Conseil d\'Administration', 'department' => 'Présidence', 'photo' => 'pca-william-makiala']),
            $direction(['slug' => 'willy-bongo-pasi', 'name' => 'Professeur Émérite Willy BONGO PASI MOKE SANGOL', 'role' => 'Recteur de l\'U.PA.C', 'department' => 'Rectorat', 'photo' => 'recteur-portrait']),
            $direction(['slug' => 'jules-namuli', 'name' => 'C.T Jules NAMULI MUGARUKA', 'role' => 'Secrétaire Général Académique', 'department' => 'Secrétariat Général Académique', 'photo' => 'sga-jules-namuli']),
            $direction(['slug' => 'vuvu-zayi-yan', 'name' => 'C.T VUVU ZAYI YAN', 'role' => 'Directeur des services académiques', 'department' => 'Services académiques', 'photo' => 'dsa-vuvu-zayi']),
            $direction(['slug' => 'wilfried-makiala', 'name' => 'Wilfried MAKIALA', 'role' => 'Assistant du PCA, chargé des Coopérations internationales', 'department' => 'Coopération internationale', 'photo' => 'wilfried-makiala']),

            // Personnel administratif (p. 8)
            $admin(['slug' => 'carmella', 'name' => 'Madame Carmella', 'role' => 'Secrétaire de Direction', 'department' => 'Direction', 'photo' => 'carmella']),
            $admin(['slug' => 'dodo-kayi', 'name' => 'Monsieur Dodo KAYI', 'role' => 'Intendant', 'department' => 'Intendance', 'photo' => 'dodo-kayi']),
            $admin(['slug' => 'winnie-tshifunda', 'name' => 'Madame Winnie TSHIFUNDA', 'role' => 'Administratrice du budget', 'department' => 'Finances', 'photo' => 'winnie-tshifunda']),
            $admin(['slug' => 'cynthia-yadi', 'name' => 'Madame Cynthia YADI', 'role' => 'Comptable', 'department' => 'Finances', 'photo' => 'cynthia-yadi']),
            $admin(['slug' => 'onix', 'name' => 'Madame Onix', 'role' => 'Étudiante en L3, stagiaire à l\'UPAC', 'department' => 'Stagiaire', 'photo' => 'onix']),

            // Corps académique (p. 9)
            $acad(['slug' => 'nicot-omeonga', 'name' => 'Professeur Nicot OMEONGA', 'role' => 'Professeur', 'photo' => 'prof-nicot-omeonga']),
            $acad(['slug' => 'papy-kapayi', 'name' => 'Professeur Papy KAPAYI', 'role' => 'Professeur', 'photo' => 'prof-papy-kapayi']),
            $acad(['slug' => 'jean-claude-mwanza-iliko', 'name' => 'Professeur Jean Claude MWANZA ILIKO', 'role' => 'Professeur', 'photo' => 'prof-mwanza-iliko']),
            $acad(['slug' => 'emile-motanda', 'name' => 'Professeur Émile MOTANDA', 'role' => 'Professeur', 'photo' => 'prof-emile-motanda']),
            $acad(['slug' => 'fredy-mbumbu', 'name' => 'C.T Fredy MBUMBU', 'role' => 'Chef de travaux', 'department' => 'Architecture', 'photo' => 'ct-fredy-mbumbu']),
            $acad(['slug' => 'magellan-kuzikesa', 'name' => 'C.T Magellan KUZIKESA', 'role' => 'Chef de travaux', 'department' => 'Architecture', 'photo' => 'ct-magellan-kuzikesa']),
            $acad(['slug' => 'herman-kadima', 'name' => 'C.T Herman KADIMA', 'role' => 'Chef de travaux', 'department' => 'Médecine et Sciences de santé', 'photo' => 'ct-herman-kadima']),
            $acad(['slug' => 'manase-dibua', 'name' => 'C.T Manasé DIBUA', 'role' => 'Chef de travaux', 'department' => 'Communication', 'photo' => 'ct-manase-dibua']),
            $acad(['slug' => 'francois-tshimanga', 'name' => 'C.T François TSHIMANGA', 'role' => 'Chef de travaux', 'department' => 'Relations internationales', 'photo' => 'ct-francois-tshimanga']),
            $acad(['slug' => 'tonny-shita', 'name' => 'C.T Tonny SHITA', 'role' => 'Chef de travaux', 'department' => 'Droit', 'photo' => 'ct-tonny-shita']),
            $acad(['slug' => 'hugo-mukoko', 'name' => 'C.T Hugo MUKOKO', 'role' => 'Chef de travaux', 'department' => 'Droit', 'photo' => 'ct-hugo-mukoko']),
            $acad(['slug' => 'fabien-batanga', 'name' => 'C.T Fabien BATANGA', 'role' => 'Chef de travaux', 'department' => 'Informatique', 'photo' => 'ct-fabien-batanga']),
        ];
    }
}

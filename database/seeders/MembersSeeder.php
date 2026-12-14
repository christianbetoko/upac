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

            if ($existing = Member::where('slug', $data['slug'])->first()) {
                // Membre déjà en base : on ne complète que l'accroche et la biographie restées vides.
                $missing = array_filter(
                    array_intersect_key($data, array_flip(['headline', 'bio'])),
                    fn ($value, $key) => blank($existing->{$key}),
                    ARRAY_FILTER_USE_BOTH
                );
                if ($missing) {
                    $existing->update($missing);
                }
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
            $direction(['slug' => 'william-makiala', 'name' => 'MAKIALA MATOMA William', 'role' => 'Président du Conseil d\'Administration', 'department' => 'Présidence', 'photo' => 'pca-william-makiala', 'headline' => 'À l\'origine de la vision panafricaine de l\'UPAC', 'bio' => "Promoteur de l'Université Panafricaine du Congo, agréée par l'Arrêté Ministériel N°004/MINESUP/CABMIN/DESP/KOB/2010 du 7 janvier 2010, il préside son Conseil d'Administration.\n\nPorteur de la vision fondatrice de l'UPAC — offrir à la jeunesse congolaise et africaine une formation d'excellence, ouverte sur le continent —, il a engagé l'université dès ses premiers pas dans le système Licence-Master-Doctorat, dont elle est devenue un pionnier en République démocratique du Congo.\n\nIl dirige l'institution avec une équipe de direction composée de vice-présidents, de doyens des facultés et de responsables de départements, pour une prise de décision participative et efficace."]),
            $direction(['slug' => 'willy-bongo-pasi', 'name' => 'Professeur Émérite Willy BONGO PASI MOKE SANGOL', 'role' => 'Recteur de l\'U.PA.C', 'department' => 'Rectorat', 'photo' => 'recteur-portrait', 'headline' => 'Professeur émérite, garant de l\'excellence académique', 'bio' => "Professeur émérite, il conduit le Rectorat de l'Université Panafricaine du Congo.\n\nIl veille à la qualité des enseignements et à la rigueur des évaluations semestrielles, et ancre l'UPAC dans les outils de son époque — bibliothèques virtuelles, plateformes numériques de suivi — pour tenir la promesse d'un leadership dans le système LMD en RDC."]),
            $direction(['slug' => 'jules-namuli', 'name' => 'C.T Jules NAMULI MUGARUKA', 'role' => 'Secrétaire Général Académique', 'department' => 'Secrétariat Général Académique', 'photo' => 'sga-jules-namuli', 'headline' => 'Chef de Travaux, à la tête du Secrétariat Général Académique', 'bio' => "Chef de Travaux, il dirige le Secrétariat Général Académique, qui met en œuvre au quotidien la vision de l'UPAC : coordination des facultés et des programmes, suivi de la recherche et de l'innovation, et accompagnement des partenariats académiques."]),
            $direction(['slug' => 'vuvu-zayi-yan', 'name' => 'C.T VUVU ZAYI YAN', 'role' => 'Directeur des services académiques', 'department' => 'Services académiques', 'photo' => 'dsa-vuvu-zayi', 'headline' => 'Chef de Travaux, pour une administration tournée vers l\'étudiant', 'bio' => "Chef de Travaux, il dirige les services académiques de l'UPAC avec une conviction : la réussite du système LMD repose sur une administration moderne, transparente et résolument tournée vers le service à l'étudiant."]),
            $direction(['slug' => 'wilfried-makiala', 'name' => 'Wilfried MAKIALA', 'role' => 'Assistant du PCA, chargé des Coopérations internationales', 'department' => 'Coopération internationale', 'photo' => 'wilfried-makiala', 'headline' => 'Artisan de l\'ouverture internationale de l\'UPAC', 'bio' => "Assistant du Président du Conseil d'Administration, il est chargé des coopérations internationales : accueil des délégations et des ambassadeurs, et développement de partenariats qui renforcent le rayonnement académique de l'UPAC au-delà des frontières."]),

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

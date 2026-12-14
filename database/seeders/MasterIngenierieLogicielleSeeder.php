<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Program;
use Illuminate\Database\Seeder;

/**
 * Master en Sciences Informatiques — parcours Ingénierie logicielle (filière Génie Informatique & IA).
 * Source : « Programme de Master Informatique OFFICIEL REVISÉ », année académique 2022-2023.
 * Ne fait rien si le parcours existe déjà : les modifications faites dans Filament sont conservées.
 *   php artisan db:seed --class=MasterIngenierieLogicielleSeeder
 */
class MasterIngenierieLogicielleSeeder extends Seeder
{
    public function run(): void
    {
        $department = Department::where('slug', 'genie-informatique-ia')->first();

        if (! $department) {
            $this->command?->warn('Filière « genie-informatique-ia » introuvable : lancez d\'abord GenieInformatiqueSeeder.');

            return;
        }

        if (Program::where('slug', 'master-ingenierie-logicielle')->exists()) {
            $this->command?->info('Master Ingénierie logicielle déjà présent : ignoré.');

            return;
        }

        $program = Program::create([
            'department_id' => $department->id,
            'slug' => 'master-ingenierie-logicielle',
            'name' => 'Master en Sciences Informatiques — Ingénierie logicielle',
            'short_name' => 'Master Ingénierie logicielle',
            'degree' => 'master',
            'mention' => 'Génie logiciel & Intelligence Artificielle',
            'diploma' => 'Master en Sciences et Technologie',
            'duration_years' => 2,
            'credits' => 120,
            'hours_label' => 'M1 : 620 h · M2 : 765 h',
            'summary' => 'Deux ans pour concevoir, développer et piloter les systèmes d\'information des entreprises : génie logiciel avancé, cloud & big data, développement web et mobile, machine learning et audit informatique.',
            'description' => '<p>Le Master en Sciences Informatiques (MSI) est une formation de <strong>2e cycle</strong> du domaine Sciences et Technologie, filière Sciences Informatiques. Le parcours <strong>Ingénierie logicielle</strong> conduit au diplôme de <strong>Master en « Sciences et Technologie »</strong>, mention <strong>« Génie logiciel & Intelligence Artificielle »</strong>.</p>'
                . '<p>Sur <strong>2 ans</strong> et 4 semestres, les enseignements sont organisés en unités majeures, mineures et de découverte : algorithmique et programmation orientée objet avancées, systèmes répartis, développement mobile (Android et Apple), Java pour le web, ingénierie des données avec Python, cloud computing & big data, génie logiciel agile, programmation réseaux et machine learning.</p>'
                . '<p>La formation se conclut par un <strong>stage académique</strong> et un <strong>projet tutoré avec soutenance</strong>.</p>',
            'specialties' => [],
            'key_courses' => [
                'Génie logiciel avancé : méthodes agiles, test et validation',
                'Cloud computing & big data',
                'Développement mobile pour Android et Apple',
                'Technologie Java pour le web',
                'Ingénierie des données avec Python',
                'Machine learning & audit informatique',
            ],
            'skills' => [
                'Concevoir et développer des systèmes d\'information d\'entreprise',
                'Développer des applications multi-tiers',
                'Gérer des projets informatiques',
                'Auditer des systèmes d\'information',
                'Administrer des bases de données',
                'Diriger les systèmes d\'information d\'une entreprise',
            ],
            'careers' => [
                'Ingénieur concepteur de systèmes d\'information',
                'Développeur d\'applications informatiques',
                'Gestionnaire de projets informatiques',
                'Auditeur des systèmes d\'information',
                'Administrateur de bases de données',
                'Directeur des systèmes d\'information',
                'Chef de projet',
                'Chef de produit B2B',
            ],
            'admission_requirements' => '<p><strong>Master 1 :</strong> être titulaire d\'une licence en Informatique, Génie informatique ou dans un domaine scientifique proche.</p>'
                . '<p><strong>Master 2 :</strong> l\'entrée directe en seconde année est possible sur décision du jury d\'admission.</p>',
            'document_title' => 'Programme du Master Ingénierie logicielle',
            'sort' => 3,
            'status' => true,
        ]);

        // [semestre, type d'UE, code, intitulé, CM, TD, TP, crédits] — tel que dans le programme officiel
        $courses = [
            // M1 — Semestre 1
            [1, 'majeure', 'ASA21111', 'Algorithme, complexité et approche orientée objet avancée', 25, 20, 15, 6],
            [1, 'majeure', 'MIF1114', 'Systèmes d\'objets répartis et distribués', 25, 20, 15, 6],
            [1, 'majeure', 'LPM2121', 'Développement mobile pour Android et Apple', 25, 20, 15, 6],
            [1, 'mineure', 'TPI2111', 'Théorie des probabilités pour les ingénieurs informaticiens', 25, 20, 15, 4],
            [1, 'mineure', 'ROI2111', 'Recherche opérationnelle et intelligence artificielle', 25, 20, 15, 4],
            [1, 'decouverte', 'LPR1112', 'Anglais technique 4', 20, 15, 10, 4],
            // M1 — Semestre 2
            [2, 'majeure', 'PRA2121', 'Technologie Java pour le web', 25, 10, 10, 5],
            [2, 'majeure', 'PRO2121', 'Ingénierie des données avec le langage Python', 25, 15, 15, 4],
            [2, 'majeure', 'SYD2121', 'Systèmes d\'information décisionnels : modélisation', 15, 15, 10, 2],
            [2, 'mineure', 'BME2121', 'Business model du web et de l\'e-business', 25, 10, 10, 3],
            [2, 'stage', 'PIL2121', 'Projet 4', 10, 0, 80, 6],
            // M2 — Semestre 3
            [3, 'majeure', 'CLC2331', 'Cloud computing & big data', 25, 20, 15, 6],
            [3, 'majeure', 'LPO2331', 'Génie logiciel avancé (méthodologie agile, méthodes de test et de validation logicielle)', 25, 20, 15, 6],
            [3, 'majeure', 'PRR2231', 'Programmation réseaux', 25, 20, 15, 6],
            [3, 'mineure', 'CMS2331', 'Content management systems et frameworks de l\'internet', 20, 15, 10, 4],
            [3, 'mineure', 'CLO1234', 'Entrepreneuriat 2', 15, 10, 5, 4],
            [3, 'decouverte', 'MRI1235', 'Méthodes et techniques de rédaction en informatique', 20, 15, 10, 4],
            // M2 — Semestre 4
            [4, 'majeure', 'SYS2241', 'Machine learning 2', 25, 20, 15, 4],
            [4, 'majeure', 'INA2242', 'Audit informatique', 25, 20, 15, 4],
            [4, 'mineure', 'AIE2241', 'Spécification des logiciels', 25, 15, 5, 2],
            [4, 'stage', 'ILO2241', 'Stage académique', 0, 0, 150, 10],
            [4, 'stage', 'PILE2242', 'Projet tutoré + soutenance', 0, 0, 150, 10],
        ];

        foreach ($courses as $i => [$semester, $type, $code, $title, $cm, $td, $tp, $credits]) {
            $program->courses()->create([
                'semester' => $semester,
                'unit_type' => $type,
                'code' => $code,
                'title' => $title,
                'cm_hours' => $cm,
                'td_hours' => $td,
                'tp_hours' => $tp,
                'credits' => $credits,
                'sort' => $i + 1,
            ]);
        }

        $this->command?->info('Master Ingénierie logicielle créé (' . count($courses) . ' unités d\'enseignement).');
    }
}

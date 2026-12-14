<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Seeder;

/**
 * Facultés et filières de l'UPAC (dépliant « Nos facultés & filières »).
 * Le dépliant ne donne que les intitulés des filières : la présentation est générale et les programmes
 * des cours (parcours, UE) sont à compléter dans Filament (Filières, Parcours).
 * Une faculté ou une filière déjà présente (même slug) n'est jamais modifiée.
 *   php artisan db:seed --class=FilieresSeeder
 */
class FilieresSeeder extends Seeder
{
    public function run(): void
    {
        $faculties = [
            'sciences-techniques' => Faculty::firstOrCreate(
                ['slug' => 'faculte-des-sciences-et-techniques'],
                ['name' => 'Faculté des Sciences et Techniques', 'icon' => 'ri-flask-line', 'status' => true],
            ),
            'sante' => Faculty::firstOrCreate(
                ['slug' => 'faculte-de-medecine-et-sciences-de-sante'],
                ['name' => 'Faculté de Médecine et des Sciences de santé', 'icon' => 'ri-heart-pulse-line', 'status' => true],
            ),
            'sciences-sociales' => Faculty::firstOrCreate(
                ['slug' => 'faculte-droit-economie-relations-internationales-communication'],
                ['name' => 'Faculté de Droit, Économie, Relations internationales et Communication', 'icon' => 'ri-scales-3-line', 'status' => true],
            ),
        ];

        $created = 0;
        foreach ($this->filieres() as $sort => $f) {
            if (Department::where('slug', $f['slug'])->exists()) {
                continue;
            }

            Department::create([
                'faculty_id' => $faculties[$f['faculty']]->id,
                'slug' => $f['slug'],
                'name' => $f['name'],
                'icon' => $f['icon'],
                'tagline' => $f['tagline'],
                'description' => $f['description'],
                'content' => '<p>' . $f['description'] . '</p>' . $this->commonContent(),
                'key_figures' => [],
                'highlights' => $this->highlights(),
                'partners' => [],
                'admission_steps' => $this->admissionSteps(),
                'contact_phone' => null, // = téléphone de l'université
                'contact_email' => null, // = email de l'université
                'location' => '01, Rue Mpese, Q/ Dumez, C/ Mont-Ngafula, Kinshasa (réf. : Paroisse Saint Ignace / Cité verte)',
                'meta_description' => $f['name'] . ' à l\'Université Panafricaine du Congo (UPAC), Kinshasa : formation en système LMD, admission et inscription.',
                'sort' => $sort + 1,
                'status' => true,
            ]);
            $created++;
        }

        // Ordre du dépliant : Architecture, puis Génie Informatique & IA, puis les autres filières
        Department::where('slug', 'genie-informatique-ia')->where('sort', 0)->update(['sort' => 2]);

        $this->command?->info("{$created} filière(s) créée(s), " . Department::count() . ' en base.');
    }

    /** Filières du dépliant, dans son ordre (le Génie Informatique & IA a son propre seeder). */
    protected function filieres(): array
    {
        return [
            0 => ['slug' => 'architecture', 'faculty' => 'sciences-techniques', 'icon' => 'ri-building-line', 'name' => 'Architecture',
                'tagline' => 'Concevoir des espaces et des villes au service de ceux qui les habitent.',
                'description' => 'La filière Architecture forme, en système LMD, des professionnels capables de concevoir et de représenter des projets architecturaux, du croquis à la maquette, en tenant compte des usages, des techniques de construction et de l\'environnement.'],
            2 => ['slug' => 'droit', 'faculty' => 'sciences-sociales', 'icon' => 'ri-scales-3-line', 'name' => 'Droit',
                'tagline' => 'Comprendre, défendre et faire progresser l\'État de droit.',
                'description' => 'La filière Droit forme, en système LMD, des juristes rigoureux, capables d\'analyser les textes, de raisonner sur des situations concrètes et de conseiller particuliers, entreprises et institutions.'],
            3 => ['slug' => 'relations-internationales', 'faculty' => 'sciences-sociales', 'icon' => 'ri-earth-line', 'name' => 'Relations Internationales',
                'tagline' => 'Décrypter le monde et faire entendre la voix de l\'Afrique.',
                'description' => 'La filière Relations Internationales forme, en système LMD, des cadres capables d\'analyser les enjeux politiques, économiques et diplomatiques du monde contemporain, avec une attention particulière à l\'Afrique et à sa place dans le monde.'],
            4 => ['slug' => 'economie', 'faculty' => 'sciences-sociales', 'icon' => 'ri-line-chart-line', 'name' => 'Économie',
                'tagline' => 'Analyser, décider et créer de la valeur pour le développement.',
                'description' => 'La filière Économie forme, en système LMD, des économistes et des gestionnaires capables d\'analyser les données, de comprendre les mécanismes des marchés et d\'éclairer les décisions des entreprises et des pouvoirs publics.'],
            5 => ['slug' => 'medecine-humaine', 'faculty' => 'sante', 'icon' => 'ri-heart-pulse-line', 'name' => 'Médecine Humaine',
                'tagline' => 'Soigner avec science, rigueur et humanité.',
                'description' => 'La filière Médecine Humaine prépare les futurs médecins par une formation alliant sciences fondamentales, enseignements cliniques et stages, pour soigner avec compétence et sens de l\'éthique.'],
            6 => ['slug' => 'sciences-de-sante-biologie-clinique', 'faculty' => 'sante', 'icon' => 'ri-microscope-line', 'name' => 'Sciences de Santé / Biologie Clinique',
                'tagline' => 'Au laboratoire, au cœur du diagnostic et des soins.',
                'description' => 'La filière Sciences de Santé / Biologie Clinique forme, en système LMD, des professionnels de santé et de laboratoire capables de réaliser les analyses biologiques qui guident le diagnostic et le suivi des patients.'],
            7 => ['slug' => 'communication', 'faculty' => 'sciences-sociales', 'icon' => 'ri-megaphone-line', 'name' => 'Communication',
                'tagline' => 'Informer, convaincre et faire dialoguer les organisations et leurs publics.',
                'description' => 'La filière Communication forme, en système LMD, des communicants capables de concevoir des messages, de gérer l\'image des organisations et de maîtriser les médias traditionnels comme numériques.'],
        ];
    }

    /** « Notre mission » et le cadre légal (dépliant). */
    protected function commonContent(): string
    {
        return '<p>L\'UPAC offre un environnement international (système LMD) avec des enseignements s\'appuyant sur une recherche de haut niveau et des formations de haute qualité, qui permettent un degré élevé d\'interaction grâce à des classes à effectif réduit.</p>'
            . '<p>L\'Université Panafricaine du Congo est un établissement privé agréé et reconnu par l\'État congolais : tous ses diplômes sont certifiés conformes au système LMD.</p>';
    }

    /** « Raisons d'étudier à l'UPAC » (dépliant). */
    protected function highlights(): array
    {
        return [
            ['icon' => 'ri-flag-2-line', 'title' => 'Pionnière du système LMD en RDC', 'text' => 'L\'UPAC s\'est engagée dès sa fondation dans le système Licence-Master-Doctorat.'],
            ['icon' => 'ri-medal-line', 'title' => 'Un enseignement d\'élite', 'text' => 'Un enseignement de haute qualité, dans des classes à effectif réduit.'],
            ['icon' => 'ri-user-heart-line', 'title' => 'Un accompagnement personnalisé', 'text' => 'Chaque étudiant bénéficie d\'un accompagnement et d\'un encadrement personnalisés.'],
            ['icon' => 'ri-flask-line', 'title' => 'Laboratoires de recherche', 'text' => 'Des laboratoires de recherche et un encadrement optimisés.'],
            ['icon' => 'ri-global-line', 'title' => 'Un diplôme reconnu', 'text' => 'Un diplôme d\'excellence reconnu à l\'international.'],
            ['icon' => 'ri-sun-line', 'title' => 'Cours de jour et du soir', 'text' => 'Deux vacations, jour et soir, pour s\'adapter à chaque situation.'],
        ];
    }

    /** « Requis pour l'inscription » et « Frais et modalités académiques » (dépliant). */
    protected function admissionSteps(): array
    {
        return [
            ['title' => 'Inscription en ligne', 'text' => 'Remplissez le formulaire d\'inscription en ligne sur notre site internet.'],
            ['title' => 'Constitution du dossier', 'text' => 'Original + copie certifiée du Diplôme d\'État (ou son équivalent), bulletins des 5e et 6e années des humanités, attestation de naissance en cours de validité, attestation de bonne vie et mœurs récente, 2 photos d\'identité récentes (format passeport) et une farde chemise cartonnée.'],
            ['title' => 'Dépôt du dossier', 'text' => 'La présence physique du candidat est obligatoire lors du dépôt.'],
            ['title' => 'Frais d\'inscription et d\'études', 'text' => 'Les frais d\'inscription comprennent le formulaire, la carte d\'étudiant, l\'enveloppe, la fiche d\'inscription et l\'examen d\'aptitude physique. La première tranche des frais d\'études annuels est exigible avant le début des cours ; le solde est payable selon les échéances fixées par l\'administration. Aucun frais n\'est perçu en dehors des canaux officiels de l\'université.'],
        ];
    }
}

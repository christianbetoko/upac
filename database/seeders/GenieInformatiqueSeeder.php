<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Faculty;
use App\Models\Level;
use App\Models\Program;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Filière Génie Informatique & IA : contenu de la page, Licence et Master (programmes officiels).
 * Peut être relancé sans créer de doublons : php artisan db:seed --class=GenieInformatiqueSeeder
 * Les PDF officiels peuvent être fournis via GI_LICENCE_PDF et GI_MASTER_PDF (chemins locaux).
 */
class GenieInformatiqueSeeder extends Seeder
{
    public function run(): void
    {
        $faculty = Faculty::firstOrCreate(
            ['slug' => 'faculte-des-sciences-et-techniques'],
            ['name' => 'Faculté des Sciences et Techniques', 'status' => true],
        );

        $department = Department::updateOrCreate(
            ['slug' => 'genie-informatique-ia'],
            [
                'faculty_id' => $faculty->id,
                'name' => 'Génie Informatique & Intelligence Artificielle',
                'tagline' => 'Concevoir, sécuriser et rendre intelligents les systèmes numériques de demain.',
                'icon' => 'ri-cpu-line',
                'description' => 'Du développement d\'applications à la cybersécurité en passant par l\'intelligence artificielle, la filière forme en système LMD des informaticiens opérationnels dès la Licence et des experts en sécurité au niveau Master.',
                'content' => '<p>La filière de <strong>Génie Informatique</strong> de la Faculté des Sciences et Techniques est orientée vers le développement d\'applications informatiques dans un contexte de ressources organisées en réseaux. Elle associe des modules techniques en <strong>réseaux</strong>, en <strong>sécurité informatique</strong> et en <strong>développement logiciel</strong>, pour donner aux étudiants une vision globale des applications client/serveur.</p>'
                    . '<p>La formation garantit un niveau homogène sur les fondamentaux du métier tout en développant l\'innovation, la capacité d\'adaptation et l\'intégration dans un contexte social. Elle prépare aussi bien à la poursuite d\'études (Master et Doctorat) qu\'à une insertion directe en entreprise.</p>'
                    . '<p>L\'enseignement est dispensé sous forme de cours magistraux, de travaux dirigés, de travaux pratiques, de stages et de projets d\'études, dont un projet mené en partenariat avec une entreprise.</p>',
                'key_figures' => [
                    ['value' => '5', 'suffix' => '', 'label' => 'années, de la L1 au M2'],
                    ['value' => '300', 'suffix' => '', 'label' => 'crédits ECTS'],
                    ['value' => '3', 'suffix' => '', 'label' => 'parcours : 1 Licence & 2 Masters'],
                    ['value' => '4', 'suffix' => '', 'label' => 'stages en entreprise'],
                ],
                'highlights' => [
                    ['icon' => 'ri-robot-2-line', 'title' => 'Intelligence artificielle', 'text' => 'L\'IA dès la deuxième année, le machine learning en L3, puis la sécurité de l\'IA appliquée en Master.'],
                    ['icon' => 'ri-shield-keyhole-line', 'title' => 'Cybersécurité de pointe', 'text' => 'Hacking éthique, cryptologie avancée, ISO 27001, ISO 27005 et EBIOS RM : un Master mention Sécurité digitale.'],
                    ['icon' => 'ri-router-line', 'title' => 'Préparation CCNA', 'text' => 'Les cours de routage et de commutation préparent aux certifications CCNA 1 et CCNA 2.'],
                    ['icon' => 'ri-code-s-slash-line', 'title' => 'Développeur complet', 'text' => 'C, Python, Java, C#, web (HTML5, JavaScript, PHP, frameworks), mobile et bases de données.'],
                    ['icon' => 'ri-building-2-line', 'title' => 'Un pied en entreprise', 'text' => 'Stage de découverte en L1, stage technicien en L2, stage académique en L3 et en M2, et un projet mené avec une entreprise.'],
                    ['icon' => 'ri-global-line', 'title' => 'Ouverture internationale', 'text' => 'Partenariat avec le Centre de Recherche en Numérique de Sfax et cours inspirés du programme ENSIBS (Université Bretagne Sud).'],
                ],
                'partners' => [
                    ['name' => 'Centre de Recherche en Numérique de Sfax', 'url' => 'https://www.crns.rnrt.tn/', 'logo' => null, 'description' => 'Recherche en numérique — Sfax, Tunisie'],
                    ['name' => 'CYBERDEV SERVICES', 'url' => 'https://www.cybers.dev/', 'logo' => null, 'description' => 'Services en cybersécurité et développement'],
                ],
                'admission_steps' => [
                    ['title' => 'Candidature en ligne', 'text' => 'Les candidatures sont ouvertes à partir du mois de septembre : remplissez le formulaire d\'admission sur le site.'],
                    ['title' => 'Étude du dossier', 'text' => 'Votre dossier (diplômes, relevés de notes) est examiné par la faculté.'],
                    ['title' => 'Décision du jury', 'text' => 'Le jury d\'admission se prononce. L\'entrée directe en Master 2 est possible sur décision du jury.'],
                    ['title' => 'Inscription', 'text' => 'Finalisez votre inscription et rejoignez la promotion à la rentrée académique.'],
                ],
                'contact_phone' => null, // à défaut, la page affiche le téléphone de l'université
                'contact_email' => null, // à défaut, la page affiche l'email de l'université
                'location' => 'Rue Mpese n° 1, Q/ Maman Mobutu, commune de Mont-Ngafula (en diagonale de la SNEL, 5e rue Cité verte), Kinshasa — 1er site de l\'U.PA.C',
                'meta_description' => 'Licence en Génie Informatique, Master en Ingénierie de Sécurité Informatique et Master en Ingénierie logicielle à l\'Université Panafricaine du Congo : programmes, débouchés et admission.',
                'status' => true,
            ],
        );

        // Niveaux utilisés par le formulaire d'admission
        foreach (['L1' => 'Licence 1', 'L2' => 'Licence 2', 'L3' => 'Licence 3', 'M1' => 'Master 1', 'M2' => 'Master 2'] as $code => $name) {
            Level::updateOrCreate(
                ['slug' => 'genie-informatique-ia-' . strtolower($code)],
                ['name' => $name, 'code' => $code, 'department_id' => $department->id, 'status' => true],
            );
        }

        $this->seedLicence($department);
        $this->seedMaster($department);
        $this->call(MasterIngenierieLogicielleSeeder::class);
    }

    protected function seedLicence(Department $department): void
    {
        $program = Program::updateOrCreate(
            ['slug' => 'licence-genie-informatique'],
            [
                'department_id' => $department->id,
                'name' => 'Licence en Génie Informatique',
                'short_name' => 'Licence',
                'degree' => 'licence',
                'mention' => 'Génie logiciel et systèmes d\'information',
                'diploma' => 'Licence en Génie Informatique (système LMD)',
                'duration_years' => 3,
                'credits' => 180,
                'summary' => 'Trois ans pour maîtriser le développement d\'applications, les réseaux et la sécurité, avec l\'intelligence artificielle et le machine learning au programme.',
                'description' => '<p>La Licence en Génie Informatique est orientée vers le <strong>développement d\'applications informatiques dans un contexte de ressources organisées en réseaux</strong>. Elle permet d\'acquérir les bases nécessaires à la poursuite des études (Master et Doctorat) tout en préparant à l\'intégration dans le monde des entreprises.</p>'
                    . '<h3>Organisation</h3>'
                    . '<p>L\'enseignement est réparti en <strong>6 semestres de 30 crédits</strong> (par capitalisation ou par compensation), organisés en unités d\'enseignement (UE) majeures, mineures et de découverte. Lorsqu\'une UE est acquise, ses crédits sont capitalisables et transférables.</p>'
                    . '<ul><li>Un projet d\'études est mené en partenariat avec une entreprise.</li><li>Un stage de développement de projet donne lieu à un rapport écrit et à une soutenance publique.</li></ul>',
                'specialties' => ['Génie logiciel', 'Systèmes, réseaux et sécurité informatiques'],
                'key_courses' => [
                    'Algorithmique & structures de données',
                    'Programmation C, Python, Java & C#',
                    'Développement web : HTML5, CSS, JavaScript, PHP, frameworks',
                    'Bases de données, Merise & UML',
                    'Réseaux, routage & commutation (CCNA)',
                    'Intelligence artificielle & machine learning',
                    'Sécurité des systèmes informatiques',
                    'Programmation mobile',
                ],
                'skills' => [
                    'Concevoir et développer des applications en C, Python, Java, C# et pour le web',
                    'Modéliser un système d\'information (Merise, UML) et administrer des bases de données',
                    'Installer, configurer et sécuriser des réseaux d\'entreprise',
                    'Administrer des systèmes Windows et Linux et des environnements virtualisés',
                    'Mettre en œuvre les bases de l\'intelligence artificielle et du machine learning',
                    'Conduire un projet informatique, de l\'analyse à la soutenance',
                ],
                'careers' => [
                    'Développeur d\'applications web et mobiles',
                    'Administrateur systèmes et réseaux',
                    'Analyste-concepteur de bases de données',
                    'Technicien support et maintenance informatique',
                    'Assistant en sécurité informatique',
                    'Poursuite d\'études en Master puis en Doctorat',
                ],
                'admission_requirements' => '<p>Être titulaire du <strong>Diplôme d\'État</strong> (ou d\'un titre équivalent), de préférence en section scientifique ou technique.</p>',
                'document_title' => 'Programme officiel des cours de Licence',
                'sort' => 1,
                'status' => true,
            ],
        );

        // [semestre, type, code, UE parente, intitulé, CM, TD, TP, crédits, note]
        $courses = [
            // L1 — Semestre 1
            [1, 'majeure', 'IFB1111', null, 'Éléments d\'informatique (traitement de texte, tableur, outil de présentation)', 30, 30, 15, 5],
            [1, 'majeure', 'LPR1112', null, 'Langage de programmation 1 (C & Python)', 30, 15, 15, 4],
            [1, 'majeure', 'ALG1113', null, 'Algorithmique et structures de données 1 & 2 (logique de programmation & algorithmique scientifique)', 25, 20, 15, 4],
            [1, 'majeure', 'PGL1121', null, 'Projet I', 10, 10, 40, 6],
            [1, 'mineure', 'MIF1114', null, 'Mathématiques générales pour l\'ingénieur', 35, 25, 15, 3],
            [1, 'mineure', 'IRM115', null, 'Introduction à la recherche et méthodologie du travail', 15, 15, 15, 3],
            [1, 'decouverte', 'VSE1116', 'Valeurs, principes et symboles de la République et éthique', 'Psychologie, philosophie et logique', 15, 15, 15, 2],
            [1, 'decouverte', 'VSE1116', 'Valeurs, principes et symboles de la République et éthique', 'Éducation à la citoyenneté', 15, 15, 15, 1],
            [1, 'decouverte', 'VSE1116', 'Valeurs, principes et symboles de la République et éthique', 'VIH/Sida', 0, 0, 15, 0],
            [1, 'decouverte', 'LTE1117', 'Langues', 'Français, expression orale et écrite', 20, 15, 10, 3],
            [1, 'decouverte', 'LTE1117', 'Langues', 'Anglais technique I', 20, 15, 10, 3],
            // L1 — Semestre 2
            [2, 'majeure', 'CPG1121', null, 'Comptabilité générale', 25, 10, 10, 3],
            [2, 'majeure', 'PRO1122', null, 'Programmation web I (HTML5, CSS, JavaScript)', 30, 15, 15, 4],
            [2, 'majeure', 'AOR1123', 'Architecture & réseaux', 'Architecture des ordinateurs', 15, 10, 10, 2],
            [2, 'majeure', 'AOR1123', 'Architecture & réseaux', 'Introduction aux réseaux informatiques (réseaux locaux d\'entreprise)', 15, 15, 10, 2],
            [2, 'mineure', 'PHY1124', 'Physique & électronique', 'Électricité', 20, 15, 10, 2],
            [2, 'mineure', 'PHY1124', 'Physique & électronique', 'Électronique et traitement du signal', 30, 15, 15, 2],
            [2, 'mineure', 'INE1125', null, 'Introduction à l\'économie', 25, 10, 10, 3],
            [2, 'mineure', 'STD1126', null, 'Statistique descriptive', 30, 10, 5, 3],
            [2, 'decouverte', 'DRC1127', null, 'Droit civil et législation sociale', 30, 15, 0, 3],
            [2, 'decouverte', 'PSI1128', null, 'Stage de découverte de l\'entreprise', 10, 0, 80, 6],
            // L2 — Semestre 3
            [3, 'majeure', 'MBD1231', 'Modélisation et bases de données', 'Conception et gestion des bases de données', 20, 15, 10, 3],
            [3, 'majeure', 'MBD1231', 'Modélisation et bases de données', 'Méthode d\'analyse informatique I (approche classique, Merise & UML 1)', 25, 20, 15, 4],
            [3, 'majeure', 'LPO1232', null, 'Programmation orientée objet (classes et objets) : Java, C#', 30, 15, 15, 4],
            [3, 'mineure', 'STAT1233', null, 'Statistique et probabilités', 20, 15, 10, 3],
            [3, 'mineure', 'CLO1234', null, 'Techniques de maintenance', 35, 30, 15, 5],
            [3, 'decouverte', 'MRI1235', null, 'Méthodes de recherche en informatique', 20, 15, 10, 3],
            // L2 — Semestre 4
            [4, 'majeure', 'SYS1241', null, 'Systèmes d\'exploitation (MS-DOS, Windows, Unix, Linux)', 30, 15, 15, 4],
            [4, 'majeure', 'INA1242', null, 'Intelligence artificielle', 30, 15, 15, 4],
            [4, 'majeure', 'PRO1243', null, 'Programmation web II (MySQL, PHP, JavaScript, frameworks)', 30, 15, 15, 4],
            [4, 'mineure', 'GPI1244', null, 'Entrepreneuriat & management des projets informatiques (MS Project)', 25, 15, 5, 3],
            [4, 'mineure', 'MAN1245', null, 'Méthodes et analyse numérique (mathématiques pour l\'informaticien 2)', 30, 15, 15, 2],
            [4, 'mineure', 'RIF1246', null, 'Réseaux informatiques II : routage et commutation (préparation CCNA 1 & CCNA 2)', 30, 30, 15, 5],
            [4, 'decouverte', 'ANG1247', null, 'Anglais technique 2', 20, 15, 10, 2],
            [4, 'decouverte', 'PSI1248', null, 'Stage technicien & projet 2', 10, 0, 80, 6],
            // L3 — Semestre 5
            [5, 'majeure', 'LPM1351', null, 'Programmation orientée objet 3 (Python)', 30, 15, 15, 4],
            [5, 'majeure', 'RTE1352', null, 'Réseaux informatiques III (réseaux de télécommunication)', 30, 25, 20, 5],
            [5, 'majeure', 'MAL1353', null, 'Machine learning', 30, 15, 15, 4],
            [5, 'mineure', 'ASR1354', null, 'Administration système & réseaux (virtualisation)', 30, 25, 20, 5],
            [5, 'mineure', 'AIF1355', null, 'Audit informatique', 15, 15, 10, 3],
            [5, 'mineure', 'DCI1356', null, 'Droit informatique et cybercriminalité', 20, 10, 15, 3],
            [5, 'mineure', 'SEF1357', null, 'Séminaire informatique III et conduite des projets informatiques', 25, 5, 0, 2],
            [5, 'decouverte', 'DIF1358', null, 'Éthique et déontologie professionnelle', 25, 5, 0, 2],
            [5, 'decouverte', 'GRH1359', null, 'Gestion des ressources humaines', 25, 10, 10, 2],
            // L3 — Semestre 6
            [6, 'majeure', 'BDR1361', null, 'Bases de données réparties ou distribuées (administration SQL Server…)', 30, 30, 15, 4],
            [6, 'majeure', 'MDO1362', null, 'Modélisation objet (UML)', 30, 30, 15, 3],
            [6, 'majeure', 'GLO1363', null, 'Génie logiciel', 25, 20, 15, 3],
            [6, 'majeure', 'SEI1364', null, 'Sécurité des systèmes informatiques', 30, 15, 15, 4],
            [6, 'mineure', 'LPM1471', null, 'Langage de programmation mobile', 25, 15, 15, 2],
            [6, 'mineure', 'ART1366', null, 'Atelier réseaux & télécom', 25, 20, 15, 2],
            [6, 'decouverte', 'PSI1367', null, 'Rédaction et défense du TFC (projet tutoré)', 0, 0, 150, 6],
            [6, 'decouverte', 'SIF1368', null, 'Stage académique', 0, 0, 150, 6],
        ];

        $this->replaceCourses($program, $courses);
        $this->attachDocument($program, env('GI_LICENCE_PDF'), 'Programme de génie informatique OFFICIEL.pdf');
    }

    protected function seedMaster(Department $department): void
    {
        $program = Program::updateOrCreate(
            ['slug' => 'master-ingenierie-securite-informatique'],
            [
                'department_id' => $department->id,
                'name' => 'Master en Ingénierie de Sécurité Informatique (ISI)',
                'short_name' => 'Master ISI',
                'degree' => 'master',
                'mention' => 'Sécurité digitale',
                'diploma' => 'Master en Sciences et Technologie',
                'duration_years' => 2,
                'credits' => 120,
                'hours_label' => 'M1 : 520 h · M2 : 480 h',
                'summary' => 'Deux ans pour devenir expert en cybersécurité : analyse des risques, hacking éthique, cryptologie, normes ISO 27001 / 27005 et réponse aux incidents.',
                'description' => '<p>Le Master en Sciences Informatiques (MSI) est une formation de <strong>2e cycle</strong> du domaine Sciences et Technologie, filière Sciences Informatiques. Il conduit au diplôme de <strong>Master en « Sciences et Technologie », mention « Sécurité digitale »</strong>.</p>'
                    . '<p>La formation dure <strong>2 ans</strong> : 520 heures d\'enseignement en Master 1 et 480 heures en Master 2. Elle se conclut par un stage académique en entreprise et un projet tutoré de fin d\'études avec soutenance.</p>',
                'specialties' => [],
                'key_courses' => [
                    'Intégration d\'un SMSI avec ISO 27001',
                    'Gestion des risques SI avec ISO 27005 & EBIOS RM',
                    'Plan de continuité d\'activité (PCA) avec ISO 22301',
                    'Micro-services et orchestration (Docker, Kubernetes)',
                    'DevOps Security Manager',
                    'Cybersécurité offensive & hacking éthique',
                ],
                'skills' => [
                    'Analyser les risques et les menaces de sécurité des réseaux',
                    'Concevoir et mettre en place une politique de sécurité',
                    'Mettre en œuvre des solutions techniques de sécurité',
                    'Assurer la veille technologique et réglementaire',
                    'Conduire un audit de sécurité des systèmes d\'information',
                    'Gérer les incidents de sécurité',
                    'Maintenir en condition opérationnelle la sécurité de l\'information',
                ],
                'careers' => [
                    'Administrateur des systèmes, réseaux et sécurité',
                    'Expert en cybersécurité',
                    'Auditeur en sécurité des systèmes d\'information',
                    'Consultant en sécurité des systèmes d\'information',
                    'Directeur des systèmes d\'information',
                    'Chef de projet informatique',
                ],
                'admission_requirements' => '<p><strong>Master 1 :</strong> être titulaire d\'une licence ou d\'une licence professionnelle en Informatique, Mathématiques, Génie informatique ou Réseaux informatiques.</p>'
                    . '<p><strong>Master 2 :</strong> l\'entrée directe en seconde année est possible sur décision du jury d\'admission.</p>',
                'document_title' => 'Dépliant du Master ISI',
                'sort' => 2,
                'status' => true,
            ],
        );

        $courses = [
            // M1 — Semestre 1
            [1, null, 'ROI2111', null, 'Recherche opérationnelle et intelligence artificielle', 25, 20, 15, 4],
            [1, null, 'PSA2111', null, 'Probabilités et statistique appliquées à l\'informatique', 25, 20, 15, 4],
            [1, null, 'ATS2111', null, 'Anglais technique et scientifique 4', 30, 30, 15, 5],
            [1, null, 'AAS2111', null, 'Administration avancée des systèmes GNU/Linux', 30, 30, 15, 5],
            [1, null, 'ATS2111', null, 'Architectures télécoms sécurisées et cloud (WAF, pare-feu, gestion des logs)', 30, 30, 15, 5],
            [1, null, 'SIA2111', null, 'Sécurité de l\'intelligence artificielle appliquée', 30, 30, 15, 5],
            [1, null, 'SOR2111', null, 'Systèmes à objets répartis', 25, 20, 15, 4],
            // M1 — Semestre 2
            [2, null, 'TIN2121', null, 'Théorie de l\'information : codage, compression et cryptographie fondamentale', 30, 15, 15, 4],
            [2, null, 'SSE2122', null, 'Sécurisation des systèmes d\'exploitation (Windows, Linux)', 35, 35, 20, 4],
            [2, null, 'CRY2121', null, 'Cryptologie avancée', 30, 15, 15, 4],
            [2, null, 'COT2231', null, 'Cybersécurité offensive et techniques de hacking éthique', 30, 15, 15, 4],
            [2, null, 'SAR2121', null, 'Sécurité des applications et des réseaux 5G', 30, 15, 15, 4],
            [2, null, 'PPH2111', null, 'Programmation parallèle et haute performance', 30, 15, 15, 4],
            [2, 'stage', 'PPP11', null, 'Projet professionnel et préparation à l\'insertion 4', 10, 0, 180, 6],
            // M2 — Semestre 3
            [3, null, 'CYL2131', null, 'Cybersécurité du logiciel', 30, 15, 15, 4, 'Référence au programme ENSIBS de l\'Université Bretagne Sud (France).'],
            [3, null, 'SCY2131', null, 'Stratégies de cyberdéfense', 25, 20, 15, 4],
            [3, null, 'PRP2131', null, 'Programmation réseaux avec Python', 30, 35, 20, 4],
            [3, null, 'TRI2131', null, 'Techniques de recherche en informatique', 30, 15, 15, 4],
            [3, null, 'GID2131', null, 'Gestion des identités, détection d\'intrusions et réponse aux incidents', 30, 25, 25, 5],
            [3, null, 'IAR2131', null, 'Interconnexion avancée et routage dynamique', 30, 25, 20, 5],
            [3, null, 'MCO2111', null, 'Micro-services, conteneurisation et orchestration (Docker/Kubernetes)', 25, 20, 15, 4],
            // M2 — Semestre 4
            [4, null, 'CAC2141', null, 'Continuité d\'activité : sauvegarde, restauration et haute disponibilité', 20, 10, 15, 2],
            [4, null, 'ASP2141', null, 'Audit de sécurité et plan de MSI', 15, 10, 15, 2],
            [4, null, 'SSL2131', null, 'Sécurisation des services en ligne et contrôle d\'accès', 15, 10, 10, 2],
            [4, null, 'ISI2131', null, 'Intégration de SMSI selon ISO 27001', 15, 10, 5, 2],
            [4, null, 'GRI2131', null, 'Gestion des risques informatiques (ISO 27005, EBIOS 2010/RM)', 30, 25, 25, 2],
            [4, 'stage', 'SAE2141', null, 'Stage académique en entreprise', 0, 0, 150, 10],
            [4, 'stage', 'PTF2141', null, 'Projet tutoré de fin d\'études + soutenance', 0, 0, 150, 10],
        ];

        $this->replaceCourses($program, $courses);
        $this->attachDocument($program, env('GI_MASTER_PDF'), 'Depliant Master ISI.pdf');
    }

    protected function replaceCourses(Program $program, array $courses): void
    {
        $program->courses()->delete();

        foreach ($courses as $i => $c) {
            $program->courses()->create([
                'semester' => $c[0],
                'unit_type' => $c[1],
                'code' => $c[2],
                'group_title' => $c[3],
                'title' => $c[4],
                'cm_hours' => $c[5],
                'td_hours' => $c[6],
                'tp_hours' => $c[7],
                'credits' => $c[8],
                'description' => $c[9] ?? null,
                'sort' => $i + 1,
            ]);
        }
    }

    /** Copie un PDF local dans le stockage public comme brochure du parcours (si fourni et pas déjà présent). */
    protected function attachDocument(Program $program, ?string $path, string $name): void
    {
        if ($program->document || ! $path || ! is_file($path)) {
            return;
        }

        $target = 'programs/documents/' . $program->slug . '.pdf';
        Storage::disk('public')->put($target, file_get_contents($path));
        $program->update(['document' => $target, 'document_name' => $name]);
    }
}

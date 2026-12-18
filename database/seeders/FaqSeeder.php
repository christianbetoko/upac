<?php

namespace Database\Seeders;

use App\Models\CategoryFaq;
use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * FAQ de l'UPAC, rédigée à partir des informations officielles : communiqué d'inscription 2026-2027,
 * site upac.ac.cd, Politique générale, guide du système LMD et brochure des 15 ans.
 * Ne crée que ce qui manque : une question déjà présente (même formulation) n'est ni dupliquée
 * ni modifiée, et les catégories existantes sont réutilisées.
 *
 *   php artisan db:seed --class=FaqSeeder --force
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $existing = Faq::pluck('question')->map(fn ($q) => static::key($q))->flip();
        $created = 0;

        foreach (static::data() as $category => [$icon, $faqs]) {
            $cat = CategoryFaq::firstOrCreate(['name' => $category], ['icon' => $icon, 'status' => true]);

            foreach ($faqs as $faq) {
                $keys = array_map(fn ($q) => static::key($q), array_merge([$faq['q']], $faq['aliases'] ?? []));
                if (collect($keys)->contains(fn ($k) => $existing->has($k))) {
                    continue;
                }
                Faq::create(['category_id' => $cat->id, 'question' => $faq['q'], 'answer' => $faq['a'], 'status' => true]);
                $existing[static::key($faq['q'])] = true;
                $created++;
            }
        }

        \Illuminate\Support\Facades\Cache::forget('chatbot.knowledge');
        \Illuminate\Support\Facades\Cache::forget('chatbot.free-entries');
        $this->command?->info("FAQ : {$created} question(s) ajoutée(s).");
    }

    protected static function key(string $question): string
    {
        return preg_replace('/[^a-z0-9]/', '', Str::lower(Str::ascii($question)));
    }

    protected static function data(): array
    {
        $contact = '<a href="/contact">page Contact</a>';
        $tel = '+243 897 014 134';
        $mail = 'info@upac-rdc.com';

        return [
            'Admission & inscription' => ['ri-file-edit-line', [
                ['q' => 'Quelles sont les conditions pour s\'inscrire à l\'UPAC ?', 'aliases' => ['Quelles sont les conditions pour s\'inscrire à l\'UPAC?'],
                    'a' => '<p>Pour l\'année académique 2026-2027, le dossier d\'inscription comprend :</p><ul><li>le diplôme de base (Diplôme d\'État) ou son équivalent ;</li><li>deux photos passeport ;</li><li>les bulletins de 5<sup>e</sup> et 6<sup>e</sup> années ;</li><li>une attestation de naissance et une attestation de bonne vie et mœurs ;</li><li>les frais d\'inscription de 50 USD ;</li><li>pour les inscriptions spéciales, un relevé de notes dûment signé.</li></ul><p>Les places étant limitées, nous vous conseillons de vous inscrire rapidement.</p>'],
                ['q' => 'Comment s\'inscrire à l\'UPAC ?',
                    'a' => '<p>L\'inscription se fait en trois étapes :</p><ol><li><strong>Inscription en ligne</strong> : remplissez le <a href="/admission">formulaire d\'admission</a> (identité, études, filière choisie) et joignez vos pièces en PDF ou en photo.</li><li><strong>Constitution du dossier</strong> : Diplôme d\'État, bulletins, photos et attestations.</li><li><strong>Dépôt au campus</strong> : le dossier physique est déposé en présence du candidat au service des inscriptions, sur le campus de Mont-Ngafula.</li></ol>'],
                ['q' => 'Puis-je déposer ma candidature entièrement en ligne ?',
                    'a' => '<p>Oui, la candidature se dépose en ligne via le <a href="/admission">formulaire d\'admission</a>, avec vos pièces justificatives et, si vous le souhaitez, le paiement immédiat des frais. Le dossier physique doit ensuite être déposé au campus, en présence du candidat, au service des inscriptions.</p>'],
                ['q' => 'Quels documents dois-je joindre au formulaire en ligne ?',
                    'a' => '<p>Le formulaire vous demande votre attestation ou Diplôme d\'État, et si vous avez déjà étudié à l\'université, votre attestation ou diplôme universitaire. Vous pouvez aussi joindre votre pièce d\'identité ou passeport, votre certificat de naissance et votre certificat de bonne conduite, vie et mœurs. Les fichiers sont acceptés en PDF ou en image.</p>'],
                ['q' => 'Quand les inscriptions sont-elles ouvertes ?',
                    'a' => '<p>Les inscriptions pour l\'année académique 2026-2027 sont ouvertes depuis le communiqué du Recteur du 12 juillet 2026, de la Licence au Master, en vacation de jour et du soir. Les dates importantes sont publiées dans les <a href="/communiques">communiqués officiels</a>.</p>'],
                ['q' => 'Quel diplôme faut-il pour entrer en Licence ?',
                    'a' => '<p>Il faut être titulaire du Diplôme d\'État ou d\'un titre équivalent. Pour certaines filières, comme le Génie Informatique, une section scientifique ou technique est recommandée. Les conditions propres à chaque parcours sont indiquées sur la page de la filière, dans <a href="/plan-du-site">nos formations</a>.</p>'],
                ['q' => 'Comment entrer en Master ?',
                    'a' => '<p>L\'entrée en Master 1 se fait avec une Licence (ou une licence professionnelle) dans un domaine proche du Master visé. Par exemple, le Master en Ingénierie de Sécurité Informatique est ouvert aux licenciés en Informatique, Mathématiques, Génie informatique ou Réseaux. L\'entrée directe en Master 2 est possible sur décision du jury d\'admission.</p>'],
                ['q' => 'Qu\'est-ce qu\'une inscription spéciale ?',
                    'a' => '<p>Les inscriptions spéciales concernent notamment les candidats qui ont déjà un parcours universitaire. Elles nécessitent, en plus du dossier habituel, un relevé de notes dûment signé. Pour savoir si votre situation est concernée, contactez le service des inscriptions au ' . $tel . ' ou via la ' . $contact . '.</p>'],
                ['q' => 'Comment savoir si ma candidature est acceptée ?',
                    'a' => '<p>Après l\'envoi du formulaire, vous recevez un email de confirmation et pouvez suivre votre dossier en ligne. La réponse de l\'université, ainsi que la carte d\'admission, vous sont communiquées par email.</p>'],
                ['q' => 'Puis-je changer de filière après mon inscription ?',
                    'a' => '<p>Le système LMD prévoit des passerelles entre parcours, à certaines étapes de la formation et sous conditions. Toute demande de réorientation est examinée par l\'administration académique : renseignez-vous auprès du service des inscriptions via la ' . $contact . '.</p>'],
            ]],

            'Frais & paiements' => ['ri-money-dollar-circle-line', [
                ['q' => 'Combien coûtent les frais d\'inscription ?',
                    'a' => '<p>Les frais d\'inscription s\'élèvent à <strong>50 USD</strong>. Ils peuvent être réglés en ligne depuis le <a href="/admission">formulaire d\'admission</a> ou au guichet de l\'université.</p>'],
                ['q' => 'Comment payer les frais d\'inscription en ligne ?',
                    'a' => '<p>Le paiement en ligne est sécurisé par FlexPay. Vous pouvez payer par Mobile Money (M-Pesa, Orange Money, Airtel Money, Afrimoney) ou par carte bancaire. Vous pouvez aussi envoyer votre dossier maintenant et payer plus tard, en ligne grâce au lien reçu par email, ou au guichet de l\'université.</p>'],
                ['q' => 'Vais-je recevoir un reçu après le paiement ?',
                    'a' => '<p>Oui. Dès que le paiement est confirmé, un reçu au format PDF vous est envoyé par email. Il reste également accessible depuis le suivi de votre dossier.</p>'],
                ['q' => 'Mon paiement Mobile Money a échoué, que faire ?',
                    'a' => '<p>Vérifiez que votre compte est suffisamment approvisionné et que vous avez bien validé la demande sur votre téléphone, puis relancez le paiement depuis le suivi de votre dossier. Si le montant a été débité sans que le dossier soit marqué comme payé, il est vérifié automatiquement ; sinon, contactez-nous au ' . $tel . ' avec votre numéro de dossier.</p>'],
                ['q' => 'L\'UPAC conserve-t-elle mes coordonnées bancaires ?',
                    'a' => '<p>Non. Le paiement est traité par FlexPay : l\'UPAC enregistre seulement les informations utiles au suivi (montant, moyen de paiement, statut) et ne conserve pas vos coordonnées bancaires. Voir la <a href="/universite/politique-de-confidentialite">politique de confidentialité</a>.</p>'],
                ['q' => 'Quel est le montant des frais académiques (minerval) ?',
                    'a' => '<p>Le montant des frais académiques dépend de la filière et du niveau d\'études. Pour connaître le montant exact et les modalités de paiement, contactez le service des inscriptions au ' . $tel . ', par email à ' . $mail . ' ou via la ' . $contact . '.</p>'],
            ]],

            'Formations & filières' => ['ri-graduation-cap-line', [
                ['q' => 'Quelles sont les filières organisées à l\'UPAC ?', 'aliases' => ['Quelles sont les filières organisées à l\'UPAC?'],
                    'a' => '<p>L\'UPAC organise 8 filières en système LMD :</p><ul><li><a href="/formations/architecture">Architecture</a></li><li><a href="/formations/genie-informatique-ia">Génie Informatique &amp; Intelligence Artificielle</a></li><li><a href="/formations/economie">Économie</a></li><li><a href="/formations/droit">Droit</a></li><li><a href="/formations/relations-internationales">Relations Internationales</a></li><li><a href="/formations/communication">Communication</a></li><li><a href="/formations/sciences-de-sante-biologie-clinique">Sciences de Santé / Biologie Clinique</a></li><li><a href="/formations/medecine-humaine">Médecine Humaine</a></li></ul><p>Le génie civil devrait bientôt compléter cette offre.</p>'],
                ['q' => 'Quels diplômes l\'UPAC délivre-t-elle ?',
                    'a' => '<p>L\'UPAC délivre des diplômes du système LMD : la <strong>Licence</strong> (3 ans, 180 crédits) et le <strong>Master</strong> (2 ans, 120 crédits supplémentaires), à finalité professionnelle ou académique. Les inscriptions 2026-2027 sont ouvertes de la Licence au Master.</p>'],
                ['q' => 'Les cours ont-ils lieu le jour ou le soir ?',
                    'a' => '<p>Les deux. L\'UPAC organise deux vacations : des cours de jour et des cours du soir. La vacation du soir permet d\'étudier tout en travaillant, avec le même niveau d\'exigence.</p>'],
                ['q' => 'Quels Masters sont proposés en informatique ?',
                    'a' => '<p>La filière Génie Informatique &amp; Intelligence Artificielle propose, après la Licence en Génie Informatique, deux Masters de 2 ans (120 crédits) :</p><ul><li>le <strong>Master en Ingénierie de Sécurité Informatique (ISI)</strong> : analyse des risques, hacking éthique, cryptologie, normes ISO 27001 / 27005 et réponse aux incidents ;</li><li>le <strong>Master en Sciences Informatiques – Ingénierie logicielle</strong> : génie logiciel avancé, cloud &amp; big data, développement web et mobile, machine learning et audit informatique.</li></ul><p>Détails sur la <a href="/formations/genie-informatique-ia">page de la filière</a>.</p>'],
                ['q' => 'Quels sont les débouchés après une Licence en Génie Informatique ?',
                    'a' => '<p>Développeur d\'applications web et mobiles, administrateur systèmes et réseaux, analyste-concepteur de bases de données, technicien support et maintenance, assistant en sécurité informatique, ou poursuite d\'études en Master puis en Doctorat.</p>'],
                ['q' => 'L\'UPAC propose-t-elle des formations continues ou de courte durée ?',
                    'a' => '<p>Oui, la Politique générale de l\'UPAC prévoit une formation continue destinée aux professionnels : formations courtes (séminaires, colloques, conférences, de 3 jours à 3 mois, avec brevet de participation), formations de moyenne durée (recyclage et perfectionnement de 1 à 6 mois, avec certificat) et formations longues (1 à 2 ans, avec diplôme spécial professionnel). Pour les sessions en cours, contactez-nous via la ' . $contact . '.</p>'],
                ['q' => 'Les enseignants sont-ils qualifiés ?',
                    'a' => '<p>Les cours sont assurés par des enseignants à temps plein et à temps partiel, par des professeurs visiteurs et maîtres de conférences d\'universités africaines et européennes partenaires, ainsi que par des praticiens du monde professionnel. Les classes à effectif réduit favorisent un vrai suivi de chaque étudiant.</p>'],
            ]],

            'Système LMD & études' => ['ri-book-open-line', [
                ['q' => 'Qu\'est-ce que le système LMD ?',
                    'a' => '<p>Le LMD (Licence-Master-Doctorat) organise les études en trois cycles : Licence (3 ans, 180 crédits), Master (2 ans, 120 crédits) et Doctorat (au moins 3 ans). Les enseignements sont découpés en semestres et en crédits capitalisables et transférables. L\'UPAC l\'applique depuis sa première année académique, bien avant sa généralisation en RDC. Tout savoir sur la page <a href="/universite/systeme-lmd">Le système LMD</a>.</p>'],
                ['q' => 'Comment fonctionnent les crédits ?',
                    'a' => '<p>Chaque semestre vaut 30 crédits, soit 60 par année. Un crédit correspond à 25 à 30 heures de travail global (cours, TD, TP, stages et travail personnel). Une unité d\'enseignement validée est acquise définitivement : elle n\'est jamais repassée.</p>'],
                ['q' => 'Comment les étudiants sont-ils évalués ?',
                    'a' => '<p>Chaque unité d\'enseignement est évaluée chaque semestre par un contrôle continu (interrogations, travaux pratiques, exposés, travaux de groupe, stages) et par un examen final. Une unité est validée à partir de 10/20.</p>'],
                ['q' => 'Que se passe-t-il si j\'échoue à un cours ?',
                    'a' => '<p>Avec une moyenne de semestre d\'au moins 10/20, les notes peuvent se compenser, sauf note éliminatoire. Les unités non validées et non compensées se repassent en seconde session (rattrapage). En fin d\'année, l\'étudiant ayant validé au moins 45 crédits sur 60 peut passer en année supérieure en conservant les unités à rattraper ; en dessous, il redouble, mais garde les unités déjà acquises.</p>'],
                ['q' => 'Combien de temps dure un semestre ?',
                    'a' => '<p>Un semestre compte 14 à 16 semaines d\'enseignement effectif, avec 20 à 25 heures de cours par semaine. La Licence comprend 6 semestres et le Master 4.</p>'],
                ['q' => 'Faut-il rédiger un mémoire ?',
                    'a' => '<p>Oui. La Licence se termine par un mémoire de fin d\'études, un rapport de stage ou un projet, selon le parcours, défendu devant un jury. Le Master est couronné par un mémoire soutenu devant un jury.</p>'],
                ['q' => 'Quand a lieu la rentrée académique ?',
                    'a' => '<p>La rentrée académique 2026-2027 a été officiellement lancée le lundi 19 octobre 2026. Le calendrier académique et les dates importantes sont publiés dans les <a href="/communiques">communiqués officiels</a>.</p>'],
                ['q' => 'Où consulter mes notes et mes cours ?',
                    'a' => '<p>Les étudiants accèdent à leurs cours, à leurs notes et à leur suivi dans l\'espace étudiant (ENT), accessible depuis le lien « Se connecter » en haut du site.</p>'],
            ]],

            'Bourses' => ['ri-award-line', [
                ['q' => 'L\'UPAC propose-t-elle des bourses d\'études ?',
                    'a' => '<p>Oui. L\'UPAC organise notamment le <strong>Concours de Bourse Kwame Nkrumah</strong>, dédié à la mémoire et à la vision panafricaine du président Kwame Nkrumah, pour soutenir des étudiants méritants à fort potentiel. Les ouvertures de candidatures sont annoncées dans les <a href="/blog">actualités</a>.</p>'],
                ['q' => 'Comment participer au concours de bourse Kwame Nkrumah ?',
                    'a' => '<p>La procédure se déroule entièrement en ligne, en remplissant le formulaire d\'inscription au concours avec précision. Le lien et les conditions sont publiés dans l\'<a href="/concours/ouverture-des-candidatures-concours-de-bourse-kwame-nkrumah-a-lupac">annonce du concours</a>.</p>'],
            ]],

            'Vie étudiante & campus' => ['ri-building-4-line', [
                ['q' => 'Comment se rendre au campus ?',
                    'a' => '<p>Le campus se trouve au N°01, rue Mpese, quartier Dumez, commune de Mont-Ngafula, à Kinshasa (route de Matadi, en face de la 4<sup>e</sup> rue Cité Verte ; repère : paroisse Saint Ignace). L\'itinéraire est disponible sur la ' . $contact . '.</p>'],
                ['q' => 'Quelles sont les infrastructures du campus ?',
                    'a' => '<p>Le campus réunit des amphithéâtres, des salles de cours et de travaux dirigés, une bibliothèque complétée par des ressources numériques, des salles informatiques et des laboratoires. Découvrez-les en images sur la page <a href="/universite/infrastructures">Nos infrastructures</a>.</p>'],
                ['q' => 'Y a-t-il des activités culturelles et sportives ?',
                    'a' => '<p>Oui. Les activités scientifiques, culturelles et sportives sont organisées en sections, clubs et associations, avec le soutien d\'un service de l\'administration chargé de les promouvoir et d\'organiser les compétitions sportives au sein de l\'université.</p>'],
                ['q' => 'L\'université propose-t-elle un logement étudiant ?',
                    'a' => '<p>Pour toute question sur le logement ou l\'hébergement des étudiants, notamment venant de l\'étranger ou de province, renseignez-vous auprès du secrétariat au ' . $tel . ' ou via la ' . $contact . '.</p>'],
                ['q' => 'Qu\'est-ce que les cours de Patriotisme et de Panafricanisme ?',
                    'a' => '<p>Depuis 2021, l\'UPAC a introduit des cours de « Patriotisme » et de « Panafricanisme » dans son programme. Ils traduisent la vocation de l\'université : former des cadres compétents, engagés pour leur pays et pour l\'Afrique.</p>'],
            ]],

            'Étudiants internationaux' => ['ri-global-line', [
                ['q' => 'Les étudiants étrangers peuvent-ils s\'inscrire à l\'UPAC ?',
                    'a' => '<p>Oui. L\'UPAC accueille des étudiants venus de toute l\'Afrique : Bénin, Tchad, Centrafrique, Congo-Brazzaville… Lisez leurs témoignages sur la page <a href="/universite/alumni">Nos alumni</a>. Pour les démarches propres à votre situation (équivalence du diplôme, séjour), contactez le service des inscriptions via la ' . $contact . '.</p>'],
                ['q' => 'Mon diplôme étranger est-il accepté ?',
                    'a' => '<p>Le Diplôme d\'État ou un titre équivalent est demandé. Les diplômes étrangers sont étudiés au cas par cas : joignez-le à votre <a href="/admission">candidature en ligne</a> et contactez le service des inscriptions pour toute question d\'équivalence.</p>'],
                ['q' => 'L\'UPAC a-t-elle des partenariats internationaux ?',
                    'a' => '<p>Oui. L\'UPAC développe une coopération Sud-Sud et Nord-Sud : accord avec le Sona College of Technology (Inde), partenariat avec l\'Université Islamique du Congo, rapprochement avec des universités cubaines et japonaises, et accueil de professeurs visiteurs. Voir la page <a href="/universite/ouverture-internationale">Ouverture internationale</a>.</p>'],
            ]],

            'L\'université' => ['ri-government-line', [
                ['q' => 'L\'UPAC est-elle reconnue par l\'État ?',
                    'a' => '<p>Oui. L\'Université Panafricaine du Congo est un établissement privé d\'enseignement supérieur et universitaire agréé par l\'Arrêté ministériel n°004/MINESU/CABMIN/MML/DESP/KOB/2010 du 7 janvier 2010, agrément confirmé par l\'Arrêté ministériel n°100/MINESU/CAB.MIN/MIL/BIS/LMM/2019 du 28 juin 2019. Ses diplômes sont conformes au système LMD.</p>'],
                ['q' => 'Depuis quand l\'UPAC existe-t-elle ?',
                    'a' => '<p>L\'UPAC a été agréée le 7 janvier 2010 et a commencé ses activités académiques le 12 novembre 2011. Elle a célébré ses 15 ans, ses « Noces de cristal ». Découvrez son <a href="/universite/historique">historique</a> et la page <a href="/universite/upac-15-ans">15 ans de l\'UPAC</a>.</p>'],
                ['q' => 'Qui dirige l\'UPAC (Président, Recteur) ?',
                    'a' => '<p>L\'université est présidée par M. William MAKIALA MATOMA, Président du Conseil d\'Administration. Le Recteur est le Professeur Émérite Willy BONGO PASI MOKE SANGOL. Voir <a href="/universite/mot-du-president">La présidence</a> et <a href="/universite/mot-du-recteur">Le Rectorat</a>.</p>'],
                ['q' => 'Quelle est la devise de l\'UPAC ?',
                    'a' => '<p>La devise de l\'UPAC est « <strong>Élitisme, Innovation, Épanouissement</strong> ». Son écusson porte aussi la devise latine « Duc in altum » (« avance au large »). Voir <a href="/universite/identite-visuelle">Symbolisme &amp; identité</a>.</p>'],
                ['q' => 'Pourquoi l\'UPAC est-elle pionnière du système LMD ?',
                    'a' => '<p>L\'UPAC a adopté le système Licence-Master-Doctorat dès sa première année académique, avec l\'autorisation du Ministre de l\'Enseignement Supérieur et Universitaire de l\'époque, le Professeur Mashako Mamba. Elle a été la première université de RDC à l\'appliquer, bien avant sa généralisation nationale à partir de 2021-2022.</p>'],
                ['q' => 'Quelle est la mission de l\'UPAC ?',
                    'a' => '<p>L\'UPAC forme des cadres dotés de compétences académiques, professionnelles et civiques, mène des recherches fondamentales, appliquées et d\'action au service du développement, accompagne l\'insertion professionnelle de ses étudiants et encourage l\'innovation. Elle porte une vocation panafricaine : intégration régionale, échanges culturels et solidarité entre les nations africaines. Voir la <a href="/universite/politique-generale">Politique générale</a>.</p>'],
            ]],

            'Contact' => ['ri-customer-service-2-line', [
                ['q' => 'Où se trouve l\'UPAC ?', 'aliases' => ['0ù se trouve l\'UPAC?', 'Où se trouve l\'UPAC?'],
                    'a' => '<p>N°01, rue Mpese, quartier Dumez, commune de Mont-Ngafula, Kinshasa (RDC), en face de la 4<sup>e</sup> rue Cité Verte. Repère : paroisse Saint Ignace.</p>'],
                ['q' => 'Comment contacter l\'université ?',
                    'a' => '<p>Par téléphone ou WhatsApp au <strong>' . $tel . '</strong>, par email à <strong>' . $mail . '</strong>, ou grâce au formulaire de la ' . $contact . '. Pour l\'orientation des futurs étudiants, vous pouvez aussi écrire à upacoriente@gmail.com.</p>'],
                ['q' => 'Quels sont les jours d\'ouverture du service des admissions ?',
                    'a' => '<p>Le service des admissions et le secrétariat vous accompagnent du lundi au samedi. Pour connaître les horaires exacts ou prendre rendez-vous, appelez le ' . $tel . '.</p>'],
                ['q' => 'Comment recevoir les actualités de l\'UPAC ?',
                    'a' => '<p>Abonnez-vous à la lettre d\'information en bas de chaque page du site : actualités, événements, dates d\'inscription et communiqués importants, directement dans votre boîte mail. Vous pouvez vous désinscrire en un clic.</p>'],
                ['q' => 'Je n\'ai pas trouvé la réponse à ma question, que faire ?',
                    'a' => '<p>Posez votre question à William, l\'assistant du site (bulle « Une question ? » en bas à droite), ou écrivez-nous via la ' . $contact . ' : chaque message est lu et transmis au service concerné.</p>'],
            ]],
        ];
    }
}

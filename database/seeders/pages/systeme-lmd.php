<?php
// Source : « Tout savoir sur le système LMD en RDC », Pr Émérite Willy BONGO-PASI MOKE SANGOL, Recteur de l'UPAC.
return [
    'title' => 'Le système LMD',
    'slug' => 'systeme-lmd',
    'menu_group' => 'formations',
    'eyebrow' => 'Tout savoir sur le LMD en RDC',
    'subtitle' => 'Licence, Master, Doctorat : trois cycles, des crédits capitalisables et une pédagogie centrée sur les compétences. Le guide de la réforme, par le Recteur de l\'UPAC.',
    'hero_image' => 'amphitheatre',
    'meta_description' => 'Comprendre le système Licence-Master-Doctorat (LMD) en RDC : cycles, crédits, capitalisation, compensation, cotation, jury, diplômes et tronc commun.',
    'sort' => 1,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Introduction',
            'title' => 'Qu\'est-ce que le système LMD ?',
            'content' => '<p>Le <strong>LMD (Licence-Master-Doctorat)</strong> désigne le système d\'organisation des études supérieures fondé sur l\'harmonisation internationale des diplômes, la structuration des parcours en <strong>trois cycles successifs</strong> et le découpage des enseignements en <strong>crédits évaluables et transférables</strong>.</p>'
                . '<p>Issu du processus de Bologne (1999), ce modèle vise à rendre les diplômes lisibles à l\'échelle internationale, à favoriser la mobilité des étudiants et des enseignants, et à passer d\'une logique de simple accumulation de savoirs à une approche centrée sur l\'acquisition de compétences.</p>'
                . '<p>En République démocratique du Congo, la réforme a été consacrée par la <strong>Loi-cadre n° 14/004 du 11 février 2014</strong> ; sa mise en œuvre s\'est généralisée à partir de l\'année académique <strong>2021-2022</strong> à l\'ensemble des établissements publics et privés. L\'UPAC, elle, l\'a adoptée dès sa première année académique, en <strong>2010-2011</strong>.</p>',
            'image' => 'amphitheatre',
            'image_caption' => 'Le LMD place l\'étudiant au centre de sa formation.',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'stats', 'data' => ['items' => [
            ['value' => '3', 'suffix' => '', 'label' => 'cycles : Licence, Master, Doctorat'],
            ['value' => '30', 'suffix' => '', 'label' => 'crédits par semestre validé'],
            ['value' => '60', 'suffix' => '', 'label' => 'crédits par année académique'],
            ['value' => '25-30', 'suffix' => ' h', 'label' => 'de travail global pour 1 crédit'],
        ]]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'I. Structure',
            'title' => 'Trois cycles successifs',
            'intro' => 'Le parcours universitaire s\'organise en trois niveaux mesurés en semestres et en crédits. Il remplace l\'ancien schéma Graduat (3 ans) / Licence (2 ans) / Doctorat.',
            'style' => 'number', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['title' => 'Licence — Bac +3 · 180 crédits', 'text' => 'Premier cycle de 3 ans (6 semestres, L1 à L3). Il permet d\'acquérir les fondamentaux d\'un domaine et ouvre sur l\'insertion professionnelle directe ou la poursuite d\'études.'],
                ['title' => 'Master — Bac +5 · 120 crédits', 'text' => 'Deuxième cycle de 2 ans (4 semestres, M1 et M2) : spécialisation, initiation à la recherche ou préparation à une insertion professionnelle avancée (300 crédits au total).'],
                ['title' => 'Doctorat — Bac +8 · 180 crédits', 'text' => 'Troisième cycle d\'au moins 3 ans après le Master, consacré à la recherche scientifique, à la rédaction et à la soutenance d\'une thèse (480 crédits au total).'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'II. Concepts clés',
            'title' => 'Les mots du LMD',
            'style' => 'icon', 'columns' => 3, 'background' => 'white',
            'items' => [
                ['icon' => 'ri-coins-line', 'title' => 'Le crédit (ECTS)', 'text' => 'Chaque unité d\'enseignement vaut un nombre de crédits qui mesure la charge globale de travail : cours, TD, TP, stages et travail personnel. Les crédits sont définitivement acquis et transférables d\'un établissement à un autre.'],
                ['icon' => 'ri-calendar-2-line', 'title' => 'La semestrialisation', 'text' => 'L\'année n\'est plus évaluée en bloc : elle se découpe en 2 semestres autonomes, chacun subdivisé en unités d\'enseignement (UE) obligatoires, optionnelles ou transversales.'],
                ['icon' => 'ri-safe-2-line', 'title' => 'La capitalisation', 'text' => 'Une UE validée (10/20 ou compétences acquises) est acquise à vie. L\'étudiant ne la repasse jamais, même s\'il reprend ses études plus tard.'],
                ['icon' => 'ri-scales-3-line', 'title' => 'La compensation', 'text' => 'Selon le règlement des études, les notes des différentes UE d\'un même semestre peuvent se compenser entre elles, sauf note éliminatoire.'],
                ['icon' => 'ri-file-list-3-line', 'title' => 'Le supplément au diplôme', 'text' => 'Document descriptif joint au diplôme : nature, niveau, contexte et contenu des enseignements validés, pour la transparence vis-à-vis des employeurs et des universités étrangères.'],
                ['icon' => 'ri-route-line', 'title' => 'L\'approche par compétences', 'text' => 'Les programmes partent des profils de sortie et des métiers visés, afin de rapprocher la formation des besoins du marché du travail congolais.'],
            ],
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Emboîtement structurel',
            'title' => 'Du domaine à la matière : une pyramide à 5 niveaux',
            'intro' => 'Au lieu de parler uniquement de départements et de facultés, l\'organisation pédagogique s\'emboîte du plus large au plus précis.',
            'background' => 'dark',
            'items' => [
                ['date' => 'Niveau 1', 'title' => 'Domaine', 'text' => 'Champ scientifique vaste regroupant des disciplines proches (ex. Sciences humaines et sociales, Sciences et technologies, Sciences de la santé).'],
                ['date' => 'Niveau 2', 'title' => 'Mention', 'text' => 'La discipline principale ou la filière d\'études (ex. Sciences de l\'information et de la communication).'],
                ['date' => 'Niveau 3', 'title' => 'Parcours', 'text' => 'L\'itinéraire de spécialisation choisi par l\'étudiant à partir d\'un certain semestre (ex. Journalisme, Communication des organisations).'],
                ['date' => 'Niveau 4', 'title' => 'Unité d\'enseignement (UE)', 'text' => 'Le bloc de cours formant un ensemble cohérent de compétences au sein d\'un semestre (ex. UE Méthodologie de la recherche).'],
                ['date' => 'Niveau 5', 'title' => 'Élément constitutif d\'UE (ECUE)', 'text' => 'La matière ou le cours précis constituant l\'UE (ex. ECUE Statistiques appliquées).'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'III. Ancien système et LMD',
            'title' => 'Ce qui change concrètement',
            'content' => '<table><thead><tr><th>Élément d\'organisation</th><th>Système classique</th><th>Système LMD</th></tr></thead><tbody>'
                . '<tr><td><strong>Évaluation</strong></td><td>Annuelle (examens d\'année)</td><td>Semestrielle (6 semestres pour la Licence)</td></tr>'
                . '<tr><td><strong>Unité de mesure du parcours</strong></td><td>Année d\'étude, diplômes intermédiaires</td><td>Crédits accumulables et transférables</td></tr>'
                . '<tr><td><strong>Diplômes de référence</strong></td><td>Graduat, Licence, Maîtrise, Doctorat</td><td>Licence (3 ans), Master (5 ans), Doctorat (8 ans)</td></tr>'
                . '<tr><td><strong>Pédagogie</strong></td><td>Transmissive (accumulation de cours)</td><td>Alignée sur les compétences et l\'autonomie</td></tr>'
                . '<tr><td><strong>Mobilité étudiante</strong></td><td>Complexe (équivalences au cas par cas)</td><td>Facilitée par la reconnaissance des crédits</td></tr>'
                . '</tbody></table>',
            'background' => 'white',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'IV. Piliers pédagogiques',
            'title' => 'Une pédagogie centrée sur l\'étudiant',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-user-star-line', 'title' => 'Méthodes actives', 'text' => 'On passe d\'un enseignement magistral passif à des travaux pratiques, travaux dirigés, exposés, stages et à l\'auto-apprentissage.'],
                ['icon' => 'ri-draft-line', 'title' => 'Des maquettes réécrites', 'text' => 'Au-delà du volume horaire, chaque programme définit explicitement les objectifs d\'apprentissage et les profils de sortie.'],
                ['icon' => 'ri-checkbox-multiple-line', 'title' => 'Évaluation continue', 'text' => 'Contrôle continu, travaux de groupe et projets complètent l\'examen terminal, au lieu de tout faire reposer sur une seule épreuve.'],
                ['icon' => 'ri-compass-3-line', 'title' => 'Orientation et tutorat', 'text' => 'L\'étudiant est accompagné dans la construction de son parcours : choix d\'options, passerelles et réorientations.'],
                ['icon' => 'ri-global-line', 'title' => 'Lisibilité et mobilité', 'text' => 'Les diplômes congolais deviennent lisibles en Afrique et dans le monde, et la mobilité des étudiants et enseignants-chercheurs est facilitée.'],
                ['icon' => 'ri-briefcase-4-line', 'title' => 'Professionnalisation', 'text' => 'Des compétences pratiques dès le premier cycle pour atténuer le chômage des diplômés, et une harmonisation nationale des intitulés.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'V. La maquette pédagogique',
            'title' => 'La grille de formation d\'un parcours',
            'content' => '<p>La maquette traduit le programme sous forme d\'<strong>unités d\'enseignement (UE)</strong>, de cours (<strong>ECUE</strong>), de crédits, de volumes horaires et de modalités d\'évaluation. Elle obéit à trois principes :</p>'
                . '<ul><li><strong>Format semestriel :</strong> chaque semestre totalise exactement 30 crédits (60 par an, 180 pour une Licence).</li>'
                . '<li><strong>Charge globale de travail :</strong> 1 crédit équivaut à 25 à 30 heures, réparties entre cours magistraux (CM), travaux dirigés (TD), travaux pratiques (TP) et travail personnel de l\'étudiant (TPE).</li>'
                . '<li><strong>Trois catégories d\'UE :</strong> fondamentales (UEF, le cœur disciplinaire), complémentaires ou de découverte (UEC) et transversales (UET : informatique, anglais, éthique, entrepreneuriat).</li></ul>'
                . '<h3>Exemple : un semestre de Licence 2 (S3) en Sciences de l\'information et de la communication</h3>'
                . '<table><thead><tr><th>Code</th><th>Unité d\'enseignement</th><th>Crédits</th><th>CM (h)</th><th>TD (h)</th><th>TP (h)</th><th>TPE (h)</th><th>Total (h)</th></tr></thead><tbody>'
                . '<tr><td><strong>UEF 3.1</strong></td><td>Méthodologie et recherche 1 <em>(Méthodes des sciences sociales ; Analyse documentaire &amp; archivistique)</em></td><td>8</td><td>45</td><td>30</td><td>0</td><td>125</td><td>200</td></tr>'
                . '<tr><td><strong>UEF 3.2</strong></td><td>Théories de la communication <em>(Sociologie des médias ; Sémiologie et analyse du discours)</em></td><td>10</td><td>60</td><td>30</td><td>0</td><td>160</td><td>250</td></tr>'
                . '<tr><td><strong>UEC 3.3</strong></td><td>Culture numérique et médias <em>(Humanités numériques &amp; web ; Droit de l\'information)</em></td><td>6</td><td>30</td><td>15</td><td>15</td><td>90</td><td>150</td></tr>'
                . '<tr><td><strong>UET 3.4</strong></td><td>Compétences transversales <em>(Anglais scientifique ; Éthique et déontologie)</em></td><td>6</td><td>30</td><td>30</td><td>0</td><td>90</td><td>150</td></tr>'
                . '<tr><td><strong>Total</strong></td><td><strong>Semestre 3</strong></td><td><strong>30</strong></td><td>165</td><td>105</td><td>15</td><td>465</td><td><strong>750</strong></td></tr>'
                . '</tbody></table>'
                . '<p>Pour l\'étudiant, la maquette est un guide d\'études ; pour le jury, elle fixe les règles de calcul des moyennes ; pour la commission d\'équivalence, elle permet d\'évaluer un transfert ou une passerelle.</p>',
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'VI. La cotation',
            'title' => 'Comment les notes sont calculées et validées',
            'content' => '<p>La note d\'une UE combine le <strong>contrôle continu (CC)</strong> — interrogations, TP, exposés, travaux de groupe, rapports de stage — et l\'<strong>examen terminal (ET)</strong>, le plus souvent à raison de <strong>40 % / 60 %</strong> (ou 30 % / 70 % selon le règlement de l\'établissement).</p>'
                . '<ul><li><strong>Validation :</strong> une UE est validée à partir de 10/20 et donne droit à la totalité de ses crédits, acquis définitivement.</li>'
                . '<li><strong>Compensation intra-UE :</strong> les notes des ECUE d\'une même UE se compensent selon leurs coefficients.</li>'
                . '<li><strong>Compensation semestrielle :</strong> avec une moyenne de semestre d\'au moins 10/20, les 30 crédits sont attribués, même si une UE est légèrement en dessous.</li>'
                . '<li><strong>Note éliminatoire :</strong> généralement en dessous de 07/20 ou 08/20, elle bloque la compensation et impose le rattrapage.</li></ul>'
                . '<h3>Grille des grades</h3>'
                . '<table><thead><tr><th>Note /20</th><th>Appréciation</th><th>Grade</th><th>Signification</th></tr></thead><tbody>'
                . '<tr><td>16 – 20</td><td>Excellent / Très bien</td><td><strong>A</strong></td><td>Travail remarquable, erreurs mineures</td></tr>'
                . '<tr><td>14 – 15,9</td><td>Bien</td><td><strong>B</strong></td><td>Au-dessus de la moyenne avec quelques fautes</td></tr>'
                . '<tr><td>12 – 13,9</td><td>Assez bien</td><td><strong>C</strong></td><td>Travail régulier et solide</td></tr>'
                . '<tr><td>10 – 11,9</td><td>Passable / Satisfaisant</td><td><strong>D / E</strong></td><td>Répond aux critères minimaux de validation</td></tr>'
                . '<tr><td>08 – 09,9</td><td>Insuffisant (rattrapage)</td><td><strong>FX</strong></td><td>Nécessite un complément d\'évaluation</td></tr>'
                . '<tr><td>&lt; 08</td><td>Inacceptable / Échec</td><td><strong>F</strong></td><td>Insuffisances majeures</td></tr>'
                . '</tbody></table>'
                . '<p>La <strong>première session</strong> a lieu à la fin de chaque semestre ; la <strong>seconde session</strong> (rattrapage) ne concerne que les UE non validées et non compensées.</p>',
            'background' => 'light',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'VII. Le jury',
            'title' => 'Les décisions du jury en fin d\'année',
            'intro' => 'Nommé par le Doyen ou le Chef d\'établissement, le jury (un président, un secrétaire et les enseignants titulaires des UE) vérifie les notes, applique la capitalisation et la compensation, puis statue.',
            'style' => 'number', 'columns' => 4, 'background' => 'white',
            'items' => [
                ['title' => 'Admis', 'text' => '60 crédits validés : passage direct dans l\'année supérieure ou délivrance du diplôme.'],
                ['title' => 'Admis par enjambement', 'text' => 'Au moins 45 crédits sur 60 : passage dans l\'année supérieure en conservant les UE à rattraper.'],
                ['title' => 'Ajourné', 'text' => 'Seconde session uniquement pour les UE non validées et non compensées.'],
                ['title' => 'Redoublement', 'text' => 'Moins de 45 crédits après les deux sessions ; les UE déjà capitalisées restent acquises.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'VIII. Les diplômes',
            'title' => 'Licence, Master, Doctorat : finalités et équivalences',
            'content' => '<ul><li><strong>Licence générale ou professionnelle :</strong> la première prépare surtout au Master, la seconde à une insertion rapide grâce à un stage long et des projets tutorés.</li>'
                . '<li><strong>Master recherche ou professionnel :</strong> mémoire de recherche ouvrant l\'accès à l\'école doctorale, ou stage long et mémoire professionnel.</li>'
                . '<li><strong>Doctorat :</strong> le grade le plus élevé, sanctionnant une recherche originale, une thèse et sa soutenance publique.</li>'
                . '<li><strong>Médecine et ingénierie :</strong> ces filières adaptent l\'architecture LMD (Docteur en médecine, diplôme d\'ingénieur à 300 crédits) tout en respectant le système de crédits.</li></ul>'
                . '<p>Chaque diplôme est accompagné d\'un <strong>supplément au diplôme</strong> : domaine, mention et parcours suivis, relevé des UE et crédits, compétences attestées et grades obtenus.</p>'
                . '<h3>Correspondance avec l\'ancien régime</h3>'
                . '<table><thead><tr><th>Ancien régime</th><th>Équivalent ou passerelle LMD</th></tr></thead><tbody>'
                . '<tr><td>Graduat (3 ans)</td><td>Licence (180 crédits)</td></tr>'
                . '<tr><td>Licence ancien régime (Graduat + 2 ans)</td><td>Niveau Master : inscription en Master 2 ou filière doctorale selon le dossier</td></tr>'
                . '<tr><td>DES / DEA</td><td>Phase pré-doctorale, validation du Master 2 recherche</td></tr>'
                . '<tr><td>Doctorat d\'État / Thèse d\'agrégation</td><td>Doctorat / Ph.D. (3e cycle LMD)</td></tr>'
                . '</tbody></table>',
            'image' => 'bibliotheque',
            'image_position' => 'top',
            'background' => 'white',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'IX. Organisation de la L1',
            'title' => 'Le tronc commun et le droit à la réorientation',
            'intro' => 'La première année de Licence est un portail d\'entrée commun à toutes les mentions d\'un même domaine : une culture large, une orientation progressive et la possibilité de changer de voie sans repartir de zéro.',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-stack-line', 'title' => 'UE fondamentales de domaine', 'text' => 'Environ 50 à 60 % des crédits : les socles théoriques et méthodologiques partagés par toutes les mentions du domaine.'],
                ['icon' => 'ri-search-eye-line', 'title' => 'UE de découverte', 'text' => 'Environ 20 à 30 % des crédits : des initiations aux différentes mentions pour tester ses aptitudes avant de choisir.'],
                ['icon' => 'ri-translate-2', 'title' => 'UE transversales', 'text' => 'Environ 15 à 20 % des crédits : informatique, langues, expression orale et écrite, éthique et déontologie.'],
                ['icon' => 'ri-calendar-check-line', 'title' => 'S1 puis S2', 'text' => 'Le premier semestre est presque entièrement commun ; le second amorce la différenciation avec un choix guidé d\'UE d\'orientation.'],
                ['icon' => 'ri-arrow-left-right-line', 'title' => 'Réorientation interne', 'text' => 'Changer de mention dans le même domaine est de droit si le S1 (30 crédits) est validé.'],
                ['icon' => 'ri-door-open-line', 'title' => 'Réorientation externe', 'text' => 'Vers un autre domaine, sur dossier : les UE transversales sont transférées, les UE fondamentales manquantes se rattrapent en L2.'],
            ],
        ]],
        ['type' => 'quote', 'data' => [
            'text' => 'Le LMD vise à rendre les diplômes lisibles à l\'échelle internationale, à favoriser la mobilité des étudiants et des enseignants, et à passer d\'une logique de simple accumulation de savoirs à une approche centrée sur l\'acquisition de compétences.',
            'member_id' => 'willy-bongo-pasi',
            'background' => 'dark',
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Étudier en LMD à l\'UPAC',
            'text' => 'Pionnière du système LMD en RDC depuis 2010, l\'UPAC vous accompagne de la Licence au Master dans chacune de ses filières.',
            'button_label' => 'Découvrir l\'admission',
            'button_url' => '/admission',
            'image' => 'salle-de-cours',
        ]],
    ],
];

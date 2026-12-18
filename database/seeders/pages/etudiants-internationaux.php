<?php
// Sources : page Alumni (témoignages), page Ouverture internationale, brochure des 15 ans (partenariats), communiqué d'inscription.
return [
    'title' => 'Étudiants internationaux',
    'slug' => 'etudiants-internationaux',
    'menu_group' => 'admissions',
    'eyebrow' => 'Étudier à Kinshasa',
    'subtitle' => 'Du Bénin au Tchad, de Bangui à Brazzaville : l\'UPAC accueille des étudiants venus de toute l\'Afrique.',
    'hero_image' => '15ans-partenaires-italiens',
    'meta_description' => 'Étudier à l\'Université Panafricaine du Congo quand on vient de l\'étranger : candidature, équivalence du diplôme, accompagnement et partenariats internationaux.',
    'sort' => 4,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Une université panafricaine',
            'title' => 'Bienvenue à l\'UPAC',
            'content' => '<p>Fidèle à sa vocation panafricaine, l\'Université Panafricaine du Congo accueille des étudiants de toute l\'Afrique : <strong>Bénin, Tchad, Centrafrique, Congo-Brazzaville</strong>… Nos anciens étudiants occupent aujourd\'hui des responsabilités dans leurs pays.</p>'
                . '<p>Lisez leurs parcours sur la page <a href="/universite/alumni">Nos alumni</a>.</p>',
            'image' => '15ans-partenaires-italiens',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Vos démarches',
            'title' => 'Candidater depuis l\'étranger',
            'background' => 'light',
            'items' => [
                ['date' => '1', 'title' => 'Candidature en ligne', 'text' => 'Remplissez le formulaire d\'admission et joignez votre diplôme de fin d\'études secondaires et votre passeport.'],
                ['date' => '2', 'title' => 'Étude de l\'équivalence', 'text' => 'Les diplômes étrangers sont étudiés au cas par cas par le service des inscriptions.'],
                ['date' => '3', 'title' => 'Paiement des frais', 'text' => '50 USD, payables en ligne par carte bancaire ou Mobile Money.'],
                ['date' => '4', 'title' => 'Arrivée et dépôt du dossier', 'text' => 'Le dossier physique est déposé au campus de Mont-Ngafula, en présence du candidat.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Ouverture sur le monde',
            'title' => 'Une université connectée',
            'style' => 'icon', 'columns' => 3, 'background' => 'white',
            'items' => [
                ['icon' => 'ri-global-line', 'title' => 'Coopération Sud-Sud et Nord-Sud', 'text' => 'Accord avec le Sona College of Technology (Inde), partenariat avec l\'Université Islamique du Congo, rapprochement avec des universités cubaines et japonaises.'],
                ['icon' => 'ri-user-voice-line', 'title' => 'Professeurs visiteurs', 'text' => 'Des enseignants d\'universités africaines et européennes partenaires interviennent dans nos formations.'],
                ['icon' => 'ri-graduation-cap-line', 'title' => 'Diplômes LMD', 'text' => 'Des diplômes conformes au système Licence-Master-Doctorat, lisibles à l\'échelle internationale.'],
            ],
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Préparer votre venue',
            'text' => 'Équivalence, séjour, hébergement : le service des inscriptions répond à vos questions par email (info@upac-rdc.com) ou sur WhatsApp au +243 897 014 134.',
            'button_label' => 'Nous écrire',
            'button_url' => '/contact',
            'image' => 'facade-upac',
        ]],
    ],
];

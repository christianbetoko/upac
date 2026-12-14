<?php
// Sources : brochure, pages 3, 17, 18 et 20.
return [
    'title' => 'Historique',
    'slug' => 'historique',
    'menu_group' => 'universite',
    'eyebrow' => 'Notre histoire',
    'subtitle' => 'Depuis 2010, l\'Université Panafricaine du Congo fait le choix de l\'excellence, de l\'innovation et de l\'épanouissement.',
    'hero_image' => 'facade-upac',
    'sort' => 2,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Les origines',
            'title' => 'Un don pour la jeunesse congolaise',
            'content' => '<p>L\'Université Panafricaine du Congo (U.PA.C) a été agréée par l\'<strong>Arrêté Ministériel N°004/MINESUP/CABMIN/DESP/KOB/2010 du 7 janvier 2010</strong>. Implantée au quartier Dumez, dans la commune de Mont Ngafula à Kinshasa, elle est née de la vision de son Promoteur : offrir à la jeunesse congolaise et africaine une formation d\'excellence, ouverte sur le continent.</p>'
                . '<p>Quelques mois après son agrément, le 2 septembre 2010, le Ministre de l\'Enseignement Supérieur et Universitaire, le Professeur Mashako Mamba, visitait l\'institution et adressait au Promoteur une lettre manuscrite saluant <em>« un don merveilleux pour la jeunesse congolaise »</em>.</p>'
                . '<p>Dès ses premiers pas, l\'UPAC s\'est engagée résolument dans le système Licence-Master-Doctorat (LMD), dont elle est devenue un laboratoire pionnier en République démocratique du Congo.</p>',
            'image' => 'lettre-ministre-2010',
            'image_caption' => 'Lettre du Ministre de l\'ESU au Promoteur de l\'UPAC, Kinshasa, 2 septembre 2010.',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'profile', 'data' => [
            'eyebrow' => "À l'origine de l'UPAC",
            'title' => 'Le Promoteur',
            'member_id' => 'william-makiala',
            'photo_position' => 'left',
            'background' => 'light',
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Repères',
            'title' => 'Les grandes étapes',
            'background' => 'light',
            'items' => [
                ['date' => '7 janvier 2010', 'title' => 'Agrément de l\'Université', 'text' => 'L\'Arrêté Ministériel N°004/MINESUP/CABMIN/DESP/KOB/2010 consacre la création de l\'Université Panafricaine du Congo.'],
                ['date' => '2 septembre 2010', 'title' => 'Visite du Ministre de l\'ESU', 'text' => 'Le Professeur Mashako Mamba visite l\'UPAC et salue, dans une lettre adressée au Promoteur, « un don merveilleux pour la jeunesse congolaise ».'],
                ['date' => 'Dès les débuts', 'title' => 'Le choix du système LMD', 'text' => 'L\'UPAC s\'engage dans le système Licence-Master-Doctorat et devient un laboratoire pionnier de cette mutation pédagogique en RDC.'],
                ['date' => 'Aujourd\'hui', 'title' => 'Huit filières et un rayonnement panafricain', 'text' => 'Droit, Médecine, Économie, Architecture, Communication, Sciences de santé, Informatique et Relations internationales accueillent des étudiants venus de toute l\'Afrique ; le génie civil arrive bientôt.'],
                ['date' => '2026 – 2027', 'title' => 'Les inscriptions sont ouvertes', 'text' => 'Une nouvelle promotion rejoint l\'UPAC pour l\'année académique 2026-2027.'],
            ],
        ]],
        ['type' => 'quote', 'data' => [
            'text' => 'L\'œuvre que je viens de visiter est un don merveilleux pour la jeunesse congolaise.',
            'author' => 'Professeur Mashako Mamba',
            'role' => 'Ministre de l\'Enseignement Supérieur et Universitaire — Kinshasa, 2 septembre 2010',
            'background' => 'dark',
        ]],
    ],
];

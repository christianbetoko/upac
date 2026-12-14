<?php
// Source : brochure, page 7.
return [
    'title' => 'Les Services Académiques',
    'slug' => 'services-academiques',
    'menu_group' => 'gouvernance',
    'eyebrow' => 'Gouvernance',
    'subtitle' => 'Une organisation académique rigoureuse et transparente, au service de la réussite de chaque étudiant.',
    'hero_image' => 'salle-de-cours',
    'sort' => 13,
    'sections' => [
        ['type' => 'message', 'data' => [
            'eyebrow' => 'Direction des services académiques',
            'title' => 'Une administration moderne, tournée vers l\'étudiant',
            'member_id' => 'vuvu-zayi-yan',
            'quote' => 'Un enseignement supérieur de qualité repose sur des fondations solides : une administration moderne, transparente et résolument tournée vers le service à l\'étudiant.',
            'photo_position' => 'right',
            'background' => 'white',
            'content' => '<p>À l\'Université Panafricaine du Congo (UPAC), nous avons la conviction qu\'un enseignement supérieur de qualité et le succès du système Licence-Master-Doctorat (LMD) reposent sur des fondations solides : une administration moderne, transparente et résolument tournée vers le service à l\'étudiant.</p>'
                . '<p>En tant qu\'acteurs de l\'administration de l\'UPAC, nous tenons à réaffirmer notre engagement quotidien pour faire de notre institution un modèle de fluidité, d\'organisation et de rigueur en République démocratique du Congo.</p>'
                . '<h3>Une organisation académique rigoureuse et transparente</h3>'
                . '<p>Le passage au système LMD exige une précision millimétrée dans la gestion des parcours. À l\'UPAC, l\'administration veille au respect strict des exigences académiques nationales et internationales.</p>',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Nos engagements',
            'title' => 'Ce que nous garantissons à chaque étudiant',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-calendar-check-line', 'title' => 'Un calendrier académique respecté', 'text' => 'Les semestres s\'articulent avec ponctualité, garantissant le déroulement harmonieux des enseignements, des sessions d\'évaluation et des stages professionnels sans aléas ni retards.'],
                ['icon' => 'ri-stack-line', 'title' => 'Un système de crédits (ECTS) optimisé', 'text' => 'Chaque unité d\'enseignement (UE) est gérée avec une transparence absolue. Le suivi des crédits validés est rigoureux, permettant une lisibilité parfaite du cursus et facilitant la mobilité nationale et internationale.'],
                ['icon' => 'ri-team-line', 'title' => 'Un encadrement pédagogique de proximité', 'text' => 'Nos auditoires et salles de travaux dirigés sont planifiés pour favoriser des conditions d\'apprentissage optimales, en synergie étroite avec le corps professoral.'],
            ],
        ]],
        ['type' => 'people', 'data' => [
            'eyebrow' => 'Enseignement',
            'title' => 'Le corps académique',
            'intro' => "Professeurs et chefs de travaux qui portent les enseignements et la recherche à l'UPAC.",
            'background' => 'white',
            'mode' => 'category', 'category' => 'academique',
        ]],
    ],
];

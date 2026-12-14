<?php
// Sources : brochure, pages 8, 9 et 10.
return [
    'title' => 'Organisation administrative',
    'slug' => 'organisation-administrative',
    'menu_group' => 'organisation',
    'eyebrow' => 'Organisation',
    'subtitle' => 'Une administration efficace au service de l\'excellence universitaire.',
    'hero_image' => 'salle-de-cours',
    'sort' => 20,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'L\'administration',
            'title' => 'Une administration efficace au service de l\'excellence universitaire',
            'content' => '<p>À l\'Université Panafricaine du Congo, l\'efficacité administrative constitue un pilier essentiel de notre engagement en faveur d\'une formation universitaire de qualité. Notre administration œuvre chaque jour à créer un environnement académique organisé, accessible et propice à la réussite des étudiants, à l\'épanouissement du personnel et au développement de l\'institution.</p>'
                . '<p>Grâce à une gestion rigoureuse, une meilleure organisation des services et une attention particulière portée aux besoins de la communauté universitaire, l\'Université Panafricaine du Congo s\'inscrit dans une dynamique de modernisation et d\'amélioration continue.</p>',
            'image' => 'service-securite',
            'image_caption' => 'Le service de sécurité de l\'UPAC.',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'people', 'data' => [
            'eyebrow' => 'Direction & gouvernance',
            'title' => "L'équipe de direction",
            'intro' => "La présidence, le rectorat et les directions qui pilotent l'université.",
            'background' => 'white',
            'mode' => 'category', 'category' => 'direction',
        ]],
        ['type' => 'people', 'data' => [
            'eyebrow' => 'Le personnel administratif',
            'title' => 'Les visages de notre administration',
            'background' => 'light',
            'mode' => 'category',
            'category' => 'administration',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Les facultés',
            'title' => 'L\'efficacité au cœur de la gestion des facultés',
            'content' => '<p>À l\'Université Panafricaine du Congo, la qualité de la formation et la réussite des étudiants reposent également sur une gestion académique efficace, dynamique et responsable. À ce titre, les secrétaires facultaires jouent un rôle essentiel dans la coordination des activités pédagogiques, l\'accompagnement des enseignants et la mise en œuvre des orientations académiques de l\'université.</p>'
                . '<p>Grâce à leur engagement et à leur sens de responsabilité, les secrétaires facultaires contribuent à renforcer l\'organisation des enseignements, à favoriser la collaboration entre les différents acteurs universitaires et à créer un environnement propice à l\'apprentissage, à la recherche et à l\'innovation.</p>'
                . '<p>Leur action s\'inscrit dans une démarche d\'amélioration continue fondée sur la rigueur, la proximité, la communication et la recherche de solutions adaptées aux besoins de la communauté universitaire.</p>'
                . '<blockquote>Une gestion efficace, c\'est une faculté mieux organisée, des enseignants mieux accompagnés et des étudiants mieux préparés à relever les défis de demain.</blockquote>',
            'background' => 'white',
        ]],
        ['type' => 'people', 'data' => [
            'eyebrow' => 'Corps académique',
            'title' => 'Professeurs et responsables de départements',
            'intro' => 'Ils encadrent nos facultés et accompagnent les étudiants tout au long de leur parcours LMD.',
            'background' => 'light',
            'mode' => 'category',
            'category' => 'academique',
        ]],
    ],
];

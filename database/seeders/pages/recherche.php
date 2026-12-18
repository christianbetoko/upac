<?php
// Sources : Politique générale de l'UPAC (recherche, Conseil scientifique, coopération), brochure des 15 ans (missions, partenariats).
return [
    'title' => 'La recherche à l\'UPAC',
    'slug' => 'recherche',
    'menu_group' => 'recherche',
    'eyebrow' => 'Recherche & innovation',
    'subtitle' => 'Une recherche pour l\'action : mettre la science au service du développement de la nation congolaise et de l\'Afrique.',
    'hero_image' => '15ans-stage-inrb',
    'meta_description' => 'La recherche à l\'Université Panafricaine du Congo : recherche fondamentale, appliquée et recherche-action, Conseil scientifique, laboratoires, revues et coopérations.',
    'sort' => 1,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Notre ambition',
            'title' => 'Une recherche pour l\'action',
            'content' => '<p>Le but principal de la recherche est de promouvoir la connaissance fondamentale. Lorsqu\'un domaine est porteur de savoir-faire, l\'UPAC s\'engage également dans la <strong>recherche appliquée</strong> et la <strong>recherche-action</strong>, dans des domaines de plus en plus pluri et interdisciplinaires.</p>'
                . '<p>Le chercheur y est perçu comme un <strong>agent de changement social et de développement</strong>.</p>',
            'image' => '15ans-stage-inrb',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Nos missions',
            'title' => 'Ce que nous faisons',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-flask-line', 'title' => 'Recherche fondamentale et appliquée', 'text' => 'Des recherches fondamentales, appliquées et d\'action, au service du développement de la nation.'],
                ['icon' => 'ri-book-2-line', 'title' => 'Publication et diffusion', 'text' => 'Publier, diffuser et valoriser les résultats de recherche, notamment à travers nos revues scientifiques.'],
                ['icon' => 'ri-team-line', 'title' => 'Structures fédératives', 'text' => 'Mettre en commun les moyens et croiser les disciplines pour faire émerger de nouvelles thématiques.'],
                ['icon' => 'ri-lightbulb-flash-line', 'title' => 'Bureau d\'études', 'text' => 'Élaborer des stratégies techniques et des projets de développement au profit de la communauté nationale et internationale.'],
                ['icon' => 'ri-microscope-line', 'title' => 'Laboratoires', 'text' => 'Des laboratoires de recherche et de travaux pratiques pour apprendre et chercher en pratiquant.'],
                ['icon' => 'ri-earth-line', 'title' => 'Coopération scientifique', 'text' => 'Une coopération Sud-Sud et Nord-Sud, eu égard au caractère universel du savoir scientifique et technique.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Gouvernance',
            'title' => 'Le Conseil scientifique',
            'content' => '<p>Le Conseil scientifique définit la politique de recherche de l\'université, ainsi que la politique de publication, de diffusion et de valorisation des résultats. Il accompagne les enseignants-chercheurs et veille à l\'articulation entre recherche et formation, notamment au niveau du Master.</p>',
            'background' => 'white',
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Nos publications scientifiques',
            'text' => 'Consultez et téléchargez les revues et publications de l\'Université Panafricaine du Congo.',
            'button_label' => 'Voir les revues',
            'button_url' => '/revues',
            'image' => 'bibliotheque',
        ]],
    ],
];

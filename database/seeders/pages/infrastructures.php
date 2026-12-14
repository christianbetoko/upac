<?php
// Source : brochure, pages 2 et 19.
return [
    'title' => 'Nos infrastructures',
    'slug' => 'infrastructures',
    'menu_group' => 'campus',
    'eyebrow' => 'Campus',
    'subtitle' => 'Des infrastructures modernes pour une formation d\'excellence.',
    'hero_image' => 'amphitheatre',
    'sort' => 30,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Le campus de Mont Ngafula',
            'title' => 'Un cadre pensé pour apprendre',
            'content' => '<p>Situé au 01, avenue M\'pesé, quartier Dumez, à Mont Ngafula (Route de Matadi, en face de la 4e rue), le campus de l\'UPAC réunit amphithéâtres, salles de cours, bibliothèque et salles informatiques.</p>'
                . '<p>Nos auditoires et salles de travaux dirigés sont planifiés pour favoriser des conditions d\'apprentissage optimales, en synergie étroite avec le corps professoral.</p>',
            'image' => 'facade-upac',
            'image_caption' => 'Le bâtiment de l\'Université Panafricaine du Congo.',
            'image_position' => 'top',
            'background' => 'white',
        ]],
        ['type' => 'cards', 'data' => [
            'title' => 'Nos espaces',
            'style' => 'icon', 'columns' => 4, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-presentation-line', 'title' => 'Amphithéâtres', 'text' => 'De grands auditoires équipés pour les cours magistraux et les conférences.'],
                ['icon' => 'ri-school-line', 'title' => 'Salles de cours', 'text' => 'Des salles de travaux dirigés pour un encadrement de proximité.'],
                ['icon' => 'ri-book-open-line', 'title' => 'Bibliothèque', 'text' => 'Un espace de lecture et de recherche, complété par des ressources numériques.'],
                ['icon' => 'ri-computer-line', 'title' => 'Salles informatiques', 'text' => 'Des postes de travail pour la pratique, les travaux et la recherche.'],
            ],
        ]],
        ['type' => 'gallery', 'data' => [
            'eyebrow' => 'En images',
            'title' => 'Visite du campus',
            'background' => 'white',
            'items' => [
                ['image' => 'amphitheatre', 'caption' => 'Amphithéâtre', 'subcaption' => ''],
                ['image' => 'salle-de-cours', 'caption' => 'Salle de cours', 'subcaption' => ''],
                ['image' => 'bibliotheque', 'caption' => 'Bibliothèque', 'subcaption' => ''],
                ['image' => 'salle-informatique', 'caption' => 'Salle informatique', 'subcaption' => ''],
                ['image' => 'facade-upac', 'caption' => 'Le bâtiment de l\'UPAC', 'subcaption' => 'Mont Ngafula, Kinshasa'],
            ],
        ]],
    ],
];

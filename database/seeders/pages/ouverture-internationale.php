<?php
// Sources : brochure, pages 15 et 16.
return [
    'title' => 'Ouverture internationale',
    'slug' => 'ouverture-internationale',
    'menu_group' => 'universite',
    'eyebrow' => 'Coopération',
    'subtitle' => 'Former, connecter et construire l\'avenir : l\'UPAC au cœur d\'une dynamique internationale.',
    'hero_image' => 'ambassadeur-cuba',
    'sort' => 5,
    'sections' => [
        ['type' => 'message', 'data' => [
            'eyebrow' => 'Coopérations internationales',
            'title' => 'L\'UPAC s\'ouvre davantage à l\'international',
            'member_id' => 'wilfried-makiala',
            'quote' => 'Au XXIe siècle, l\'UPAC, une université tournée vers l\'avenir, se développe en travaillant étroitement avec les universités africaines et du monde.',
            'photo_position' => 'left',
            'background' => 'white',
            'content' => '<p>L\'UPAC poursuit son ouverture sur le monde et renforce sa vocation à être un espace de dialogue, d\'échanges et de coopération au-delà des frontières.</p>'
                . '<p>Le passage de plusieurs ambassadeurs au sein de l\'UPAC constitue une belle illustration de cette dynamique d\'ouverture internationale. Ces rencontres offrent l\'occasion de partager des expériences, d\'explorer de nouvelles perspectives et de poser les bases de partenariats susceptibles de contribuer au rayonnement académique et scientifique de l\'Université.</p>'
                . '<p>À travers ces échanges avec les représentants diplomatiques, l\'UPAC affirme sa volonté de développer des relations durables avec les institutions et universités étrangères, tout en offrant à sa communauté universitaire davantage d\'opportunités d\'ouverture sur le monde.</p>',
        ]],
        ['type' => 'gallery', 'data' => [
            'eyebrow' => 'Visites de travail',
            'title' => 'Les ambassadeurs en visite à l\'U.PA.C, accueillis par le P.C.A',
            'background' => 'light',
            'items' => [
                ['image' => 'ambassadeur-cuba', 'caption' => 'SEM Jesús del Amo Fernández', 'subcaption' => 'Ambassadeur de Cuba'],
                ['image' => 'ambassadeur-iran', 'caption' => 'SEM Amir Hassein', 'subcaption' => 'Ambassadeur d\'Iran'],
                ['image' => 'ambassadrice-venezuela', 'caption' => 'Laura Suárez', 'subcaption' => 'Ambassade du Venezuela'],
                ['image' => 'architecte-andreas', 'caption' => 'L\'architecte italien Andreas', 'subcaption' => 'Cours en L2 Architecture'],
                ['image' => 'professeur-yisho', 'caption' => 'Le professeur japonais Yisho', 'subcaption' => 'Intervention en Architecture'],
            ],
        ]],
        ['type' => 'quote', 'data' => [
            'text' => 'Former, connecter et construire l\'avenir : l\'UPAC au cœur d\'une dynamique internationale.',
            'author' => 'Université Panafricaine du Congo',
            'role' => 'Ouverture internationale',
            'background' => 'dark',
        ]],
        ['type' => 'people', 'data' => [
            'eyebrow' => 'Gouvernance',
            'title' => "Ils portent l'ouverture de l'UPAC",
            'intro' => 'La présidence et le rectorat accompagnent chaque nouveau partenariat international.',
            'background' => 'light',
            'mode' => 'selection', 'members' => ['william-makiala', 'willy-bongo-pasi'],
        ]],
    ],
];

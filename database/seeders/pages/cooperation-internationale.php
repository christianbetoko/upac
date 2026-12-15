<?php
// Sources : brochure (pages 15 et 16), fiche du membre « wilfried-makiala », Politique générale de l'UPAC.
return [
    'title' => 'Le Chargé des Coopérations internationales',
    'slug' => 'cooperation-internationale',
    'menu_group' => 'gouvernance',
    'eyebrow' => 'Gouvernance',
    'subtitle' => 'Former, connecter et construire l\'avenir : bâtir des partenariats qui portent l\'UPAC au-delà des frontières.',
    'hero_image' => 'ambassadeur-cuba',
    'meta_description' => 'Le Chargé des Coopérations internationales de l\'UPAC : accueil des délégations, partenariats universitaires, coopération Sud-Sud et Nord-Sud.',
    'sort' => 14,
    'sections' => [
        ['type' => 'message', 'data' => [
            'eyebrow' => 'Coopérations internationales',
            'title' => 'Une université tournée vers l\'Afrique et le monde',
            'member_id' => 'wilfried-makiala',
            'quote' => 'Au XXIe siècle, l\'UPAC, une université tournée vers l\'avenir, se développe en travaillant étroitement avec les universités africaines et du monde.',
            'photo_position' => 'left',
            'background' => 'white',
            'content' => '<p>Assistant du Président du Conseil d\'Administration, le Chargé des Coopérations internationales conduit l\'ouverture de l\'UPAC sur le monde : <strong>accueil des délégations et des ambassadeurs</strong>, et développement de <strong>partenariats</strong> qui renforcent le rayonnement académique et scientifique de l\'université.</p>'
                . '<p>À travers les échanges avec les représentants diplomatiques et les institutions étrangères, l\'UPAC affirme sa volonté de nouer des relations durables et d\'offrir à sa communauté universitaire davantage d\'opportunités d\'ouverture sur le monde.</p>',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Missions',
            'title' => 'Ce que fait le service des coopérations',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-flag-2-line', 'title' => 'Diplomatie universitaire', 'text' => 'Accueillir les ambassadeurs et les délégations étrangères, et préparer les visites de travail avec la Présidence.'],
                ['icon' => 'ri-shake-hands-line', 'title' => 'Partenariats', 'text' => 'Identifier, négocier et suivre les accords avec les universités, les institutions et les entreprises partenaires.'],
                ['icon' => 'ri-earth-line', 'title' => 'Coopération Sud-Sud et Nord-Sud', 'text' => 'Intensifier les liens entre universités africaines et avec les universités du monde, eu égard au caractère universel du savoir.'],
                ['icon' => 'ri-user-voice-line', 'title' => 'Enseignants invités', 'text' => 'Faire intervenir des professeurs visiteurs et maîtres de conférences d\'universités européennes et africaines partenaires.'],
                ['icon' => 'ri-plane-line', 'title' => 'Mobilité', 'text' => 'Favoriser la mobilité des étudiants et des enseignants-chercheurs, facilitée par les crédits transférables du système LMD.'],
                ['icon' => 'ri-community-line', 'title' => 'Espace africain du savoir', 'text' => 'Participer à la construction de l\'espace africain de l\'enseignement supérieur, universitaire et de la recherche.'],
            ],
        ]],
        ['type' => 'gallery', 'data' => [
            'eyebrow' => 'Visites de travail',
            'title' => 'Ils sont venus à la rencontre de l\'UPAC',
            'intro' => 'Ambassadeurs, architectes et professeurs étrangers : chaque visite ouvre de nouvelles perspectives de collaboration.',
            'background' => 'white',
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
        ['type' => 'cta', 'data' => [
            'title' => 'Vous représentez une institution ou une université ?',
            'text' => 'Échanges d\'enseignants, mobilité étudiante, recherche conjointe : écrivez-nous pour construire un partenariat avec l\'UPAC.',
            'button_label' => 'Proposer un partenariat',
            'button_url' => '/contact',
            'image' => 'facade-upac',
        ]],
    ],
];

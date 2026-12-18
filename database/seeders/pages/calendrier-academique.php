<?php
// Sources : communiqué du 12 juillet 2026, communiqué N° 034/RECT/2026 (rentrée du 19 octobre 2026), guide du système LMD.
return [
    'title' => 'Calendrier académique',
    'slug' => 'calendrier-academique',
    'menu_group' => 'admissions',
    'eyebrow' => 'Année 2026-2027',
    'subtitle' => 'Les grandes étapes de l\'année universitaire, des inscriptions aux délibérations.',
    'hero_image' => 'amphitheatre',
    'meta_description' => 'Calendrier académique 2026-2027 de l\'UPAC : inscriptions, rentrée du 19 octobre 2026, semestres, sessions d\'examens et délibérations.',
    'sort' => 3,
    'sections' => [
        ['type' => 'timeline', 'data' => [
            'eyebrow' => '2026-2027',
            'title' => 'Les grandes étapes de l\'année',
            'background' => 'white',
            'items' => [
                ['date' => '12 juillet 2026', 'title' => 'Lancement des inscriptions', 'text' => 'Communiqué du Recteur : inscriptions ouvertes de la Licence au Master, vacation de jour et du soir.'],
                ['date' => '19 octobre 2026', 'title' => 'Rentrée académique', 'text' => 'Reprise officielle des activités académiques, scientifiques et administratives (communiqué N° 034/RECT/2026).'],
                ['date' => 'Premier semestre', 'title' => 'Enseignements et contrôle continu', 'text' => '14 à 16 semaines de cours, de 20 à 25 heures par semaine, avec interrogations, travaux pratiques et exposés.'],
                ['date' => 'Fin du semestre 1', 'title' => 'Première session d\'examens', 'text' => 'Évaluation de chaque unité d\'enseignement du semestre.'],
                ['date' => 'Second semestre', 'title' => 'Enseignements, stages et projets', 'text' => 'Même organisation que le premier semestre, avec stages et mémoires selon les parcours.'],
                ['date' => 'Fin d\'année', 'title' => 'Seconde session et délibérations', 'text' => 'Rattrapage des unités non validées, puis décisions du jury : admis, admis par enjambement, ajourné ou redoublement.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Dates précises',
            'title' => 'Où trouver les dates de chaque session ?',
            'content' => '<p>Les dates précises des sessions d\'examens, des délibérations et des congés sont fixées par les services académiques et publiées dans les <a href="/communiques">communiqués officiels</a>. Abonnez-vous à la lettre d\'information pour les recevoir directement par email.</p>',
            'background' => 'light',
        ]],
    ],
];

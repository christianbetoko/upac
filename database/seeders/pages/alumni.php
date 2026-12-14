<?php
// Sources : brochure, pages 11 à 14.
return [
    'title' => 'Nous sommes passés à l\'U.PA.C',
    'slug' => 'alumni',
    'menu_group' => 'universite',
    'eyebrow' => 'Nos diplômés',
    'subtitle' => 'Du Bénin au Tchad, de Bangui à Kinshasa : ils ont étudié à l\'UPAC et portent aujourd\'hui son idéal panafricain.',
    'hero_image' => 'facade-upac',
    'sort' => 4,
    'sections' => [
        ['type' => 'testimonials', 'data' => [
            'eyebrow' => 'Témoignages',
            'title' => 'Ils racontent leur UPAC',
            'intro' => 'L\'Afrique se construit aussi dans ses universités, dans ses échanges et surtout dans sa jeunesse.',
            'background' => 'light',
            'items' => require __DIR__ . '/_alumni-part1.php',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Une Afrique sans frontières',
            'title' => 'Un parcours, une vision, une ambition panafricaine !',
            'content' => '<h3>De Bangui à Kinshasa</h3>'
                . '<p>Quitter la République centrafricaine pour poursuivre ses études à l\'Université Panafricaine du Congo, en République démocratique du Congo, c\'est bien plus qu\'un simple voyage académique. C\'est une expérience humaine, culturelle et intellectuelle qui ouvre les portes d\'une Afrique sans frontières. À travers nos parcours, nous avons découvert un nouvel environnement universitaire, rencontré des jeunes venus d\'horizons différents et enrichi notre expérience au contact de la diversité congolaise.</p>'
                . '<blockquote>Un diplôme devient une passerelle, une expérience devient une force et un parcours devient une inspiration.</blockquote>'
                . '<p><em>— Michel MBONGO (Master en Économie) et Alain TCHOPOLOGUE (Master en Droit), originaires de Centrafrique.</em></p>'
                . '<h3>Du Tchad à la République démocratique du Congo</h3>'
                . '<p>La jeunesse africaine continue de franchir les frontières pour construire son avenir à travers le savoir et l\'excellence. Tchadiens, nous avons choisi de poursuivre notre parcours académique à l\'Université Panafricaine du Congo, une expérience qui illustre la richesse des échanges entre les jeunes Africains. Notre présence au sein de cette université représente une belle opportunité d\'apprentissage, de partage d\'expériences et de découverte d\'une nouvelle culture académique.</p>'
                . '<p>Du Tchad à la République démocratique du Congo, notre parcours témoigne d\'une Afrique qui se rapproche, où les étudiants peuvent circuler, apprendre ensemble et bâtir des réseaux pour préparer l\'avenir du continent.</p>'
                . '<blockquote>L\'Afrique de demain se construit aujourd\'hui, dans les salles de classe, les campus et les rencontres entre sa jeunesse.</blockquote>'
                . '<p><em>— Ronellyne JUSTINE (Licence en sciences infirmières) et Tedebe KEMNAN (Master en Droit), ressortissants tchadiens.</em></p>',
            'background' => 'white',
        ]],
        ['type' => 'testimonials', 'data' => [
            'eyebrow' => 'Fierté UPAC',
            'title' => 'Ils portent haut les couleurs de l\'UPAC',
            'background' => 'light',
            'items' => [
                ['photo' => 'alumni-emile-motanda', 'name' => 'Professeur Émile MOTANDA', 'role' => 'Licencié à l\'UPAC, Doctorat à University of London', 'origin' => 'RD Congo', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-joseph-olengakoy', 'name' => 'Joseph OLENGAKOY', 'role' => 'Ministre honoraire, Président du CNSA — Licencié en Droit à l\'UPAC', 'origin' => 'RD Congo', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-emery-okundji', 'name' => 'Emery OKUNDJI', 'role' => 'Ministre honoraire — Master à l\'UPAC', 'origin' => 'RD Congo', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-idouma', 'name' => 'Idouma', 'role' => 'Licencié en Architecture à l\'UPAC', 'origin' => 'Congo-Brazzaville', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-michel-mbongo', 'name' => 'Michel MBONGO', 'role' => 'Master en Économie à l\'UPAC', 'origin' => 'Centrafrique', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-alain-tchopologue', 'name' => 'Alain TCHOPOLOGUE', 'role' => 'Master en Droit à l\'UPAC', 'origin' => 'Centrafrique', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-ronellyne-justine', 'name' => 'Ronellyne JUSTINE', 'role' => 'Licenciée en sciences infirmières à l\'UPAC', 'origin' => 'Tchad', 'title' => '', 'text' => ''],
                ['photo' => 'alumni-tedebe-kemnan', 'name' => 'Tedebe KEMNAN', 'role' => 'Master en Droit à l\'UPAC, diplomate tchadien', 'origin' => 'Tchad', 'title' => '', 'text' => ''],
            ],
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Et si votre histoire commençait ici ?',
            'text' => 'Rejoignez une communauté panafricaine d\'étudiants et de diplômés. Les inscriptions pour l\'année académique 2026-2027 sont ouvertes.',
            'button_label' => 'Je m\'inscris',
            'button_url' => '/admission',
        ]],
    ],
];

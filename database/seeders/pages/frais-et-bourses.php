<?php
// Sources : communiqué d'inscription 2026-2027, paiement en ligne FlexPay du site, annonce du concours de bourse Kwame Nkrumah (19 août 2026).
return [
    'title' => 'Frais et bourses',
    'slug' => 'frais-et-bourses',
    'menu_group' => 'admissions',
    'eyebrow' => 'Financer vos études',
    'subtitle' => 'Frais d\'inscription, moyens de paiement, frais académiques et bourses d\'études : ce qu\'il faut savoir.',
    'hero_image' => 'bibliotheque',
    'meta_description' => 'Frais d\'inscription de 50 USD, paiement par Mobile Money ou carte, frais académiques et concours de bourse Kwame Nkrumah à l\'Université Panafricaine du Congo.',
    'sort' => 2,
    'sections' => [
        ['type' => 'stats', 'data' => ['background' => 'white', 'items' => [
            ['value' => '50', 'suffix' => ' USD', 'label' => 'Frais d\'inscription'],
            ['value' => '4', 'suffix' => '', 'label' => 'Opérateurs Mobile Money acceptés'],
            ['value' => '24', 'suffix' => 'h/24', 'label' => 'Paiement en ligne sécurisé'],
        ]]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Frais d\'inscription',
            'title' => 'Payer en ligne ou au guichet',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-smartphone-line', 'title' => 'Mobile Money', 'text' => 'M-Pesa, Orange Money, Airtel Money ou Afrimoney : validez simplement la demande sur votre téléphone.'],
                ['icon' => 'ri-bank-card-line', 'title' => 'Carte bancaire', 'text' => 'Visa ou Mastercard, sur la page de paiement sécurisée FlexPay.'],
                ['icon' => 'ri-store-2-line', 'title' => 'Au guichet', 'text' => 'Envoyez votre dossier maintenant et réglez les frais plus tard, au guichet de l\'université ou via le lien reçu par email.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Bon à savoir',
            'title' => 'Reçu, sécurité et frais académiques',
            'content' => '<ul><li><strong>Un reçu PDF</strong> vous est envoyé par email dès que le paiement est confirmé.</li>'
                . '<li><strong>Vos coordonnées bancaires ne sont jamais conservées</strong> par l\'UPAC : le paiement est traité par FlexPay.</li>'
                . '<li><strong>Les frais académiques (minerval)</strong> dépendent de la filière et du niveau d\'études. Pour connaître le montant exact et les modalités de paiement, contactez le service des inscriptions.</li></ul>',
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Bourses d\'études',
            'title' => 'Le Concours de Bourse Kwame Nkrumah',
            'content' => '<p>Dédiée à la mémoire et à la vision d\'excellence panafricaine du président Kwame Nkrumah, cette bourse soutient des étudiants méritants et à fort potentiel, désireux de suivre un parcours académique de premier ordre à l\'UPAC.</p>'
                . '<p>La procédure se déroule <strong>entièrement en ligne</strong>. Les ouvertures de candidatures et le formulaire d\'inscription au concours sont publiés dans les <a href="/blog">actualités</a> du site.</p>',
            'image' => '15ans-collation-2024-2025',
            'image_position' => 'right',
            'background' => 'light',
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Une question sur les frais ?',
            'text' => 'Le service des inscriptions vous répond du lundi au samedi, au +243 897 014 134 ou via la page Contact.',
            'button_label' => 'Nous contacter',
            'button_url' => '/contact',
            'image' => 'facade-upac',
        ]],
    ],
];

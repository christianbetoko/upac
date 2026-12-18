<?php
// Sources : communiqué du Recteur du 12 juillet 2026 (inscriptions 2026-2027), formulaire d'admission en ligne.
return [
    'title' => 'Procédure d\'admission',
    'slug' => 'procedure-admission',
    'menu_group' => 'admissions',
    'eyebrow' => 'Admissions 2026-2027',
    'subtitle' => 'De la candidature en ligne au dépôt du dossier sur le campus : toutes les étapes pour rejoindre l\'Université Panafricaine du Congo.',
    'hero_image' => 'affiche-inscriptions',
    'meta_description' => 'Comment s\'inscrire à l\'UPAC : conditions, documents à fournir, frais de 50 USD, candidature en ligne et dépôt du dossier au campus de Mont-Ngafula.',
    'sort' => 1,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Inscriptions ouvertes',
            'title' => 'Rejoindre l\'UPAC en 2026-2027',
            'content' => '<p>Les inscriptions pour l\'année académique <strong>2026-2027</strong> sont ouvertes <strong>de la Licence au Master</strong>, en <strong>vacation de jour et du soir</strong>, dans nos huit filières : Architecture, Génie Informatique, Économie, Droit, Relations Internationales, Communication, Sciences de santé et Médecine.</p>'
                . '<p>Les places étant limitées, nous invitons les candidats à constituer leur dossier sans attendre.</p>',
            'image' => 'affiche-inscriptions',
            'image_position' => 'right',
            'background' => 'white',
        ]],
        ['type' => 'timeline', 'data' => [
            'eyebrow' => 'Étape par étape',
            'title' => 'Votre candidature en 4 étapes',
            'background' => 'light',
            'items' => [
                ['date' => 'Étape 1', 'title' => 'Remplir le formulaire en ligne', 'text' => 'Identité, études secondaires, éventuel parcours universitaire et filière choisie, sur la page Admission du site.'],
                ['date' => 'Étape 2', 'title' => 'Joindre vos pièces', 'text' => 'Diplôme d\'État ou attestation, pièce d\'identité, certificat de naissance, certificat de bonne vie et mœurs : en PDF ou en photo.'],
                ['date' => 'Étape 3', 'title' => 'Régler les frais de dossier', 'text' => '50 USD, en ligne par Mobile Money ou carte bancaire, ou plus tard au guichet de l\'université. Un reçu vous est envoyé par email.'],
                ['date' => 'Étape 4', 'title' => 'Déposer le dossier au campus', 'text' => 'En présence du candidat, au service des inscriptions du campus de Mont-Ngafula. La réponse et la carte d\'admission vous sont communiquées par email.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Conditions d\'inscription',
            'title' => 'Les documents à fournir',
            'style' => 'icon', 'columns' => 3, 'background' => 'white',
            'items' => [
                ['icon' => 'ri-award-line', 'title' => 'Diplôme de base', 'text' => 'Diplôme d\'État ou son équivalent.'],
                ['icon' => 'ri-camera-line', 'title' => 'Deux photos passeport', 'text' => 'Récentes, au format passeport.'],
                ['icon' => 'ri-file-list-3-line', 'title' => 'Bulletins', 'text' => 'Bulletins de 5e et 6e années du secondaire.'],
                ['icon' => 'ri-user-heart-line', 'title' => 'Attestations', 'text' => 'Attestation de naissance et attestation de bonne vie et mœurs.'],
                ['icon' => 'ri-money-dollar-circle-line', 'title' => 'Frais d\'inscription', 'text' => '50 USD, payables en ligne ou au guichet.'],
                ['icon' => 'ri-draft-line', 'title' => 'Inscriptions spéciales', 'text' => 'Un relevé de notes dûment signé, pour les candidats ayant déjà un parcours universitaire.'],
            ],
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Conditions d\'accès',
            'title' => 'Licence ou Master ?',
            'style' => 'number', 'columns' => 2, 'background' => 'light',
            'items' => [
                ['title' => 'Entrer en Licence', 'text' => 'Être titulaire du Diplôme d\'État ou d\'un titre équivalent. Certaines filières, comme le Génie Informatique, recommandent une section scientifique ou technique.'],
                ['title' => 'Entrer en Master', 'text' => 'Être titulaire d\'une Licence dans un domaine proche du Master visé. L\'entrée directe en Master 2 est possible sur décision du jury d\'admission.'],
            ],
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Prêt(e) à nous rejoindre ?',
            'text' => 'Déposez votre candidature en ligne dès maintenant. Vous hésitez encore sur la filière ? Faites notre quiz d\'orientation.',
            'button_label' => 'Déposer ma candidature',
            'button_url' => '/admission',
            'image' => 'facade-upac',
        ]],
    ],
];

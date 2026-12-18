<?php
// Page légale : à relire et faire valider par le service juridique de l'université
// (durées de conservation notamment). Modifiable ensuite dans l'administration (Pages statiques).
return [
    'title' => 'Politique de confidentialité',
    'slug' => 'politique-de-confidentialite',
    'menu_group' => 'autre',
    'eyebrow' => 'Vos données',
    'subtitle' => "Quelles données l'UPAC collecte sur ce site, pourquoi, combien de temps elle les conserve et comment exercer vos droits. Dernière mise à jour : décembre 2026.",
    'hero_image' => 'salle-informatique',
    'meta_description' => "Politique de confidentialité et de gestion des cookies du site de l'Université Panafricaine du Congo (UPAC) : données collectées, finalités, durées, droits.",
    'sort' => 91,
    'sections' => [
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Notre engagement',
            'title' => 'La protection de vos données',
            'content' => "<p>L'<strong>Université Panafricaine du Congo</strong> (UPAC), N°01, rue Mpese, quartier Dumez, commune de Mont-Ngafula, Kinshasa (RDC), est responsable des traitements de données personnelles réalisés sur ce site.</p>"
                . "<p>Nous ne collectons que les données nécessaires aux services que vous utilisez. <strong>Nous ne vendons ni ne louons vos données</strong> et nous n'utilisons aucun outil de publicité ciblée. Ces traitements respectent la législation congolaise applicable en matière de protection des données personnelles.</p>",
            'background' => 'white',
        ]],
        ['type' => 'cards', 'data' => [
            'eyebrow' => 'Les données collectées',
            'title' => 'Ce que nous collectons, et pourquoi',
            'style' => 'icon', 'columns' => 3, 'background' => 'light',
            'items' => [
                ['icon' => 'ri-mail-send-line', 'title' => 'Formulaire de contact', 'text' => 'Nom, prénom, adresse électronique et message : pour répondre à votre demande.'],
                ['icon' => 'ri-file-user-line', 'title' => "Dossier d'admission", 'text' => "Identité, coordonnées, date de naissance, photo, parcours scolaire et universitaire, pièces justificatives (diplômes, relevés, pièce d'identité, acte de naissance, certificat de bonne conduite) : pour étudier votre candidature et gérer votre inscription."],
                ['icon' => 'ri-calendar-event-line', 'title' => 'Inscription aux événements', 'text' => 'Nom, prénom, adresse électronique et téléphone : pour gérer votre participation et vous informer d\'éventuels changements.'],
                ['icon' => 'ri-bank-card-line', 'title' => 'Paiements en ligne', 'text' => 'Numéro de commande, montant, devise, moyen et numéro de téléphone de paiement, statut : pour enregistrer et vérifier le règlement. Le paiement est traité par FlexPay ; l\'UPAC ne conserve pas vos coordonnées bancaires.'],
                ['icon' => 'ri-newspaper-line', 'title' => "Lettre d'information", 'text' => "Adresse électronique, nom facultatif, dates d'inscription et de confirmation : pour vous envoyer nos actualités, avec votre accord confirmé par courriel."],
                ['icon' => 'ri-shield-check-line', 'title' => 'Données techniques', 'text' => 'Adresse IP et journaux techniques du serveur : pour assurer la sécurité du site, prévenir les abus et diagnostiquer les erreurs.'],
                ['icon' => 'ri-chat-smile-3-line', 'title' => 'Assistant Will', 'text' => 'Vos questions et les réponses de l\'assistant, la page de départ et une empreinte anonymisée de votre connexion (jamais l\'adresse IP en clair) : pour répondre à vos questions et améliorer la FAQ. Ne saisissez pas de données personnelles dans la discussion.'],
                ['icon' => 'ri-bar-chart-2-line', 'title' => 'Mesure d\'audience', 'text' => 'Pages consultées, date et heure, site d\'origine, type d\'appareil et navigateur, avec une empreinte anonymisée renouvelée chaque jour : pour compter les visites sans cookie et sans vous identifier. Les administrateurs connectés et les robots ne sont pas comptés.'],
                ['icon' => 'ri-chat-3-line', 'title' => 'Commentaires', 'text' => 'Nom, adresse électronique (jamais publiée) et commentaire : pour modérer et publier votre réaction sur une actualité, un communiqué, une publication, un événement ou un média. Rien n\'est publié sans validation par l\'Université.'],
            ],
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Bases légales',
            'title' => 'Sur quoi reposent ces traitements',
            'content' => "<ul><li><strong>Votre demande ou la relation pédagogique</strong> : réponse aux messages, étude des candidatures, inscriptions aux événements, paiements.</li>"
                . "<li><strong>Votre consentement</strong> : lettre d'information (retirable à tout moment par le lien de désinscription).</li>"
                . "<li><strong>Nos obligations légales et réglementaires</strong> : gestion administrative et comptable, conservation des pièces académiques.</li>"
                . "<li><strong>Notre intérêt légitime</strong> : sécurité du site et mesure de fréquentation interne (nombre de vues, d'écoutes et de téléchargements, sans identification des visiteurs).</li></ul>",
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Destinataires',
            'title' => 'Qui peut accéder à vos données',
            'content' => "<p>Vos données sont destinées aux services habilités de l'Université (secrétariat académique, service des admissions, service financier, communication), chacun pour ce qui le concerne.</p>"
                . "<p>Elles peuvent être transmises à nos prestataires techniques, dans la stricte limite de leur mission : hébergement du site, envoi des courriels, traitement des paiements (FlexPay et les opérateurs Mobile Money ou bancaires concernés). Elles peuvent enfin être communiquées aux autorités publiques lorsque la loi l'exige.</p>"
                . '<p>Lorsque l\'assistant Will fonctionne avec l\'intelligence artificielle, le texte de vos questions est transmis à notre prestataire <strong>Anthropic</strong> (service Claude) pour générer la réponse. Le bouton « Parler à un conseiller » ouvre WhatsApp, dont l\'utilisation est régie par sa propre politique de confidentialité.</p>',
            'background' => 'light',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Conservation',
            'title' => 'Combien de temps nous les gardons',
            'content' => "<ul><li><strong>Messages de contact</strong> : le temps de traiter la demande, puis 3 ans au plus.</li>"
                . "<li><strong>Dossiers d'admission non retenus</strong> : jusqu'à la fin de l'année académique concernée, puis 1 an au plus.</li>"
                . "<li><strong>Dossiers des étudiants inscrits</strong> : pendant toute la scolarité, puis selon les durées d'archivage des dossiers académiques.</li>"
                . "<li><strong>Données de paiement</strong> : selon les durées prévues par la réglementation comptable.</li>"
                . "<li><strong>Lettre d'information</strong> : jusqu'à votre désinscription ; les inscriptions jamais confirmées sont supprimées.</li>"
                . '<li><strong>Conversations avec l\'assistant Will</strong> : 90 jours, puis suppression automatique.</li><li><strong>Mesure d\'audience</strong> : 90 jours pour le détail des pages vues ; au-delà, seuls des totaux anonymes par jour sont conservés.</li>'
                . '<li><strong>Commentaires</strong> : tant que le contenu commenté est en ligne ; les commentaires refusés sont supprimés au plus tard après 1 an. Vous pouvez demander la suppression de votre commentaire à tout moment.</li>'
                . "<li><strong>Journaux techniques</strong> : quelques semaines.</li></ul>",
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Cookies',
            'title' => 'Cookies et contenus externes',
            'content' => "<p>Le site n'utilise <strong>aucun cookie publicitaire ni outil de suivi commercial</strong>. Il dépose uniquement des cookies strictement nécessaires à son fonctionnement :</p>"
                . "<ul><li>un <strong>cookie de session</strong>, qui maintient votre navigation et le contenu des formulaires en cours ;</li>"
                . "<li>un <strong>cookie de sécurité</strong> (XSRF-TOKEN), qui protège les formulaires contre les envois frauduleux ;</li>"
                . "<li>une mémoire locale du navigateur, qui évite de rejouer l'animation de chargement à chaque page.</li></ul>"
                . "<p>Certaines pages intègrent des contenus hébergés par des services tiers : vidéos (YouTube en mode « confidentialité renforcée », Vimeo), podcasts (Spotify, SoundCloud), carte (Google Maps) et boutons de partage vers les réseaux sociaux. Ces services peuvent déposer leurs propres cookies lorsque vous lancez une lecture ou interagissez avec eux ; leur utilisation est régie par leurs politiques de confidentialité respectives.</p>",
            'background' => 'light',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Sécurité',
            'title' => 'Comment nous protégeons vos données',
            'content' => "<p>Les échanges avec le site sont chiffrés (HTTPS). L'accès aux données est réservé aux personnes habilitées, par un espace d'administration protégé. Les pièces des dossiers d'admission sont stockées sur nos serveurs et ne sont pas publiées. Malgré ces précautions, aucun système n'étant infaillible, nous vous invitons à ne transmettre que les informations demandées.</p>",
            'background' => 'white',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Vos droits',
            'title' => 'Garder la maîtrise de vos données',
            'content' => "<p>Vous pouvez à tout moment demander à <strong>accéder</strong> à vos données, à les faire <strong>rectifier</strong> ou <strong>supprimer</strong>, à vous <strong>opposer</strong> à un traitement ou à en demander la <strong>limitation</strong>, dans les conditions prévues par la loi. Vous pouvez vous désinscrire de la lettre d'information en un clic depuis chaque envoi.</p>"
                . "<p>Pour exercer ces droits, écrivez-nous à <a href=\"mailto:info@upac-rdc.com\">info@upac-rdc.com</a> ou via la page <a href=\"/contact\">Contact</a>, en précisant votre demande. Nous pourrons vous demander de justifier de votre identité. Une réponse vous sera apportée dans les meilleurs délais.</p>",
            'background' => 'light',
        ]],
        ['type' => 'text', 'data' => [
            'eyebrow' => 'Mises à jour',
            'title' => 'Évolution de cette politique',
            'content' => "<p>Cette politique peut être modifiée pour tenir compte de l'évolution du site, de nos services ou de la réglementation. La date de dernière mise à jour figure en haut de la page. Consultez également nos <a href=\"/universite/conditions-d-utilisation\">Conditions générales d'utilisation</a>.</p>",
            'background' => 'white',
        ]],
        ['type' => 'cta', 'data' => [
            'title' => 'Une question sur vos données ?',
            'text' => 'Contactez-nous : nous vous répondrons dans les meilleurs délais.',
            'button_label' => 'Nous contacter',
            'button_url' => '/contact',
        ]],
    ],
];

<?php

namespace App\Support;

/**
 * Ajouts de décembre 2026 à la politique de confidentialité : assistant Will et mesure d'audience.
 * Utilisé par la migration (page déjà en base) ; idempotent (rien n'est ajouté deux fois).
 */
class PrivacyPolicyUpdate
{
    public const TEXTS = [
        'fr' => [
            'anchor_card' => 'Données techniques',
            'cards' => [
                ['icon' => 'ri-chat-smile-3-line', 'title' => 'Assistant Will', 'text' => "Vos questions et les réponses de l'assistant, la page de départ et une empreinte anonymisée de votre connexion (jamais l'adresse IP en clair) : pour répondre à vos questions et améliorer la FAQ. Ne saisissez pas de données personnelles dans la discussion."],
                ['icon' => 'ri-bar-chart-2-line', 'title' => "Mesure d'audience", 'text' => "Pages consultées, date et heure, site d'origine, type d'appareil et navigateur, avec une empreinte anonymisée renouvelée chaque jour : pour compter les visites sans cookie et sans vous identifier. Les administrateurs connectés et les robots ne sont pas comptés."],
            ],
            'recipients_marker' => 'FlexPay et les opérateurs Mobile Money',
            'recipients' => "<p>Lorsque l'assistant Will fonctionne avec l'intelligence artificielle, le texte de vos questions est transmis à notre prestataire <strong>Anthropic</strong> (service Claude) pour générer la réponse. Le bouton « Parler à un conseiller » ouvre WhatsApp, dont l'utilisation est régie par sa propre politique de confidentialité.</p>",
            'retention_before' => '<li><strong>Journaux techniques</strong>',
            'retention' => "<li><strong>Conversations avec l'assistant Will</strong> : 90 jours, puis suppression automatique.</li><li><strong>Mesure d'audience</strong> : 90 jours pour le détail des pages vues ; au-delà, seuls des totaux anonymes par jour sont conservés.</li>",
        ],
        'en' => [
            'anchor_card' => 'Technical data',
            'cards' => [
                ['icon' => 'ri-chat-smile-3-line', 'title' => 'Will, the assistant', 'text' => "Your questions and the assistant's answers, the page you started from and an anonymised fingerprint of your connection (never your IP address in clear): to answer your questions and improve the FAQ. Please do not type personal data in the chat."],
                ['icon' => 'ri-bar-chart-2-line', 'title' => 'Audience measurement', 'text' => 'Pages viewed, date and time, referring site, device type and browser, with an anonymised fingerprint renewed every day: to count visits without cookies and without identifying you. Logged-in administrators and bots are not counted.'],
            ],
            'recipients_marker' => 'FlexPay and the Mobile Money',
            'recipients' => '<p>When Will, the assistant, runs on artificial intelligence, the text of your questions is sent to our provider <strong>Anthropic</strong> (Claude service) to generate the answer. The “Talk to an advisor” button opens WhatsApp, whose use is governed by its own privacy policy.</p>',
            'retention_before' => '<li><strong>Server logs</strong>',
            'retention' => '<li><strong>Conversations with Will</strong>: 90 days, then deleted automatically.</li><li><strong>Audience measurement</strong>: 90 days for the details of pages viewed; after that, only anonymous daily totals are kept.</li>',
        ],
    ];

    public static function apply(array $sections, string $lang): array
    {
        $t = self::TEXTS[$lang];
        foreach ($sections as $i => $block) {
            $data = $block['data'] ?? [];
            if (($block['type'] ?? null) === 'cards' && collect($data['items'] ?? [])->contains('title', $t['anchor_card'])) {
                foreach ($t['cards'] as $card) {
                    if (! collect($data['items'])->contains('title', $card['title'])) {
                        $data['items'][] = $card;
                    }
                }
            }
            if (is_string($data['content'] ?? null)) {
                $content = $data['content'];
                if (str_contains($content, $t['recipients_marker']) && ! str_contains($content, 'Anthropic')) {
                    $content .= $t['recipients'];
                }
                if (str_contains($content, $t['retention_before']) && ! str_contains($content, 'Will')) {
                    $content = str_replace($t['retention_before'], $t['retention'] . $t['retention_before'], $content);
                }
                $data['content'] = $content;
            }
            $sections[$i]['data'] = $data;
        }

        return $sections;
    }
}

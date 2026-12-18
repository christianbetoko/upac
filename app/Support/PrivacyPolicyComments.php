<?php

namespace App\Support;

/** Ajout à la politique de confidentialité : commentaires des visiteurs (idempotent). */
class PrivacyPolicyComments
{
    public const TEXTS = [
        'fr' => [
            'anchor_card' => 'Données techniques',
            'card' => ['icon' => 'ri-chat-3-line', 'title' => 'Commentaires', 'text' => "Nom, adresse électronique (jamais publiée) et commentaire : pour modérer et publier votre réaction sur une actualité, un communiqué, une publication, un événement ou un média. Rien n'est publié sans validation par l'Université."],
            'retention_before' => '<li><strong>Journaux techniques</strong>',
            'retention' => "<li><strong>Commentaires</strong> : tant que le contenu commenté est en ligne ; les commentaires refusés sont supprimés au plus tard après 1 an. Vous pouvez demander la suppression de votre commentaire à tout moment.</li>",
            'marker' => '<strong>Commentaires</strong>',
        ],
        'en' => [
            'anchor_card' => 'Technical data',
            'card' => ['icon' => 'ri-chat-3-line', 'title' => 'Comments', 'text' => 'Name, email address (never published) and comment: to moderate and publish your reaction to a news item, an announcement, a publication, an event or a media item. Nothing is published without approval by the University.'],
            'retention_before' => '<li><strong>Server logs</strong>',
            'retention' => '<li><strong>Comments</strong>: as long as the content they relate to is online; rejected comments are deleted after 1 year at most. You can ask for your comment to be deleted at any time.</li>',
            'marker' => '<strong>Comments</strong>',
        ],
    ];

    public static function apply(array $sections, string $lang): array
    {
        $t = self::TEXTS[$lang];
        foreach ($sections as $i => $block) {
            $data = $block['data'] ?? [];
            if (($block['type'] ?? null) === 'cards' && collect($data['items'] ?? [])->contains('title', $t['anchor_card'])
                && ! collect($data['items'])->contains('title', $t['card']['title'])) {
                $data['items'][] = $t['card'];
            }
            if (is_string($data['content'] ?? null) && str_contains($data['content'], $t['retention_before']) && ! str_contains($data['content'], $t['marker'])) {
                $data['content'] = str_replace($t['retention_before'], $t['retention'] . $t['retention_before'], $data['content']);
            }
            $sections[$i]['data'] = $data;
        }

        return $sections;
    }
}

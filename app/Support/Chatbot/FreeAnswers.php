<?php

namespace App\Support\Chatbot;

use App\Models\Admission;
use App\Models\Department;
use App\Models\Enterprise;
use App\Models\Faq;
use App\Models\Page;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Mode simple (sans IA) : retrouve la réponse la plus proche par mots-clés
 * dans la FAQ, les filières, les pages et quelques réponses pratiques.
 */
class FreeAnswers
{
    protected const STOPWORDS = ['le', 'la', 'les', 'un', 'une', 'des', 'de', 'du', 'd', 'l', 'et', 'ou', 'a', 'au', 'aux', 'en', 'est', 'il', 'elle', 'je', 'j', 'tu', 'vous', 'nous', 'on', 'que', 'qui', 'quoi', 'quel', 'quelle', 'quels', 'quelles', 'comment', 'pour', 'par', 'sur', 'dans', 'avec', 'ce', 'cette', 'ces', 'se', 's', 'y', 'ne', 'pas', 'plus', 'est-ce', 'mon', 'ma', 'mes', 'votre', 'vos', 'bonjour', 'svp', 'merci', 'combien', 'sont', 'ils', 'elles', 'faut', 'veux', 'voudrais', 'puis', 'peux', 'peut', 'faire', 'avoir', 'etre', 'universite', 'upac'];

    public static function answer(string $question): string
    {
        $words = static::words($question);
        $entries = static::entries();
        // Fréquence de chaque mot-clé : un mot rare (« minerval ») compte plus qu'un mot courant (« coût »)
        $df = array_count_values(array_merge(...array_map(fn ($e) => $e['keys'], $entries ?: [['keys' => []]])));
        $best = null;
        $bestScore = 0;
        foreach ($entries as $entry) {
            // Mots de la question (poids fort, bonus si rares) + mots du texte de la réponse (poids faible, plafonné)
            $score = 0;
            foreach (array_intersect($words, $entry['keys']) as $w) {
                $score += $entry['weight'] * (($df[$w] ?? 1) === 1 ? 1.5 : 1);
            }
            $score += min(3, count(array_intersect($words, $entry['body'] ?? []))) * 0.5;
            if ($score > $bestScore) {
                [$best, $bestScore] = [$entry, $score];
            }
        }

        if ($best && $bestScore >= 2) {
            return $best['answer'];
        }

        $e = Enterprise::current();
        $phone = $e?->phones()[0] ?? null;

        return "Je n'ai pas trouvé de réponse précise à votre question. Vous pouvez consulter la [foire aux questions](" . route('faq', [], false) . '), '
            . 'ou contacter directement l\'université via la [page Contact](' . route('contact', [], false) . ')'
            . ($phone ? " ou au {$phone}" : '') . '.';
    }

    /** Mots significatifs, sans accents ni mots vides. */
    public static function words(string $text): array
    {
        $text = Str::lower(Str::ascii($text));
        $words = preg_split('/[^a-z0-9]+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        return array_values(array_unique(array_filter(
            array_map(fn ($w) => static::stem($w), array_filter($words, fn ($w) => ! in_array($w, static::STOPWORDS, true))),
            fn ($w) => strlen($w) > 1
        )));
    }

    /** HTML de la FAQ → texte de la bulle : listes à puces, liens [texte](adresse), gras. */
    protected static function htmlToText(string $html): string
    {
        $html = preg_replace_callback('#<a\s[^>]*href="([^"]+)"[^>]*>(.*?)</a>#is', function ($m) {
            $url = $m[1];

            return '[' . strip_tags($m[2]) . '](' . $url . ')';
        }, $html);
        $html = preg_replace('#<(strong|b)>(.*?)</\1>#is', '**$2**', $html);
        $html = preg_replace('#<li[^>]*>#i', "\n- ", $html);
        $html = preg_replace('#</(p|ul|ol|li)>|<br\s*/?>#i', "\n", $html);
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace("/\n{2,}/", "\n", preg_replace('/[ \t]+/', ' ', $text)));
    }

    /** Racine approximative : « coûtent », « coûte » → « cout » ; « inscriptions » → « inscription ». */
    protected static function stem(string $w): string
    {
        if (strlen($w) > 4) {
            $w = rtrim($w, 's');
        }
        if (strlen($w) > 6 && str_ends_with($w, 'ent')) {
            $w = substr($w, 0, -3);
        }
        if (strlen($w) > 4 && str_ends_with($w, 'e')) {
            $w = substr($w, 0, -1);
        }

        return $w;
    }

    /** Réponses possibles, mises en cache 1 h. */
    protected static function entries(): array
    {
        return Cache::remember('chatbot.free-entries', 3600, function () {
            $entries = [];
            $add = function (string $keys, string $answer, int $weight = 1) use (&$entries) {
                $entries[] = ['keys' => static::words($keys), 'body' => static::words(strip_tags($answer)), 'answer' => $answer, 'weight' => $weight];
            };
            // FAQ en premier : à score égal, sa réponse rédigée l'emporte sur les réponses génériques
            foreach (Faq::where('status', true)->get(['question', 'answer']) as $f) {
                $add($f->question, static::htmlToText((string) $f->answer), 2);
            }

            $e = Enterprise::current();

            $add('inscription inscrire candidature candidater admission dossier postuler', 'Les candidatures se font en ligne : remplissez le [formulaire d\'admission](' . route('admission', [], false) . '), joignez vos pièces justificatives, puis réglez les frais de dossier (' . Admission::fee() . ' ' . Admission::feeCurrency() . ') par Mobile Money ou par carte.', 2);
            $add('frais prix cout coute coutent tarif payer paiement montant dossier', 'Les frais de dossier d\'inscription s\'élèvent à ' . Admission::fee() . ' ' . Admission::feeCurrency() . ', payables en ligne (Mobile Money ou carte) depuis le [formulaire d\'admission](' . route('admission', [], false) . '). Pour les frais académiques, contactez la [scolarité](' . route('contact', [], false) . ').', 2);
            if ($e) {
                $add('adresse situe trouve localisation ou lieu campus venir acces plan', "L'université se trouve à l'adresse suivante : {$e->address}. Plus d'informations sur la [page Contact](" . route('contact', [], false) . ').', 2);
                $add('contact telephone numero appeler email mail joindre ecrire', 'Vous pouvez joindre l\'université' . ($e->phones() ? ' au ' . implode(' / ', $e->phones()) : '') . ($e->email ? " ou par email à {$e->email}" : '') . ', ou via la [page Contact](' . route('contact', [], false) . ').', 2);
            }
            $departments = Department::where('status', true)->orderBy('sort')->get(['name', 'slug', 'tagline']);
            if ($departments->isNotEmpty()) {
                $list = $departments->map(fn ($d) => "[{$d->name}](" . route('filiere', $d->slug, false) . ')')->implode(', ');
                $add('filiere formation etude cursus programme faculte option domaine licence master', "L'UPAC propose les filières suivantes : {$list}.", 2);
                foreach ($departments as $d) {
                    $add($d->name, "**{$d->name}** — " . ($d->tagline ?: 'Découvrez le programme, les parcours et les débouchés') . ' : [voir la filière](' . route('filiere', $d->slug, false) . ').', 2);
                }
            }
            foreach (Page::active()->get(['title', 'slug', 'subtitle']) as $p) {
                $add($p->title, "{$p->title} : " . ($p->subtitle ? Str::limit($p->subtitle, 180) . ' ' : '') . '[lire la page](' . route('page', $p->slug, false) . ').', 1);
            }
            $add('evenement agenda conference activite ceremonie', 'Retrouvez les prochains événements de l\'université dans l\'[agenda](' . route('events', [], false) . ').', 2);
            $add('communique annonce officiel information actualite news', 'Les annonces officielles sont publiées dans les [communiqués](' . route('communiques', [], false) . ') et les [actualités](' . route('blog', [], false) . ').', 1);

            return $entries;
        });
    }
}

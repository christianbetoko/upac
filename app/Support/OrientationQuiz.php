<?php

namespace App\Support;

use App\Models\Department;
use Illuminate\Support\Str;

/**
 * Quiz « Quelle filière est faite pour moi ? » : chaque réponse donne des points aux filières
 * (clés = slugs des filières). Le calcul se fait dans le navigateur pour un résultat immédiat,
 * et le même calcul (score()) est refait ici pour l'e-mail et les statistiques.
 *
 * Questions « multi » : jusqu'à N réponses. Compatibilité = points obtenus / points possibles
 * pour la filière, exprimée en niveau (très compatible, compatible, à explorer) plutôt qu'en pourcentage.
 */
class OrientationQuiz
{
    public const LEVELS = [
        'high' => ['min' => 0.6, 'label' => 'Très compatible'],
        'mid' => ['min' => 0.35, 'label' => 'Compatible'],
        'low' => ['min' => 0, 'label' => 'À explorer'],
    ];

    public static function questions(): array
    {
        return [
            ['q' => 'Au secondaire, quelles matières préfériez-vous ?', 'multi' => 2, 'options' => [
                ['Mathématiques et physique', ['genie-informatique-ia' => 2, 'architecture' => 2, 'economie' => 2]],
                ['Biologie et chimie', ['medecine-humaine' => 3, 'sciences-de-sante-biologie-clinique' => 3]],
                ['Français, histoire et géographie', ['droit' => 2, 'relations-internationales' => 3, 'communication' => 2]],
                ['Commerce, gestion et comptabilité', ['economie' => 3]],
                ['Dessin et arts plastiques', ['architecture' => 3, 'communication' => 1]],
                ['Informatique et technologies', ['genie-informatique-ia' => 3]],
            ]],
            ['q' => 'Pendant votre temps libre, vous aimez…', 'multi' => 2, 'options' => [
                ['Bidouiller un ordinateur, coder, jouer en ligne', ['genie-informatique-ia' => 3]],
                ['Dessiner, bricoler, observer les bâtiments et les villes', ['architecture' => 3]],
                ['Suivre l\'actualité et débattre', ['relations-internationales' => 2, 'droit' => 2, 'communication' => 1]],
                ['Aider les autres, prendre soin de vos proches', ['medecine-humaine' => 3, 'sciences-de-sante-biologie-clinique' => 1]],
                ['Faire des expériences, comprendre le fonctionnement du vivant', ['sciences-de-sante-biologie-clinique' => 3, 'medecine-humaine' => 1]],
                ['Créer du contenu, animer les réseaux sociaux', ['communication' => 3]],
                ['Vendre, monter un petit commerce, gérer un budget', ['economie' => 3]],
            ]],
            ['q' => 'Votre métier idéal se passe plutôt…', 'options' => [
                ['Devant un ordinateur, dans une équipe technique', ['genie-informatique-ia' => 3]],
                ['Au tribunal, dans un cabinet d\'avocats ou une institution', ['droit' => 3]],
                ['Au chevet des patients, à l\'hôpital', ['medecine-humaine' => 3]],
                ['Dans un laboratoire d\'analyses ou de recherche', ['sciences-de-sante-biologie-clinique' => 3]],
                ['Dans une ambassade ou une organisation internationale', ['relations-internationales' => 3]],
                ['Sur un chantier ou dans un atelier de conception', ['architecture' => 3]],
                ['Dans une banque, une entreprise ou à la tête de votre propre affaire', ['economie' => 3]],
                ['Dans un média, une agence ou un service communication', ['communication' => 3]],
            ]],
            ['q' => 'Quelle qualité vous décrit le mieux ?', 'options' => [
                ['La logique', ['genie-informatique-ia' => 2, 'economie' => 1]],
                ['L\'éloquence, l\'art de convaincre', ['droit' => 2, 'communication' => 2]],
                ['La créativité', ['architecture' => 2, 'communication' => 2]],
                ['La rigueur et la précision', ['sciences-de-sante-biologie-clinique' => 3, 'genie-informatique-ia' => 1]],
                ['L\'écoute et l\'empathie', ['medecine-humaine' => 3]],
                ['Le sens des affaires', ['economie' => 3]],
                ['L\'ouverture aux autres cultures', ['relations-internationales' => 3]],
            ]],
            ['q' => 'Quel sujet vous passionne le plus ?', 'options' => [
                ['L\'intelligence artificielle et la cybersécurité', ['genie-informatique-ia' => 3]],
                ['L\'économie, les entreprises et la finance', ['economie' => 3]],
                ['La géopolitique et la place de l\'Afrique dans le monde', ['relations-internationales' => 3]],
                ['La justice et les droits humains', ['droit' => 3]],
                ['Soigner les malades et sauver des vies', ['medecine-humaine' => 3]],
                ['Les analyses médicales, les microbes et la génétique', ['sciences-de-sante-biologie-clinique' => 3]],
                ['Les villes, le logement et l\'environnement', ['architecture' => 3]],
                ['Les médias, l\'image et le journalisme', ['communication' => 3]],
            ]],
            ['q' => 'Face à un problème, votre premier réflexe est de…', 'options' => [
                ['Analyser les chiffres', ['economie' => 3, 'genie-informatique-ia' => 1]],
                ['Chercher la règle ou la loi qui s\'applique', ['droit' => 3]],
                ['Imaginer une solution originale', ['architecture' => 2, 'communication' => 1, 'genie-informatique-ia' => 1]],
                ['Observer, tester et mesurer', ['sciences-de-sante-biologie-clinique' => 3]],
                ['Agir vite pour aider la personne concernée', ['medecine-humaine' => 3]],
                ['Discuter et négocier avec les autres', ['relations-internationales' => 2, 'communication' => 2]],
            ]],
            ['q' => 'Combien de temps êtes-vous prêt(e) à étudier ?', 'options' => [
                ['Une Licence en 3 ans, puis travailler rapidement', ['genie-informatique-ia' => 1, 'economie' => 1, 'communication' => 1, 'droit' => 1, 'relations-internationales' => 1, 'sciences-de-sante-biologie-clinique' => 1]],
                ['Jusqu\'au Master, en 5 ans', ['architecture' => 2, 'genie-informatique-ia' => 1, 'economie' => 1, 'communication' => 1, 'droit' => 1, 'relations-internationales' => 1, 'sciences-de-sante-biologie-clinique' => 1]],
                ['Aussi longtemps qu\'il le faudra, même 7 ans ou plus', ['medecine-humaine' => 3, 'architecture' => 1]],
            ]],
            ['q' => 'Travaillez-vous déjà, ou comptez-vous travailler pendant vos études ?', 'key' => 'work', 'options' => [
                ['Oui', []],
                ['Non', []],
            ]],
        ];
    }

    /**
     * Mots-clés pour retrouver chaque filière du quiz même si son nom ou son adresse a changé
     * (ex. « Architecture et Urbanisme » → architecture-et-urbanisme).
     */
    public const KEYWORDS = [
        'genie-informatique-ia' => ['informatique', 'intelligence-artificielle'],
        'architecture' => ['architecture', 'urbanisme'],
        'droit' => ['droit'],
        'relations-internationales' => ['relations-internationales', 'diplomatie'],
        'economie' => ['economie', 'gestion'],
        'medecine-humaine' => ['medecine'],
        'sciences-de-sante-biologie-clinique' => ['biologie', 'sciences-de-sante', 'sante'],
        'communication' => ['communication', 'journalisme'],
    ];

    /**
     * Filières actives associées aux clés du quiz : adresse identique d'abord, sinon mots-clés
     * dans l'adresse ou le nom. Une filière n'est associée qu'à une seule clé.
     *
     * @return array<string, Department>
     */
    public static function departments(): array
    {
        $active = Department::where('status', true)->get();
        $map = [];
        $used = [];

        foreach (array_keys(self::KEYWORDS) as $key) {
            if ($d = $active->firstWhere('slug', $key)) {
                $map[$key] = $d;
                $used[] = $d->id;
            }
        }
        foreach (self::KEYWORDS as $key => $words) {
            if (isset($map[$key])) {
                continue;
            }
            foreach ($words as $word) {
                $d = $active->first(fn ($d) => ! in_array($d->id, $used, true)
                    && (str_contains($d->slug, $word) || str_contains(Str::slug($d->name), $word)));
                if ($d) {
                    $map[$key] = $d;
                    $used[] = $d->id;
                    break;
                }
            }
        }

        return $map;
    }

    /** Profil associé à chaque filière, affiché avec le résultat. */
    public static function profiles(): array
    {
        return [
            'genie-informatique-ia' => ['Esprit tech & innovation', 'Vous aimez comprendre comment les choses fonctionnent et inventer des solutions avec la technologie.'],
            'architecture' => ['Esprit créatif & bâtisseur', 'Vous imaginez des espaces, vous dessinez, et vous voulez voir vos idées prendre forme.'],
            'droit' => ['Esprit de justice & d\'argumentation', 'Vous défendez vos idées avec méthode et vous tenez à ce que les règles soient respectées.'],
            'relations-internationales' => ['Esprit diplomate & ouvert sur le monde', 'Vous suivez l\'actualité, vous aimez les autres cultures et vous savez dialoguer.'],
            'economie' => ['Esprit stratège & entrepreneur', 'Vous aimez les chiffres, les projets et les décisions qui font avancer une entreprise.'],
            'medecine-humaine' => ['Esprit soignant & engagé', 'Vous êtes à l\'écoute, vous voulez aider les autres et vous êtes prêt(e) à vous engager dans la durée.'],
            'sciences-de-sante-biologie-clinique' => ['Esprit scientifique & rigoureux', 'Vous aimez observer, expérimenter et trouver la réponse exacte, au laboratoire comme ailleurs.'],
            'communication' => ['Esprit créatif & communicant', 'Vous aimez raconter, créer du contenu et toucher le public avec les bons mots et les bonnes images.'],
        ];
    }

    /** Points maximum possibles par filière (les questions « multi » comptent leurs N meilleures réponses). */
    public static function maxScores(): array
    {
        $max = [];
        foreach (static::questions() as $question) {
            $limit = $question['multi'] ?? 1;
            $values = [];
            foreach ($question['options'] as [, $points]) {
                foreach ($points as $slug => $p) {
                    $values[$slug][] = $p;
                }
            }
            foreach ($values as $slug => $list) {
                rsort($list);
                $max[$slug] = ($max[$slug] ?? 0) + array_sum(array_slice($list, 0, $limit));
            }
        }

        return $max;
    }

    public static function level(float $ratio): string
    {
        foreach (self::LEVELS as $key => $level) {
            if ($ratio >= $level['min']) {
                return $key;
            }
        }

        return 'low';
    }

    /**
     * Réponses nettoyées : une liste d'indices par question, limitée au nombre de choix permis.
     *
     * @param  array<int, int|array<int, int>|null>  $answers
     * @return array<int, array<int, int>>
     */
    public static function clean(array $answers): array
    {
        $clean = [];
        foreach (static::questions() as $qi => $question) {
            $chosen = array_values(array_unique(array_map('intval', array_filter((array) ($answers[$qi] ?? []), 'is_numeric'))));
            $chosen = array_values(array_filter($chosen, fn ($i) => isset($question['options'][$i])));
            $clean[$qi] = array_slice($chosen, 0, $question['multi'] ?? 1);
        }

        return $clean;
    }

    /**
     * Classement des filières pour des réponses données (même calcul que dans le navigateur).
     *
     * @return array<int, array{slug: string, score: int, ratio: float, level: string, reasons: array<int, string>}>
     */
    public static function score(array $answers): array
    {
        $answers = static::clean($answers);
        $max = static::maxScores();
        $score = [];
        $reasons = [];

        foreach (static::questions() as $qi => $question) {
            foreach ($answers[$qi] as $i) {
                [$label, $points] = $question['options'][$i];
                foreach ($points as $slug => $p) {
                    $score[$slug] = ($score[$slug] ?? 0) + $p;
                    if ($p >= 2) {
                        $reasons[$slug][] = $label;
                    }
                }
            }
        }

        $rows = [];
        foreach ($max as $slug => $possible) {
            $s = $score[$slug] ?? 0;
            $ratio = $s / max(1, $max[$slug] ?? 1);
            $rows[] = [
                'slug' => $slug,
                'score' => $s,
                'ratio' => $ratio,
                'level' => static::level($ratio),
                'reasons' => array_slice(array_values(array_unique($reasons[$slug] ?? [])), 0, 3),
            ];
        }
        // Même ordre que dans le navigateur : compatibilité, puis points, puis nom
        usort($rows, fn ($a, $b) => [$b['ratio'], $b['score'], $a['slug']] <=> [$a['ratio'], $a['score'], $b['slug']]);

        return array_map(fn ($r) => ['ratio' => round($r['ratio'], 3)] + $r, $rows);
    }

    /** Vrai si la personne a répondu qu'elle travaille (ou compte travailler). */
    public static function works(array $answers): bool
    {
        $answers = static::clean($answers);
        foreach (static::questions() as $qi => $question) {
            if (($question['key'] ?? null) === 'work') {
                return ($answers[$qi][0] ?? null) === 0;
            }
        }

        return false;
    }
}

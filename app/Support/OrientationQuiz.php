<?php

namespace App\Support;

/**
 * Quiz « Quelle filière est faite pour moi ? » : chaque réponse donne des points aux filières
 * (clés = slugs des filières). Le calcul se fait dans le navigateur.
 */
class OrientationQuiz
{
    public static function questions(): array
    {
        return [
            ['q' => 'Au secondaire, quelles matières préférais-tu ?', 'options' => [
                ['Mathématiques et physique', ['genie-informatique-ia' => 3, 'architecture' => 2, 'economie' => 1]],
                ['Biologie et chimie', ['medecine-humaine' => 3, 'sciences-de-sante-biologie-clinique' => 3]],
                ['Français, histoire et géographie', ['droit' => 2, 'relations-internationales' => 3, 'communication' => 2]],
                ['Dessin et arts plastiques', ['architecture' => 3, 'communication' => 1]],
            ]],
            ['q' => 'Pendant ton temps libre, tu préfères…', 'options' => [
                ['Bidouiller un ordinateur, coder, jouer en ligne', ['genie-informatique-ia' => 3]],
                ['Dessiner, observer les bâtiments et les villes', ['architecture' => 3]],
                ['Suivre l\'actualité et débattre', ['relations-internationales' => 2, 'droit' => 2, 'communication' => 1]],
                ['Aider les autres, prendre soin de mes proches', ['medecine-humaine' => 3, 'sciences-de-sante-biologie-clinique' => 2]],
                ['Créer du contenu, animer les réseaux sociaux', ['communication' => 3]],
            ]],
            ['q' => 'Ton métier idéal se passe plutôt…', 'options' => [
                ['Devant un ordinateur, dans une équipe technique', ['genie-informatique-ia' => 3, 'economie' => 1]],
                ['Au tribunal, dans un cabinet ou une institution', ['droit' => 3]],
                ['À l\'hôpital ou au laboratoire', ['medecine-humaine' => 3, 'sciences-de-sante-biologie-clinique' => 3]],
                ['Dans une ambassade ou une organisation internationale', ['relations-internationales' => 3]],
                ['Sur un chantier ou dans un atelier de conception', ['architecture' => 3]],
                ['Dans une banque, une entreprise ou une administration', ['economie' => 3]],
                ['Dans un média, une agence ou un service communication', ['communication' => 3]],
            ]],
            ['q' => 'Quelle qualité te décrit le mieux ?', 'options' => [
                ['La logique', ['genie-informatique-ia' => 2, 'economie' => 2]],
                ['L\'éloquence, l\'art de convaincre', ['droit' => 2, 'communication' => 2, 'relations-internationales' => 1]],
                ['La créativité', ['architecture' => 2, 'communication' => 2]],
                ['La patience et la précision', ['sciences-de-sante-biologie-clinique' => 3, 'medecine-humaine' => 2]],
                ['L\'écoute et l\'empathie', ['medecine-humaine' => 2, 'relations-internationales' => 1]],
            ]],
            ['q' => 'Quel sujet te passionne le plus ?', 'options' => [
                ['L\'intelligence artificielle et la cybersécurité', ['genie-informatique-ia' => 3]],
                ['L\'économie, les entreprises et la finance', ['economie' => 3]],
                ['La géopolitique et la place de l\'Afrique dans le monde', ['relations-internationales' => 3]],
                ['La justice et les droits humains', ['droit' => 3]],
                ['La santé et la lutte contre les maladies', ['medecine-humaine' => 2, 'sciences-de-sante-biologie-clinique' => 2]],
                ['Les villes, le logement et l\'environnement', ['architecture' => 3]],
                ['Les médias, l\'image et le journalisme', ['communication' => 3]],
            ]],
            ['q' => 'Face à un problème, ton premier réflexe est de…', 'options' => [
                ['Analyser les chiffres', ['economie' => 3, 'genie-informatique-ia' => 1]],
                ['Chercher la règle ou la loi qui s\'applique', ['droit' => 3]],
                ['Imaginer une solution originale', ['architecture' => 2, 'communication' => 1, 'genie-informatique-ia' => 1]],
                ['Observer, tester et mesurer', ['sciences-de-sante-biologie-clinique' => 3, 'medecine-humaine' => 1]],
                ['Discuter et négocier avec les autres', ['relations-internationales' => 2, 'communication' => 2]],
            ]],
            ['q' => 'Combien de temps es-tu prêt(e) à étudier ?', 'options' => [
                ['3 ans, pour travailler vite (Licence)', []],
                ['5 ans, jusqu\'au Master', []],
                ['Aussi longtemps qu\'il le faudra, même 7 ans ou plus', ['medecine-humaine' => 2]],
            ]],
            ['q' => 'Travailles-tu déjà, ou comptes-tu travailler pendant tes études ?', 'key' => 'work', 'options' => [
                ['Oui', []],
                ['Non', []],
            ]],
        ];
    }

    /** Points maximum possibles par filière, pour exprimer le résultat en pourcentage. */
    public static function maxScores(): array
    {
        $max = [];
        foreach (static::questions() as $question) {
            $best = [];
            foreach ($question['options'] as [, $points]) {
                foreach ($points as $slug => $p) {
                    $best[$slug] = max($best[$slug] ?? 0, $p);
                }
            }
            foreach ($best as $slug => $p) {
                $max[$slug] = ($max[$slug] ?? 0) + $p;
            }
        }

        return $max;
    }
}

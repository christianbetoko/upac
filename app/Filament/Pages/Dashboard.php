<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

/** Tableau de bord du backoffice : grille à 3 colonnes sur grand écran. */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Tableau de bord';

    public function getColumns(): int | array
    {
        return ['md' => 2, 'xl' => 3];
    }

    public function getSubheading(): ?string
    {
        return 'Audience du site et activité de l\'université, en un coup d\'œil.';
    }
}

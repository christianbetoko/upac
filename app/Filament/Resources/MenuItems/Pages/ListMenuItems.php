<?php

namespace App\Filament\Resources\MenuItems\Pages;

use App\Filament\Resources\MenuItems\MenuItemResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMenuItems extends ListRecords
{
    protected static string $resource = MenuItemResource::class;

    protected ?string $subheading = 'Les rubriques du menu principal, dans l\'ordre d\'affichage (glissez pour réordonner). Ouvrez une rubrique pour gérer ses colonnes et ses liens.';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('site')->label('Voir le site')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(url('/'), shouldOpenInNewTab: true),
            CreateAction::make()->label('Nouvelle rubrique'),
        ];
    }
}

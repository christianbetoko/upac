<?php

namespace App\Filament\Resources\Diplomas\Pages;

use App\Filament\Resources\Diplomas\DiplomaResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDiplomas extends ListRecords
{
    protected static string $resource = DiplomaResource::class;

    protected ?string $subheading = 'Chaque document enregistré reçoit un code unique et un QR code à imprimer. Toute personne peut ensuite vérifier son authenticité sur /verification. Un document annulé apparaît comme tel lors de la vérification.';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('page')->label('Page de vérification')->icon('heroicon-o-arrow-top-right-on-square')->color('gray')
                ->url(route('verification'), shouldOpenInNewTab: true),
            CreateAction::make()->label('Enregistrer un document'),
        ];
    }
}

<?php

namespace App\Filament\Resources\LookupOptions\Pages;

use App\Filament\Resources\LookupOptions\LookupOptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLookupOptions extends ManageRecords
{
    protected static string $resource = LookupOptionResource::class;

    protected ?string $subheading = 'Catégories, types, rôles, devises… : les options proposées dans les listes déroulantes du backoffice et utilisées sur le site.';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Ajouter une option'),
        ];
    }
}

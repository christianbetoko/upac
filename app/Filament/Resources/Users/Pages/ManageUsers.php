<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    public function getSubheading(): ?string
    {
        return 'Chaque compte voit seulement les rubriques de ses rôles. Un compte peut cumuler plusieurs rôles.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nouveau compte')
                ->using(fn (array $data) => UserResource::saveAccount(new User(), $data)),
        ];
    }
}

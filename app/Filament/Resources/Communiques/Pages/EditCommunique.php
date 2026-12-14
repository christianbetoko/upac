<?php

namespace App\Filament\Resources\Communiques\Pages;

use App\Filament\Resources\Communiques\CommuniqueResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommunique extends EditRecord
{
    protected static string $resource = CommuniqueResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\MediaVideos\Pages;

use App\Filament\Resources\MediaVideos\MediaVideoResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaVideo extends EditRecord
{
    protected static string $resource = MediaVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

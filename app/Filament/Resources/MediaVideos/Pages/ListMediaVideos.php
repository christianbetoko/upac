<?php

namespace App\Filament\Resources\MediaVideos\Pages;

use App\Filament\Resources\MediaVideos\MediaVideoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMediaVideos extends ListRecords
{
    protected static string $resource = MediaVideoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\EventSpeakers\Pages;

use App\Filament\Resources\EventSpeakers\EventSpeakerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventSpeakers extends ListRecords
{
    protected static string $resource = EventSpeakerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\EventSpeakers\Pages;

use App\Filament\Resources\EventSpeakers\EventSpeakerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEventSpeaker extends EditRecord
{
    protected static string $resource = EventSpeakerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

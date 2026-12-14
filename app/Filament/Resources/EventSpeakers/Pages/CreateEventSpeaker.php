<?php

namespace App\Filament\Resources\EventSpeakers\Pages;

use App\Filament\Resources\EventSpeakers\EventSpeakerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEventSpeaker extends CreateRecord
{
    protected static string $resource = EventSpeakerResource::class;
}

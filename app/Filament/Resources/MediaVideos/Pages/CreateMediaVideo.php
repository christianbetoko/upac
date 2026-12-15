<?php

namespace App\Filament\Resources\MediaVideos\Pages;

use App\Filament\Resources\MediaVideos\MediaVideoResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMediaVideo extends CreateRecord
{
    protected static string $resource = MediaVideoResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }
}

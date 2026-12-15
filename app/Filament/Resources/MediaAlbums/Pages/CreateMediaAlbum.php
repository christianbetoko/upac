<?php

namespace App\Filament\Resources\MediaAlbums\Pages;

use App\Filament\Resources\MediaAlbums\MediaAlbumResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMediaAlbum extends CreateRecord
{
    protected static string $resource = MediaAlbumResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();
        $this->bulkPhotos = (array) ($data['bulk_photos'] ?? []);
        unset($data['bulk_photos']);

        return $data;
    }

    /** @var string[] Photos du téléversement groupé, ajoutées après l'enregistrement. */
    protected array $bulkPhotos = [];

    protected function afterCreate(): void
    {
        \App\Filament\Resources\MediaAlbums\MediaAlbumResource::attachBulkPhotos($this->record, $this->bulkPhotos);
    }
}

<?php

namespace App\Filament\Resources\MediaAlbums\Pages;

use App\Filament\Resources\MediaAlbums\MediaAlbumResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMediaAlbum extends EditRecord
{
    protected static string $resource = MediaAlbumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /** @var string[] */
    protected array $bulkPhotos = [];

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->bulkPhotos = (array) ($data['bulk_photos'] ?? []);
        unset($data['bulk_photos']);

        return $data;
    }

    protected function afterSave(): void
    {
        if ($this->bulkPhotos) {
            \App\Filament\Resources\MediaAlbums\MediaAlbumResource::attachBulkPhotos($this->record, $this->bulkPhotos);
            $this->data['bulk_photos'] = [];
            $this->fillForm();
        }
    }
}

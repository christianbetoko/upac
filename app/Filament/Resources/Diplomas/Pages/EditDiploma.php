<?php

namespace App\Filament\Resources\Diplomas\Pages;

use App\Filament\Resources\Diplomas\DiplomaResource;
use App\Models\Diploma;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\HtmlString;

class EditDiploma extends EditRecord
{
    protected static string $resource = DiplomaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('qr')->label('QR code')->icon('heroicon-o-qr-code')->color('gray')
                ->modalHeading(fn () => 'QR code : ' . $this->getRecord()->code)
                ->modalContent(fn () => new HtmlString('<div style="text-align:center">' . $this->getRecord()->qrSvg(240) . '<p style="margin-top:12px;font-family:monospace;font-size:18px;font-weight:700">' . e($this->getRecord()->code) . '</p></div>'))
                ->modalSubmitActionLabel('Télécharger (SVG)')
                ->action(fn () => response()->streamDownload(fn () => print ($this->getRecord()->qrSvg(600)), 'qr-' . $this->getRecord()->code . '.svg', ['Content-Type' => 'image/svg+xml'])),
            DeleteAction::make()->modalDescription('Préférez « Annulé » dans le statut : un document supprimé apparaîtra comme introuvable lors des vérifications.'),
        ];
    }
}

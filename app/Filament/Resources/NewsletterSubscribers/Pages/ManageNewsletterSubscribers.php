<?php

namespace App\Filament\Resources\NewsletterSubscribers\Pages;

use App\Filament\Resources\NewsletterSubscribers\NewsletterSubscriberResource;
use App\Models\NewsletterSubscriber;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageNewsletterSubscribers extends ManageRecords
{
    protected static string $resource = NewsletterSubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Exporter les abonnés (CSV)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(fn () => response()->streamDownload(function () {
                    $out = fopen('php://output', 'w');
                    fwrite($out, "\xEF\xBB\xBF"); // BOM : accents corrects dans Excel
                    fputcsv($out, ['Email', 'Nom', 'Statut', 'Inscrit depuis', 'Confirmé le', 'Inscrit le'], ';');
                    NewsletterSubscriber::orderBy('email')->chunk(500, function ($subscribers) use ($out) {
                        foreach ($subscribers as $s) {
                            fputcsv($out, [
                                $s->email,
                                $s->name,
                                NewsletterSubscriber::STATUSES[$s->status] ?? $s->status,
                                $s->source,
                                $s->confirmed_at?->format('d/m/Y H:i'),
                                $s->created_at?->format('d/m/Y H:i'),
                            ], ';');
                        }
                    });
                    fclose($out);
                }, 'abonnes-newsletter-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8'])),
            CreateAction::make()
                ->label('Ajouter un abonné')
                ->mutateDataUsing(function (array $data): array {
                    $data['source'] = 'admin';
                    if (($data['status'] ?? null) === 'confirmed') {
                        $data['confirmed_at'] = now();
                    }

                    return $data;
                }),
        ];
    }
}

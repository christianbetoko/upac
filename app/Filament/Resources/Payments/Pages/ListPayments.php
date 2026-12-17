<?php

namespace App\Filament\Resources\Payments\Pages;

use App\Filament\Resources\Payments\PaymentResource;
use App\Filament\Widgets\PaymentStats;
use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListPayments extends ListRecords
{
    protected static string $resource = PaymentResource::class;

    protected function getHeaderWidgets(): array
    {
        return [PaymentStats::class];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Toutes'),
            'paid' => Tab::make('Payées')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'paid'))
                ->badge(fn () => Payment::where('status', 'paid')->count())->badgeColor('success'),
            'pending' => Tab::make('En attente')->modifyQueryUsing(fn (Builder $q) => $q->whereIn('status', Payment::OPEN))
                ->badge(fn () => Payment::whereIn('status', Payment::OPEN)->count() ?: null)->badgeColor('warning'),
            'review' => Tab::make('À vérifier')->modifyQueryUsing(fn (Builder $q) => $q->where('status', 'review'))
                ->badge(fn () => Payment::where('status', 'review')->count() ?: null)->badgeColor('info'),
            'failed' => Tab::make('Échouées / expirées')->modifyQueryUsing(fn (Builder $q) => $q->whereIn('status', ['failed', 'expired', 'cancelled'])),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Exporter (CSV)')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(function () {
                    $query = $this->getFilteredSortedTableQuery()->with(['payable', 'recorder']);
                    $filename = 'transactions-upac-' . now()->format('Y-m-d-His') . '.csv';

                    return response()->streamDownload(function () use ($query) {
                        $out = fopen('php://output', 'w');
                        fwrite($out, "\xEF\xBB\xBF"); // BOM : accents corrects dans Excel
                        fputcsv($out, ['Date', 'Référence', 'Type', 'Payeur', 'Objet', 'Montant', 'Devise', 'Moyen', 'Téléphone', 'Statut', 'Payé le', 'N° FlexPay', 'Canal', 'Saisi par', 'Motif'], ';');
                        $query->chunk(500, function ($payments) use ($out) {
                            foreach ($payments as $p) {
                                fputcsv($out, [
                                    $p->created_at?->format('d/m/Y H:i'),
                                    $p->reference,
                                    PaymentResource::TYPES[$p->payable_type] ?? class_basename($p->payable_type),
                                    $p->payable?->payerName(),
                                    $p->payable?->paymentLabel() ?? $p->description,
                                    number_format((float) $p->amount, 2, ',', ''),
                                    $p->currency,
                                    $p->methodLabel(),
                                    $p->phone,
                                    $p->statusLabel(),
                                    $p->paid_at?->format('d/m/Y H:i'),
                                    $p->order_number,
                                    $p->provider === 'manual' ? 'Guichet' : 'FlexPay',
                                    $p->recorder?->name,
                                    $p->failure_reason,
                                ], ';');
                            }
                        });
                        fclose($out);
                    }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
                }),
        ];
    }
}

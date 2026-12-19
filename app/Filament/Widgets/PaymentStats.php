<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Indicateurs Finance : encaissements du jour et du mois, paiements en attente ou à vérifier. */
class PaymentStats extends StatsOverviewWidget
{
    /** Paiements : rôles qui consultent les paiements (Finance, Admissions) et super-administrateurs. */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->canRead(\App\Models\Payment::class);
    }

    protected static ?int $sort = 11;

    // Chargé avec la page et sans rafraîchissement automatique : l'hébergeur limite MySQL à 500 connexions/heure.
    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected function getHeading(): ?string
    {
        return 'Paiements';
    }

    protected function getStats(): array
    {
        $today = $this->totals(Payment::paid()->where('paid_at', '>=', now()->startOfDay()));
        $month = $this->totals(Payment::paid()->where('paid_at', '>=', now()->startOfMonth()));
        $monthCount = Payment::paid()->where('paid_at', '>=', now()->startOfMonth())->count();
        $pending = Payment::whereIn('status', Payment::OPEN)->count();
        $review = Payment::where('status', 'review')->count();
        $failedWeek = Payment::whereIn('status', ['failed', 'expired'])->where('created_at', '>=', now()->subDays(7))->count();
        $attemptsWeek = Payment::where('provider', 'flexpay')->where('created_at', '>=', now()->subDays(7))->count();
        $paidWeek = Payment::paid()->where('provider', 'flexpay')->where('created_at', '>=', now()->subDays(7))->count();

        $trend = collect(range(13, 0))->map(fn ($d) => (float) Payment::paid()->whereDate('paid_at', now()->subDays($d)->toDateString())->sum('amount'))->all();

        return [
            Stat::make('Encaissé aujourd\'hui', $today ?: '0')
                ->description(now()->translatedFormat('d F Y'))
                ->descriptionIcon('heroicon-m-calendar')
                ->chart($trend)
                ->color('success'),
            Stat::make('Encaissé ce mois', $month ?: '0')
                ->description($monthCount . ' paiement' . ($monthCount > 1 ? 's' : '') . ' confirmé' . ($monthCount > 1 ? 's' : ''))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
            Stat::make('En attente', (string) $pending)
                ->description($review ? $review . ' à vérifier par la Finance' : 'Revérifiés automatiquement toutes les 5 min')
                ->descriptionIcon($review ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-clock')
                ->color($review ? 'info' : 'warning'),
            Stat::make('Taux de réussite (7 j)', $attemptsWeek ? round($paidWeek * 100 / $attemptsWeek) . ' %' : '—')
                ->description($failedWeek . ' échec' . ($failedWeek > 1 ? 's' : '') . ' / expiration' . ($failedWeek > 1 ? 's' : '') . ' sur ' . $attemptsWeek . ' tentative' . ($attemptsWeek > 1 ? 's' : ''))
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('gray'),
        ];
    }

    /** Totaux par devise, ex. « 120 $ · 45 000 CDF ». */
    protected function totals($query): string
    {
        return $query->selectRaw('currency, SUM(amount) as total')->groupBy('currency')->pluck('total', 'currency')
            ->map(function ($total, $currency) {
                $total = (float) $total;
                $f = floor($total) == $total ? number_format($total, 0, ',', ' ') : number_format($total, 2, ',', ' ');

                return $currency === 'USD' ? $f . ' $' : $f . ' ' . $currency;
            })->implode(' · ');
    }
}

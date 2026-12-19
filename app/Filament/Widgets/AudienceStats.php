<?php

namespace App\Filament\Widgets;

use App\Support\AudienceReport;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/** Audience : visiteurs du jour, 7 jours, 30 jours et pages vues, avec tendance. */
class AudienceStats extends StatsOverviewWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | array | null $columns = ['md' => 2, 'xl' => 4];

    protected function getHeading(): ?string
    {
        return 'Audience du site';
    }

    protected function getDescription(): ?string
    {
        return 'Mesure interne, sans cookie : robots et administrateurs exclus. Un visiteur = un appareil distinct par jour.';
    }

    protected function getStats(): array
    {
        $daily = AudienceReport::daily(60)->values();
        $today = $daily->last();
        $yesterday = $daily[$daily->count() - 2];

        $w7 = AudienceReport::totals(7);
        $w7prev = AudienceReport::totals(7, 7);
        $w30 = AudienceReport::totals(30);
        $w30prev = AudienceReport::totals(30, 30);

        $last14 = $daily->slice(-14)->pluck('visitors')->all();
        $last30 = $daily->slice(-30);
        $perVisit = $w30['visitors'] ? number_format($w30['views'] / $w30['visitors'], 1, ',', ' ') : '0';

        return [
            $this->trend(Stat::make('Visiteurs aujourd\'hui', $this->n($today['visitors'])), $today['visitors'], $yesterday['visitors'], 'hier')
                ->chart($daily->slice(-7)->pluck('visitors')->all())
                ->icon('heroicon-o-user'),
            $this->trend(Stat::make('Visiteurs · 7 jours', $this->n($w7['visitors'])), $w7['visitors'], $w7prev['visitors'], '7 j précédents')
                ->chart($last14)
                ->icon('heroicon-o-users'),
            $this->trend(Stat::make('Visiteurs · 30 jours', $this->n($w30['visitors'])), $w30['visitors'], $w30prev['visitors'], '30 j précédents')
                ->chart($last30->pluck('visitors')->all())
                ->icon('heroicon-o-user-group'),
            $this->trend(Stat::make('Pages vues · 30 jours', $this->n($w30['views'])), $w30['views'], $w30prev['views'], '30 j précédents')
                ->chart($last30->pluck('views')->all())
                ->icon('heroicon-o-eye')
                ->description($perVisit . ' pages par visiteur · ' . $this->n(AudienceReport::lifetimeViews()) . ' depuis le début'),
        ];
    }

    protected function trend(Stat $stat, int $current, int $previous, string $versus): Stat
    {
        if ($previous === 0) {
            return $stat->description($current ? 'Nouveau : rien à comparer (' . $versus . ')' : 'Pas encore de visite')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary');
        }

        $delta = (int) round(($current - $previous) * 100 / $previous);

        return $stat
            ->description(($delta >= 0 ? '+' : '') . $delta . ' % vs ' . $versus)
            ->descriptionIcon($delta >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
            ->color($delta >= 0 ? 'success' : 'danger');
    }

    protected function n(int $value): string
    {
        return number_format($value, 0, ',', ' ');
    }
}

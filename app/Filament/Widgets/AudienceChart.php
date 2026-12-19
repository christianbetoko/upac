<?php

namespace App\Filament\Widgets;

use App\Support\AudienceReport;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

/** Courbe des visiteurs et des pages vues (7, 30 ou 90 jours). */
class AudienceChart extends ChartWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | string | array $columnSpan = ['md' => 2, 'xl' => 2];

    protected ?string $heading = 'Fréquentation';

    protected ?string $maxHeight = '300px';

    public ?string $filter = '30';

    protected function getFilters(): ?array
    {
        return ['7' => '7 derniers jours', '30' => '30 derniers jours', '90' => '90 derniers jours'];
    }

    public function getDescription(): ?string
    {
        return 'Visiteurs uniques et pages vues par jour.';
    }

    protected function getData(): array
    {
        $days = in_array($this->filter, ['7', '30', '90'], true) ? (int) $this->filter : 30;
        $series = AudienceReport::daily($days);

        return [
            'datasets' => [
                [
                    'label' => 'Visiteurs',
                    'data' => $series->pluck('visitors')->values()->all(),
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.18)',
                    'fill' => true,
                    'tension' => 0.35,
                    'pointRadius' => $days > 30 ? 0 : 3,
                    'pointBackgroundColor' => '#d97706',
                ],
                [
                    'label' => 'Pages vues',
                    'data' => $series->pluck('views')->values()->all(),
                    'borderColor' => '#1e3a8a',
                    'backgroundColor' => 'rgba(30, 58, 138, 0.06)',
                    'borderDash' => [6, 4],
                    'fill' => false,
                    'tension' => 0.35,
                    'pointRadius' => 0,
                ],
            ],
            'labels' => $series->keys()->map(fn ($d) => Carbon::parse($d)->locale('fr')->translatedFormat($days > 30 ? 'd/m' : 'D d'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'interaction' => ['intersect' => false, 'mode' => 'index'],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }
}

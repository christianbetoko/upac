<?php

namespace App\Filament\Widgets;

use App\Support\AudienceReport;
use Filament\Widgets\ChartWidget;

/** Navigateurs utilisés par les visiteurs (30 jours). */
class AudienceBrowsersChart extends ChartWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 7;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Navigateurs';

    protected ?string $maxHeight = '240px';

    public function getDescription(): ?string
    {
        return 'Visiteurs sur 30 jours.';
    }

    protected function getData(): array
    {
        $data = AudienceReport::breakdown('browser', 30, true, 6);

        return [
            'datasets' => [[
                'label' => 'Visiteurs',
                'data' => $data->values()->all(),
                'backgroundColor' => ['#f59e0b', '#1e3a8a', '#10b981', '#ec4899', '#8b5cf6', '#94a3b8'],
                'borderRadius' => 4,
            ]],
            'labels' => $data->keys()->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]], 'y' => ['grid' => ['display' => false]]],
        ];
    }
}

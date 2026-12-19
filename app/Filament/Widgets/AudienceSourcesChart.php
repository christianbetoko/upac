<?php

namespace App\Filament\Widgets;

use App\Support\Audience;
use App\Support\AudienceReport;
use Filament\Widgets\ChartWidget;

/** Sources de trafic : accès direct, moteurs de recherche, réseaux sociaux, autres sites (30 jours). */
class AudienceSourcesChart extends ChartWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Sources de trafic';

    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        $top = AudienceReport::breakdown('referrer_host', 30, false, 20)->except('direct')->keys()->first();

        return $top ? 'Premier site référent : ' . $top : 'Pages vues sur 30 jours, par origine.';
    }

    protected function getData(): array
    {
        $sources = AudienceReport::sources(30);

        return [
            'datasets' => [[
                'data' => $sources->values()->all(),
                'backgroundColor' => ['#94a3b8', '#f59e0b', '#ec4899', '#1e3a8a'],
                'borderWidth' => 0,
                'hoverOffset' => 8,
            ]],
            'labels' => collect(Audience::SOURCES)->only($sources->keys())->values()->all(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}

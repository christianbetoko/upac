<?php

namespace App\Filament\Widgets;

use App\Support\Audience;
use App\Support\AudienceReport;
use Filament\Widgets\ChartWidget;

/** Répartition des visiteurs par type d'appareil (30 jours). */
class AudienceDevicesChart extends ChartWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Appareils';

    protected ?string $maxHeight = '260px';

    public function getDescription(): ?string
    {
        $data = AudienceReport::breakdown('device', 30, true);
        $total = $data->sum();

        return $total ? round(($data['mobile'] ?? 0) * 100 / $total) . ' % des visiteurs sur mobile (30 j)' : 'Visiteurs sur 30 jours';
    }

    protected function getData(): array
    {
        $data = AudienceReport::breakdown('device', 30, true);

        return [
            'datasets' => [[
                'data' => collect(array_keys(Audience::DEVICES))->map(fn ($k) => $data[$k] ?? 0)->all(),
                'backgroundColor' => ['#1e3a8a', '#f59e0b', '#10b981'],
                'borderWidth' => 0,
                'hoverOffset' => 8,
            ]],
            'labels' => array_values(Audience::DEVICES),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '65%',
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
        ];
    }
}

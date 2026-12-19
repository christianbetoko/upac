<?php

namespace App\Filament\Widgets;

use App\Support\AudienceReport;
use Filament\Widgets\ChartWidget;

/** Heures d'affluence (heure de Kinshasa, 30 jours). */
class AudienceHoursChart extends ChartWidget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | string | array $columnSpan = ['md' => 2, 'xl' => 2];

    protected ?string $heading = 'Heures d\'affluence';

    protected ?string $maxHeight = '240px';

    public function getDescription(): ?string
    {
        $hours = AudienceReport::hours(30);

        return $hours->sum() ? 'Pic à ' . $hours->sort()->keys()->last() . ' h (heure de Kinshasa, 30 j).' : 'Pages vues par heure (heure de Kinshasa, 30 j).';
    }

    protected function getData(): array
    {
        $hours = AudienceReport::hours(30);
        $max = max(1, $hours->max());

        return [
            'datasets' => [[
                'label' => 'Pages vues',
                'data' => $hours->values()->all(),
                // Plus l'heure est chargée, plus l'ambre est intense.
                'backgroundColor' => $hours->map(fn ($n) => 'rgba(217, 119, 6, ' . round(0.25 + 0.75 * $n / $max, 2) . ')')->values()->all(),
                'borderRadius' => 4,
            ]],
            'labels' => $hours->keys()->map(fn ($h) => $h . 'h')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]], 'x' => ['grid' => ['display' => false]]],
        ];
    }
}

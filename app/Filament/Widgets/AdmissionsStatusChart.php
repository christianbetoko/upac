<?php

namespace App\Filament\Widgets;

use App\Models\Admission;
use Filament\Widgets\ChartWidget;

/** Dossiers d'admission par statut. */
class AdmissionsStatusChart extends ChartWidget
{
    /** Admissions : rôles qui consultent les dossiers (Admissions, Finance) et super-administrateurs. */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->canRead(\App\Models\Admission::class);
    }

    protected static ?int $sort = 12;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Admissions par statut';

    protected ?string $maxHeight = '260px';

    protected const STATUSES = [
        'pending' => ['En attente', '#f59e0b'],
        'approved' => ['Approuvés', '#10b981'],
        'rejected' => ['Rejetés', '#ef4444'],
    ];

    public function getDescription(): ?string
    {
        $paid = Admission::where('payment_status', 'paid')->count();
        $total = Admission::count();

        return $total ? $paid . ' dossier' . ($paid > 1 ? 's' : '') . ' sur ' . $total . ' avec frais payés' : 'Aucun dossier reçu pour l\'instant.';
    }

    protected function getData(): array
    {
        $counts = Admission::query()->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        return [
            'datasets' => [[
                'data' => collect(self::STATUSES)->keys()->map(fn ($k) => (int) ($counts[$k] ?? 0))->all(),
                'backgroundColor' => collect(self::STATUSES)->pluck(1)->all(),
                'borderWidth' => 0,
                'hoverOffset' => 8,
            ]],
            'labels' => collect(self::STATUSES)->pluck(0)->all(),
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

<?php

namespace App\Filament\Widgets;

use App\Models\Admission;
use App\Models\Department;
use Filament\Widgets\ChartWidget;

/** Dossiers d'admission par filière, empilés par statut. */
class AdmissionsByDepartmentChart extends ChartWidget
{
    /** Admissions : rôles qui consultent les dossiers (Admissions, Finance) et super-administrateurs. */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->canRead(\App\Models\Admission::class);
    }

    protected static ?int $sort = 13;

    protected static bool $isLazy = false;

    protected ?string $pollingInterval = null;

    protected int | string | array $columnSpan = ['md' => 2, 'xl' => 2];

    protected ?string $heading = 'Admissions par filière';

    protected ?string $maxHeight = '300px';

    public function getDescription(): ?string
    {
        return 'Les 10 filières les plus demandées, par statut du dossier.';
    }

    protected function getData(): array
    {
        $rows = Admission::query()
            ->selectRaw('department_id, status, COUNT(*) as n')
            ->groupBy('department_id', 'status')
            ->get();

        $top = $rows->groupBy('department_id')->map->sum('n')->sortDesc()->take(10);
        $names = Department::whereIn('id', $top->keys()->filter())->pluck('name', 'id');

        $series = fn (string $status) => $top->keys()->map(fn ($id) => (int) $rows->where('department_id', $id)->where('status', $status)->sum('n'))->all();

        return [
            'datasets' => [
                ['label' => 'En attente', 'data' => $series('pending'), 'backgroundColor' => '#f59e0b', 'borderRadius' => 4],
                ['label' => 'Approuvés', 'data' => $series('approved'), 'backgroundColor' => '#10b981', 'borderRadius' => 4],
                ['label' => 'Rejetés', 'data' => $series('rejected'), 'backgroundColor' => '#ef4444', 'borderRadius' => 4],
            ],
            'labels' => $top->keys()->map(fn ($id) => \Illuminate\Support\Str::limit($names[$id] ?? 'Sans filière', 28))->all(),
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
            'plugins' => ['legend' => ['position' => 'bottom']],
            'scales' => [
                'x' => ['stacked' => true, 'beginAtZero' => true, 'ticks' => ['precision' => 0]],
                'y' => ['stacked' => true, 'grid' => ['display' => false]],
            ],
        ];
    }
}

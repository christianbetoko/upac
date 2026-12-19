<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use App\Models\OrientationResult;
use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Str;

/** Quiz d'orientation : filières recommandées en premier choix sur 90 jours (résultats anonymes). */
class OrientationQuizChart extends ChartWidget
{
    /** Super-administrateur, Communication et Admissions. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('admissions'));
    }

    protected static ?int $sort = 8;

    protected static bool $isLazy = true;

    protected ?string $pollingInterval = null;

    protected int | string | array $columnSpan = ['md' => 2, 'xl' => 2];

    protected ?string $heading = 'Quiz d\'orientation';

    protected ?string $maxHeight = '300px';

    public function getDescription(): ?string
    {
        $since = now()->subDays(90);
        $total = OrientationResult::where('created_at', '>=', $since)->count();
        if ($total === 0) {
            return 'Aucun quiz terminé ces 90 derniers jours.';
        }
        $month = OrientationResult::where('created_at', '>=', now()->subDays(30))->count();
        $mailed = OrientationResult::where('created_at', '>=', $since)->whereNotNull('emailed_at')->count();
        $works = OrientationResult::where('created_at', '>=', $since)->where('works', true)->count();

        return sprintf(
            '%s quiz terminés en 90 jours (%s sur 30 jours) · %d %% ont demandé leur résultat par e-mail · %d %% travaillent. Filière arrivée en tête :',
            number_format($total, 0, ',', ' '), number_format($month, 0, ',', ' '),
            round(100 * $mailed / $total), round(100 * $works / $total)
        );
    }

    protected function getData(): array
    {
        $counts = OrientationResult::query()
            ->where('created_at', '>=', now()->subDays(90))
            ->selectRaw('top1, COUNT(*) as n')
            ->groupBy('top1')
            ->orderByDesc('n')
            ->pluck('n', 'top1');

        $names = Department::whereIn('slug', $counts->keys())->pluck('name', 'slug');

        return [
            'datasets' => [[
                'label' => 'Quiz',
                'data' => $counts->values()->map(fn ($n) => (int) $n)->all(),
                'backgroundColor' => '#FDC72F',
                'borderRadius' => 6,
            ]],
            'labels' => $counts->keys()->map(fn ($slug) => Str::limit($names[$slug] ?? $slug, 30))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['x' => ['ticks' => ['precision' => 0]]],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}

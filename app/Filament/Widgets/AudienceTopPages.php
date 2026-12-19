<?php

namespace App\Filament\Widgets;

use App\Models\SiteVisit;
use App\Support\Audience;
use Filament\Widgets\Widget;

/** Classement des pages les plus vues, avec barres proportionnelles. */
class AudienceTopPages extends Widget
{
    /** Audience du site : super-administrateurs, Communication et Médias. */
    public static function canView(): bool
    {
        $user = auth()->user();

        return $user && ($user->isAdmin() || $user->hasRole('communication') || $user->hasRole('medias'));
    }

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = ['md' => 2, 'xl' => 2];

    protected string $view = 'filament.widgets.audience-top-pages';

    public string $period = '30';

    protected function getViewData(): array
    {
        $days = in_array($this->period, ['1', '7', '30', '90'], true) ? (int) $this->period : 30;

        $rows = SiteVisit::query()
            ->where('visited_on', '>=', Audience::now()->subDays($days - 1)->toDateString())
            ->selectRaw('path, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(10)
            ->get()
            ->map(fn ($r) => [
                'path' => $r->path,
                'label' => Audience::pageLabel($r->path),
                'views' => (int) $r->views,
                'visitors' => (int) $r->visitors,
            ]);

        return [
            'rows' => $rows,
            'max' => max(1, (int) $rows->max('views')),
            'periods' => ['1' => 'Aujourd\'hui', '7' => '7 jours', '30' => '30 jours', '90' => '90 jours'],
        ];
    }
}

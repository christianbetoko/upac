<?php

namespace App\Console\Commands;

use App\Models\SiteVisit;
use App\Models\SiteVisitDay;
use App\Support\Audience;
use Illuminate\Console\Command;

/**
 * Agrège l'audience par jour (table site_visit_days, conservée) puis supprime
 * le détail des pages vues au-delà de la durée de conservation (90 jours par défaut).
 * Planifiée chaque nuit dans routes/console.php.
 */
class AggregateVisits extends Command
{
    protected $signature = 'visits:aggregate {--keep=90 : Jours de détail conservés} {--all : Recalculer tous les jours encore en détail}';

    protected $description = 'Agrège les visites du site par jour et purge le détail ancien';

    public function handle(): int
    {
        $today = Audience::today();
        $yesterday = Audience::now()->subDay()->toDateString();

        $known = $this->option('all') ? [] : SiteVisitDay::query()
            ->where('day', '<', $yesterday)
            ->pluck('day')->map(fn ($d) => $d->toDateString())->all();

        $days = SiteVisit::query()->where('visited_on', '<', $today)
            ->distinct()->orderBy('visited_on')->pluck('visited_on')
            ->map(fn ($d) => $d->toDateString())
            ->reject(fn ($d) => in_array($d, $known, true));

        foreach ($days as $day) {
            $this->aggregate($day);
        }

        $keep = max(7, (int) $this->option('keep'));
        $limit = Audience::now()->subDays($keep)->toDateString();
        $purged = SiteVisit::query()->where('visited_on', '<', $limit)->delete();

        $this->info($days->count() . ' jour(s) agrégé(s), ' . $purged . ' ligne(s) de détail supprimée(s).');

        return self::SUCCESS;
    }

    protected function aggregate(string $day): void
    {
        $base = fn () => SiteVisit::query()->whereDate('visited_on', $day);

        $count = fn (string $column, bool $distinct = false, int $limit = 50) => $base()
            ->selectRaw("COALESCE({$column}, 'direct') as k, " . ($distinct ? 'COUNT(DISTINCT visitor)' : 'COUNT(*)') . ' as n')
            ->groupBy('k')->orderByDesc('n')->limit($limit)
            ->pluck('n', 'k')->map(fn ($n) => (int) $n)->all();

        SiteVisitDay::query()->updateOrCreate(['day' => $day], [
            'page_views' => $base()->count(),
            'visitors' => $base()->distinct()->count('visitor'),
            'top_pages' => $count('path'),
            'sources' => $count('referrer_host'),
            'devices' => $count('device', true),
            'browsers' => $count('browser', true),
        ]);
    }
}

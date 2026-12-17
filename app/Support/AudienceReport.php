<?php

namespace App\Support;

use App\Models\SiteVisit;
use App\Models\SiteVisitDay;
use Illuminate\Support\Collection;

/**
 * Lectures de l'audience pour les widgets du tableau de bord.
 * Combine le détail récent (site_visits, 90 jours) et les agrégats (site_visit_days).
 * Les résultats sont mémorisés le temps de la requête : plusieurs widgets partagent les mêmes chiffres.
 */
class AudienceReport
{
    protected static array $memo = [];

    protected static function remember(string $key, callable $callback): mixed
    {
        return static::$memo[$key] ??= $callback();
    }

    public static function flush(): void
    {
        static::$memo = [];
    }

    /**
     * Série quotidienne sur N jours (aujourd'hui inclus) : [jour => ['views' => x, 'visitors' => y]].
     * Les jours absents du détail (au-delà de 90 jours) sont lus dans les agrégats.
     */
    public static function daily(int $days): Collection
    {
        return static::remember("daily.$days", function () use ($days) {
            $from = Audience::now()->subDays($days - 1)->toDateString();

            $detail = SiteVisit::query()
                ->where('visited_on', '>=', $from)
                ->selectRaw('visited_on as d, COUNT(*) as views, COUNT(DISTINCT visitor) as visitors')
                ->groupBy('visited_on')
                ->get()
                ->mapWithKeys(fn ($r) => [substr((string) $r->getRawOriginal('d'), 0, 10) => ['views' => (int) $r->views, 'visitors' => (int) $r->visitors]]);

            $aggregates = SiteVisitDay::query()->where('day', '>=', $from)->get()
                ->mapWithKeys(fn ($r) => [$r->day->toDateString() => ['views' => $r->page_views, 'visitors' => $r->visitors]]);

            return collect(range($days - 1, 0))->mapWithKeys(function ($ago) use ($detail, $aggregates) {
                $day = Audience::now()->subDays($ago)->toDateString();

                return [$day => $detail[$day] ?? $aggregates[$day] ?? ['views' => 0, 'visitors' => 0]];
            });
        });
    }

    /** Totaux sur une fenêtre glissante de N jours, éventuellement décalée (pour comparer). */
    public static function totals(int $days, int $offset = 0): array
    {
        $series = static::daily($days * 2)->values()->slice($days - $offset, $days);

        return ['views' => $series->sum('views'), 'visitors' => $series->sum('visitors')];
    }

    /** Agrégat de N jours issu du détail : COUNT par colonne. */
    public static function breakdown(string $column, int $days = 30, bool $distinctVisitors = false, int $limit = 10): Collection
    {
        return static::remember("breakdown.$column.$days.$distinctVisitors.$limit", function () use ($column, $days, $distinctVisitors, $limit) {
            return SiteVisit::query()
                ->where('visited_on', '>=', Audience::now()->subDays($days - 1)->toDateString())
                ->selectRaw("COALESCE({$column}, 'direct') as k, " . ($distinctVisitors ? 'COUNT(DISTINCT visitor)' : 'COUNT(*)') . ' as n')
                ->groupBy('k')
                ->orderByDesc('n')
                ->limit($limit)
                ->pluck('n', 'k')
                ->map(fn ($n) => (int) $n);
        });
    }

    /** Sources regroupées par famille (direct, moteurs, réseaux, autres sites). */
    public static function sources(int $days = 30): Collection
    {
        return static::remember("sources.$days", function () use ($days) {
            $families = collect(Audience::SOURCES)->map(fn () => 0);

            static::breakdown('referrer_host', $days, false, 500)
                ->each(function ($n, $host) use (&$families) {
                    $families[Audience::sourceOf($host)] += $n;
                });

            return $families;
        });
    }

    /** Pages vues par heure de la journée (0-23). */
    public static function hours(int $days = 30): Collection
    {
        return static::remember("hours.$days", function () use ($days) {
            $counts = SiteVisit::query()
                ->where('visited_on', '>=', Audience::now()->subDays($days - 1)->toDateString())
                ->selectRaw('hour, COUNT(*) as n')
                ->groupBy('hour')
                ->pluck('n', 'hour');

            return collect(range(0, 23))->mapWithKeys(fn ($h) => [$h => (int) ($counts[$h] ?? 0)]);
        });
    }

    /** Total historique depuis le début de la mesure (agrégats + détail non agrégé). */
    public static function lifetimeViews(): int
    {
        return static::remember('lifetime', function () {
            $lastAggregated = SiteVisitDay::query()->max('day');
            $aggregated = (int) SiteVisitDay::query()->sum('page_views');

            $detail = SiteVisit::query()
                ->when($lastAggregated, fn ($q) => $q->where('visited_on', '>', substr((string) $lastAggregated, 0, 10)))
                ->count();

            return $aggregated + $detail;
        });
    }
}

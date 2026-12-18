<?php

namespace App\Support;

use App\Models\Communique;
use App\Models\Department;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\MediaAlbum;
use App\Models\MediaVideo;
use App\Models\Page;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\Publication;
use Illuminate\Support\Collection;

/**
 * Inventaire des pages publiques du site, utilisé par le plan du site (/plan-du-site)
 * et par le sitemap des moteurs de recherche (/sitemap.xml).
 */
class SiteMap
{
    /** Pages fixes : [libellé, route, priorité]. */
    public static function fixed(): array
    {
        return [
            ['Accueil', route('home'), '1.0'],
            ['Admission', route('admission'), '0.9'],
            ['Actualités', route('blog'), '0.8'],
            ['Communiqués officiels', route('communiques'), '0.7'],
            ['Agenda & événements', route('events'), '0.8'],
            ['Foire aux questions', route('faq'), '0.6'],
            ['Quiz d\'orientation', route('orientation'), '0.7'],
            ['Carrières : stages et emplois', route('careers'), '0.6'],
            ['Plan d\'accès et visite du campus', route('access'), '0.5'],
            ['Vérifier un diplôme', route('verification'), '0.4'],
            ['Contact', route('contact'), '0.6'],
            ['Galerie photos', route('media.photos'), '0.6'],
            ['Galerie vidéos', route('media.videos'), '0.6'],
            ['Ressources de marque', route('media.brand'), '0.4'],
            ['Publications & revues', route('media.publications'), '0.6'],
            ['Podcasts & interviews', route('media.podcasts'), '0.6'],
            ['Plan du site', route('sitemap'), '0.2'],
        ];
    }

    /** Sections du plan du site lisible. */
    public static function sections(): Collection
    {
        $sections = collect();

        // Pages de l'université, par rubrique
        $pages = Page::active()->orderBy('sort')->orderBy('title')->get(['title', 'slug', 'menu_group']);
        foreach (Page::GROUPS as $group => $label) {
            $items = $pages->where('menu_group', $group);
            if ($items->isEmpty() || $group === 'autre') {
                continue;
            }
            $sections->push([
                'title' => $label,
                'icon' => match ($group) {
                    'universite' => 'ri-government-line', 'gouvernance' => 'ri-shield-star-line', 'organisation' => 'ri-organization-chart',
                    'campus' => 'ri-building-4-line', 'formations' => 'ri-graduation-cap-line', 'mediatheque' => 'ri-film-line', default => 'ri-file-list-3-line',
                },
                'links' => $items->map(fn ($p) => ['label' => $p->title, 'url' => route('page', $p->slug)])->values()->all(),
            ]);
        }

        // Formations : filières par faculté
        $departments = Department::active()->orderBy('name')->get(['name', 'slug', 'faculty_id']);
        if ($departments->isNotEmpty()) {
            $faculties = Faculty::whereIn('id', $departments->pluck('faculty_id')->filter())->orderBy('name')->pluck('name', 'id');
            $sections->push([
                'title' => 'Formations',
                'icon' => 'ri-book-open-line',
                'groups' => $departments->groupBy(fn ($d) => $faculties[$d->faculty_id] ?? 'Autres filières')
                    ->sortKeys()
                    ->map(fn ($items) => $items->map(fn ($d) => ['label' => $d->name, 'url' => route('filiere', $d->slug)])->values()->all())
                    ->all(),
            ]);
        }

        $sections->push([
            'title' => 'Actualités',
            'icon' => 'ri-newspaper-line',
            'links' => [
                ['label' => 'À la une', 'url' => route('blog')],
                ['label' => 'Communiqués officiels', 'url' => route('communiques')],
                ['label' => 'Agenda & événements', 'url' => route('events')],
            ],
            'recent' => Post::published()->with('subCategory:id,slug')->latest('published_at')->limit(6)->get()
                ->filter(fn ($p) => $p->subCategory)
                ->map(fn ($p) => ['label' => $p->title, 'url' => route('single-post', ['subCategory' => $p->subCategory->slug, 'slug' => $p->slug])])
                ->values()->all(),
        ]);

        $sections->push([
            'title' => 'Médias',
            'icon' => 'ri-gallery-line',
            'links' => [
                ['label' => 'Galerie photos', 'url' => route('media.photos')],
                ['label' => 'Galerie vidéos', 'url' => route('media.videos')],
                ['label' => 'Ressources de marque', 'url' => route('media.brand')],
                ['label' => 'Publications & revues', 'url' => route('media.publications')],
                ['label' => 'Podcasts & interviews', 'url' => route('media.podcasts')],
            ],
        ]);

        $sections->push([
            'title' => 'Services',
            'icon' => 'ri-customer-service-2-line',
            'links' => [
                ['label' => 'Admission en ligne', 'url' => route('admission')],
                ['label' => 'Foire aux questions', 'url' => route('faq')],
                ['label' => 'Quelle filière pour moi ?', 'url' => route('orientation')],
                ['label' => 'Carrières : stages et emplois', 'url' => route('careers')],
                ['label' => 'Plan d\'accès et visite', 'url' => route('access')],
                ['label' => 'Vérifier un diplôme', 'url' => route('verification')],
                ['label' => 'Contact', 'url' => route('contact')],
            ],
        ]);

        $legal = $pages->where('menu_group', 'autre');
        $sections->push([
            'title' => 'Informations légales',
            'icon' => 'ri-scales-3-line',
            'links' => $legal->map(fn ($p) => ['label' => $p->title, 'url' => route('page', $p->slug)])->values()
                ->push(['label' => 'Plan du site (XML)', 'url' => route('sitemap.xml')])->all(),
        ]);

        return $sections;
    }

    /** Toutes les URL pour le sitemap XML : [loc, lastmod|null, priority]. */
    public static function urls(): Collection
    {
        $urls = collect(static::fixed())->map(fn ($f) => [$f[1], null, $f[2]]);

        $add = function ($items, callable $loc, string $priority, string $date = 'updated_at') use ($urls) {
            foreach ($items as $item) {
                $urls->push([$loc($item), optional($item->{$date} ?? $item->updated_at)->toAtomString(), $priority]);
            }
        };

        $add(Page::active()->get(['slug', 'updated_at']), fn ($p) => route('page', $p->slug), '0.7');
        $add(Department::active()->get(['slug', 'updated_at']), fn ($d) => route('filiere', $d->slug), '0.8');
        $add(Post::published()->with('subCategory:id,slug')->get()->filter(fn ($p) => $p->subCategory),
            fn ($p) => route('single-post', ['subCategory' => $p->subCategory->slug, 'slug' => $p->slug]), '0.6');
        $add(Event::published()->get(['slug', 'updated_at']), fn ($e) => route('event-details', $e->slug), '0.6');
        $add(Communique::published()->get(['slug', 'updated_at']), fn ($c) => route('communique-details', $c->slug), '0.5');
        $add(MediaAlbum::published()->whereHas('photos')->get(['slug', 'updated_at']), fn ($a) => route('media.album', $a->slug), '0.5');
        $add(Publication::published()->get(['slug', 'updated_at']), fn ($p) => route('media.publication', $p->slug), '0.6');
        $add(\App\Models\JobOffer::published()->open()->get(['slug', 'updated_at']), fn ($j) => route('careers.show', $j->slug), '0.5');
        $add(Podcast::published()->get(['slug', 'updated_at']), fn ($p) => route('media.podcast', $p->slug), '0.5');

        return $urls->unique(0)->values();
    }
}

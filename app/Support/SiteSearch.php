<?php

namespace App\Support;

use App\Models\Communique;
use App\Models\Department;
use App\Models\Event;
use App\Models\Faq;
use App\Models\JobOffer;
use App\Models\MediaAlbum;
use App\Models\MediaVideo;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Podcast;
use App\Models\Post;
use App\Models\Program;
use App\Models\Publication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Recherche dans tout le site public (contenus publiés uniquement).
 * Résultat : groupes [label, icon, items[title, url, excerpt, meta]], mis en cache 10 minutes par requête et par langue.
 */
class SiteSearch
{
    public const PER_GROUP = 5;

    public static function run(string $query): array
    {
        $query = trim(preg_replace('/\s+/', ' ', strip_tags($query)));
        if (mb_strlen($query) < 2) {
            return [];
        }
        $query = mb_substr($query, 0, 80);
        $locale = Locale::current();

        return Cache::remember('site-search:' . $locale . ':' . md5(mb_strtolower($query)), 600, function () use ($query) {
            $terms = static::terms($query);
            $groups = [];
            $seen = [];
            foreach (static::sources() as $source) {
                try {
                    $items = $source['find']($terms, $query);
                } catch (\Throwable $e) {
                    report($e);
                    $items = [];
                }
                // Un même lien n'apparaît qu'une fois (dans le premier groupe qui le trouve)
                $items = array_values(array_filter($items, function ($i) use (&$seen) {
                    $key = strtok($i['url'], '#');
                    if (isset($seen[$key]) && ! str_contains($i['url'], '#')) {
                        return false;
                    }
                    $seen[$key] = true;

                    return true;
                }));
                if ($items) {
                    $groups[] = ['label' => __($source['label']), 'icon' => $source['icon'], 'items' => array_slice($items, 0, static::PER_GROUP)];
                }
            }

            return $groups;
        });
    }

    /** Mots de 2 lettres ou plus (les petits mots vides sont ignorés). */
    public static function terms(string $query): array
    {
        $stop = ['de', 'du', 'des', 'la', 'le', 'les', 'un', 'une', 'et', 'en', 'au', 'aux', 'à', 'a', 'l', 'd', 'the', 'of', 'and', 'to', 'in'];
        $words = preg_split("/[\s'’,;:!?.()\/-]+/u", mb_strtolower($query), -1, PREG_SPLIT_NO_EMPTY);
        $words = array_values(array_filter($words, fn ($w) => mb_strlen($w) >= 2 && ! in_array($w, $stop, true)));

        return array_slice($words ?: [mb_strtolower($query)], 0, 6);
    }

    /** Chaque mot doit apparaître dans au moins une des colonnes. */
    protected static function match(Builder $q, array $columns, array $terms): Builder
    {
        foreach ($terms as $term) {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $q->where(function (Builder $w) use ($columns, $like) {
                foreach ($columns as $col) {
                    $w->orWhere($col, 'like', $like);
                }
            });
        }

        return $q;
    }

    /** Les titres qui contiennent la recherche passent devant. */
    protected static function rank(iterable $rows, string $query, callable $title): array
    {
        $q = mb_strtolower($query);
        $list = collect($rows)->map(fn ($r) => [$r, str_contains(mb_strtolower((string) $title($r)), $q) ? 0 : 1])->sortBy(1)->pluck(0);

        return $list->all();
    }

    public static function excerpt(?string $text, array $terms, int $length = 150): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($plain === '') {
            return '';
        }
        $pos = null;
        foreach ($terms as $t) {
            $p = mb_stripos($plain, $t);
            if ($p !== false && ($pos === null || $p < $pos)) {
                $pos = $p;
            }
        }
        $start = max(0, ($pos ?? 0) - 40);
        $snippet = mb_substr($plain, $start, $length);

        return ($start > 0 ? '…' : '') . $snippet . (mb_strlen($plain) > $start + $length ? '…' : '');
    }

    protected static function item(string $title, ?string $url, string $excerpt = '', ?string $meta = null): ?array
    {
        return $url ? ['title' => Str::limit(trim($title), 110), 'url' => $url, 'excerpt' => $excerpt, 'meta' => $meta] : null;
    }

    protected static function sources(): array
    {
        $date = fn ($d) => $d ? \Illuminate\Support\Carbon::parse($d)->translatedFormat('j M Y') : null;

        return [
            [
                'label' => 'Accès rapide', 'icon' => 'ri-compass-3-line',
                'find' => function ($terms) {
                    $links = [];
                    $walk = function ($nodes, $parent = null) use (&$walk, &$links) {
                        foreach ($nodes as $n) {
                            if (! empty($n['url']) && ! str_starts_with((string) $n['url'], 'javascript')) {
                                $links[] = ['label' => $n['label'], 'url' => str_starts_with($n['url'], '/') ? url($n['url']) : $n['url'], 'parent' => $parent];
                            }
                            if (! empty($n['children'])) {
                                $walk($n['children'], $n['label']);
                            }
                        }
                    };
                    $walk(MenuItem::tree());
                    $extra = [
                        [__('Admission'), route('admission'), 'inscription inscrire candidature postuler dossier admission enrol apply'],
                        [__('Foire aux questions'), route('faq'), 'faq questions aide help'],
                        [__('Contact'), route('contact'), 'contact adresse téléphone email écrire contact'],
                        [__('Quelle filière est faite pour moi ?'), route('orientation'), 'orientation quiz choisir filière test'],
                        [__('Carrières : stages et emplois'), route('careers'), 'emploi stage job travail recrutement offre careers'],
                        [__('Plan d\'accès'), route('access'), 'plan accès carte itinéraire campus localisation map'],
                        [__('Vérifier un diplôme'), route('verification'), 'vérification diplôme authenticité certificat verify'],
                        [__('Communiqués'), route('communiques'), 'communiqués annonces avis'],
                        [__('Événements'), route('events'), 'événements agenda conférences events'],
                        [__('Photos'), route('media.photos'), 'photos galerie albums images'],
                        [__('Vidéos'), route('media.videos'), 'vidéos youtube films'],
                        [__('Podcasts'), route('media.podcasts'), 'podcasts audio émissions'],
                        [__('Revues et publications'), route('media.publications'), 'revues publications recherche articles journal'],
                    ];
                    foreach ($extra as [$label, $url, $keywords]) {
                        $links[] = ['label' => $label, 'url' => $url, 'parent' => null, 'keywords' => $keywords];
                    }
                    $seen = [];
                    $out = [];
                    foreach ($links as $l) {
                        $hay = mb_strtolower($l['label'] . ' ' . $l['parent'] . ' ' . ($l['keywords'] ?? ''));
                        if (isset($seen[$l['url']]) || collect($terms)->contains(fn ($t) => ! str_contains(Str::ascii($hay), Str::ascii($t)))) {
                            continue;
                        }
                        $seen[$l['url']] = true;
                        $out[] = static::item($l['label'], $l['url'], '', $l['parent']);
                    }

                    return array_values(array_filter($out));
                },
            ],
            [
                'label' => 'Formations', 'icon' => 'ri-graduation-cap-line',
                'find' => function ($terms, $query) {
                    $out = [];
                    $deps = static::match(Department::active(), ['name', 'tagline', 'description', 'content', 'translations'], $terms)->limit(5)->get();
                    foreach (static::rank($deps, $query, fn ($d) => $d->tr('name')) as $d) {
                        $out[] = static::item($d->tr('name'), route('filiere', $d->slug), static::excerpt($d->tr('tagline') ?: $d->tr('description'), $terms), __('Filière'));
                    }
                    $progs = static::match(Program::active()->with('department'), ['name', 'mention', 'summary', 'description', 'translations'], $terms)->limit(5)->get();
                    foreach (static::rank($progs, $query, fn ($p) => $p->tr('name')) as $p) {
                        if ($p->department) {
                            $out[] = static::item($p->tr('name'), route('filiere', $p->department->slug) . '#parcours', static::excerpt($p->tr('summary') ?: $p->tr('description'), $terms), trim(($p->degree ? $p->degree . ' · ' : '') . $p->department->tr('name')));
                        }
                    }

                    return array_values(array_filter($out));
                },
            ],
            [
                'label' => 'L\'université', 'icon' => 'ri-building-4-line',
                'find' => function ($terms, $query) {
                    $pages = static::match(Page::active(), ['title', 'subtitle', 'sections', 'meta_description', 'translations'], $terms)->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($p) => static::item($p->tr('title'), route('page', $p->slug), static::excerpt($p->tr('subtitle') ?: $p->meta_description, $terms)), static::rank($pages, $query, fn ($p) => $p->tr('title')))));
                },
            ],
            [
                'label' => 'Actualités', 'icon' => 'ri-newspaper-line',
                'find' => function ($terms, $query) use ($date) {
                    $rows = static::match(Post::published()->with('subCategory'), ['title', 'content'], $terms)->latest('published_at')->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($p) => $p->subCategory ? static::item($p->title, route('single-post', ['subCategory' => $p->subCategory->slug, 'slug' => $p->slug]), static::excerpt($p->content, $terms), $date($p->published_at)) : null, static::rank($rows, $query, fn ($p) => $p->title))));
                },
            ],
            [
                'label' => 'Communiqués', 'icon' => 'ri-megaphone-line',
                'find' => function ($terms, $query) use ($date) {
                    $rows = static::match(Communique::published(), ['title', 'reference', 'summary', 'content'], $terms)->latest('published_at')->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($c) => static::item($c->title, route('communique-details', $c->slug), static::excerpt($c->summary ?: $c->content, $terms), $date($c->published_at)), static::rank($rows, $query, fn ($c) => $c->title))));
                },
            ],
            [
                'label' => 'Événements', 'icon' => 'ri-calendar-event-line',
                'find' => function ($terms, $query) use ($date) {
                    $rows = static::match(Event::published(), ['title', 'description', 'location'], $terms)->latest('event_date')->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($e) => static::item($e->title, route('event-details', $e->slug), static::excerpt($e->description, $terms), $date($e->event_date)), static::rank($rows, $query, fn ($e) => $e->title))));
                },
            ],
            [
                'label' => 'Revues et publications', 'icon' => 'ri-book-2-line',
                'find' => function ($terms, $query) use ($date) {
                    $rows = static::match(Publication::published(), ['title', 'description', 'author', 'journal', 'keywords'], $terms)->latest('published_at')->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($p) => static::item($p->title, route('media.publication', $p->slug), static::excerpt($p->description, $terms), $p->author ?: $date($p->published_at)), static::rank($rows, $query, fn ($p) => $p->title))));
                },
            ],
            [
                'label' => 'Photos, vidéos et podcasts', 'icon' => 'ri-play-circle-line',
                'find' => function ($terms, $query) {
                    $out = [];
                    foreach (static::match(MediaAlbum::published(), ['title', 'description', 'location'], $terms)->latest('published_at')->limit(4)->get() as $a) {
                        $out[] = static::item($a->title, route('media.album', $a->slug), static::excerpt($a->description, $terms), __('Album photo'));
                    }
                    foreach (static::match(MediaVideo::published(), ['title', 'description'], $terms)->latest('published_at')->limit(4)->get() as $v) {
                        $out[] = static::item($v->title, route('media.videos') . '?video=' . urlencode($v->slug), static::excerpt($v->description, $terms), __('Vidéo'));
                    }
                    foreach (static::match(Podcast::published(), ['title', 'summary', 'guest_name', 'content'], $terms)->latest('published_at')->limit(4)->get() as $p) {
                        $out[] = static::item($p->title, route('media.podcast', $p->slug), static::excerpt($p->summary ?: $p->content, $terms), __('Podcast'));
                    }

                    return static::rank(array_values(array_filter($out)), $query, fn ($i) => $i['title']);
                },
            ],
            [
                'label' => 'Questions fréquentes', 'icon' => 'ri-question-answer-line',
                'find' => function ($terms, $query) {
                    $rows = static::match(Faq::where('status', true), ['question', 'answer', 'translations'], $terms)->limit(8)->get();

                    return array_values(array_filter(array_map(fn ($f) => static::item($f->tr('question'), route('faq') . '#question-' . $f->id, static::excerpt($f->tr('answer'), $terms)), static::rank($rows, $query, fn ($f) => $f->tr('question')))));
                },
            ],
            [
                'label' => 'Carrières', 'icon' => 'ri-briefcase-4-line',
                'find' => function ($terms, $query) {
                    $rows = static::match(JobOffer::published(), ['title', 'organization', 'location', 'summary', 'description', 'translations'], $terms)->latest('published_at')->limit(6)->get();

                    return array_values(array_filter(array_map(fn ($j) => static::item($j->tr('title'), route('careers.show', $j->slug), static::excerpt($j->tr('summary') ?: $j->tr('description'), $terms), $j->organization), static::rank($rows, $query, fn ($j) => $j->tr('title')))));
                },
            ],
        ];
    }
}

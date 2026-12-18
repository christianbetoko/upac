<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/**
 * Élément du menu principal du site (3 niveaux au plus) :
 *  1. rubrique du menu (lien simple, menu déroulant ou méga-menu) ;
 *  2. colonne du méga-menu, ou lien d'un menu déroulant ;
 *  3. lien d'une colonne.
 * Un lien vers une page du site non publiée est masqué automatiquement : pas de lien mort.
 */
class MenuItem extends Model
{
    use \App\Models\Concerns\HasTranslations;

    public const TYPES = [
        'page' => 'Page du site (rubrique « Pages du site »)',
        'route' => 'Page fixe du site (actualités, contact, galeries…)',
        'url' => 'Adresse web (lien externe ou personnalisé)',
        'departments' => 'Liste automatique des filières',
        'none' => 'Aucun lien (titre de colonne ou menu déroulant)',
    ];

    /** Pages fixes proposées : nom de route => [libellé, routes qui rendent le lien « actif »]. */
    public const ROUTES = [
        'home' => ['Accueil', ['home']],
        'admission' => ['Admission (formulaire)', ['admission']],
        'blog' => ['Actualités (toutes les infos)', ['blog', 'single-post']],
        'communiques' => ['Communiqués officiels', ['communiques', 'communique-details']],
        'events' => ['Agenda & événements', ['events', 'event-details']],
        'faq' => ['Questions fréquentes (FAQ)', ['faq']],
        'contact' => ['Contact', ['contact']],
        'media.photos' => ['Galerie photos', ['media.photos', 'media.album']],
        'media.videos' => ['Galerie vidéos', ['media.videos']],
        'media.brand' => ['Ressources de marque', ['media.brand']],
        'media.publications' => ['Publications & revues', ['media.publications', 'media.publication']],
        'media.podcasts' => ['Podcasts & interviews', ['media.podcasts', 'media.podcast']],
        'sitemap' => ['Plan du site', ['sitemap']],
        'orientation' => ['Quiz d\'orientation', ['orientation']],
        'careers' => ['Carrières : stages et emplois', ['careers', 'careers.show']],
        'access' => ['Plan d\'accès et visite du campus', ['access']],
        'verification' => ['Vérifier un diplôme', ['verification', 'verification.show']],
        'ent' => ['Espace étudiant (ENT)', []],
    ];

    public const PROMO_STYLES = [
        'photo' => 'Photo en fond',
        'tech' => 'Dégradé « technologie »',
    ];

    protected $fillable = [
        'parent_id', 'label', 'type', 'page_slug', 'route', 'url', 'icon',
        'new_tab', 'is_active', 'sort', 'promo',
    ];

    protected $casts = [
        'new_tab' => 'boolean',
        'is_active' => 'boolean',
        'promo' => 'array',
    ];

    protected static array $memo = [];

    protected static function booted(): void
    {
        static::creating(function (MenuItem $item) {
            if ($item->sort === null) {
                $item->sort = (int) static::where('parent_id', $item->parent_id)->max('sort') + 1;
            }
        });
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort');
    }

    public function scopeRoots(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    /** Niveau dans le menu : 1 = rubrique, 2 = colonne ou lien, 3 = lien d'une colonne. */
    public function depth(): int
    {
        $depth = 1;
        $parent = $this->parent;
        while ($parent && $depth < 5) {
            $depth++;
            $parent = $parent->parent;
        }

        return $depth;
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'page' => 'Page : ' . (Page::where('slug', $this->page_slug)->value('title') ?? $this->page_slug . ' (à créer)'),
            'route' => self::ROUTES[$this->route][0] ?? (string) $this->route,
            'url' => (string) $this->url,
            'departments' => 'Filières (automatique)',
            default => 'Aucun lien',
        };
    }

    public static function flush(): void
    {
        static::$memo = [];
        foreach (array_keys(\App\Support\Locale::SUPPORTED) as $locale) {
            Cache::forget('site-menu.' . $locale);
        }
    }

    /**
     * Menu prêt à afficher, mis en cache (vidé quand un élément du menu, une page ou une filière change).
     * Chaque lien : label, url, icon, new_tab, match (routes / page qui le rendent actif), children.
     */
    public static function tree(): array
    {
        $locale = \App\Support\Locale::current();
        if (isset(static::$memo[$locale])) {
            return static::$memo[$locale];
        }

        try {
            if (! Schema::hasTable('menu_items')) {
                return static::$memo[$locale] = [];
            }

            // Un menu par langue : libellés et adresses (/en/…) diffèrent
            return static::$memo[$locale] = Cache::rememberForever('site-menu.' . $locale, fn () => static::build());
        } catch (\Throwable $e) {
            report($e);

            return static::$memo[$locale] = [];
        }
    }

    protected static function build(): array
    {
        $items = static::where('is_active', true)->orderBy('sort')->orderBy('id')->get()->groupBy(fn ($i) => (int) $i->parent_id);
        $published = Page::active()->pluck('slug')->flip()->all();
        $departments = null;

        $resolve = function (MenuItem $item, int $depth) use (&$resolve, $items, $published, &$departments): array {
            // La liste des filières se déploie en autant de liens
            if ($item->type === 'departments') {
                $departments ??= Department::where('status', true)->orderBy('sort')->orderBy('name')->get(['name', 'slug', 'translations']);

                return $departments->map(fn ($d) => [
                    'label' => $d->tr('name'), 'url' => route('filiere', $d->slug, false), 'icon' => null, 'new_tab' => false,
                    'match' => ['routes' => ['filiere'], 'slug' => $d->slug], 'children' => [],
                ])->all();
            }

            $url = match ($item->type) {
                // Chemins relatifs : le cache ne doit jamais retenir le domaine de la requête qui l'a construit
                'page' => isset($published[$item->page_slug]) ? route('page', $item->page_slug, false) : null,
                'route' => $item->route === 'ent'
                    ? (config('app.ent_url') ?: null)
                    : ($item->route && Route::has($item->route) ? route($item->route, [], false) : null),
                'url' => $item->url ?: null,
                default => null,
            };
            $match = match ($item->type) {
                'page' => ['routes' => ['page'], 'slug' => $item->page_slug],
                'route' => ['routes' => self::ROUTES[$item->route][1] ?? [$item->route], 'slug' => null],
                default => ['routes' => [], 'slug' => null],
            };

            $children = [];
            if ($depth < 3) {
                foreach ($items->get($item->id, collect()) as $child) {
                    foreach ($resolve($child, $depth + 1) as $node) {
                        $children[] = $node;
                    }
                }
            }

            // Lien vers une page non publiée, ou rubrique / colonne restée vide : on n'affiche rien
            if ($url === null && $children === []) {
                return [];
            }

            $node = [
                'label' => $item->tr('label'), 'url' => $url, 'icon' => $item->icon ?: null, 'new_tab' => $item->new_tab,
                'match' => $match, 'children' => $children,
            ];
            if ($depth === 1 && ! empty($item->promo['title']) && ! empty($item->promo['url'])) {
                $node['promo'] = array_merge($item->promo, array_filter((array) data_get($item->translations, \App\Support\Locale::current() . '.promo', [])));
            }

            return [$node];
        };

        $tree = [];
        foreach ($items->get(0, collect()) as $root) {
            foreach ($resolve($root, 1) as $node) {
                $tree[] = $node;
            }
        }

        return $tree;
    }

    /** Le lien (ou l'un de ses sous-liens) correspond-il à la page affichée ? */
    public static function isActive(array $node): bool
    {
        $routes = $node['match']['routes'] ?? [];
        if ($routes && request()->routeIs(...$routes)) {
            $slug = $node['match']['slug'] ?? null;
            if ($slug === null || request()->route('slug') === $slug) {
                return true;
            }
        }
        foreach ($node['children'] ?? [] as $child) {
            if (static::isActive($child)) {
                return true;
            }
        }

        return false;
    }

    /** Texte de l'encart : {annee} devient l'année académique en cours (ex. 2026-2027). */
    public static function promoText(?string $text): string
    {
        $year = now()->month >= 7 ? now()->year : now()->year - 1;

        return str_replace('{annee}', $year . '-' . ($year + 1), (string) $text);
    }
}

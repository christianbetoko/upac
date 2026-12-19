<?php

namespace App\Support;

use App\Models\HomeSetting;
use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;

/**
 * Contenu de la page d'accueil : valeurs du backoffice (HomeSetting), sinon textes par défaut.
 *
 * Version anglaise : texte anglais saisi dans le backoffice, sinon traduction existante du texte par défaut,
 * sinon le texte français. Dans les titres, *mot* est mis en valeur (italique jaune).
 * {année} est remplacé par l'année académique (ex. 2026-2027).
 */
class HomeContent
{
    /** Sections affichables sous le diaporama, dans l'ordre par défaut. */
    public const SECTIONS = [
        'quick' => 'Accès rapides',
        'marquee' => 'Bandeau défilant',
        'intro' => 'L\'UPAC en bref',
        'stats' => 'Chiffres clés',
        'formations' => 'Formations',
        'why' => 'Pourquoi l\'UPAC ?',
        'leaders' => 'Le mot de la gouvernance',
        'news' => 'Actualités & communiqués',
        'events' => 'Événements',
        'campus' => 'Vie au campus',
        'alumni' => 'Alumni',
        'cta' => 'Appel à l\'inscription',
    ];

    /** Voile sur les photos du diaporama : opacité appliquée au dégradé. */
    public const SHADES = ['light' => 0.6, 'medium' => 0.8, 'strong' => 1.0];

    /** Champs traduisibles des éléments de listes. */
    protected const ITEM_TEXT_FIELDS = ['title', 'subtitle', 'text', 'quote', 'label'];

    protected array $content;

    protected array $defaults;

    /** Valeurs calculées utilisables dans les textes : {filieres}, {facultes}… */
    protected array $vars = [];

    public function __construct(protected string $year = '')
    {
        $this->defaults = static::defaults();
        $this->content = array_replace_recursive($this->defaults, HomeSetting::content());
        // Les listes enregistrées remplacent entièrement celles par défaut (pas de fusion élément par élément)
        foreach (['sections', ...static::listPaths()] as $path) {
            $saved = data_get(HomeSetting::content(), $path);
            if (is_array($saved)) {
                data_set($this->content, $path, array_values($saved));
            }
        }
    }

    /** Tout le contenu (valeurs enregistrées complétées par les valeurs par défaut), pour le formulaire du backoffice. */
    public function all(): array
    {
        return $this->content;
    }

    /** Prépare le contenu du formulaire pour l'enregistrement : listes renumérotées, éléments vides retirés. */
    public static function normalize(array $data): array
    {
        foreach (static::listPaths() as $path) {
            $list = data_get($data, $path);
            if (is_array($list)) {
                data_set($data, $path, array_values(array_filter($list, fn ($item) => is_array($item)
                    ? array_filter($item, fn ($v) => filled($v) && ! is_bool($v)) !== []
                    : filled($item))));
            }
        }
        if (is_array($data['sections'] ?? null)) {
            $data['sections'] = collect($data['sections'])->map(fn ($s) => ['key' => $s['key'] ?? '', 'visible' => (bool) ($s['visible'] ?? true)])
                ->filter(fn ($s) => isset(self::SECTIONS[$s['key']]))->values()->all();
        }

        return $data;
    }

    /** Ajoute des valeurs calculées remplaçables dans les textes ({clé}). */
    public function share(array $vars): static
    {
        $this->vars = $vars + $this->vars;

        return $this;
    }

    /** Valeur brute (réglage, image, lien…). */
    public function get(string $path, mixed $default = null): mixed
    {
        return data_get($this->content, $path, $default);
    }

    /** Texte dans la langue du visiteur, {année} et autres {clés} remplacés. */
    public function text(string $path, array $replace = []): string
    {
        $fr = (string) data_get($this->content, $path, '');
        $value = $fr;

        if (Locale::isEn()) {
            $en = (string) data_get($this->content, 'en.' . $path, '');
            $defaultFr = (string) data_get($this->defaults, $path, '');
            $value = match (true) {
                $en !== '' => $en,
                $fr === $defaultFr && isset(static::englishDefaults()[$path]) => static::englishDefaults()[$path],
                default => $this->translate($fr),
            };
        }

        return $this->fill($value, $replace);
    }

    /** Titre avec le mot entre *astérisques* mis en valeur. */
    public function title(string $path, array $replace = []): HtmlString
    {
        return static::emphasize($this->text($path, $replace));
    }

    /** Éléments d'une liste, avec leurs textes dans la langue du visiteur. */
    public function items(string $path): array
    {
        return collect((array) data_get($this->content, $path, []))
            ->filter(fn ($item) => is_array($item) ? array_filter($item, fn ($v) => filled($v)) !== [] : filled($item))
            ->map(function ($item) {
                if (! is_array($item)) {
                    return $this->localizeString((string) $item);
                }
                foreach (self::ITEM_TEXT_FIELDS as $field) {
                    if (array_key_exists($field, $item)) {
                        $en = (string) ($item[$field . '_en'] ?? '');
                        $item[$field] = Locale::isEn()
                            ? $this->fill($en !== '' ? $en : $this->translate((string) $item[$field]))
                            : $this->fill((string) $item[$field]);
                    }
                }

                return $item;
            })->values()->all();
    }

    /** Liste de textes simples (ex. bandeau, points de la présentation). */
    public function strings(string $path): array
    {
        $fr = array_values(array_filter((array) data_get($this->content, $path, []), 'filled'));
        $en = array_values(array_filter((array) data_get($this->content, 'en.' . $path, []), 'filled'));
        if (Locale::isEn() && $en !== []) {
            return array_map(fn ($s) => $this->fill((string) $s), $en);
        }

        return array_map(fn ($s) => $this->localizeString((string) $s), $fr);
    }

    /** Adresse d'une image : fichier envoyé dans le backoffice ou image du site. */
    public function image(string $path): string
    {
        $value = (string) data_get($this->content, $path, '');
        if ($value === '') {
            $value = (string) data_get($this->defaults, $path, '');
        }

        return preg_match('~^https?://~', $value) ? $value : asset('storage/' . ltrim($value, '/'));
    }

    /** Lien : ancre (#…), adresse du site (/… : préfixée /en en anglais) ou adresse externe. */
    public function link(?string $url): string
    {
        $url = trim((string) $url);

        return match (true) {
            $url === '' => '#',
            str_starts_with($url, '#'), (bool) preg_match('~^(https?:|mailto:|tel:)~', $url) => $url,
            default => url('/' . ltrim($url, '/')),
        };
    }

    public static function isExternal(?string $url): bool
    {
        return (bool) preg_match('~^https?://~', (string) $url) && ! str_starts_with((string) $url, url('/'));
    }

    /** Clés des sections visibles, dans l'ordre choisi. */
    public function sections(): array
    {
        $saved = collect((array) data_get(HomeSetting::content(), 'sections', []))
            ->filter(fn ($s) => isset(self::SECTIONS[$s['key'] ?? '']))
            ->unique('key')->values();
        // Sections ajoutées au site après le dernier enregistrement : visibles, à la fin
        foreach (array_keys(self::SECTIONS) as $key) {
            if (! $saved->contains('key', $key)) {
                $saved->push(['key' => $key, 'visible' => true]);
            }
        }

        return $saved->filter(fn ($s) => (bool) ($s['visible'] ?? true))->pluck('key')->all();
    }

    /** Opacité du voile sur les photos du diaporama. */
    public function shade(): float
    {
        return self::SHADES[$this->get('slider.shade')] ?? self::SHADES['light'];
    }

    public static function emphasize(string $text): HtmlString
    {
        $html = e($text);
        $html = preg_replace('/\*([^*]+)\*/u', '<em>$1</em>', $html);

        return new HtmlString($html);
    }

    protected function localizeString(string $fr): string
    {
        return $this->fill(Locale::isEn() ? $this->translate($fr) : $fr);
    }

    /** Traduction existante (lang/en.json) du texte, {année} devenant :year le temps de la recherche. */
    protected function translate(string $fr): string
    {
        if ($fr === '') {
            return '';
        }
        $key = str_replace('{année}', ':year', $fr);
        $translated = __($key, ['year' => '{année}']);

        return $translated === $key ? $fr : $translated;
    }

    protected function fill(string $text, array $replace = []): string
    {
        $replace = $replace + ['année' => $this->year] + $this->vars;
        foreach ($replace as $k => $v) {
            $text = str_replace('{' . $k . '}', (string) $v, $text);
        }

        return $text;
    }

    /** Chemins des listes (remplacées en bloc quand elles sont enregistrées). */
    public static function listPaths(): array
    {
        return [
            'quick.items', 'marquee.items', 'intro.checks', 'why.reasons', 'leaders.items', 'cta.steps',
            'en.marquee.items', 'en.intro.checks',
        ];
    }

    /** Titres composés : leur version anglaise par défaut, construite avec les traductions existantes. */
    public static function englishDefaults(): array
    {
        $t = fn (string $s) => __($s, [], 'en');
        $em = fn (string $a, string $b, string $c = '') => trim($t($a) . ' *' . $t($b) . '* ' . ($c !== '' ? $t($c) : ''));

        return [
            'intro.title' => $em('Une université', 'panafricaine', 'au cœur de Kinshasa'),
            'formations.title' => $em('Trouvez la filière', 'qui vous ressemble'),
            'why.title' => $em('Six raisons de nous', 'rejoindre'),
            'leaders.title' => $em('Le mot de la', 'gouvernance'),
            'news.title' => trim($t('Actualités &') . ' *' . $t('communiqués') . '*'),
            'events.title' => $em('Nos prochains', 'événements'),
            'campus.title' => $em('Un cadre pensé pour', 'réussir'),
            'alumni.title' => $em('Ils sont passés par', 'l\'UPAC'),
            'cta.title' => $em('Votre avenir commence', 'à l\'UPAC'),
        ];
    }

    /** Contenu par défaut : celui de la page d'accueil avant sa gestion dans le backoffice. */
    public static function defaults(): array
    {
        return [
            'slider' => ['shade' => 'light', 'delay' => 7, 'badge' => true],
            'sections' => collect(array_keys(self::SECTIONS))->map(fn ($k) => ['key' => $k, 'visible' => true])->all(),
            'quick' => ['items' => [
                ['icon' => 'ri-user-add-line', 'title' => 'Admission', 'subtitle' => 'Inscriptions {année} ouvertes', 'url' => '/admission', 'primary' => true],
                ['icon' => 'ri-graduation-cap-line', 'title' => 'Nos formations', 'subtitle' => '{filieres} filières en LMD', 'url' => '#formations', 'primary' => false],
                ['icon' => 'ri-megaphone-line', 'title' => 'Communiqués', 'subtitle' => 'Informations officielles', 'url' => '/communiques', 'primary' => false],
                ['icon' => 'ri-door-open-line', 'title' => 'Espace étudiant', 'subtitle' => 'Cours, notes et suivi', 'url' => config('app.ent_url'), 'primary' => false],
            ]],
            'marquee' => ['items' => [
                'Inscriptions {année} ouvertes', 'Pionnière du système LMD', 'Cours de jour & du soir',
                'Diplômes agréés par l\'État', 'Une communauté panafricaine', 'Laboratoires de recherche',
            ]],
            'intro' => [
                'eyebrow' => 'L\'UPAC en bref',
                'title' => 'Une université *panafricaine* au cœur de Kinshasa',
                'lead' => 'Implantée à Mont-Ngafula, l\'Université Panafricaine du Congo a fait dès sa fondation le choix audacieux de l\'excellence, de l\'innovation et de l\'épanouissement.',
                'text' => 'Laboratoire pionnier du système Licence-Master-Doctorat en République démocratique du Congo, l\'UPAC accueille des étudiants venus de toute l\'Afrique et forme des cadres compétents, engagés et ouverts sur le monde.',
                'checks' => [
                    'Un environnement international et des enseignements adossés à la recherche',
                    'Des classes à effectif réduit et un accompagnement personnalisé',
                    'Une formation ancrée dans les réalités technologiques et numériques',
                ],
                'image_main' => 'pages/seed/facade-upac.jpg',
                'image_small' => 'pages/seed/amphitheatre.jpg',
                'badge_value' => '2010',
                'badge_text' => 'Agréée par l\'État congolais',
                'chip' => 'Diplômes conformes LMD',
                'button_label' => 'Découvrir l\'université',
                'button_url' => '/universite/a-propos',
                'link_label' => 'Notre histoire',
                'link_url' => '/universite/historique',
            ],
            'formations' => [
                'eyebrow' => 'Nos formations',
                'title' => 'Trouvez la filière *qui vous ressemble*',
                'text' => '{filieres} filières en système LMD, réparties en {facultes} facultés, pour construire un parcours de la Licence au Master.',
            ],
            'why' => [
                'eyebrow' => 'Pourquoi l\'UPAC ?',
                'title' => 'Six raisons de nous *rejoindre*',
                'text' => 'Une université à taille humaine, exigeante et bienveillante, qui prépare ses étudiants aux défis du continent.',
                'image' => 'pages/seed/salle-informatique.jpg',
                'caption' => 'Campus de Mont-Ngafula, Kinshasa',
                'reasons' => [
                    ['icon' => 'ri-flag-2-line', 'title' => 'Pionnière du LMD', 'text' => 'Engagée dès sa fondation dans le système Licence-Master-Doctorat, dont elle est un laboratoire en RDC.'],
                    ['icon' => 'ri-medal-line', 'title' => 'Un enseignement d\'élite', 'text' => 'Des enseignants de haut niveau et des classes à effectif réduit pour un vrai degré d\'interaction.'],
                    ['icon' => 'ri-user-heart-line', 'title' => 'Un suivi personnalisé', 'text' => 'Chaque étudiant est accompagné et encadré tout au long de son parcours.'],
                    ['icon' => 'ri-flask-line', 'title' => 'Des laboratoires', 'text' => 'Des laboratoires de recherche et des salles équipées pour apprendre en pratiquant.'],
                    ['icon' => 'ri-global-line', 'title' => 'Un diplôme reconnu', 'text' => 'Un établissement agréé par l\'État congolais et des diplômes conformes au système LMD.'],
                    ['icon' => 'ri-sun-line', 'title' => 'Jour & soir', 'text' => 'Deux vacations pour étudier tout en travaillant, à votre rythme.'],
                ],
            ],
            'leaders' => [
                'eyebrow' => 'Ils portent la vision',
                'title' => 'Le mot de la *gouvernance*',
                'items' => [
                    ['member' => 'william-makiala', 'page' => 'mot-du-president', 'quote' => 'Système LMD, excellence assurée : l\'UPAC trace la voie.'],
                    ['member' => 'willy-bongo-pasi', 'page' => 'mot-du-recteur', 'quote' => 'L\'éducation est l\'arme la plus puissante pour changer le monde.'],
                ],
            ],
            'news' => ['eyebrow' => 'À la une', 'title' => 'Actualités & *communiqués*'],
            'events' => ['eyebrow' => 'Agenda', 'title' => 'Nos prochains *événements*'],
            'campus' => [
                'eyebrow' => 'Vie au campus',
                'title' => 'Un cadre pensé pour *réussir*',
                'link_label' => 'Nos infrastructures',
                'link_url' => '/universite/infrastructures',
            ],
            'alumni' => ['eyebrow' => 'Nos alumni', 'title' => 'Ils sont passés par *l\'UPAC*'],
            'cta' => [
                'badge' => 'Inscriptions {année} ouvertes',
                'title' => 'Votre avenir commence *à l\'UPAC*',
                'text' => 'Rejoignez une communauté panafricaine exigeante et bienveillante. L\'inscription se fait en ligne, puis par le dépôt de votre dossier au campus.',
                'button_label' => 'Je m\'inscris',
                'button_url' => '/admission',
                'second_label' => 'Poser une question',
                'second_url' => '/contact',
                'steps' => [
                    ['title' => 'Inscription en ligne', 'text' => 'Remplissez le formulaire sur notre site.'],
                    ['title' => 'Constitution du dossier', 'text' => 'Diplôme d\'État, bulletins, photos, attestations.'],
                    ['title' => 'Dépôt au campus', 'text' => 'En présence du candidat, au service des inscriptions.'],
                ],
            ],
        ];
    }
}

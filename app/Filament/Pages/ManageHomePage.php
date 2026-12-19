<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Slides\SlideResource;
use App\Models\HomeSetting;
use App\Models\Member;
use App\Models\Page as SitePage;
use App\Models\User;
use App\Support\HomeContent;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use UnitEnum;

/**
 * Page d'accueil du site : diaporama, ordre et visibilité des sections, textes, images et liens.
 * Champs vides = texte par défaut. Accessible au super-administrateur et au rôle Communication.
 */
class ManageHomePage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-home-modern';

    protected static string|UnitEnum|null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $navigationLabel = 'Page d\'accueil';

    protected static ?string $title = 'Page d\'accueil du site';

    protected static ?string $slug = 'page-accueil';

    protected static ?int $navigationSort = -10;

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && ($user->isAdmin() || $user->hasRole('communication'));
    }

    public function getSubheading(): ?string
    {
        return 'Réglez l\'ordre des sections, leurs textes et leurs images. Un champ laissé vide reprend le texte par défaut.';
    }

    public function mount(): void
    {
        $this->form->fill((new HomeContent)->all());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('view')
                ->label('Voir la page d\'accueil')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(url('/'), shouldOpenInNewTab: true),
            Action::make('reset')
                ->label('Rétablir le contenu d\'origine')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('Tous les textes, images et réglages de la page d\'accueil reviendront à leur version d\'origine. Les diapositives ne sont pas touchées.')
                ->action(function () {
                    HomeSetting::query()->delete();
                    \Illuminate\Support\Facades\Cache::forget('home.content');
                    $this->form->fill((new HomeContent)->all());
                    Notification::make()->title('Contenu d\'origine rétabli')->success()->send();
                }),
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Enregistrer')->submit('save')->keyBindings(['mod+s']),
                    ])->sticky()->key('form-actions'),
                ]),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        $titleHelp = 'Mettez entre *astérisques* le mot à mettre en valeur (en jaune italique).';
        $yearHelp = '{année} est remplacé par l\'année académique en cours.';

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('home')
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Diaporama & sections')
                            ->icon('heroicon-o-squares-2x2')
                            ->schema([
                                Section::make('Diaporama')
                                    ->description(new HtmlString('Les photos, titres et boutons se gèrent dans <a href="' . SlideResource::getUrl() . '" style="text-decoration:underline;font-weight:600">Sliders / Bannières</a>.'))
                                    ->schema([
                                        Radio::make('slider.shade')
                                            ->label('Voile sur les photos')
                                            ->options([
                                                'light' => 'Léger : photo bien visible',
                                                'medium' => 'Moyen',
                                                'strong' => 'Fort : texte le plus lisible',
                                            ])
                                            ->default('light')
                                            ->inline(),
                                        Grid::make(2)->schema([
                                            TextInput::make('slider.delay')
                                                ->label('Durée de chaque diapositive')
                                                ->numeric()->minValue(3)->maxValue(20)->suffix('secondes')->default(7),
                                            Toggle::make('slider.badge')
                                                ->label('Pastille « Inscriptions ouvertes » sur la 1re diapositive')
                                                ->inline(false),
                                        ]),
                                    ]),
                                Section::make('Sections de la page')
                                    ->description('Glissez pour changer l\'ordre, décochez pour masquer une section.')
                                    ->schema([
                                        Repeater::make('sections')
                                            ->hiddenLabel()
                                            ->schema([
                                                Hidden::make('key'),
                                                Toggle::make('visible')->label('Afficher')->default(true),
                                            ])
                                            ->itemLabel(fn (array $state): string => HomeContent::SECTIONS[$state['key'] ?? ''] ?? '—')
                                            ->addable(false)
                                            ->deletable(false)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible(false)
                                            ->grid(2),
                                    ]),
                            ]),

                        Tab::make('Accès rapides & bandeau')
                            ->icon('heroicon-o-bolt')
                            ->schema([
                                Section::make('Accès rapides')
                                    ->description('Cartes sous le diaporama. Icônes : nom Remix Icon (remixicon.com), ex. ri-user-add-line. {filieres} = nombre de filières.')
                                    ->schema([
                                        Repeater::make('quick.items')
                                            ->hiddenLabel()
                                            ->schema([
                                                Grid::make(3)->schema([
                                                    TextInput::make('title')->label('Titre')->required()->maxLength(60),
                                                    TextInput::make('subtitle')->label('Sous-titre')->maxLength(80)->helperText($yearHelp),
                                                    TextInput::make('icon')->label('Icône')->default('ri-arrow-right-line')->maxLength(60),
                                                    TextInput::make('url')->label('Lien')->required()->maxLength(255)
                                                        ->helperText('/admission, #formations ou https://…'),
                                                    TextInput::make('title_en')->label('Titre (EN)')->maxLength(60),
                                                    TextInput::make('subtitle_en')->label('Sous-titre (EN)')->maxLength(80),
                                                ]),
                                                Toggle::make('primary')->label('Carte mise en avant (bleue)'),
                                            ])
                                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                            ->maxItems(6)
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->addActionLabel('Ajouter une carte'),
                                    ]),
                                Section::make('Bandeau défilant')
                                    ->description($yearHelp)
                                    ->columns(2)
                                    ->schema([
                                        Repeater::make('marquee.items')
                                            ->label('Messages')
                                            ->simple(TextInput::make('text')->required()->maxLength(80))
                                            ->reorderableWithDragAndDrop()
                                            ->addActionLabel('Ajouter un message'),
                                        Repeater::make('en.marquee.items')
                                            ->label('Messages (EN)')
                                            ->helperText('Vide : messages français, traduits quand c\'est possible.')
                                            ->simple(TextInput::make('text')->maxLength(80))
                                            ->defaultItems(0)
                                            ->reorderableWithDragAndDrop()
                                            ->addActionLabel('Ajouter un message'),
                                    ]),
                            ]),

                        Tab::make('L\'UPAC en bref')
                            ->icon('heroicon-o-building-library')
                            ->schema([
                                Section::make('Textes')->columns(2)->schema([
                                    TextInput::make('intro.eyebrow')->label('Surtitre')->maxLength(60),
                                    TextInput::make('intro.title')->label('Titre')->maxLength(120)->helperText($titleHelp),
                                    Textarea::make('intro.lead')->label('Introduction (en gras)')->rows(3)->columnSpanFull(),
                                    Textarea::make('intro.text')->label('Paragraphe')->rows(3)->columnSpanFull(),
                                    Repeater::make('intro.checks')->label('Points forts (coches)')
                                        ->simple(TextInput::make('text')->maxLength(150))
                                        ->reorderableWithDragAndDrop()->addActionLabel('Ajouter un point')->columnSpanFull(),
                                    TextInput::make('intro.button_label')->label('Bouton')->maxLength(60),
                                    TextInput::make('intro.button_url')->label('Lien du bouton')->maxLength(255),
                                    TextInput::make('intro.link_label')->label('Lien secondaire')->maxLength(60)->helperText('Vide : pas de lien.'),
                                    TextInput::make('intro.link_url')->label('Adresse du lien secondaire')->maxLength(255),
                                ]),
                                Section::make('Photos & encarts')->columns(2)->schema([
                                    static::image('intro.image_main', 'Grande photo'),
                                    static::image('intro.image_small', 'Petite photo'),
                                    TextInput::make('intro.badge_value')->label('Encart : chiffre')->maxLength(12),
                                    TextInput::make('intro.badge_text')->label('Encart : texte')->maxLength(60),
                                    TextInput::make('intro.chip')->label('Étiquette sur la photo')->maxLength(60),
                                ]),
                                static::english('intro', [
                                    'eyebrow' => 'Surtitre', 'title' => 'Titre', 'lead' => 'Introduction', 'text' => 'Paragraphe',
                                    'button_label' => 'Bouton', 'link_label' => 'Lien secondaire', 'badge_text' => 'Encart : texte', 'chip' => 'Étiquette',
                                ], extra: [
                                    Repeater::make('en.intro.checks')->label('Points forts (EN)')
                                        ->simple(TextInput::make('text')->maxLength(150))->defaultItems(0)->columnSpanFull(),
                                ]),
                            ]),

                        Tab::make('Formations & raisons')
                            ->icon('heroicon-o-academic-cap')
                            ->schema([
                                Section::make('Formations')
                                    ->description('Les filières affichées viennent de la rubrique Filières.')
                                    ->columns(2)->schema([
                                        TextInput::make('formations.eyebrow')->label('Surtitre')->maxLength(60),
                                        TextInput::make('formations.title')->label('Titre')->maxLength(120)->helperText($titleHelp),
                                        Textarea::make('formations.text')->label('Texte')->rows(2)->columnSpanFull()
                                            ->helperText('{filieres} et {facultes} sont remplacés par les nombres réels.'),
                                    ]),
                                Section::make('Pourquoi l\'UPAC ?')->columns(2)->schema([
                                    TextInput::make('why.eyebrow')->label('Surtitre')->maxLength(60),
                                    TextInput::make('why.title')->label('Titre')->maxLength(120)->helperText($titleHelp),
                                    Textarea::make('why.text')->label('Texte')->rows(2)->columnSpanFull(),
                                    static::image('why.image', 'Photo'),
                                    TextInput::make('why.caption')->label('Légende de la photo')->maxLength(80),
                                    Repeater::make('why.reasons')->label('Raisons')
                                        ->schema([
                                            Grid::make(3)->schema([
                                                TextInput::make('title')->label('Titre')->required()->maxLength(60),
                                                TextInput::make('icon')->label('Icône')->default('ri-check-line')->maxLength(60),
                                                TextInput::make('title_en')->label('Titre (EN)')->maxLength(60),
                                            ]),
                                            Grid::make(2)->schema([
                                                Textarea::make('text')->label('Texte')->rows(2),
                                                Textarea::make('text_en')->label('Texte (EN)')->rows(2),
                                            ]),
                                        ])
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                        ->reorderableWithDragAndDrop()->collapsible()->collapsed()
                                        ->addActionLabel('Ajouter une raison')->columnSpanFull(),
                                ]),
                                static::english('formations', ['eyebrow' => 'Formations : surtitre', 'title' => 'Formations : titre', 'text' => 'Formations : texte'],
                                    extra: static::englishFields('why', ['eyebrow' => 'Pourquoi : surtitre', 'title' => 'Pourquoi : titre', 'text' => 'Pourquoi : texte', 'caption' => 'Légende'])),
                            ]),

                        Tab::make('Gouvernance')
                            ->icon('heroicon-o-chat-bubble-bottom-center-text')
                            ->schema([
                                Section::make('Le mot de la gouvernance')->columns(2)->schema([
                                    TextInput::make('leaders.eyebrow')->label('Surtitre')->maxLength(60),
                                    TextInput::make('leaders.title')->label('Titre')->maxLength(120)->helperText($titleHelp),
                                    Repeater::make('leaders.items')->label('Personnes')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                Select::make('member')->label('Membre')->required()->searchable()
                                                    ->options(fn () => Member::active()->orderBy('name')->pluck('name', 'slug')->all()),
                                                Select::make('page')->label('Page « Lire son message »')->searchable()
                                                    ->options(fn () => SitePage::query()->orderBy('title')->pluck('title', 'slug')->all())
                                                    ->helperText('Vide : pas de lien.'),
                                                Textarea::make('quote')->label('Citation')->rows(2)->required(),
                                                Textarea::make('quote_en')->label('Citation (EN)')->rows(2),
                                            ]),
                                        ])
                                        ->maxItems(4)
                                        ->reorderableWithDragAndDrop()
                                        ->addActionLabel('Ajouter une personne')->columnSpanFull(),
                                ]),
                                static::english('leaders', ['eyebrow' => 'Surtitre', 'title' => 'Titre']),
                            ]),

                        Tab::make('Actualités, agenda, campus')
                            ->icon('heroicon-o-newspaper')
                            ->schema([
                                Section::make('Titres des sections')
                                    ->description('Le contenu vient des rubriques Actualités, Communiqués, Événements, Vie au campus et Alumni. ' . $titleHelp)
                                    ->columns(2)->schema([
                                        TextInput::make('news.eyebrow')->label('Actualités : surtitre')->maxLength(60),
                                        TextInput::make('news.title')->label('Actualités : titre')->maxLength(120),
                                        TextInput::make('events.eyebrow')->label('Événements : surtitre')->maxLength(60),
                                        TextInput::make('events.title')->label('Événements : titre')->maxLength(120),
                                        TextInput::make('campus.eyebrow')->label('Vie au campus : surtitre')->maxLength(60),
                                        TextInput::make('campus.title')->label('Vie au campus : titre')->maxLength(120),
                                        TextInput::make('campus.link_label')->label('Vie au campus : lien')->maxLength(60)->helperText('Vide : pas de lien.'),
                                        TextInput::make('campus.link_url')->label('Vie au campus : adresse du lien')->maxLength(255),
                                        TextInput::make('alumni.eyebrow')->label('Alumni : surtitre')->maxLength(60),
                                        TextInput::make('alumni.title')->label('Alumni : titre')->maxLength(120),
                                    ]),
                                static::english('news', ['eyebrow' => 'Actualités : surtitre', 'title' => 'Actualités : titre'], extra: [
                                    ...static::englishFields('events', ['eyebrow' => 'Événements : surtitre', 'title' => 'Événements : titre']),
                                    ...static::englishFields('campus', ['eyebrow' => 'Vie au campus : surtitre', 'title' => 'Vie au campus : titre', 'link_label' => 'Vie au campus : lien']),
                                    ...static::englishFields('alumni', ['eyebrow' => 'Alumni : surtitre', 'title' => 'Alumni : titre']),
                                ]),
                            ]),

                        Tab::make('Inscription')
                            ->icon('heroicon-o-user-plus')
                            ->schema([
                                Section::make('Appel à l\'inscription (bas de page)')->columns(2)->schema([
                                    TextInput::make('cta.badge')->label('Pastille')->maxLength(60)->helperText($yearHelp),
                                    TextInput::make('cta.title')->label('Titre')->maxLength(120)->helperText($titleHelp),
                                    Textarea::make('cta.text')->label('Texte')->rows(2)->columnSpanFull(),
                                    TextInput::make('cta.button_label')->label('Bouton principal')->maxLength(60),
                                    TextInput::make('cta.button_url')->label('Lien du bouton principal')->maxLength(255),
                                    TextInput::make('cta.second_label')->label('Second bouton')->maxLength(60)->helperText('Vide : pas de second bouton.'),
                                    TextInput::make('cta.second_url')->label('Lien du second bouton')->maxLength(255),
                                    Repeater::make('cta.steps')->label('Étapes')
                                        ->schema([
                                            Grid::make(2)->schema([
                                                TextInput::make('title')->label('Étape')->required()->maxLength(60),
                                                TextInput::make('text')->label('Détail')->maxLength(120),
                                                TextInput::make('title_en')->label('Étape (EN)')->maxLength(60),
                                                TextInput::make('text_en')->label('Détail (EN)')->maxLength(120),
                                            ]),
                                        ])
                                        ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                                        ->maxItems(5)->reorderableWithDragAndDrop()
                                        ->addActionLabel('Ajouter une étape')->columnSpanFull(),
                                ]),
                                static::english('cta', ['badge' => 'Pastille', 'title' => 'Titre', 'text' => 'Texte', 'button_label' => 'Bouton principal', 'second_label' => 'Second bouton']),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $data = HomeContent::normalize($this->form->getState());

        $setting = HomeSetting::query()->first() ?? new HomeSetting;
        $setting->content = $data;
        $setting->save();

        Notification::make()->title('Page d\'accueil enregistrée')->body('Les changements sont visibles sur le site.')->success()->send();
    }

    protected static function image(string $path, string $label): FileUpload
    {
        return FileUpload::make($path)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory('home')
            ->imageEditor()
            ->maxSize(4096)
            ->helperText('Vide : photo par défaut.');
    }

    /** Section repliée « Version anglaise » pour des champs texte d'une section (chemins en.<section>.<champ>). */
    protected static function english(string $section, array $fields, array $extra = []): Section
    {
        return Section::make('Version anglaise (English)')
            ->description('Vide : traduction par défaut, sinon texte français.')
            ->icon('heroicon-o-language')
            ->collapsible()->collapsed()
            ->columns(2)
            ->schema([...static::englishFields($section, $fields), ...$extra]);
    }

    protected static function englishFields(string $section, array $fields): array
    {
        return collect($fields)->map(fn (string $label, string $field) => in_array($field, ['lead', 'text'], true)
            ? Textarea::make("en.{$section}.{$field}")->label($label . ' (EN)')->rows(2)->columnSpanFull()
            : TextInput::make("en.{$section}.{$field}")->label($label . ' (EN)')->maxLength(150)
        )->values()->all();
    }
}

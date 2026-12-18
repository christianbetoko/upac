<?php

namespace App\Filament\Resources\MenuItems;

use App\Filament\Resources\MenuItems\Pages\CreateMenuItem;
use App\Filament\Resources\MenuItems\Pages\EditMenuItem;
use App\Filament\Resources\MenuItems\Pages\ListMenuItems;
use App\Filament\Resources\MenuItems\RelationManagers\ChildrenRelationManager;
use App\Models\MenuItem;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/** Menu principal du site : rubriques, colonnes du méga-menu et liens, avec encart promotionnel. */
class MenuItemResource extends Resource
{
    protected static ?string $model = MenuItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-bars-3';

    protected static string|UnitEnum|null $navigationGroup = 'Informations & Paramètres du Site';

    protected static ?string $navigationLabel = 'Menu du site';

    protected static ?string $modelLabel = 'élément du menu';

    protected static ?string $pluralModelLabel = 'Menu du site';

    protected static ?string $recordTitleAttribute = 'label';

    protected static ?int $navigationSort = 80;

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::fields(isRoot: fn (?MenuItem $record) => $record === null || $record->parent_id === null));
    }

    /**
     * Champs communs à la page d'édition et aux fenêtres des sous-éléments.
     *
     * @param  \Closure(?MenuItem): bool|bool  $isRoot  l'élément est-il une rubrique du menu (niveau 1) ?
     */
    public static function fields(\Closure|bool $isRoot): array
    {
        $root = fn (?MenuItem $record) => $isRoot instanceof \Closure ? $isRoot($record) : $isRoot;

        return [
            Section::make('Élément du menu')->columns(2)->schema([
                Forms\Components\TextInput::make('label')->label('Libellé affiché')->required()->maxLength(80),
                Forms\Components\Select::make('type')->label('Mène vers')
                    ->options(fn (?MenuItem $record) => $root($record)
                        ? collect(MenuItem::TYPES)->except('departments')->all()
                        : MenuItem::TYPES)
                    ->default('page')->required()->native(false)->live(),
                Forms\Components\Select::make('page_slug')->label('Page')
                    ->options(function ($state) {
                        $pages = Page::orderBy('title')->get(['title', 'slug', 'status'])
                            ->mapWithKeys(fn ($p) => [$p->slug => $p->title . ($p->status ? '' : ' (non publiée)')])->all();
                        if ($state && ! isset($pages[$state])) {
                            $pages[$state] = $state . ' (page pas encore créée)';
                        }

                        return $pages;
                    })
                    ->searchable()->native(false)
                    ->helperText('Tant que la page n\'est pas publiée, le lien reste masqué sur le site.')
                    ->visible(fn (Get $get) => $get('type') === 'page')
                    ->required(fn (Get $get) => $get('type') === 'page'),
                Forms\Components\Select::make('route')->label('Page fixe')
                    ->options(collect(MenuItem::ROUTES)->map(fn ($r) => $r[0])->all())
                    ->native(false)
                    ->visible(fn (Get $get) => $get('type') === 'route')
                    ->required(fn (Get $get) => $get('type') === 'route'),
                Forms\Components\TextInput::make('url')->label('Adresse')
                    ->placeholder('https://… ou /chemin-sur-le-site')
                    ->regex('#^(https?://|/)#')
                    ->validationMessages(['regex' => 'Commencez par https:// (site externe) ou / (page de ce site).'])
                    ->maxLength(255)
                    ->visible(fn (Get $get) => $get('type') === 'url')
                    ->required(fn (Get $get) => $get('type') === 'url'),
                Forms\Components\Toggle::make('new_tab')->label('Ouvrir dans un nouvel onglet')
                    ->visible(fn (Get $get) => $get('type') === 'url'),
                Forms\Components\Placeholder::make('departments_help')->hiddenLabel()
                    ->content('Toutes les filières visibles s\'affichent ici, dans l\'ordre défini dans « Filières ». Une nouvelle filière apparaît automatiquement.')
                    ->visible(fn (Get $get) => $get('type') === 'departments')
                    ->columnSpanFull(),
                Forms\Components\Placeholder::make('none_help')->hiddenLabel()
                    ->content('Rubrique ou colonne sans lien : elle sert de titre à ses sous-éléments. Elle n\'apparaît que si elle contient au moins un lien visible.')
                    ->visible(fn (Get $get) => $get('type') === 'none')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('icon')->label('Icône (facultatif)')
                    ->placeholder('ri-government-line')
                    ->helperText('Nom d\'une icône Remix Icon (remixicon.com), affichée devant les titres de colonne.')
                    ->maxLength(60),
                Forms\Components\Toggle::make('is_active')->label('Affiché sur le site')->default(true)->inline(false),
            ]),

            Section::make('Encart promotionnel du méga-menu')
                ->description('Carte mise en avant à droite du méga-menu. Laissez le titre vide pour ne pas l\'afficher.')
                ->columns(2)->collapsible()
                ->visible(fn (?MenuItem $record) => $root($record))
                ->schema([
                    Forms\Components\TextInput::make('promo.tag')->label('Étiquette')->placeholder('Inscriptions ouvertes')->maxLength(40),
                    Forms\Components\TextInput::make('promo.title')->label('Titre')->placeholder('Année académique {annee}')
                        ->helperText('{annee} affiche l\'année académique en cours (ex. 2026-2027).')->maxLength(90),
                    Forms\Components\TextInput::make('promo.cta')->label('Texte du lien')->placeholder('Je m\'inscris')->maxLength(40),
                    Forms\Components\TextInput::make('promo.url')->label('Adresse du lien')->placeholder('/admission')
                        ->regex('#^(https?://|/)#')
                        ->validationMessages(['regex' => 'Commencez par https:// ou /.'])
                        ->required(fn (Get $get) => filled($get('promo.title'))),
                    Forms\Components\Select::make('promo.style')->label('Style')->options(MenuItem::PROMO_STYLES)
                        ->default('photo')->native(false)->live(),
                    Forms\Components\FileUpload::make('promo.image')->label('Photo de fond')
                        ->image()->disk('public')->directory('menu')->imageEditor()
                        ->visible(fn (Get $get) => ($get('promo.style') ?? 'photo') === 'photo'),
                ]),

            \App\Filament\Support\EnglishFields::section(['label' => ['Libellé (anglais)', 'text']]),
            \App\Filament\Support\EnglishFields::section([
                'promo.tag' => ['Étiquette de l\'encart (anglais)', 'text'],
                'promo.title' => ['Titre de l\'encart (anglais)', 'text'],
                'promo.cta' => ['Texte du lien de l\'encart (anglais)', 'text'],
            ])->heading('Encart promotionnel : version anglaise')->visible(fn (?MenuItem $record) => $root($record)),
        ];
    }

    public static function table(Table $table): Table
    {
        return static::menuTable($table)
            ->modifyQueryUsing(fn ($query) => $query->whereNull('parent_id'))
            ->recordUrl(fn (MenuItem $record) => static::getUrl('edit', ['record' => $record]));
    }

    /** Colonnes et actions partagées avec la liste des sous-éléments. */
    public static function menuTable(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->columns([
                // Icônes Remix (site public) : non affichables dans le backoffice, on montre leur nom
                Tables\Columns\TextColumn::make('label')->label('Libellé')->weight('bold')
                    ->description(fn (MenuItem $r) => $r->icon ?: null),
                Tables\Columns\TextColumn::make('type')->label('Mène vers')
                    ->state(fn (MenuItem $r) => $r->typeLabel())
                    ->color(fn (MenuItem $r) => $r->type === 'page' && ! Page::where('slug', $r->page_slug)->where('status', true)->exists() ? 'warning' : 'gray')
                    ->description(fn (MenuItem $r) => $r->type === 'page' && ! Page::where('slug', $r->page_slug)->where('status', true)->exists() ? 'Masqué : page non publiée' : null),
                Tables\Columns\TextColumn::make('children_count')->label('Sous-éléments')->counts('children')->badge()
                    ->formatStateUsing(fn ($state) => $state ?: '—'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Affiché'),
            ])
            ->recordActions([
                Action::make('open')->label('Ouvrir')->icon('heroicon-o-arrow-right-circle')
                    ->url(fn (MenuItem $r) => static::getUrl('edit', ['record' => $r])),
                DeleteAction::make()
                    ->modalDescription(fn (MenuItem $r) => $r->children()->exists()
                        ? 'Ses sous-éléments seront supprimés aussi. Pour le retirer temporairement, désactivez plutôt « Affiché ».'
                        : null),
            ]);
    }

    public static function getRelations(): array
    {
        return [ChildrenRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuItems::route('/'),
            'create' => CreateMenuItem::route('/create'),
            'edit' => EditMenuItem::route('/{record}/edit'),
        ];
    }
}

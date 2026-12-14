<?php

namespace App\Filament\Resources\StaticPages;

use App\Filament\Resources\StaticPages\Pages\CreateStaticPage;
use App\Filament\Resources\StaticPages\Pages\EditStaticPage;
use App\Filament\Resources\StaticPages\Pages\ListStaticPages;
use App\Models\Page;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

/**
 * Pages statiques (À propos, Historique, Gouvernance...) : textes et photos modifiables,
 * contenu composé de blocs que l'on ajoute, réordonne et modifie librement.
 */
class StaticPageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-duplicate';

    protected static ?string $modelLabel = 'page';

    protected static ?string $pluralModelLabel = 'Pages du site';

    protected static ?string $navigationLabel = 'Pages du site';

    protected static ?string $slug = 'pages-du-site';

    protected static string | UnitEnum | null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Page')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([
                    Tab::make('Contenu')
                        ->icon('heroicon-o-squares-plus')
                        ->schema([
                            Builder::make('sections')
                                ->label('Blocs de la page')
                                ->helperText('Ajoutez, glissez pour réordonner, dupliquez ou repliez les blocs. Chaque bloc avec un titre apparaît dans le sommaire de la page.')
                                ->blocks(static::blocks())
                                ->blockPickerColumns(3)
                                ->blockIcons()
                                ->collapsible()
                                ->cloneable()
                                ->reorderableWithButtons()
                                ->addActionLabel('Ajouter un bloc')
                                ->columnSpanFull(),
                        ]),

                    Tab::make('En-tête & publication')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Section::make('En-tête de la page')
                                ->schema([
                                    Forms\Components\TextInput::make('title')
                                        ->label('Titre de la page')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) =>
                                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                                        ),

                                    Forms\Components\TextInput::make('slug')
                                        ->label('Adresse (slug)')
                                        ->required()
                                        ->maxLength(191)
                                        ->unique(ignoreRecord: true)
                                        ->helperText(fn (?string $state) => $state
                                            ? 'Page publique : ' . url('/universite/' . $state) . ' — les liens du menu utilisent ce slug.'
                                            : 'Généré à partir du titre.'),

                                    Forms\Components\TextInput::make('eyebrow')
                                        ->label('Sur-titre')
                                        ->placeholder("Ex : L'université")
                                        ->maxLength(255),

                                    Forms\Components\Select::make('menu_group')
                                        ->label('Rubrique')
                                        ->options(Page::GROUPS)
                                        ->native(false),

                                    Forms\Components\Textarea::make('subtitle')
                                        ->label('Phrase d\'accroche')
                                        ->rows(2)
                                        ->maxLength(500)
                                        ->columnSpanFull(),

                                    Forms\Components\FileUpload::make('hero_image')
                                        ->label('Image de fond de l\'en-tête')
                                        ->image()
                                        ->disk('public')
                                        ->directory('pages/headers')
                                        ->imageEditor()
                                        ->columnSpanFull(),
                                ])->columns(2),

                            Section::make('Publication & référencement')
                                ->schema([
                                    Forms\Components\Toggle::make('status')
                                        ->label('Publiée (visible sur le site et dans le menu)')
                                        ->default(true),

                                    Forms\Components\TextInput::make('sort')
                                        ->label('Ordre')
                                        ->numeric()
                                        ->default(0),

                                    Forms\Components\Textarea::make('meta_description')
                                        ->label('Description pour Google et les réseaux sociaux')
                                        ->rows(2)
                                        ->maxLength(300)
                                        ->columnSpanFull(),
                                ])->columns(2),
                        ]),
                ]),
        ]);
    }

    /** Champs communs : sur-titre, titre, introduction. */
    protected static function heading(bool $intro = true): array
    {
        return array_filter([
            Forms\Components\TextInput::make('eyebrow')->label('Sur-titre')->maxLength(120),
            Forms\Components\TextInput::make('title')->label('Titre')->maxLength(255),
            $intro ? Forms\Components\Textarea::make('intro')->label('Introduction')->rows(2)->columnSpanFull() : null,
        ]);
    }

    protected static function photo(string $name = 'photo', string $label = 'Photo', string $directory = 'pages/photos'): Forms\Components\FileUpload
    {
        return Forms\Components\FileUpload::make($name)
            ->label($label)
            ->image()
            ->disk('public')
            ->directory($directory)
            ->imageEditor()
            ->maxSize(8192);
    }

    protected static function background(): Forms\Components\Select
    {
        return Forms\Components\Select::make('background')
            ->label('Fond du bloc')
            ->options(['white' => 'Blanc', 'light' => 'Crème', 'dark' => 'Bleu UPAC'])
            ->default('white')
            ->native(false);
    }

    /** Les types de blocs disponibles. */
    public static function blocks(): array
    {
        return [
            Block::make('text')
                ->label(fn (?array $state) => 'Texte & image' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-document-text')
                ->schema([
                    ...static::heading(false),
                    Forms\Components\RichEditor::make('content')->label('Texte')->columnSpanFull(),
                    static::photo('image', 'Image (facultative)', 'pages/images'),
                    Forms\Components\TextInput::make('image_caption')->label('Légende de l\'image')->maxLength(255),
                    Forms\Components\Select::make('image_position')->label('Position de l\'image')
                        ->options(['right' => 'À droite', 'left' => 'À gauche', 'top' => 'Au-dessus (pleine largeur)'])->default('right')->native(false),
                    static::background(),
                ])->columns(2),

            Block::make('message')
                ->label(fn (?array $state) => 'Mot d\'un responsable' . (filled($state['name'] ?? null) ? ' — ' . $state['name'] : ''))
                ->icon('heroicon-o-user-circle')
                ->schema([
                    ...static::heading(false),
                    static::photo('photo', 'Photo'),
                    Group::make([
                        Forms\Components\TextInput::make('name')->label('Nom')->required()->maxLength(255),
                        Forms\Components\TextInput::make('role')->label('Fonction')->maxLength(255),
                        Forms\Components\Textarea::make('quote')->label('Citation mise en avant')->rows(3),
                    ]),
                    Forms\Components\RichEditor::make('content')->label('Message')->columnSpanFull(),
                    Forms\Components\Select::make('photo_position')->label('Position de la photo')
                        ->options(['left' => 'À gauche', 'right' => 'À droite'])->default('left')->native(false),
                    static::background(),
                ])->columns(2),

            Block::make('quote')
                ->label('Citation')
                ->icon('heroicon-o-chat-bubble-bottom-center-text')
                ->schema([
                    Forms\Components\Textarea::make('text')->label('Citation')->rows(3)->required()->columnSpanFull(),
                    Forms\Components\TextInput::make('author')->label('Auteur')->maxLength(255),
                    Forms\Components\TextInput::make('role')->label('Fonction')->maxLength(255),
                    static::photo('photo', 'Photo de l\'auteur (facultative)'),
                    static::background()->default('dark'),
                ])->columns(2),

            Block::make('cards')
                ->label(fn (?array $state) => 'Cartes / points clés' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-squares-2x2')
                ->schema([
                    ...static::heading(),
                    Forms\Components\Select::make('style')->label('Style')
                        ->options(['icon' => 'Avec icône', 'number' => 'Numérotées', 'color' => 'Pastille de couleur'])->default('icon')->native(false),
                    Forms\Components\Select::make('columns')->label('Colonnes')
                        ->options([2 => '2', 3 => '3', 4 => '4'])->default(3)->native(false),
                    static::background(),
                    Forms\Components\Repeater::make('items')
                        ->label('Cartes')
                        ->schema([
                            Forms\Components\TextInput::make('icon')->label('Icône Remix')->placeholder('ri-award-line')->helperText('remixicon.com')->maxLength(60),
                            Forms\Components\ColorPicker::make('color')->label('Couleur (style pastille)'),
                            Forms\Components\TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
                            Forms\Components\Textarea::make('text')->label('Texte')->rows(3)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->cloneable()
                        ->itemLabel(fn (array $state) => $state['title'] ?? null)
                        ->addActionLabel('Ajouter une carte')
                        ->columnSpanFull(),
                ])->columns(2),

            Block::make('people')
                ->label(fn (?array $state) => 'Équipe / personnes' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-user-group')
                ->schema([
                    ...static::heading(),
                    static::background(),
                    Forms\Components\Repeater::make('items')
                        ->label('Personnes')
                        ->schema([
                            static::photo('photo', 'Photo', 'pages/people'),
                            Group::make([
                                Forms\Components\TextInput::make('name')->label('Nom')->required()->maxLength(255),
                                Forms\Components\TextInput::make('role')->label('Fonction / titre')->maxLength(255),
                                Forms\Components\TextInput::make('group')->label('Service / faculté')->maxLength(255),
                            ]),
                        ])
                        ->columns(2)
                        ->grid(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['name'] ?? null)
                        ->addActionLabel('Ajouter une personne')
                        ->columnSpanFull(),
                ])->columns(2),

            Block::make('testimonials')
                ->label(fn (?array $state) => 'Témoignages' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-chat-bubble-left-right')
                ->schema([
                    ...static::heading(),
                    static::background(),
                    Forms\Components\Repeater::make('items')
                        ->label('Témoignages')
                        ->schema([
                            static::photo('photo', 'Photo', 'pages/testimonials'),
                            Group::make([
                                Forms\Components\TextInput::make('name')->label('Nom')->required()->maxLength(255),
                                Forms\Components\TextInput::make('role')->label('Fonction / parcours')->maxLength(255),
                                Forms\Components\TextInput::make('origin')->label('Pays d\'origine')->maxLength(120),
                            ]),
                            Forms\Components\TextInput::make('title')->label('Titre du témoignage')->maxLength(255)->columnSpanFull(),
                            Forms\Components\Textarea::make('text')->label('Témoignage (laisser vide pour un simple portrait)')->rows(6)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->cloneable()
                        ->itemLabel(fn (array $state) => $state['name'] ?? null)
                        ->addActionLabel('Ajouter un témoignage')
                        ->columnSpanFull(),
                ])->columns(2),

            Block::make('gallery')
                ->label(fn (?array $state) => 'Galerie photos' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-photo')
                ->schema([
                    ...static::heading(),
                    static::background(),
                    Forms\Components\Repeater::make('items')
                        ->label('Photos')
                        ->schema([
                            static::photo('image', 'Photo', 'pages/gallery')->required(),
                            Group::make([
                                Forms\Components\TextInput::make('caption')->label('Légende')->maxLength(255),
                                Forms\Components\TextInput::make('subcaption')->label('Précision')->maxLength(255),
                            ]),
                        ])
                        ->columns(2)
                        ->grid(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state) => $state['caption'] ?? null)
                        ->addActionLabel('Ajouter une photo')
                        ->columnSpanFull(),
                ])->columns(2),

            Block::make('timeline')
                ->label(fn (?array $state) => 'Chronologie' . (filled($state['title'] ?? null) ? ' — ' . $state['title'] : ''))
                ->icon('heroicon-o-clock')
                ->schema([
                    ...static::heading(),
                    static::background(),
                    Forms\Components\Repeater::make('items')
                        ->label('Étapes')
                        ->schema([
                            Forms\Components\TextInput::make('date')->label('Date / période')->required()->maxLength(60),
                            Forms\Components\TextInput::make('title')->label('Titre')->required()->maxLength(255),
                            Forms\Components\Textarea::make('text')->label('Texte')->rows(3)->columnSpanFull(),
                        ])
                        ->columns(2)
                        ->collapsible()
                        ->itemLabel(fn (array $state) => trim(($state['date'] ?? '') . ' — ' . ($state['title'] ?? ''), ' —'))
                        ->addActionLabel('Ajouter une étape')
                        ->columnSpanFull(),
                ])->columns(2),

            Block::make('stats')
                ->label('Chiffres clés')
                ->icon('heroicon-o-chart-bar')
                ->schema([
                    Forms\Components\Repeater::make('items')
                        ->label('Chiffres')
                        ->schema([
                            Forms\Components\TextInput::make('value')->label('Valeur')->required()->maxLength(20),
                            Forms\Components\TextInput::make('suffix')->label('Suffixe')->maxLength(10),
                            Forms\Components\TextInput::make('label')->label('Libellé')->required()->maxLength(80),
                        ])
                        ->columns(3)
                        ->maxItems(6)
                        ->addActionLabel('Ajouter un chiffre')
                        ->columnSpanFull(),
                ]),

            Block::make('cta')
                ->label('Appel à l\'action')
                ->icon('heroicon-o-cursor-arrow-rays')
                ->schema([
                    Forms\Components\TextInput::make('title')->label('Titre')->required()->maxLength(255)->columnSpanFull(),
                    Forms\Components\Textarea::make('text')->label('Texte')->rows(2)->columnSpanFull(),
                    Forms\Components\TextInput::make('button_label')->label('Texte du bouton')->maxLength(60),
                    Forms\Components\TextInput::make('button_url')->label('Lien du bouton')->placeholder('/admission')->maxLength(255),
                    static::photo('image', 'Image de fond (facultative)', 'pages/images')->columnSpanFull(),
                ])->columns(2),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                Tables\Columns\ImageColumn::make('hero_image')->label('')->disk('public')->square()->size(44),
                Tables\Columns\TextColumn::make('title')
                    ->label('Page')
                    ->description(fn (Page $record) => '/universite/' . $record->slug)
                    ->searchable(),
                Tables\Columns\TextColumn::make('menu_group')
                    ->label('Rubrique')
                    ->formatStateUsing(fn (?string $state) => Page::GROUPS[$state] ?? $state)
                    ->badge(),
                Tables\Columns\TextColumn::make('sections')
                    ->label('Blocs')
                    ->state(fn (Page $record) => count($record->blocks()))
                    ->badge()
                    ->color('gray'),
                Tables\Columns\IconColumn::make('status')->label('Publiée')->boolean(),
                Tables\Columns\TextColumn::make('updated_at')->label('Modifiée')->since()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('menu_group')->label('Rubrique')->options(Page::GROUPS),
                Tables\Filters\TernaryFilter::make('status')->label('Publiée'),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Page $record) => route('page', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Page $record) => $record->status),
                EditAction::make(),
                ReplicateAction::make()
                    ->label('Dupliquer')
                    ->mutateRecordDataUsing(function (array $data) {
                        $data['title'] .= ' (copie)';
                        $data['slug'] .= '-copie-' . Str::lower(Str::random(4));
                        $data['status'] = false;

                        return $data;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStaticPages::route('/'),
            'create' => CreateStaticPage::route('/create'),
            'edit' => EditStaticPage::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\Departments;

use App\Filament\Resources\Departments\Pages\CreateDepartment;
use App\Filament\Resources\Departments\Pages\EditDepartment;
use App\Filament\Resources\Departments\Pages\ListDepartments;
use BackedEnum;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Department;
use App\Filament\Resources\Departments\RelationManagers\ProgramsRelationManager;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Illuminate\Support\Str;
use UnitEnum;
class DepartmentResource extends Resource
{
    protected static ?string $model = Department::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';
    
    protected static ?string $pluralModelLabel = 'Départements';
    protected static ?string $modelLabel = 'Département';
  protected static string | UnitEnum | null $navigationGroup = 'Informations & Paramètres du Site';
    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Filière')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([
                    Tab::make('Informations')
                        ->icon('heroicon-o-identification')
                        ->schema([
                            Section::make('Détails du Département')
                                ->schema([
                                    Forms\Components\Select::make('faculty_id')
                                        ->label('Faculté d\'appartenance')
                                        ->relationship('faculty', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    Forms\Components\TextInput::make('name')
                                        ->label('Nom du département / de la filière')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn (string $operation, Set $set, ?string $state) =>
                                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                                        ),

                                    Forms\Components\TextInput::make('slug')
                                        ->label('Slug / URL unique')
                                        ->required()
                                        ->maxLength(191)
                                        ->unique(ignoreRecord: true)
                                        ->helperText(fn (?string $state) => $state ? 'Page publique : ' . url('/formations/' . $state) : 'Généré automatiquement depuis le nom.'),

                                    Forms\Components\TextInput::make('tagline')
                                        ->label('Accroche (sous le titre de la page)')
                                        ->placeholder('Ex : Former les ingénieurs du numérique de demain')
                                        ->maxLength(255),

                                    Forms\Components\Textarea::make('description')
                                        ->label('Description courte / introduction')
                                        ->rows(4)
                                        ->maxLength(65535)
                                        ->columnSpanFull(),
                                ])->columns(2),

                            Section::make('Médias & Style')
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('Image de couverture / Bannière')
                                        ->image()
                                        ->disk('public')
                                        ->directory('departments/covers')
                                        ->imageEditor(),

                                    Forms\Components\TextInput::make('icon')
                                        ->label('Icône (Classe CSS ou Nom)')
                                        ->maxLength(255)
                                        ->nullable()
                                        ->hint('Ex: ri-computer-line ou heroicon-o-cpu'),
                                ])->columns(2),

                            Section::make('Statut & Paramètres')
                                ->schema([
                                    Forms\Components\Toggle::make('status')
                                        ->label('Rendre ce département actif et visible')
                                        ->default(true)
                                        ->required(),

                                    Forms\Components\TextInput::make('sort')
                                        ->label('Ordre d\'affichage')
                                        ->numeric()
                                        ->default(0),
                                ])->columns(2),
                        ]),

                    Tab::make('Page de la filière')
                        ->icon('heroicon-o-window')
                        ->schema([
                            Forms\Components\RichEditor::make('content')
                                ->label('Présentation détaillée')
                                ->columnSpanFull(),

                            Forms\Components\Repeater::make('key_figures')
                                ->label('Chiffres clés (bandeau en haut de la page)')
                                ->schema([
                                    Forms\Components\TextInput::make('value')->label('Valeur')->placeholder('300')->required()->maxLength(20),
                                    Forms\Components\TextInput::make('suffix')->label('Suffixe')->placeholder('+ ou %')->maxLength(10),
                                    Forms\Components\TextInput::make('label')->label('Libellé')->placeholder('crédits ECTS')->required()->maxLength(60),
                                ])
                                ->columns(3)
                                ->maxItems(6)
                                ->reorderable()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter un chiffre clé')
                                ->itemLabel(fn (array $state) => trim(($state['value'] ?? '') . ($state['suffix'] ?? '') . ' ' . ($state['label'] ?? ''))),

                            Forms\Components\Repeater::make('highlights')
                                ->label('Atouts de la filière (« Pourquoi nous choisir »)')
                                ->schema([
                                    Forms\Components\TextInput::make('icon')
                                        ->label('Icône Remix')
                                        ->placeholder('ri-robot-2-line')
                                        ->helperText('Choisir sur remixicon.com')
                                        ->maxLength(60),
                                    Forms\Components\TextInput::make('title')->label('Titre')->required()->maxLength(120),
                                    Forms\Components\Textarea::make('text')->label('Texte')->rows(2)->maxLength(400)->columnSpanFull(),
                                ])
                                ->columns(2)
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter un atout')
                                ->itemLabel(fn (array $state) => $state['title'] ?? null),

                            Forms\Components\Repeater::make('partners')
                                ->label('Partenaires')
                                ->schema([
                                    Forms\Components\TextInput::make('name')->label('Nom')->required()->maxLength(150),
                                    Forms\Components\TextInput::make('url')->label('Site web')->url()->maxLength(255),
                                    Forms\Components\FileUpload::make('logo')
                                        ->label('Logo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('departments/partners'),
                                    Forms\Components\TextInput::make('description')->label('Description courte')->maxLength(200),
                                ])
                                ->columns(2)
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter un partenaire')
                                ->itemLabel(fn (array $state) => $state['name'] ?? null),
                        ]),

                    Tab::make('English')
                        ->icon('heroicon-o-language')
                        ->schema([
                            \Filament\Schemas\Components\Text::make('Version anglaise de la filière, affichée sur /en. Un champ vide affiche le texte français.'),
                            ...\App\Filament\Support\EnglishFields::fields([
                                'name' => ['Nom de la filière (anglais)', 'text'],
                                'tagline' => ['Accroche (anglais)', 'text'],
                                'description' => ['Description courte (anglais)', 'textarea'],
                                'content' => ['Présentation détaillée (anglais)', 'rich'],
                                'meta_description' => ['Description pour Google (anglais)', 'textarea'],
                            ]),
                        ]),

                    Tab::make('Photos')
                        ->icon('heroicon-o-photo')
                        ->badge(fn (?Department $record) => count($record?->gallery ?? []) ?: null)
                        ->schema([
                            Forms\Components\Repeater::make('gallery')
                                ->label('Photos de la page de la filière')
                                ->helperText('Chaque photo s\'affiche dans la section choisie : à côté de la présentation, en bandeau « cours & pratique », dans les débouchés ou dans la galerie. Tant qu\'une section n\'a pas de photo, des photos du campus s\'affichent à la place. L\'image de couverture (onglet Informations) sert de fond à l\'en-tête.')
                                ->schema([
                                    Forms\Components\FileUpload::make('image')
                                        ->label('Photo')
                                        ->image()
                                        ->disk('public')
                                        ->directory('departments/gallery')
                                        ->imageEditor()
                                        ->maxSize(4096)
                                        ->required()
                                        ->columnSpan(1),
                                    \Filament\Schemas\Components\Group::make([
                                        \App\Filament\Support\LookupField::select('context', 'department_photo_context')
                                            ->label('Où l\'afficher ?')
                                            
                                            ->default('vie')
                                            ->native(false)
                                            ->required(),
                                        Forms\Components\TextInput::make('caption')
                                            ->label('Légende')
                                            ->placeholder('Ex : Travaux pratiques en laboratoire d\'anatomie')
                                            ->maxLength(150),
                                    ])->columnSpan(1),
                                ])
                                ->columns(2)
                                ->grid(2)
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter une photo')
                                ->itemLabel(fn (array $state) => ($state['caption'] ?? null) ?: \App\Models\LookupOption::label('department_photo_context', $state['context'] ?? null, 'Photo')),
                        ]),

                    Tab::make('Admission & contact')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->schema([
                            Forms\Components\Repeater::make('admission_steps')
                                ->label('Étapes d\'admission')
                                ->schema([
                                    Forms\Components\TextInput::make('title')->label('Étape')->required()->maxLength(120),
                                    Forms\Components\Textarea::make('text')->label('Détail')->rows(2)->maxLength(400),
                                ])
                                ->reorderable()
                                ->collapsible()
                                ->defaultItems(0)
                                ->addActionLabel('Ajouter une étape')
                                ->itemLabel(fn (array $state) => $state['title'] ?? null),

                            Section::make('Contact de la filière')
                                ->schema([
                                    Forms\Components\TextInput::make('contact_phone')
                                        ->label('Téléphone(s) propre(s) à la filière')
                                        ->placeholder('Vide = numéro de l\'université')
                                        ->helperText('Laissez vide pour afficher le téléphone de l\'université (fiche Entreprise). Plusieurs numéros : séparez-les par « / ».')
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('contact_email')
                                        ->label('Email propre à la filière')
                                        ->placeholder('Vide = email de l\'université')
                                        ->helperText('Laissez vide pour afficher l\'email de l\'université.')
                                        ->email()
                                        ->maxLength(255),
                                    Forms\Components\TextInput::make('location')
                                        ->label('Lieu de formation')
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                ])->columns(2),

                            Forms\Components\Textarea::make('meta_description')
                                ->label('Description pour Google et les réseaux sociaux')
                                ->rows(2)
                                ->maxLength(300),
                        ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Couverture')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom du Département')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('faculty.name')
                    ->label('Faculté')
                    ->badge()
                    ->color('success')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('icon')
                    ->label('Code Icône')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: false),

                Tables\Columns\IconColumn::make('status')
                    ->label('Actif')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('faculty_id')
                    ->label('Filtrer par Faculté')
                    ->relationship('faculty', 'name')
                    ->searchable()
                    ->preload(),

                Tables\Filters\TernaryFilter::make('status')
                    ->label('Statut du département')
                    ->trueLabel('Uniquement les départements actifs')
                    ->falseLabel('Uniquement les départements inactifs'),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir la page')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Department $record) => route('filiere', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Department $record) => $record->status),
                EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProgramsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListDepartments::route('/'),
            'create' => CreateDepartment::route('/create'),
            'edit' => EditDepartment::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
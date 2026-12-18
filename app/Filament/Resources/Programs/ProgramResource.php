<?php

namespace App\Filament\Resources\Programs;

use App\Filament\Resources\Programs\Pages\CreateProgram;
use App\Filament\Resources\Programs\Pages\EditProgram;
use App\Filament\Resources\Programs\Pages\ListPrograms;
use App\Filament\Resources\Programs\RelationManagers\CoursesRelationManager;
use App\Models\Program;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $pluralModelLabel = 'Parcours & Programmes';
    protected static ?string $modelLabel = 'Parcours';
    protected static string | UnitEnum | null $navigationGroup = 'Informations & Paramètres du Site';
    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Parcours')
                ->columnSpanFull()
                ->persistTabInQueryString()
                ->tabs([
                    Tab::make('Informations')
                        ->icon('heroicon-o-identification')
                        ->schema([
                            Section::make('Identification du parcours')
                                ->schema([
                                    Forms\Components\Select::make('department_id')
                                        ->label('Filière / Département')
                                        ->relationship('department', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->required(),

                                    \App\Filament\Support\LookupField::select('degree', 'program_degree')
                                        ->label('Type de diplôme')
                                        
                                        ->default('licence')
                                        ->required()
                                        ->native(false),

                                    Forms\Components\TextInput::make('name')
                                        ->label('Intitulé complet')
                                        ->placeholder('Ex : Licence en Génie Informatique')
                                        ->required()
                                        ->maxLength(255)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) =>
                                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                                        ),

                                    Forms\Components\TextInput::make('slug')
                                        ->label('Slug / URL unique')
                                        ->required()
                                        ->maxLength(191)
                                        ->unique(ignoreRecord: true),

                                    Forms\Components\TextInput::make('short_name')
                                        ->label('Nom court (onglet sur le site)')
                                        ->placeholder('Ex : Licence, Master ISI')
                                        ->maxLength(60),

                                    Forms\Components\TextInput::make('mention')
                                        ->label('Mention')
                                        ->placeholder('Ex : Génie logiciel et systèmes d\'information')
                                        ->maxLength(255),

                                    Forms\Components\TextInput::make('diploma')
                                        ->label('Diplôme délivré')
                                        ->placeholder('Ex : Master en Sciences et Technologie')
                                        ->maxLength(255)
                                        ->columnSpanFull(),
                                ])->columns(2),

                            Section::make('Durée & volume')
                                ->schema([
                                    Forms\Components\TextInput::make('duration_years')
                                        ->label('Durée (années)')
                                        ->numeric()
                                        ->minValue(1)
                                        ->maxValue(8),

                                    Forms\Components\TextInput::make('credits')
                                        ->label('Crédits ECTS au total')
                                        ->numeric()
                                        ->minValue(0),

                                    Forms\Components\TextInput::make('hours_label')
                                        ->label('Volume horaire (texte libre)')
                                        ->placeholder('Ex : M1 : 520 h · M2 : 480 h')
                                        ->helperText('Laissez vide pour afficher le total calculé à partir des cours.')
                                        ->maxLength(255),
                                ])->columns(3),

                            Section::make('Publication')
                                ->schema([
                                    Forms\Components\Toggle::make('status')
                                        ->label('Visible sur le site')
                                        ->default(true),

                                    Forms\Components\TextInput::make('sort')
                                        ->label('Ordre d\'affichage')
                                        ->numeric()
                                        ->default(0),
                                ])->columns(2),
                        ]),

                    Tab::make('Présentation')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            Forms\Components\Textarea::make('summary')
                                ->label('Résumé (affiché sur la carte du parcours)')
                                ->rows(3)
                                ->maxLength(1000),

                            Forms\Components\RichEditor::make('description')
                                ->label('Objectifs & organisation de la formation')
                                ->columnSpanFull(),

                            Forms\Components\Repeater::make('specialties')
                                ->label('Spécialités / options')
                                ->simple(Forms\Components\TextInput::make('text')->required()->maxLength(255))
                                ->addActionLabel('Ajouter une spécialité')
                                ->reorderable()
                                ->defaultItems(0),

                            Forms\Components\Repeater::make('key_courses')
                                ->label('Enseignements phares (mis en avant)')
                                ->simple(Forms\Components\TextInput::make('text')->required()->maxLength(255))
                                ->addActionLabel('Ajouter un enseignement')
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    Tab::make('Compétences & débouchés')
                        ->icon('heroicon-o-briefcase')
                        ->schema([
                            Forms\Components\Repeater::make('skills')
                                ->label('Compétences visées (« Le diplômé est capable de… »)')
                                ->simple(Forms\Components\TextInput::make('text')->required()->maxLength(255))
                                ->addActionLabel('Ajouter une compétence')
                                ->reorderable()
                                ->defaultItems(0),

                            Forms\Components\Repeater::make('careers')
                                ->label('Débouchés / métiers')
                                ->simple(Forms\Components\TextInput::make('text')->required()->maxLength(255))
                                ->addActionLabel('Ajouter un métier')
                                ->reorderable()
                                ->defaultItems(0),
                        ]),

                    Tab::make('Admission')
                        ->icon('heroicon-o-clipboard-document-check')
                        ->schema([
                            Forms\Components\RichEditor::make('admission_requirements')
                                ->label('Conditions d\'admission / public cible')
                                ->columnSpanFull(),

                            Forms\Components\TextInput::make('apply_url')
                                ->label('Lien de candidature')
                                ->url()
                                ->placeholder(fn () => route('admission'))
                                ->helperText('Laissez vide pour utiliser le formulaire d\'admission du site.')
                                ->maxLength(255),
                        ]),

                    Tab::make('English')
                        ->icon('heroicon-o-language')
                        ->schema([
                            \Filament\Schemas\Components\Text::make('Version anglaise du parcours, affichée sur /en. Un champ vide affiche le texte français.'),
                            ...\App\Filament\Support\EnglishFields::fields([
                                'name' => ['Nom du parcours (anglais)', 'text'],
                                'mention' => ['Mention (anglais)', 'text'],
                                'diploma' => ['Diplôme délivré (anglais)', 'text'],
                                'summary' => ['Résumé (anglais)', 'textarea'],
                                'description' => ['Description (anglais)', 'rich'],
                                'admission_requirements' => ['Conditions d\'admission (anglais)', 'rich'],
                            ]),
                        ]),

                    Tab::make('Médias & brochure')
                        ->icon('heroicon-o-photo')
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                                ->label('Image du parcours')
                                ->image()
                                ->disk('public')
                                ->directory('programs/images')
                                ->imageEditor(),

                            Forms\Components\FileUpload::make('document')
                                ->label('Brochure / programme officiel (PDF de préférence)')
                                ->helperText('Les PDF et les images se lisent directement sur la page de la filière (20 Mo max).')
                                ->disk('public')
                                ->directory('programs/documents')
                                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                                ->maxSize(20480)
                                ->storeFileNamesIn('document_name')
                                ->openable()
                                ->downloadable(),

                            Forms\Components\TextInput::make('document_title')
                                ->label('Titre du document')
                                ->placeholder('Ex : Programme officiel des cours')
                                ->maxLength(255),
                        ])->columns(2),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Parcours')
                    ->description(fn (Program $record) => $record->mention)
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('department.name')
                    ->label('Filière')
                    ->badge()
                    ->sortable(),

                Tables\Columns\TextColumn::make('degree')
                    ->label('Diplôme')
                    ->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('program_degree', $state, $state))
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('duration_years')
                    ->label('Durée')
                    ->suffix(' an(s)'),

                Tables\Columns\TextColumn::make('courses_count')
                    ->label('Cours')
                    ->counts('courses')
                    ->badge(),

                Tables\Columns\IconColumn::make('document')
                    ->label('Brochure')
                    ->icon(fn (?string $state) => $state ? 'heroicon-o-document-text' : 'heroicon-o-minus')
                    ->color(fn (?string $state) => $state ? 'primary' : 'gray'),

                Tables\Columns\IconColumn::make('status')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Filière')
                    ->relationship('department', 'name')
                    ->preload(),

                \App\Filament\Support\LookupField::filter('degree', 'program_degree')
                    ->label('Diplôme')
                    ,
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Program $record) => route('filiere', $record->department->slug) . '#parcours', shouldOpenInNewTab: true)
                    ->visible(fn (Program $record) => $record->status && $record->department?->status),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            CoursesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPrograms::route('/'),
            'create' => CreateProgram::route('/create'),
            'edit' => EditProgram::route('/{record}/edit'),
        ];
    }
}

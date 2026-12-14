<?php

namespace App\Filament\Resources\Alumni;

use App\Filament\Resources\Alumni\Pages\CreateAlumnus;
use App\Filament\Resources\Alumni\Pages\EditAlumnus;
use App\Filament\Resources\Alumni\Pages\ListAlumni;
use App\Models\Alumnus;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Anciens étudiants de l'UPAC (page « Nos alumni » et blocs Témoignages des pages statiques).
 */
class AlumnusResource extends Resource
{
    protected static ?string $model = Alumnus::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $modelLabel = 'alumni';

    protected static ?string $pluralModelLabel = 'Alumni';

    protected static ?string $navigationLabel = 'Alumni';

    protected static ?string $slug = 'alumni';

    protected static string | UnitEnum | null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $recordTitleAttribute = 'name';

    /** Champs de l'alumni, réutilisés pour la création rapide depuis l'éditeur de pages. */
    public static function fields(): array
    {
        return [
            Section::make('Identité')
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Photo')
                        ->image()
                        ->avatar()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('alumni')
                        ->maxSize(8192),
                    Group::make([
                        Forms\Components\TextInput::make('name')
                            ->label('Nom complet')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('current_position')
                            ->label('Fonction actuelle')
                            ->placeholder('Ex : Maire de Parakou, Ministre honoraire, Avocat')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('country')
                            ->label('Pays d\'origine')
                            ->maxLength(80),
                    ])->columnSpan(2),
                ])->columns(3),

            Section::make('Parcours à l\'UPAC')
                ->schema([
                    Forms\Components\TextInput::make('degree')
                        ->label('Diplôme obtenu')
                        ->placeholder('Ex : Master en Droit')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('faculty')
                        ->label('Faculté / filière')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('graduation_year')
                        ->label('Année de sortie')
                        ->numeric()
                        ->minValue(2010)
                        ->maxValue((int) date('Y') + 1),
                ])->columns(3),

            Section::make('Témoignage')
                ->description('Facultatif. Un alumni avec témoignage s\'affiche en grand sur le site ; sans témoignage, en portrait.')
                ->schema([
                    Forms\Components\TextInput::make('headline')
                        ->label('Titre du témoignage')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('testimony')
                        ->label('Texte')
                        ->rows(10),
                ])
                ->collapsible(),

            Section::make('Publication')
                ->schema([
                    Forms\Components\Toggle::make('status')
                        ->label('Visible sur le site')
                        ->default(true),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Mettre en avant')
                        ->helperText('Affiché en premier.'),
                    Forms\Components\TextInput::make('sort')
                        ->label('Ordre d\'affichage')
                        ->numeric()
                        ->default(0),
                ])->columns(3),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::fields())->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('')->disk('public')->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->description(fn (Alumnus $record) => $record->current_position)
                    ->searchable(['name', 'current_position', 'degree'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('degree')
                    ->label('Diplôme')
                    ->description(fn (Alumnus $record) => $record->graduation_year ? 'Promotion ' . $record->graduation_year : null)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('country')->label('Pays')->badge()->color('gray')->sortable(),
                Tables\Columns\IconColumn::make('testimony')
                    ->label('Témoignage')
                    ->state(fn (Alumnus $record) => filled($record->testimony))
                    ->boolean(),
                Tables\Columns\ToggleColumn::make('is_featured')->label('En avant'),
                Tables\Columns\ToggleColumn::make('status')->label('Visible'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('country')
                    ->label('Pays')
                    ->options(fn () => Alumnus::query()->whereNotNull('country')->distinct()->orderBy('country')->pluck('country', 'country')->all()),
                Tables\Filters\TernaryFilter::make('testimony')
                    ->label('Témoignage')
                    ->queries(
                        true: fn ($query) => $query->whereNotNull('testimony')->where('testimony', '!=', ''),
                        false: fn ($query) => $query->where(fn ($q) => $q->whereNull('testimony')->orWhere('testimony', '')),
                    ),
                Tables\Filters\TernaryFilter::make('status')->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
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
            'index' => ListAlumni::route('/'),
            'create' => CreateAlumnus::route('/create'),
            'edit' => EditAlumnus::route('/{record}/edit'),
        ];
    }
}

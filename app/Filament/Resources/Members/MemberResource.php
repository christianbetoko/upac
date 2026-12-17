<?php

namespace App\Filament\Resources\Members;

use App\Filament\Resources\Members\Pages\CreateMember;
use App\Filament\Resources\Members\Pages\EditMember;
use App\Filament\Resources\Members\Pages\ListMembers;
use App\Models\Member;
use BackedEnum;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use UnitEnum;

/**
 * Membres de l'UPAC affichés dans les pages statiques (direction, personnel, corps académique).
 */
class MemberResource extends Resource
{
    protected static ?string $model = Member::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $modelLabel = 'membre';

    protected static ?string $pluralModelLabel = 'Membres de l\'UPAC';

    protected static ?string $navigationLabel = 'Membres de l\'UPAC';

    protected static ?string $slug = 'membres';

    protected static string | UnitEnum | null $navigationGroup = 'Gestion du blog & des contenus';

    protected static ?string $recordTitleAttribute = 'name';

    /** Champs du membre, réutilisés pour la création rapide depuis l'éditeur de pages. */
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
                        ->directory('members')
                        ->maxSize(8192)
                        ->columnSpan(1),
                    \Filament\Schemas\Components\Group::make([
                        Forms\Components\TextInput::make('name')
                            ->label('Nom complet (avec titre)')
                            ->placeholder('Ex : Professeur Jean MUKENDI')
                            ->required()
                            ->maxLength(255),
                        \App\Filament\Support\LookupField::select('category', 'member_category')
                            ->label('Catégorie')
                            
                            ->required()
                            ->native(false),
                        Forms\Components\TextInput::make('role')
                            ->label('Fonction / titre')
                            ->placeholder('Ex : Recteur, Comptable')
                            ->maxLength(255),
                    ])->columnSpan(2),
                    Forms\Components\TextInput::make('department')
                        ->label('Service, faculté ou département')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('country')
                        ->label('Pays d\'origine')
                        ->maxLength(80),
                    Forms\Components\TextInput::make('sort')
                        ->label('Ordre d\'affichage')
                        ->numeric()
                        ->default(0),
                ])->columns(3),

            Section::make('Biographie / témoignage')
                ->description('Facultatif. Biographie affichée dans les pages si besoin.')
                ->schema([
                    Forms\Components\TextInput::make('headline')
                        ->label('Titre du témoignage / accroche')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('bio')
                        ->label('Texte')
                        ->rows(8),
                ])
                ->collapsible(),

            Section::make('Publication')
                ->schema([
                    Forms\Components\Toggle::make('status')
                        ->label('Visible sur le site')
                        ->default(true),
                ]),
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
            ->defaultGroup(Tables\Grouping\Group::make('category')
                ->label('Catégorie')
                ->getTitleFromRecordUsing(fn (Member $record) => $record->categoryLabel() ?? $record->category))
            ->columns([
                Tables\Columns\ImageColumn::make('photo')
                    ->label('')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->description(fn (Member $record) => $record->role)
                    ->searchable(['name', 'role'])
                    ->sortable(),
                Tables\Columns\TextColumn::make('department')
                    ->label('Service / faculté')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('country')
                    ->label('Pays')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('bio')
                    ->label('Témoignage')
                    ->state(fn (Member $record) => filled($record->bio))
                    ->boolean()
                    ->toggleable(),
                Tables\Columns\ToggleColumn::make('status')->label('Visible'),
            ])
            ->filters([
                \App\Filament\Support\LookupField::filter('category', 'member_category')->label('Catégorie'),
                Tables\Filters\TernaryFilter::make('status')->label('Visible'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('categorie')
                        ->label('Changer de catégorie')
                        ->icon('heroicon-o-arrows-right-left')
                        ->schema([
                            \App\Filament\Support\LookupField::select('category', 'member_category')->label('Catégorie')->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['category' => $data['category']]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembers::route('/'),
            'create' => CreateMember::route('/create'),
            'edit' => EditMember::route('/{record}/edit'),
        ];
    }
}

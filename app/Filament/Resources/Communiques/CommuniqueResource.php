<?php

namespace App\Filament\Resources\Communiques;

use App\Filament\Resources\Communiques\Pages\CreateCommunique;
use App\Filament\Resources\Communiques\Pages\EditCommunique;
use App\Filament\Resources\Communiques\Pages\ListCommuniques;
use App\Models\Communique;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class CommuniqueResource extends Resource
{
    protected static ?string $model = Communique::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $pluralModelLabel = 'Communiqués officiels';
    protected static ?string $modelLabel = 'Communiqué';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion du blog & des contenus';
    protected static ?string $recordTitleAttribute = 'title';

    /** Vrai si l'éditeur de texte ne contient rien de lisible (ex. "<p></p>"). */
    public static function richTextIsEmpty(mixed $state): bool
    {
        if (is_array($state)) {
            return ! str_contains(json_encode($state), '"text"') && ! str_contains(json_encode($state), '"image"');
        }

        $state = (string) $state;

        return trim(html_entity_decode(strip_tags($state, '<img>'))) === '' && ! str_contains($state, '<img');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informations du communiqué')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Objet / Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) =>
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                        )
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug / URL unique')
                        ->required()
                        ->maxLength(191)
                        ->unique(Communique::class, 'slug', ignoreRecord: true)
                        ->hint('Généré automatiquement depuis le titre.'),

                    Forms\Components\TextInput::make('reference')
                        ->label('Référence')
                        ->placeholder('Ex : N°012/UPAC/SGA/2026')
                        ->maxLength(255),

                    \App\Filament\Support\LookupField::select('category', 'communique_category')
                        ->label('Catégorie')
                        
                        ->default('administratif')
                        ->required(),

                    Forms\Components\TextInput::make('signatory')
                        ->label('Signataire')
                        ->placeholder('Ex : Le Secrétaire Général Académique')
                        ->maxLength(255),

                    Forms\Components\Textarea::make('summary')
                        ->label('Résumé')
                        ->helperText('Court texte affiché dans la liste des communiqués.')
                        ->rows(3)
                        ->maxLength(500)
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Document officiel')
                ->description('Joignez le communiqué signé (PDF de préférence). Il pourra être lu directement sur le site et téléchargé.')
                ->schema([
                    Forms\Components\FileUpload::make('document')
                        ->label('Fichier du communiqué')
                        ->disk('public')
                        ->directory('communiques')
                        ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(20480)
                        ->storeFileNamesIn('document_name')
                        ->openable()
                        ->downloadable()
                        ->required(fn (Get $get): bool => static::richTextIsEmpty($get('content')))
                        ->validationMessages(['required' => 'Joignez un document ou rédigez le texte du communiqué.'])
                        ->helperText('PDF, JPG, PNG ou WEBP — 20 Mo maximum.'),

                    Forms\Components\RichEditor::make('content')
                        ->label('Texte du communiqué (optionnel si un document est joint)')
                        ->columnSpanFull(),
                ]),

            Section::make('Publication')
                ->schema([
                    Forms\Components\DatePicker::make('published_at')
                        ->label('Date de publication')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->default(now())
                        ->required()
                        ->helperText('Une date future programme la publication.'),

                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options(Communique::STATUSES)
                        ->default('published')
                        ->required(),

                    Forms\Components\Toggle::make('is_pinned')
                        ->label('Communiqué important (épinglé en tête de liste)')
                        ->default(false)
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\IconColumn::make('is_pinned')
                    ->label('')
                    ->icon(fn (bool $state) => $state ? 'heroicon-s-star' : null)
                    ->color('warning'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Objet')
                    ->searchable(['title', 'reference'])
                    ->sortable()
                    ->wrap()
                    ->description(fn (Communique $record) => $record->reference),

                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('communique_category', $state, $state)),

                Tables\Columns\TextColumn::make('published_at')
                    ->label('Publié le')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\IconColumn::make('document')
                    ->label('Document')
                    ->icon(fn (?string $state) => $state ? 'heroicon-o-document-text' : 'heroicon-o-minus')
                    ->color(fn (?string $state) => $state ? 'success' : 'gray'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'published' => 'success',
                        'archived' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state) => Communique::STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Vues')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('downloads_count')
                    ->label('Téléchargements')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                \App\Filament\Support\LookupField::filter('category', 'communique_category')
                    ->label('Catégorie')
                    ,
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(Communique::STATUSES),
                Tables\Filters\TernaryFilter::make('is_pinned')
                    ->label('Épinglés'),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Communique $record) => route('communique-details', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Communique $record) => $record->status === 'published'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommuniques::route('/'),
            'create' => CreateCommunique::route('/create'),
            'edit' => EditCommunique::route('/{record}/edit'),
        ];
    }
}

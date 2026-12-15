<?php

namespace App\Filament\Resources\MediaAlbums;

use App\Filament\Resources\MediaAlbums\Pages\CreateMediaAlbum;
use App\Filament\Resources\MediaAlbums\Pages\EditMediaAlbum;
use App\Filament\Resources\MediaAlbums\Pages\ListMediaAlbums;
use App\Models\MediaAlbum;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class MediaAlbumResource extends Resource
{
    protected static ?string $model = MediaAlbum::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';
    protected static string|UnitEnum|null $navigationGroup = 'Médiathèque';
    protected static ?int $navigationSort = 1;
    protected static ?string $modelLabel = 'Album photo';
    protected static ?string $pluralModelLabel = 'Galerie photos';
    protected static ?string $recordTitleAttribute = 'title';

    /** Ajoute à l'album les photos du téléversement groupé, à la suite des existantes. */
    public static function attachBulkPhotos(MediaAlbum $album, array $paths): void
    {
        $order = (int) $album->photos()->max('sort_order');

        foreach (array_values(array_filter($paths)) as $path) {
            $album->photos()->create(['image' => $path, 'sort_order' => ++$order]);
        }
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make("Informations de l'album")
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label("Titre de l'album")
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug / URL')
                        ->required()
                        ->maxLength(191)
                        ->unique(MediaAlbum::class, 'slug', ignoreRecord: true),
                    Forms\Components\Select::make('category')
                        ->label('Catégorie')
                        ->options(MediaAlbum::CATEGORIES)
                        ->default('campus')
                        ->required(),
                    Forms\Components\DatePicker::make('event_date')
                        ->label("Date de l'événement")
                        ->native(false)
                        ->displayFormat('d/m/Y'),
                    Forms\Components\TextInput::make('location')
                        ->label('Lieu')
                        ->placeholder('Ex : Campus UPAC, Kinshasa')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('cover')
                        ->label('Photo de couverture')
                        ->helperText('Facultatif : à défaut, la première photo de l\'album sert de couverture.')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('medias/albums/couvertures')
                        ->maxSize(8192)
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Ajout rapide de photos')
                ->description('Sélectionnez plusieurs photos d\'un coup : elles s\'ajoutent à la fin de l\'album à l\'enregistrement. Vous pourrez ensuite les légender et les réordonner ci-dessous.')
                ->schema([
                    Forms\Components\FileUpload::make('bulk_photos')
                        ->hiddenLabel()
                        ->multiple()
                        ->image()
                        ->disk('public')
                        ->directory('medias/albums')
                        ->maxSize(10240)
                        ->maxFiles(80)
                        ->panelLayout('grid')
                        ->reorderable()
                        ->helperText('JPG, PNG ou WEBP — 10 Mo maximum par photo, 80 photos par envoi.'),
                ])
                ->collapsible(),

            Section::make("Photos de l'album")
                ->schema([
                    Forms\Components\Repeater::make('photos')
                        ->hiddenLabel()
                        ->relationship()
                        ->orderColumn('sort_order')
                        ->reorderableWithDragAndDrop()
                        ->collapsible()
                        ->grid(3)
                        ->addActionLabel('Ajouter une photo')
                        ->itemLabel(fn (array $state): ?string => $state['caption'] ?? null)
                        ->schema([
                            Forms\Components\FileUpload::make('image')
                                ->hiddenLabel()
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('medias/albums')
                                ->maxSize(10240)
                                ->required(),
                            Forms\Components\TextInput::make('caption')
                                ->label('Légende')
                                ->maxLength(255),
                        ]),
                ]),

            Section::make('Publication')
                ->schema([
                    Forms\Components\DatePicker::make('published_at')
                        ->label('Date de publication')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->default(now())
                        ->required(),
                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options(MediaAlbum::statuses())
                        ->default('published')
                        ->required(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Album à la une')
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->withCount('photos'))
            ->columns([
                Tables\Columns\ImageColumn::make('cover')
                    ->label('')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn (MediaAlbum $record) => $record->coverUrl()),
                Tables\Columns\TextColumn::make('title')
                    ->label('Album')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (MediaAlbum $record) => $record->categoryLabel()),
                Tables\Columns\TextColumn::make('photos_count')
                    ->label('Photos')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Événement')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('À la une')
                    ->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) { 'published' => 'success', 'archived' => 'danger', default => 'gray' })
                    ->formatStateUsing(fn (string $state) => MediaAlbum::statuses()[$state] ?? $state),
                Tables\Columns\TextColumn::make('views_count')
                    ->label('Vues')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Catégorie')->options(MediaAlbum::CATEGORIES),
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(MediaAlbum::statuses()),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (MediaAlbum $record) => route('media.album', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (MediaAlbum $record) => $record->status === 'published'),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMediaAlbums::route('/'),
            'create' => CreateMediaAlbum::route('/create'),
            'edit' => EditMediaAlbum::route('/{record}/edit'),
        ];
    }
}

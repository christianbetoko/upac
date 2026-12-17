<?php

namespace App\Filament\Resources\BrandAssets;

use App\Filament\Resources\BrandAssets\Pages\CreateBrandAsset;
use App\Filament\Resources\BrandAssets\Pages\EditBrandAsset;
use App\Filament\Resources\BrandAssets\Pages\ListBrandAssets;
use App\Models\BrandAsset;
use BackedEnum;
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
use UnitEnum;

class BrandAssetResource extends Resource
{
    protected static ?string $model = BrandAsset::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-swatch';
    protected static string|UnitEnum|null $navigationGroup = 'Médiathèque';
    protected static ?int $navigationSort = 3;
    protected static ?string $modelLabel = 'Ressource de marque';
    protected static ?string $pluralModelLabel = 'Ressources de marque';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Ressource')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Nom')
                        ->placeholder('Ex : Logo principal — fond clair')
                        ->required()
                        ->maxLength(255),
                    \App\Filament\Support\LookupField::select('category', 'brand_asset_category')
                        ->label('Catégorie')
                        
                        ->default('logo')
                        ->required(),
                    Forms\Components\Textarea::make('description')
                        ->label('Description / conseils d\'usage')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('file')
                        ->label('Fichier à télécharger')
                        ->disk('public')
                        ->directory('medias/marque')
                        ->storeFileNamesIn('file_name')
                        ->acceptedFileTypes([
                            'image/png', 'image/jpeg', 'image/webp', 'image/svg+xml', 'application/pdf', 'application/zip',
                            'application/x-zip-compressed', 'application/postscript', 'application/vnd.ms-powerpoint',
                            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                            'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                        ])
                        ->maxSize(51200)
                        ->required()
                        ->downloadable()
                        ->helperText('PNG, JPG, SVG, PDF, ZIP, AI/EPS, PowerPoint ou Word — 50 Mo maximum.')
                        ->columnSpanFull(),
                    Forms\Components\FileUpload::make('preview')
                        ->label('Image d\'aperçu')
                        ->helperText('Facultatif si le fichier est déjà une image.')
                        ->image()
                        ->disk('public')
                        ->directory('medias/marque/apercus')
                        ->maxSize(4096),
                    Forms\Components\Select::make('preview_background')
                        ->label('Fond de l\'aperçu')
                        ->options(['light' => 'Clair', 'dark' => 'Bleu nuit', 'yellow' => 'Jaune UPAC'])
                        ->default('light')
                        ->helperText('Choisissez « Bleu nuit » pour un logo blanc.')
                        ->required(),
                ])->columns(2),

            Section::make('Affichage')
                ->schema([
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Ordre')
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Visible sur le site')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('preview')
                    ->label('')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn (BrandAsset $record) => $record->previewUrl()),
                Tables\Columns\TextColumn::make('title')
                    ->label('Ressource')
                    ->searchable()
                    ->description(fn (BrandAsset $record) => strtoupper($record->extension())),
                Tables\Columns\TextColumn::make('category')
                    ->label('Catégorie')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('brand_asset_category', $state, $state)),
                Tables\Columns\IconColumn::make('is_active')->label('Visible')->boolean(),
                Tables\Columns\TextColumn::make('downloads_count')->label('Téléchargements')->sortable(),
            ])
            ->filters([
                \App\Filament\Support\LookupField::filter('category', 'brand_asset_category')->label('Catégorie'),
            ])
            ->recordActions([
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
            'index' => ListBrandAssets::route('/'),
            'create' => CreateBrandAsset::route('/create'),
            'edit' => EditBrandAsset::route('/{record}/edit'),
        ];
    }
}

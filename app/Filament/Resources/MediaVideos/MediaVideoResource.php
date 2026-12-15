<?php

namespace App\Filament\Resources\MediaVideos;

use App\Filament\Resources\MediaVideos\Pages\CreateMediaVideo;
use App\Filament\Resources\MediaVideos\Pages\EditMediaVideo;
use App\Filament\Resources\MediaVideos\Pages\ListMediaVideos;
use App\Models\MediaVideo;
use App\Support\MediaEmbed;
use BackedEnum;
use Closure;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use UnitEnum;

class MediaVideoResource extends Resource
{
    protected static ?string $model = MediaVideo::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-play-circle';
    protected static string|UnitEnum|null $navigationGroup = 'Médiathèque';
    protected static ?int $navigationSort = 2;
    protected static ?string $modelLabel = 'Vidéo';
    protected static ?string $pluralModelLabel = 'Galerie vidéos';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Vidéo')
                ->description('Publiez la vidéo sur YouTube ou Vimeo, puis collez son lien ici : elle sera lue directement sur le site.')
                ->schema([
                    Forms\Components\TextInput::make('url')
                        ->label('Lien de la vidéo')
                        ->placeholder('https://www.youtube.com/watch?v=…')
                        ->url()
                        ->required()
                        ->live(onBlur: true)
                        ->rules([
                            fn (): Closure => function (string $attribute, $value, Closure $fail) {
                                $parsed = MediaEmbed::parse($value);
                                if (! $parsed || ! MediaEmbed::isVideo($parsed['provider'])) {
                                    $fail('Collez un lien YouTube ou Vimeo valide.');
                                }
                            },
                        ])
                        ->columnSpanFull(),
                    Text::make(function (Get $get) {
                        $parsed = MediaEmbed::parse($get('url'));
                        if (! $parsed || ! MediaEmbed::isVideo($parsed['provider'])) {
                            return 'L\'aperçu apparaîtra ici une fois le lien saisi.';
                        }
                        $src = e(MediaEmbed::embedUrl($parsed['provider'], $parsed['id']));

                        return new HtmlString('<div style="position:relative;max-width:560px;aspect-ratio:16/9;border-radius:12px;overflow:hidden;background:#000"><iframe src="' . $src . '" style="position:absolute;inset:0;width:100%;height:100%;border:0" allow="encrypted-media; picture-in-picture" allowfullscreen loading="lazy"></iframe></div>');
                    })->columnSpanFull(),
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('slug')
                        ->label('Slug / URL')
                        ->required()
                        ->maxLength(191)
                        ->unique(MediaVideo::class, 'slug', ignoreRecord: true),
                    Forms\Components\Select::make('category')
                        ->label('Catégorie')
                        ->options(MediaVideo::CATEGORIES)
                        ->default('campus')
                        ->required(),
                    Forms\Components\TextInput::make('duration')
                        ->label('Durée')
                        ->placeholder('Ex : 12:34')
                        ->maxLength(12),
                    Forms\Components\FileUpload::make('thumbnail')
                        ->label('Miniature personnalisée')
                        ->helperText('Facultatif pour YouTube (la miniature est récupérée automatiquement), conseillé pour Vimeo.')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('medias/videos')
                        ->maxSize(4096),
                    Forms\Components\Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])->columns(2),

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
                        ->options(MediaVideo::statuses())
                        ->default('published')
                        ->required(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Vidéo à la une (mise en avant en haut de la galerie)')
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('')
                    ->disk('public')
                    ->width(96)
                    ->height(54)
                    ->defaultImageUrl(fn (MediaVideo $record) => $record->thumbnailUrl()),
                Tables\Columns\TextColumn::make('title')
                    ->label('Vidéo')
                    ->searchable()
                    ->sortable()
                    ->wrap()
                    ->description(fn (MediaVideo $record) => $record->categoryLabel() . ' · ' . $record->providerLabel()),
                Tables\Columns\TextColumn::make('duration')->label('Durée')->toggleable(),
                Tables\Columns\TextColumn::make('published_at')->label('Publiée le')->date('d/m/Y')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('À la une')->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) { 'published' => 'success', 'archived' => 'danger', default => 'gray' })
                    ->formatStateUsing(fn (string $state) => MediaVideo::statuses()[$state] ?? $state),
                Tables\Columns\TextColumn::make('views_count')->label('Lectures')->sortable()->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Catégorie')->options(MediaVideo::CATEGORIES),
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(MediaVideo::statuses()),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (MediaVideo $record) => route('media.videos', ['video' => $record->slug]), shouldOpenInNewTab: true)
                    ->visible(fn (MediaVideo $record) => $record->status === 'published'),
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
            'index' => ListMediaVideos::route('/'),
            'create' => CreateMediaVideo::route('/create'),
            'edit' => EditMediaVideo::route('/{record}/edit'),
        ];
    }
}

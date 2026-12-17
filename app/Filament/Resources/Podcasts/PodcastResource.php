<?php

namespace App\Filament\Resources\Podcasts;

use App\Filament\Resources\Podcasts\Pages\CreatePodcast;
use App\Filament\Resources\Podcasts\Pages\EditPodcast;
use App\Filament\Resources\Podcasts\Pages\ListPodcasts;
use App\Models\Podcast;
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
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class PodcastResource extends Resource
{
    protected static ?string $model = Podcast::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-microphone';
    protected static string|UnitEnum|null $navigationGroup = 'Médiathèque';
    protected static ?int $navigationSort = 5;
    protected static ?string $modelLabel = 'Épisode';
    protected static ?string $pluralModelLabel = 'Podcasts & interviews';
    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make("L'épisode")
                ->schema([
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
                        ->unique(Podcast::class, 'slug', ignoreRecord: true),
                    \App\Filament\Support\LookupField::select('type', 'podcast_type')
                        ->label('Type')
                        
                        ->default('podcast')
                        ->required()
                        ->live(),
                    Forms\Components\TextInput::make('episode_number')
                        ->label("Numéro d'épisode")
                        ->numeric()
                        ->minValue(1)
                        ->visible(fn (Get $get) => $get('type') === 'podcast'),
                    Forms\Components\TextInput::make('duration')
                        ->label('Durée')
                        ->placeholder('Ex : 32:15')
                        ->maxLength(12),
                    Forms\Components\TextInput::make('host_name')
                        ->label('Animé par')
                        ->maxLength(255),
                    Forms\Components\Textarea::make('summary')
                        ->label('Résumé')
                        ->helperText('Affiché dans la liste des épisodes.')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Forms\Components\RichEditor::make('content')
                        ->label("Notes de l'épisode (sujets abordés, liens…)")
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Invité(e)')
                ->schema([
                    Forms\Components\TextInput::make('guest_name')->label('Nom')->maxLength(255),
                    Forms\Components\TextInput::make('guest_role')->label('Fonction')->placeholder('Ex : Doyenne de la Faculté des Sciences')->maxLength(255),
                    Forms\Components\FileUpload::make('guest_photo')
                        ->label('Photo')
                        ->image()
                        ->avatar()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('medias/podcasts/invites')
                        ->maxSize(4096),
                ])->columns(2)
                ->collapsible(),

            Section::make('Écoute')
                ->description('Téléversez le fichier audio, ou collez le lien de l\'épisode sur YouTube, Spotify ou SoundCloud (au moins l\'un des deux).')
                ->schema([
                    Forms\Components\FileUpload::make('audio_file')
                        ->label('Fichier audio')
                        ->disk('public')
                        ->directory('medias/podcasts/audio')
                        ->acceptedFileTypes(['audio/mpeg', 'audio/mp3', 'audio/mp4', 'audio/x-m4a', 'audio/aac', 'audio/ogg', 'audio/wav', 'audio/x-wav', 'audio/webm'])
                        ->maxSize(102400)
                        ->required(fn (Get $get) => blank($get('media_url')))
                        ->validationMessages(['required' => 'Ajoutez un fichier audio ou un lien d\'écoute.'])
                        ->helperText('MP3, M4A, AAC, OGG ou WAV — 100 Mo maximum.'),
                    Forms\Components\TextInput::make('media_url')
                        ->label("Lien d'écoute")
                        ->placeholder('https://open.spotify.com/episode/… ou https://youtu.be/…')
                        ->url()
                        ->rules([
                            fn (): Closure => function (string $attribute, $value, Closure $fail) {
                                if (filled($value) && ! MediaEmbed::isSupported($value)) {
                                    $fail('Lien non reconnu : utilisez un lien YouTube, Vimeo, Spotify ou SoundCloud.');
                                }
                            },
                        ]),
                    Forms\Components\FileUpload::make('cover')
                        ->label('Visuel de l\'épisode')
                        ->helperText('Carré de préférence. À défaut : photo de l\'invité ou miniature YouTube.')
                        ->image()
                        ->imageEditor()
                        ->disk('public')
                        ->directory('medias/podcasts')
                        ->maxSize(4096)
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
                        ->options(Podcast::statuses())
                        ->default('published')
                        ->required(),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Épisode à la une')
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover')
                    ->label('')
                    ->disk('public')
                    ->square()
                    ->defaultImageUrl(fn (Podcast $record) => $record->coverUrl()),
                Tables\Columns\TextColumn::make('title')
                    ->label('Épisode')
                    ->searchable(['title', 'guest_name'])
                    ->sortable()
                    ->wrap()
                    ->description(fn (Podcast $record) => trim($record->label() . ($record->guest_name ? ' · ' . $record->guest_name : ''))),
                Tables\Columns\TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('podcast_type', $state, $state)),
                Tables\Columns\TextColumn::make('published_at')->label('Publié le')->date('d/m/Y')->sortable(),
                Tables\Columns\IconColumn::make('is_featured')->label('À la une')->boolean(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state) => match ($state) { 'published' => 'success', 'archived' => 'danger', default => 'gray' })
                    ->formatStateUsing(fn (string $state) => Podcast::statuses()[$state] ?? $state),
                Tables\Columns\TextColumn::make('plays_count')->label('Écoutes')->sortable()->toggleable(),
            ])
            ->filters([
                \App\Filament\Support\LookupField::filter('type', 'podcast_type')->label('Type'),
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(Podcast::statuses()),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Podcast $record) => route('media.podcast', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Podcast $record) => $record->status === 'published'),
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
            'index' => ListPodcasts::route('/'),
            'create' => CreatePodcast::route('/create'),
            'edit' => EditPodcast::route('/{record}/edit'),
        ];
    }
}

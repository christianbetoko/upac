<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\CreateEvent;
use App\Filament\Resources\Events\Pages\EditEvent;
use App\Filament\Resources\Events\Pages\ListEvents;
use App\Filament\Resources\Events\RelationManagers\ParticipantsRelationManager;
use App\Filament\Resources\Events\RelationManagers\SpeakersRelationManager;
use App\Models\Event;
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

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $pluralModelLabel = 'Événements';
    protected static ?string $modelLabel = 'Événement';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion des événements';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'title';

    public const STATUSES = [
        'draft' => 'Brouillon',
        'published' => 'Publié',
        'archived' => 'Archivé',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // SECTION 1 : INFORMATIONS GÉNÉRALES
            Section::make('Informations générales')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (string $operation, ?string $state, Set $set) =>
                            $operation === 'create' ? $set('slug', Str::slug($state)) : null
                        ),

                    Forms\Components\TextInput::make('slug')
                        ->label('Slug / URL unique')
                        ->required()
                        ->unique(Event::class, 'slug', ignoreRecord: true)
                        ->maxLength(191)
                        ->hint('Généré automatiquement depuis le titre.'),

                    Forms\Components\Select::make('user_id')
                        ->label('Auteur')
                        ->relationship('user', 'name')
                        ->default(fn () => auth()->id())
                        ->required()
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('status')
                        ->label('Statut')
                        ->options(self::STATUSES)
                        ->default('draft')
                        ->required()
                        ->helperText('Seuls les événements « Publié » sont visibles sur le site.'),

                    Forms\Components\RichEditor::make('description')
                        ->label('Description')
                        ->required()
                        ->columnSpanFull(),
                ])->columns(2),

            Section::make('Médias & Illustrations')
                ->schema([
                    Forms\Components\FileUpload::make('image_cover')
                        ->label('Image de couverture')
                        ->image()
                        ->disk('public')
                        ->directory('events/covers')
                        ->imageEditor()
                        ->columnSpanFull(),
                ]),

            // SECTION 2 : DATE ET LIEU
            Section::make('Date, Horaire & Emplacement')
                ->schema([
                    Forms\Components\DatePicker::make('event_date')
                        ->label('Date de l\'événement')
                        ->native(false)
                        ->displayFormat('d/m/Y')
                        ->required(),

                    Forms\Components\TimePicker::make('event_start_time')
                        ->label('Heure de début')
                        ->seconds(false),

                    Forms\Components\TimePicker::make('event_end_time')
                        ->label('Heure de fin')
                        ->seconds(false)
                        ->after('event_start_time'),

                    Forms\Components\Toggle::make('is_online')
                        ->label('Événement en ligne')
                        ->live()
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('location')
                        ->label('Lieu physique')
                        ->placeholder('Ex : Auditorium U.PA.C, Kinshasa')
                        ->helperText('Utilisé aussi pour afficher la carte sur la page de l\'événement.')
                        ->hidden(fn (Get $get): bool => (bool) $get('is_online'))
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('online_link')
                        ->label('Lien de la réunion / Live')
                        ->url()
                        ->visible(fn (Get $get): bool => (bool) $get('is_online'))
                        ->maxLength(255)
                        ->columnSpanFull(),
                ])->columns(3),

            // SECTION 3 : INSCRIPTIONS & BILLETTERIE
            Section::make('Inscriptions & Billetterie')
                ->description('Laissez le prix vide pour un événement gratuit. Les événements payants sont réglés en ligne via FlexPay (Mobile Money ou carte).')
                ->schema([
                    Forms\Components\Toggle::make('registration_enabled')
                        ->label('Inscriptions en ligne ouvertes')
                        ->default(true)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('ticket_price')
                        ->label('Prix du billet')
                        ->numeric()
                        ->minValue(0)
                        ->step('0.01')
                        ->placeholder('Gratuit'),

                    Forms\Components\Select::make('money')
                        ->label('Devise')
                        ->options([
                            'USD' => 'USD ($)',
                            'CDF' => 'CDF (FC)',
                            'EUR' => 'EUR (€)',
                        ])
                        ->default('USD')
                        ->required(),

                    Forms\Components\TextInput::make('available_tickets')
                        ->label('Nombre de places')
                        ->numeric()
                        ->minValue(1)
                        ->placeholder('Illimité'),

                    Forms\Components\TextInput::make('views_count')
                        ->label('Nombre de vues')
                        ->disabled()
                        ->dehydrated(false)
                        ->default(0),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('event_date', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('image_cover')
                    ->label('Image')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('Date')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_online')
                    ->label('En ligne')
                    ->boolean()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('ticket_price')
                    ->label('Prix')
                    ->formatStateUsing(fn (Event $record) => $record->priceLabel())
                    ->placeholder('Gratuit')
                    ->sortable(),

                Tables\Columns\TextColumn::make('confirmed_participants_count')
                    ->label('Inscrits')
                    ->counts(['participants as confirmed_participants_count' => fn ($query) => $query->confirmed()])
                    ->formatStateUsing(fn (Event $record, $state) => $record->available_tickets ? "{$state} / {$record->available_tickets}" : $state)
                    ->badge()
                    ->sortable(),

                Tables\Columns\IconColumn::make('registration_enabled')
                    ->label('Inscriptions')
                    ->boolean()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'gray',
                        'published' => 'success',
                        'archived' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => self::STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Vues')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date Création')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options(self::STATUSES),

                Tables\Filters\TernaryFilter::make('is_online')
                    ->label('Format')
                    ->placeholder('Tous les événements')
                    ->trueLabel('En ligne')
                    ->falseLabel('Présentiel'),

                Tables\Filters\TernaryFilter::make('upcoming')
                    ->label('Période')
                    ->placeholder('Toutes les dates')
                    ->trueLabel('À venir')
                    ->falseLabel('Passés')
                    ->queries(
                        true: fn ($query) => $query->upcoming(),
                        false: fn ($query) => $query->past(),
                    ),
            ])
            ->recordActions([
                Action::make('voir')
                    ->label('Voir sur le site')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Event $record) => route('event-details', $record->slug), shouldOpenInNewTab: true)
                    ->visible(fn (Event $record) => $record->status === 'published'),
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
            SpeakersRelationManager::class,
            ParticipantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEvents::route('/'),
            'create' => CreateEvent::route('/create'),
            'edit' => EditEvent::route('/{record}/edit'),
        ];
    }
}

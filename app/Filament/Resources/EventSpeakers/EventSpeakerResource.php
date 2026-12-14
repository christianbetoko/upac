<?php

namespace App\Filament\Resources\EventSpeakers;

use App\Filament\Resources\EventSpeakers\Pages\CreateEventSpeaker;
use App\Filament\Resources\EventSpeakers\Pages\EditEventSpeaker;
use App\Filament\Resources\EventSpeakers\Pages\ListEventSpeakers;
use App\Models\EventSpeaker;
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

class EventSpeakerResource extends Resource
{
    protected static ?string $model = EventSpeaker::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $pluralModelLabel = 'Intervenants';
    protected static ?string $modelLabel = 'Intervenant';
    protected static string | UnitEnum | null $navigationGroup = 'Gestion des événements';
    protected static ?int $navigationSort = 2;
    protected static ?string $recordTitleAttribute = 'name';

    /**
     * Champs d'un intervenant, réutilisés dans le gestionnaire
     * des intervenants de la fiche événement.
     */
    public static function speakerFields(): array
    {
        return [
            Section::make('Identité de l\'intervenant')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nom complet')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('title')
                        ->label('Titre / Fonction')
                        ->placeholder('Ex : Professeur, Directeur, Doyen...')
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('image')
                        ->label('Photo')
                        ->image()
                        ->disk('public')
                        ->directory('events/speakers')
                        ->imageEditor(),

                    Forms\Components\Textarea::make('bio')
                        ->label('Biographie')
                        ->rows(4)
                        ->maxLength(65535),
                ])->columns(2),

            Section::make('Contacts & Réseaux sociaux')
                ->schema([
                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->tel()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('linkedin')->label('LinkedIn')->url()->maxLength(255),
                    Forms\Components\TextInput::make('facebook')->label('Facebook')->url()->maxLength(255),
                    Forms\Components\TextInput::make('twitter')->label('X (Twitter)')->url()->maxLength(255),
                    Forms\Components\TextInput::make('instagram')->label('Instagram')->url()->maxLength(255),
                    Forms\Components\TextInput::make('tiktok')->label('TikTok')->url()->maxLength(255),
                    Forms\Components\TextInput::make('youtube')->label('YouTube')->url()->maxLength(255),
                ])->columns(2)
                ->collapsible(),

            Section::make('Statut & Paramètres')
                ->schema([
                    Forms\Components\Toggle::make('status')
                        ->label('Intervenant actif et visible sur le site')
                        ->default(true)
                        ->required(),
                ]),
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components(static::speakerFields());
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Fonction')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('events_count')
                    ->label('Événements')
                    ->counts('events')
                    ->badge()
                    ->sortable(),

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
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Statut')
                    ->trueLabel('Uniquement les intervenants actifs')
                    ->falseLabel('Uniquement les intervenants inactifs'),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEventSpeakers::route('/'),
            'create' => CreateEventSpeaker::route('/create'),
            'edit' => EditEventSpeaker::route('/{record}/edit'),
        ];
    }
}

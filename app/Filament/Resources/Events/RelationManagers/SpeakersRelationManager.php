<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Filament\Resources\EventSpeakers\EventSpeakerResource;
use App\Models\EventSpeakerRelation;
use Filament\Actions\AttachAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DetachAction;
use Filament\Actions\DetachBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SpeakersRelationManager extends RelationManager
{
    protected static string $relationship = 'speakers';

    protected static ?string $title = 'Intervenants';
    protected static ?string $modelLabel = 'Intervenant';
    protected static ?string $pluralModelLabel = 'Intervenants';

    /** Champs propres à la participation de l'intervenant à CET événement (table pivot). */
    protected static function pivotFields(): array
    {
        return [
            Forms\Components\Select::make('role')
                ->label('Rôle dans l\'événement')
                ->options(EventSpeakerRelation::ROLES)
                ->default('guest')
                ->required(),
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            ...EventSpeakerResource::speakerFields(),
            Section::make('Participation à cet événement')
                ->schema(static::pivotFields()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nom')
                    ->searchable(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Fonction'),

                Tables\Columns\TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => EventSpeakerRelation::ROLES[$state] ?? '-'),

            ])
            ->headerActions([
                AttachAction::make()
                    ->label('Ajouter un intervenant existant')
                    ->preloadRecordSelect()
                    ->schema(fn (AttachAction $action): array => [
                        $action->getRecordSelect()->label('Intervenant'),
                        ...static::pivotFields(),
                    ]),
                CreateAction::make()->label('Créer un intervenant'),
            ])
            ->recordActions([
                EditAction::make(),
                DetachAction::make()->label('Retirer'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DetachBulkAction::make()->label('Retirer la sélection'),
                ]),
            ]);
    }
}

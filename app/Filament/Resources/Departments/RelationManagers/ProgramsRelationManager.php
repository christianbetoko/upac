<?php

namespace App\Filament\Resources\Departments\RelationManagers;

use App\Filament\Resources\Programs\ProgramResource;
use App\Models\Program;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Parcours (Licence, Master...) de la filière. L'édition complète se fait dans « Parcours & Programmes ».
 */
class ProgramsRelationManager extends RelationManager
{
    protected static string $relationship = 'programs';

    protected static ?string $title = 'Parcours & diplômes';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Parcours')->description(fn (Program $record) => $record->mention)->wrap(),
                Tables\Columns\TextColumn::make('degree')->label('Diplôme')->formatStateUsing(fn (string $state) => \App\Models\LookupOption::label('program_degree', $state, $state))->badge(),
                Tables\Columns\TextColumn::make('duration_years')->label('Durée')->suffix(' an(s)'),
                Tables\Columns\TextColumn::make('courses_count')->label('Cours')->counts('courses')->badge(),
                Tables\Columns\IconColumn::make('status')->label('Visible')->boolean(),
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Nouveau parcours')
                    ->icon('heroicon-o-plus')
                    ->url(fn () => ProgramResource::getUrl('create')),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Modifier le parcours et ses cours')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn (Program $record) => ProgramResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}

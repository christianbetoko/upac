<?php

namespace App\Filament\Resources\Programs\RelationManagers;

use App\Models\ProgramCourse;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

/**
 * Programme des cours d'un parcours, groupé par semestre.
 */
class CoursesRelationManager extends RelationManager
{
    protected static string $relationship = 'courses';

    protected static ?string $title = 'Programme des cours';

    protected static ?string $modelLabel = 'cours';

    protected static ?string $pluralModelLabel = 'cours';

    protected static function semesterOptions(): array
    {
        return collect(range(1, 10))->mapWithKeys(fn ($s) => [$s => 'Semestre ' . $s])->all();
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('semester')
                ->label('Semestre')
                ->options(static::semesterOptions())
                ->default(fn () => ($this->getOwnerRecord()->courses()->max('semester')) ?: 1)
                ->required()
                ->native(false),

            \App\Filament\Support\LookupField::select('unit_type', 'course_unit_type')
                ->label('Type d\'unité')
                
                ->placeholder('Aucun')
                ->native(false),

            Forms\Components\TextInput::make('code')
                ->label('Code UE')
                ->placeholder('Ex : ALG1113')
                ->maxLength(30),

            Forms\Components\TextInput::make('group_title')
                ->label('UE parente (pour un EC)')
                ->placeholder('Ex : Physique & électronique')
                ->maxLength(255),

            Forms\Components\TextInput::make('title')
                ->label('Intitulé')
                ->required()
                ->maxLength(255)
                ->columnSpanFull(),

            Forms\Components\Textarea::make('description')
                ->label('Description / note (optionnelle)')
                ->rows(2)
                ->columnSpanFull(),

            Forms\Components\TextInput::make('cm_hours')->label('CM (heures)')->numeric()->minValue(0)->default(0)->required(),
            Forms\Components\TextInput::make('td_hours')->label('TD (heures)')->numeric()->minValue(0)->default(0)->required(),
            Forms\Components\TextInput::make('tp_hours')->label('TP (heures)')->numeric()->minValue(0)->default(0)->required(),
            Forms\Components\TextInput::make('credits')->label('Crédits')->numeric()->minValue(0)->maxValue(60)->default(0)->required(),
        ])->columns(4);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->reorderable('sort')
            ->defaultSort('sort')
            ->paginated(false)
            ->groups([
                Group::make('semester')
                    ->label('Semestre')
                    ->getTitleFromRecordUsing(fn (ProgramCourse $record) => 'Semestre ' . $record->semester)
                    ->collapsible(),
            ])
            ->defaultGroup('semester')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->fontFamily('mono')
                    ->searchable()
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('title')
                    ->label('Intitulé')
                    ->description(fn (ProgramCourse $record) => $record->group_title)
                    ->searchable()
                    ->wrap(),

                Tables\Columns\TextColumn::make('unit_type')
                    ->label('Type')
                    ->formatStateUsing(fn (?string $state) => \App\Models\LookupOption::label('course_unit_type', $state, $state))
                    ->badge()
                    ->color(fn (?string $state) => match ($state) {
                        'majeure' => 'primary',
                        'mineure' => 'info',
                        'decouverte' => 'warning',
                        'stage' => 'success',
                        default => 'gray',
                    })
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('cm_hours')->label('CM')->suffix(' h')->alignCenter()->summarize(Sum::make()->label('')->suffix(' h')),
                Tables\Columns\TextColumn::make('td_hours')->label('TD')->suffix(' h')->alignCenter()->summarize(Sum::make()->label('')->suffix(' h')),
                Tables\Columns\TextColumn::make('tp_hours')->label('TP')->suffix(' h')->alignCenter()->summarize(Sum::make()->label('')->suffix(' h')),
                Tables\Columns\TextColumn::make('credits')
                    ->label('Crédits')
                    ->badge()
                    ->alignCenter()
                    ->summarize(Sum::make()->label('Crédits')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('semester')
                    ->label('Semestre')
                    ->options(static::semesterOptions()),
                \App\Filament\Support\LookupField::filter('unit_type', 'course_unit_type')
                    ->label('Type d\'unité')
                    ,
            ])
            ->headerActions([
                CreateAction::make()->label('Ajouter un cours'),
            ])
            ->recordActions([
                EditAction::make(),
                ReplicateAction::make()->label('Dupliquer'),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('moveSemester')
                        ->label('Déplacer vers un semestre')
                        ->icon('heroicon-o-arrows-right-left')
                        ->schema([
                            Forms\Components\Select::make('semester')
                                ->label('Semestre')
                                ->options(static::semesterOptions())
                                ->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['semester' => $data['semester']]))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

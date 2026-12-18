<?php

namespace App\Filament\Resources\ProgramRequests\Pages;

use App\Filament\Resources\ProgramRequests\ProgramRequestResource;
use App\Models\Department;
use App\Models\Level;
use App\Models\Program;
use App\Models\ProgramRequest;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;

class ManageProgramRequests extends ManageRecords
{
    protected static string $resource = ProgramRequestResource::class;

    public function getSubheading(): ?string
    {
        return 'Une demande par filière et par niveau. Copiez le lien de chaque ligne et envoyez-le au responsable : il remplit le programme en ligne, sans compte.';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Générer toutes les demandes')
                ->icon('heroicon-o-sparkles')
                ->schema([
                    Forms\Components\Select::make('departments')
                        ->label('Filières')
                        ->multiple()
                        ->options(Department::orderBy('name')->pluck('name', 'id'))
                        ->default(Department::where('status', true)->pluck('id')->all())
                        ->required(),
                    Forms\Components\DatePicker::make('due_date')->label('À rendre avant le')->native(false)->displayFormat('d/m/Y'),
                ])
                ->modalDescription('Crée une demande pour chaque niveau de chaque filière choisie. Les demandes qui existent déjà ne sont pas touchées.')
                ->modalSubmitActionLabel('Générer')
                ->action(function (array $data) {
                    $created = 0;
                    $levels = Level::whereIn('department_id', $data['departments'])->get();
                    foreach ($levels as $level) {
                        $request = ProgramRequest::firstOrNew(['department_id' => $level->department_id, 'level_id' => $level->id]);
                        if ($request->exists) {
                            continue;
                        }
                        $request->setRelation('level', $level);
                        // Parcours pré-sélectionné s'il n'y en a qu'un pour ce cycle
                        $programs = Program::where('department_id', $level->department_id)->where('degree', $request->degree())->pluck('id');
                        $request->fill([
                            'program_id' => $programs->count() === 1 ? $programs->first() : null,
                            'due_date' => $data['due_date'] ?? null,
                            'status' => 'pending',
                        ])->save();
                        $created++;
                    }
                    $without = Department::whereIn('id', $data['departments'])->whereDoesntHave('levels')->pluck('name');

                    Notification::make()
                        ->success()
                        ->title($created ? "$created demande(s) créée(s)" : 'Aucune nouvelle demande')
                        ->body($without->isNotEmpty() ? 'Sans niveau défini (à créer dans Niveaux) : ' . $without->implode(', ') . '.' : null)
                        ->send();
                }),
            CreateAction::make()->label('Nouvelle demande'),
        ];
    }
}

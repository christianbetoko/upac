<?php

namespace App\Filament\Resources\ProgramRequests;

use App\Filament\Resources\ProgramRequests\Pages\ManageProgramRequests;
use App\Models\Department;
use App\Models\Level;
use App\Models\Program;
use App\Models\ProgramRequest;
use BackedEnum;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Collecte des programmes de cours : une demande par filière et par niveau, envoyée par un lien privé.
 * Les réponses reçues sont vérifiées ici puis importées dans le parcours (Formations).
 */
class ProgramRequestResource extends Resource
{
    protected static ?string $model = ProgramRequest::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static string|UnitEnum|null $navigationGroup = 'Informations & Paramètres du Site';

    protected static ?string $navigationLabel = 'Collecte des programmes';

    protected static ?string $modelLabel = 'demande de programme';

    protected static ?string $pluralModelLabel = 'Collecte des programmes';

    public static function getNavigationBadge(): ?string
    {
        $count = ProgramRequest::where('status', 'submitted')->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    /** Parcours de la filière qui correspondent au cycle du niveau (licence, master…). */
    public static function programOptions(?int $departmentId, ?int $levelId = null): array
    {
        if (! $departmentId) {
            return [];
        }
        $degree = $levelId ? (new ProgramRequest(['level_id' => $levelId]))->setRelation('level', Level::find($levelId))->degree() : null;

        return Program::where('department_id', $departmentId)
            ->when($degree, fn ($q) => $q->where(fn ($q) => $q->where('degree', $degree)->orWhereNull('degree')))
            ->orderBy('name')->pluck('name', 'id')->all();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\Select::make('department_id')
                ->label('Filière')
                ->options(fn () => Department::orderBy('name')->pluck('name', 'id'))
                ->required()
                ->live()
                ->disabledOn('edit'),
            Forms\Components\Select::make('level_id')
                ->label('Niveau')
                ->options(fn (Get $get) => Level::where('department_id', $get('department_id'))->orderBy('code')->pluck('name', 'id'))
                ->required()
                ->live()
                ->disabledOn('edit')
                ->helperText('Les niveaux se gèrent dans Informations & Paramètres du Site → Niveaux.'),
            Forms\Components\Select::make('program_id')
                ->label('Parcours à mettre à jour sur le site')
                ->options(fn (Get $get) => static::programOptions($get('department_id'), $get('level_id')))
                ->helperText('Facultatif à l\'envoi : sert à pré-remplir le formulaire avec le programme actuel, puis à importer les réponses.'),
            Forms\Components\DatePicker::make('due_date')->label('À rendre avant le')->native(false)->displayFormat('d/m/Y'),
            Forms\Components\Select::make('status')
                ->label('Statut')
                ->options(ProgramRequest::STATUSES)
                ->visibleOn('edit')
                ->helperText('« En cours de saisie » rouvre le formulaire pour la filière.'),
            Forms\Components\Textarea::make('admin_note')->label('Note interne (non visible par la filière)')->rows(2),
        ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('department.name')->label('Filière')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('level.name')->label('Niveau')->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => ProgramRequest::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => ProgramRequest::STATUS_COLORS[$state] ?? 'gray'),
                Tables\Columns\TextColumn::make('link')
                    ->label('Lien à envoyer')
                    ->state(fn () => 'Copier le lien')
                    ->icon('heroicon-o-link')
                    ->color('primary')
                    ->copyable()
                    ->copyableState(fn (ProgramRequest $record) => $record->url())
                    ->copyMessage('Lien copié : envoyez-le à la filière'),
                Tables\Columns\TextColumn::make('respondent_name')->label('Rempli par')->placeholder('—')->description(fn (ProgramRequest $r) => $r->respondent_role),
                Tables\Columns\TextColumn::make('program.name')->label('Parcours')->placeholder('À choisir')->limit(30)->toggleable(),
                Tables\Columns\TextColumn::make('due_date')->label('Échéance')->date('d/m/Y')->sortable()->placeholder('—')
                    ->color(fn (ProgramRequest $r) => $r->due_date?->isPast() && $r->isEditable() ? 'danger' : null),
                Tables\Columns\TextColumn::make('submitted_at')->label('Reçu le')->dateTime('d/m/Y H:i')->sortable()->placeholder('—'),
            ])
            ->defaultSort('department_id')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(ProgramRequest::STATUSES),
                Tables\Filters\SelectFilter::make('department_id')->label('Filière')->relationship('department', 'name'),
            ])
            ->recordActions([
                Actions\Action::make('preview')
                    ->label('Voir')
                    ->icon('heroicon-o-eye')
                    ->color('gray')
                    ->modalHeading(fn (ProgramRequest $r) => $r->title())
                    ->modalWidth('6xl')
                    ->modalContent(fn (ProgramRequest $r) => view('filament.program-request-preview', ['record' => $r]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Fermer'),
                Actions\Action::make('open')
                    ->label('Ouvrir le formulaire')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (ProgramRequest $r) => $r->url(), shouldOpenInNewTab: true),
                Actions\ActionGroup::make([
                    Actions\Action::make('validate')
                        ->label('Valider')
                        ->icon('heroicon-o-check-badge')
                        ->color('success')
                        ->visible(fn (ProgramRequest $r) => $r->status === 'submitted')
                        ->action(fn (ProgramRequest $r) => $r->update(['status' => 'validated'])),
                    Actions\Action::make('reopen')
                        ->label('Rouvrir pour correction')
                        ->icon('heroicon-o-lock-open')
                        ->color('warning')
                        ->visible(fn (ProgramRequest $r) => ! $r->isEditable())
                        ->requiresConfirmation()
                        ->modalDescription('La filière pourra de nouveau modifier ses réponses avec le même lien.')
                        ->action(fn (ProgramRequest $r) => $r->update(['status' => 'draft'])),
                    Actions\Action::make('import')
                        ->label('Importer sur le site')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('primary')
                        ->visible(fn (ProgramRequest $r) => in_array($r->status, ['submitted', 'validated', 'imported'], true))
                        ->schema(fn (ProgramRequest $r) => [
                            Forms\Components\Select::make('program_id')
                                ->label('Parcours à mettre à jour')
                                ->options(static::programOptions($r->department_id, $r->level_id))
                                ->default($r->program_id)
                                ->required(),
                        ])
                        ->modalDescription(fn (ProgramRequest $r) => 'Les UE des semestres ' . implode(' et ', $r->programSemesters()) . ' du parcours seront remplacées par celles reçues. Les autres semestres ne changent pas. Compétences, métiers, mention et diplôme sont mis à jour s\'ils ont été remplis.')
                        ->modalSubmitActionLabel('Importer')
                        ->action(function (ProgramRequest $r, array $data) {
                            $r->update(['program_id' => $data['program_id']]);
                            $count = $r->fresh(['program.courses', 'level'])->importIntoProgram();
                            Notification::make()->success()->title("$count UE importées dans le parcours")->send();
                        }),
                    Actions\EditAction::make(),
                    Actions\DeleteAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProgramRequests::route('/')];
    }
}

<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Admissions\AdmissionResource;
use App\Models\Admission;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/** Les derniers dossiers d'admission reçus. */
class LatestAdmissions extends TableWidget
{
    /** Admissions : rôles qui consultent les dossiers (Admissions, Finance) et super-administrateurs. */
    public static function canView(): bool
    {
        return (bool) auth()->user()?->canRead(\App\Models\Admission::class);
    }

    protected static ?int $sort = 14;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Derniers dossiers reçus')
            ->description('Les 8 demandes d\'admission les plus récentes.')
            ->query(Admission::query()->with(['department', 'level'])->latest()->limit(8))
            ->paginated(false)
            ->recordUrl(fn (Admission $record) => AdmissionResource::getUrl('view', ['record' => $record]))
            ->columns([
                TextColumn::make('code')->label('Code')->fontFamily('mono')->weight('bold'),
                TextColumn::make('last_name')->label('Candidat')
                    ->formatStateUsing(fn ($state, Admission $record) => trim($record->first_name . ' ' . $record->middle_name . ' ' . $record->last_name)),
                TextColumn::make('department.name')->label('Filière')->limit(30)->placeholder('—'),
                TextColumn::make('level.name')->label('Niveau')->placeholder('—'),
                TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn ($state) => ['pending' => 'En attente', 'approved' => 'Approuvé', 'rejected' => 'Rejeté'][$state] ?? $state)
                    ->color(fn ($state) => ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('payment_status')->label('Frais')->badge()
                    ->formatStateUsing(fn ($state) => Admission::PAYMENT_STATUSES[$state] ?? 'Non payé')
                    ->color(fn ($state) => ['paid' => 'success', 'pending' => 'warning', 'failed' => 'danger'][$state] ?? 'gray'),
                TextColumn::make('created_at')->label('Reçu')->since()->sortable(),
            ]);
    }
}

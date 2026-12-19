<?php

namespace App\Filament\Resources\Admissions;

use App\Filament\Resources\AdmissionResource\Pages;
use App\Filament\Resources\Admissions\Pages\ViewAdmission;
use App\Filament\Resources\Admissions\Pages\ListAdmissions;
use BackedEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Tables;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Models\Admission;
use Illuminate\Support\Str;
use Filament\Actions\ViewAction;
use Filament\Actions\Action; // Utile aussi pour ton action personnalisée "changeStat
class AdmissionResource extends Resource
{
    protected static ?string $model = Admission::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $pluralModelLabel = 'Admissions';
    protected static ?string $modelLabel = 'Admission';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            // SECTION 1 : INFORMATIONS PERSONNELLES
            Section::make('Informations Personnelles')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->label('Code unique')
                        ->disabled(),

                    Forms\Components\FileUpload::make('photo')
                        ->label('Photo d\'identité')
                        ->image()
                        ->disk('public')
                        ->directory('admissions/photos')
                        ->disabled(),

                    Forms\Components\TextInput::make('first_name')
                        ->label('Prénom')
                        ->disabled(),

                    Forms\Components\TextInput::make('last_name')
                        ->label('Nom')
                        ->disabled(),

                    Forms\Components\TextInput::make('middle_name')
                        ->label('Post-nom')
                        ->disabled(),

                    \App\Filament\Support\LookupField::select('gender', 'gender')
                        ->label('Genre')
                        ->disabled(),

                    Forms\Components\DatePicker::make('birth_date')
                        ->label('Date de naissance')
                        ->disabled(),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->disabled(),

                    Forms\Components\TextInput::make('phone')
                        ->label('Téléphone')
                        ->disabled(),
                ])->columns(3),

            // SECTION 2 : CURSUS SCOLAIRE & ACADÉMIQUE
            Section::make('Cursus Scolaire & Académique')
                ->schema([
                    Grid::make(2)
                        ->schema([
                            Forms\Components\TextInput::make('school_name')
                                ->label('École secondaire')
                                ->disabled(),

                            Forms\Components\TextInput::make('school_option')
                                ->label('Option d\'études')
                                ->disabled(),

                            Forms\Components\TextInput::make('school_grad_year')
                                ->label('Année de diplôme')
                                ->disabled(),

                            Forms\Components\TextInput::make('school_percentage')
                                ->label('Pourcentage obtenu')
                                ->disabled(),

                            Forms\Components\FileUpload::make('school_file')
                                ->label('Pièce jointe (Diplôme/Bulletin)')
                                ->disk('local')
                                ->visibility('private')
                                ->directory('admissions/documents_scolaires')
                                ->downloadable()
                                ->openable()
                                ->disabled(),
                        ]),

                    Grid::make(3)
                        ->schema([
                            Forms\Components\TextInput::make('university_name')
                                ->label('Université précédente')
                                ->disabled(),

                            Forms\Components\TextInput::make('university_option')
                                ->label('Faculté / Option')
                                ->disabled(),

                            Forms\Components\TextInput::make('university_grad_year')
                                ->label('Année d\'obtention')
                                ->disabled(),

                            Forms\Components\TextInput::make('university_mention')
                                ->label('Mention')
                                ->disabled(),

                            Forms\Components\TextInput::make('university_percentage')
                                ->label('Pourcentage')
                                ->disabled(),

                            Forms\Components\FileUpload::make('university_file')
                                ->label('Dossier Universitaire (Relevé de notes)')
                                ->disk('local')
                                ->visibility('private')
                                ->directory('admissions/documents_universitaires')
                                ->downloadable()
                                ->openable()
                                ->disabled(),
                        ]),
                ])->columns(1),

            // Pièces personnelles : stockées sur un disque privé, visibles uniquement depuis le backoffice.
            Section::make('Pièces justificatives')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            Forms\Components\FileUpload::make('national_id')
                                ->label('Pièce d\'identité / Passeport')
                                ->disk('local')
                                ->visibility('private')
                                ->directory('admissions/documents_personnels')
                                ->downloadable()
                                ->openable()
                                ->disabled(),
                            Forms\Components\FileUpload::make('birth_certificate')
                                ->label('Acte de naissance')
                                ->disk('local')
                                ->visibility('private')
                                ->directory('admissions/documents_personnels')
                                ->downloadable()
                                ->openable()
                                ->disabled(),
                            Forms\Components\FileUpload::make('good_conduct_certificate')
                                ->label('Certificat de bonne conduite')
                                ->disk('local')
                                ->visibility('private')
                                ->directory('admissions/documents_personnels')
                                ->downloadable()
                                ->openable()
                                ->disabled(),
                        ]),
                ])->columns(1),

            // SECTION 3 : CHOIX ACADÉMIQUES & ORIENTATION
            Section::make('Orientation & Décision')
                ->schema([
                    Forms\Components\Select::make('department_id')
                        ->label('Département (Filière)')
                        ->relationship('department', 'name')
                        ->disabled(),

                    Forms\Components\Select::make('level_id')
                        ->label('Niveau ciblé')
                        ->relationship('level', 'name')
                        ->disabled(),

                    Forms\Components\Select::make('status')
                        ->label('Statut de la demande')
                        ->options([
                            'pending' => 'En attente',
                            'approved' => 'Approuvé',
                            'rejected' => 'Rejeté',
                        ])
                        ->disabled(), // Reste en lecture seule dans le formulaire global
                ])->columns(3),

            // SECTION 4 : FRAIS D'INSCRIPTION
            Section::make('Frais d\'inscription')
                ->schema([
                    Forms\Components\Select::make('payment_status')
                        ->label('Paiement')
                        ->options(Admission::PAYMENT_STATUSES)
                        ->disabled(),
                    Forms\Components\Select::make('payment_method')
                        ->label('Moyen de paiement')
                        ->options(Admission::PAYMENT_METHODS)
                        ->disabled(),
                    Forms\Components\TextInput::make('amount_paid')
                        ->label('Montant payé')
                        ->suffix(fn (?Admission $record) => $record?->payment_currency ?? Admission::feeCurrency())
                        ->disabled(),
                    Forms\Components\TextInput::make('payment_phone')
                        ->label('Numéro Mobile Money')
                        ->disabled(),
                    Forms\Components\TextInput::make('order_number')
                        ->label('N° de transaction FlexPay')
                        ->disabled(),
                    Forms\Components\DateTimePicker::make('paid_at')
                        ->label('Payé le')
                        ->disabled(),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Code')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\ImageColumn::make('photo')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(),

                Tables\Columns\TextColumn::make('first_name')
                    ->label('Prénom')
                    ->searchable(),

                Tables\Columns\TextColumn::make('last_name')
                    ->label('Nom')
                    ->searchable(),
Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ,
                    Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ,
                Tables\Columns\TextColumn::make('department.name')
                    ->label('Département')
                    ->sortable(),

                Tables\Columns\TextColumn::make('level.name')
                    ->label('Niveau')
                    ->sortable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Frais')
                    ->badge()
                    ->formatStateUsing(fn (?string $state) => Admission::PAYMENT_STATUSES[$state ?: 'unpaid'] ?? $state)
                    ->color(fn (?string $state) => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->description(fn (Admission $record) => $record->isPaid()
                        ? trim(number_format((float) $record->amount_paid, 2, ',', ' ') . ' ' . $record->payment_currency . ' · ' . (Admission::PAYMENT_METHODS[$record->payment_method] ?? ''))
                        : null)
                    ->sortable(),

                // Permet de modifier l'état directement depuis la liste sans passer par un formulaire complet
                Tables\Columns\SelectColumn::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'approved' => 'Approuvé',
                        'rejected' => 'Rejeté',
                    ])
                    ->selectablePlaceholder(false)
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Statut')
                    ->options([
                        'pending' => 'En attente',
                        'approved' => 'Approuvé',
                        'rejected' => 'Rejeté',
                    ]),
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Frais d\'inscription')
                    ->options(Admission::PAYMENT_STATUSES),
                Tables\Filters\SelectFilter::make('department_id')
                    ->label('Département')
                    ->relationship('department', 'name'),
            ])
            ->actions([
               ViewAction::make(),

                // Revérifie le paiement auprès de FlexPay (si le retour automatique n'est pas arrivé)
                Action::make('syncPayment')
                    ->label('Vérifier le paiement')
                    ->icon('heroicon-o-arrow-path-rounded-square')
                    ->color('gray')
                    ->visible(fn (Admission $record) => ! $record->isPaid() && filled($record->order_number) && (auth()->user()?->canManage(Admission::class) || auth()->user()?->canManage(\App\Models\Payment::class)))
                    ->action(function (Admission $record): void {
                        $status = app(\App\Services\AdmissionPaymentService::class)->sync($record);
                        \Filament\Notifications\Notification::make()
                            ->title(match ($status) {
                                'paid' => 'Paiement confirmé par FlexPay',
                                'failed' => 'Paiement refusé ou échoué',
                                default => 'Paiement toujours en attente chez FlexPay',
                            })
                            ->color($status === 'paid' ? 'success' : ($status === 'failed' ? 'danger' : 'warning'))
                            ->send();
                    }),

                // Paiement reçu en dehors du site (guichet, banque…)
                Action::make('markPaid')
                    ->label('Encaisser au guichet')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    // Encaissement au guichet : rôle Finance (ou super-administrateur)
                    ->visible(fn (Admission $record) => ! $record->isPaid() && auth()->user()?->canManage(\App\Models\Payment::class))
                    ->requiresConfirmation()
                    ->modalHeading('Enregistrer le paiement des frais ?')
                    ->modalDescription(fn () => 'Le dossier sera marqué comme payé (' . Admission::feeLabel() . '), la transaction ajoutée au journal Finance et le candidat recevra son reçu PDF par email.')
                    ->schema([
                        Forms\Components\Select::make('method')
                            ->label('Moyen de paiement')
                            ->options(['cash' => 'Espèces (guichet)', 'bank' => 'Virement / dépôt bancaire'])
                            ->default('cash')
                            ->required(),
                        Forms\Components\TextInput::make('notes')
                            ->label('N° de bordereau / remarque')
                            ->maxLength(255),
                    ])
                    ->action(function (Admission $record, array $data): void {
                        app(\App\Services\AdmissionPaymentService::class)->markPaid($record, $data['method'] ?? 'cash', $data['notes'] ?? null);
                        \Filament\Notifications\Notification::make()->title('Paiement enregistré, reçu envoyé au candidat')->success()->send();
                    }),
              

                // Action pour changer le statut dans une modale dédiée
                Action::make('changeStatus')
                    ->visible(fn () => auth()->user()?->canManage(Admission::class))
                    ->label('Changer le statut')
                    ->icon('heroicon-o-arrow-path')
                    ->color('info')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->label('Nouveau statut')
                            ->options([
                                'pending' => 'En attente',
                                'approved' => 'Approuvé',
                                'rejected' => 'Rejeté',
                            ])
                            ->required()
                            ->selectablePlaceholder(false),
                    ])
                    ->action(function (Admission $record, array $data): void {
                        $record->update([
                            'status' => $data['status'],
                        ]);
                    })
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAdmissions::route('/'),
            'view' => ViewAdmission::route('/{record}'), // Pas de route create ni edit
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
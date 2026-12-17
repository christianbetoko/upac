<?php

namespace App\Filament\Resources\Events\RelationManagers;

use App\Models\EventParticipant;
use App\Services\EventPaymentService;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rules\Unique;

class ParticipantsRelationManager extends RelationManager
{
    protected static string $relationship = 'participants';

    protected static ?string $title = 'Participants inscrits';
    protected static ?string $modelLabel = 'Participant';
    protected static ?string $pluralModelLabel = 'Participants';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Forms\Components\TextInput::make('first_name')
                ->label('Prénom')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('last_name')
                ->label('Nom')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule) => $rule->where('event_id', $this->getOwnerRecord()->getKey()),
                )
                ->validationMessages(['unique' => 'Cet email est déjà inscrit à cet événement.']),

            Forms\Components\TextInput::make('phone')
                ->label('Téléphone')
                ->tel()
                ->maxLength(255),

            Forms\Components\Select::make('status')
                ->label('Présence')
                ->options(EventParticipant::STATUSES)
                ->default('registered')
                ->required(),

            Forms\Components\Select::make('payment_status')
                ->label('Paiement')
                ->options(EventParticipant::PAYMENT_STATUSES)
                ->default(fn () => $this->getOwnerRecord()->isFree() ? 'free' : 'paid')
                ->required(),

            Forms\Components\Select::make('payment_method')
                ->label('Moyen de paiement')
                ->options(EventParticipant::PAYMENT_METHODS)
                ->default(fn () => $this->getOwnerRecord()->isFree() ? null : 'manual'),

            Forms\Components\TextInput::make('amount_paid')
                ->label('Montant payé')
                ->numeric()
                ->step('0.01')
                ->default(fn () => $this->getOwnerRecord()->ticket_price)
                ->suffix(fn () => $this->getOwnerRecord()->money),

            Forms\Components\TextInput::make('reference')
                ->label('Référence')
                ->disabled()
                ->dehydrated(false)
                ->visibleOn('edit'),

            Forms\Components\TextInput::make('order_number')
                ->label('N° de commande FlexPay')
                ->disabled()
                ->dehydrated(false)
                ->visibleOn('edit'),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('email')
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('last_name')
                    ->label('Nom')
                    ->formatStateUsing(fn (EventParticipant $record) => $record->fullName())
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Téléphone')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Paiement')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'free' => 'info',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => EventParticipant::PAYMENT_STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('payment_method')
                    ->label('Moyen')
                    ->formatStateUsing(fn (?string $state): string => EventParticipant::PAYMENT_METHODS[$state] ?? '-')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('amount_paid')
                    ->label('Montant')
                    ->formatStateUsing(fn ($state) => $state ? $state . ' ' . $this->getOwnerRecord()->money : '-')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label('Présence')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'registered' => 'info',
                        'attended' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => EventParticipant::STATUSES[$state] ?? $state),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Inscrit le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('payment_status')
                    ->label('Paiement')
                    ->options(EventParticipant::PAYMENT_STATUSES),
                Tables\Filters\SelectFilter::make('status')
                    ->label('Présence')
                    ->options(EventParticipant::STATUSES),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Ajouter un participant')
                    ->mutateDataUsing(function (array $data): array {
                        $data['reference'] = EventParticipant::generateReference();
                        if (($data['payment_status'] ?? null) === 'paid') {
                            $data['paid_at'] = now();
                        }

                        return $data;
                    }),
            ])
            ->recordActions([
                Action::make('verifyPayment')
                    ->label('Vérifier le paiement')
                    ->icon('heroicon-o-arrow-path')
                    ->color('warning')
                    ->visible(fn (EventParticipant $record) => in_array($record->payment_status, ['pending', 'failed']) && $record->order_number)
                    ->action(function (EventParticipant $record) {
                        $status = app(EventPaymentService::class)->sync($record);
                        Notification::make()
                            ->title(match ($status) {
                                'paid' => 'Paiement confirmé par FlexPay.',
                                'failed' => 'FlexPay indique que le paiement a échoué.',
                                default => 'Paiement toujours en attente chez FlexPay.',
                            })
                            ->status(match ($status) {
                                'paid' => 'success',
                                'failed' => 'danger',
                                default => 'warning',
                            })
                            ->send();
                    }),
                Action::make('cashPayment')
                    ->label('Encaisser au guichet')
                    ->icon('heroicon-o-banknotes')
                    ->color('success')
                    ->visible(fn (EventParticipant $record) => ! $this->getOwnerRecord()->isFree() && $record->payment_status !== 'paid')
                    ->requiresConfirmation()
                    ->modalHeading('Enregistrer le paiement de cette inscription ?')
                    ->modalDescription(fn () => 'Montant : ' . $this->getOwnerRecord()->priceLabel() . '. La transaction sera ajoutée au journal Finance et le participant recevra sa confirmation avec le reçu PDF.')
                    ->schema([
                        Forms\Components\Select::make('method')
                            ->label('Moyen de paiement')
                            ->options(['cash' => 'Espèces (guichet)', 'bank' => 'Virement / dépôt bancaire'])
                            ->default('cash')
                            ->required(),
                        Forms\Components\TextInput::make('notes')->label('N° de bordereau / remarque')->maxLength(255),
                    ])
                    ->action(function (EventParticipant $record, array $data) {
                        app(EventPaymentService::class)->markPaid($record, $data['method'] ?? 'cash', $data['notes'] ?? null);
                        Notification::make()->title('Paiement enregistré, confirmation envoyée.')->success()->send();
                    }),
                Action::make('resendConfirmation')
                    ->label('Renvoyer la confirmation')
                    ->icon('heroicon-o-envelope')
                    ->color('gray')
                    ->visible(fn (EventParticipant $record) => $record->isConfirmed())
                    ->requiresConfirmation()
                    ->action(function (EventParticipant $record) {
                        app(EventPaymentService::class)->sendConfirmation($record);
                        Notification::make()->title('Email de confirmation renvoyé.')->success()->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('markAttended')
                        ->label('Marquer comme présents')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'attended']))
                        ->deselectRecordsAfterCompletion(),
                    BulkAction::make('markCancelled')
                        ->label('Marquer comme annulés')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'cancelled']))
                        ->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

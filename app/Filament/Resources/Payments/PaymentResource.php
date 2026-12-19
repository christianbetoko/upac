<?php

namespace App\Filament\Resources\Payments;

use App\Filament\Resources\Payments\Pages\ListPayments;
use App\Filament\Resources\Payments\Pages\ViewPayment;
use App\Models\Admission;
use App\Models\EventParticipant;
use App\Models\Payment;
use App\Services\PaymentManager;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

/** Journal des transactions : suivi Finance de tous les paiements (FlexPay et guichet). */
class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    protected static string|UnitEnum|null $navigationGroup = 'Finance';

    protected static ?string $navigationLabel = 'Transactions';

    protected static ?string $modelLabel = 'transaction';

    protected static ?string $pluralModelLabel = 'Transactions';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'reference';

    public const TYPES = [
        Admission::class => 'Frais d\'inscription',
        EventParticipant::class => 'Événement',
    ];

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Payment::where('status', 'review')->count();

        return $count ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'info';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Paiements à vérifier';
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Transaction')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('reference')->label('Référence')->copyable()->weight('bold'),
                        TextEntry::make('status')->label('Statut')->badge()
                            ->formatStateUsing(fn (string $state) => Payment::STATUSES[$state] ?? $state)
                            ->color(fn (string $state) => Payment::STATUS_COLORS[$state] ?? 'gray'),
                        TextEntry::make('amount')->label('Montant')->state(fn (Payment $record) => $record->amountLabel())->weight('bold'),
                        TextEntry::make('method')->label('Moyen')->formatStateUsing(fn (string $state) => Payment::METHODS[$state] ?? $state),
                        TextEntry::make('phone')->label('Téléphone')->placeholder('—'),
                        TextEntry::make('provider')->label('Canal')->formatStateUsing(fn (string $state) => $state === 'manual' ? 'Saisie au guichet' : 'FlexPay'),
                        TextEntry::make('order_number')->label('N° de commande FlexPay')->copyable()->placeholder('—'),
                        TextEntry::make('created_at')->label('Créée le')->dateTime('d/m/Y H:i:s'),
                        TextEntry::make('paid_at')->label('Payée le')->dateTime('d/m/Y H:i:s')->placeholder('—'),
                    ]),
                    TextEntry::make('failure_reason')->label('Motif / remarque')->placeholder('—')->color('danger')
                        ->visible(fn (Payment $record) => filled($record->failure_reason)),
                ]),
            Section::make('Payeur et objet')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('type')->label('Type')->state(fn (Payment $record) => self::TYPES[$record->payable_type] ?? class_basename($record->payable_type)),
                        TextEntry::make('payer')->label('Payeur')->state(fn (Payment $record) => $record->payable?->payerName() ?? '—'),
                        TextEntry::make('email')->label('Email')->state(fn (Payment $record) => $record->payable?->payerEmail() ?? '—'),
                    ]),
                    TextEntry::make('description')->label('Objet')->state(fn (Payment $record) => $record->payable?->paymentLabel() ?? $record->description)
                        ->url(fn (Payment $record) => self::payableUrl($record)),
                ]),
            Section::make('Suivi technique')
                ->collapsed()
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('check_count')->label('Vérifications FlexPay'),
                        TextEntry::make('checked_at')->label('Dernière vérification')->dateTime('d/m/Y H:i:s')->placeholder('—'),
                        TextEntry::make('expires_at')->label('Expiration prévue')->dateTime('d/m/Y H:i')->placeholder('—'),
                        TextEntry::make('provider_code')->label('Code FlexPay')->placeholder('—'),
                        TextEntry::make('provider_message')->label('Message FlexPay')->placeholder('—'),
                        TextEntry::make('ip')->label('Adresse IP')->placeholder('—'),
                        TextEntry::make('recorder.name')->label('Saisi par')->placeholder('—'),
                    ]),
                    TextEntry::make('notes')->label('Notes')->placeholder('—'),
                    TextEntry::make('provider_payload')->label('Dernière réponse FlexPay')
                        ->state(fn (Payment $record) => $record->provider_payload ? json_encode($record->provider_payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '—')
                        ->fontFamily(\Filament\Support\Enums\FontFamily::Mono),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->modifyQueryUsing(fn (Builder $query) => $query->with('payable'))
            ->poll('30s')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('reference')->label('Référence')->searchable()->copyable()->fontFamily(\Filament\Support\Enums\FontFamily::Mono)->size('sm'),
                Tables\Columns\TextColumn::make('payable_type')->label('Type')->badge()
                    ->formatStateUsing(fn (string $state) => self::TYPES[$state] ?? class_basename($state))
                    ->color(fn (string $state) => $state === Admission::class ? 'primary' : 'info'),
                Tables\Columns\TextColumn::make('payer')->label('Payeur')
                    ->state(fn (Payment $record) => $record->payable?->payerName() ?? '—')
                    ->description(fn (Payment $record) => $record->payable instanceof Admission ? $record->payable->code : ($record->payable instanceof EventParticipant ? $record->payable->reference : null)),
                Tables\Columns\TextColumn::make('amount')->label('Montant')->sortable()
                    ->state(fn (Payment $record) => $record->amountLabel())->weight('bold')->alignEnd(),
                Tables\Columns\TextColumn::make('method')->label('Moyen')
                    ->formatStateUsing(fn (string $state) => Payment::METHODS[$state] ?? $state)
                    ->description(fn (Payment $record) => $record->phone ? $record->maskedPhone() : null),
                Tables\Columns\TextColumn::make('status')->label('Statut')->badge()
                    ->formatStateUsing(fn (string $state) => Payment::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => Payment::STATUS_COLORS[$state] ?? 'gray')
                    ->tooltip(fn (Payment $record) => $record->failure_reason),
                Tables\Columns\TextColumn::make('paid_at')->label('Payé le')->dateTime('d/m/Y H:i')->sortable()->placeholder('—')->toggleable(),
                Tables\Columns\TextColumn::make('order_number')->label('N° FlexPay')->searchable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('phone')->label('Téléphone')->searchable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label('Statut')->options(Payment::STATUSES)->multiple(),
                Tables\Filters\SelectFilter::make('method')->label('Moyen')->options(Payment::METHODS),
                Tables\Filters\SelectFilter::make('payable_type')->label('Type')->options(self::TYPES),
                Tables\Filters\SelectFilter::make('provider')->label('Canal')->options(['flexpay' => 'FlexPay', 'manual' => 'Guichet']),
                Tables\Filters\Filter::make('periode')
                    ->schema([
                        DatePicker::make('from')->label('Du'),
                        DatePicker::make('until')->label('Au'),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d)))
                    ->indicateUsing(fn (array $data) => array_filter([
                        ($data['from'] ?? null) ? 'Du ' . \Carbon\Carbon::parse($data['from'])->format('d/m/Y') : null,
                        ($data['until'] ?? null) ? 'Au ' . \Carbon\Carbon::parse($data['until'])->format('d/m/Y') : null,
                    ])),
            ])
            ->recordActions([
                ViewAction::make(),
                self::syncAction(),
                self::approveAction(),
                self::receiptAction(),
            ]);
    }

    public static function syncAction(): Action
    {
        return Action::make('sync')
            ->label('Revérifier')
            ->icon('heroicon-o-arrow-path')
            ->color('warning')
            ->visible(fn (Payment $record) => auth()->user()?->canManage(Payment::class) && $record->provider === 'flexpay' && $record->order_number && in_array($record->status, ['initiated', 'pending', 'expired', 'failed'], true))
            ->action(function (Payment $record) {
                // Une transaction déjà close peut être rouverte : FlexPay a le dernier mot.
                if (in_array($record->status, ['expired', 'failed'], true)) {
                    $record->update(['status' => 'pending']);
                }
                $status = app(PaymentManager::class)->sync($record);
                Notification::make()
                    ->title(match ($status) {
                        'paid' => 'Paiement confirmé par FlexPay',
                        'failed' => 'FlexPay indique un échec : ' . $record->refresh()->failure_reason,
                        'review' => 'Payé, mais montant ou devise inattendus : à vérifier',
                        'expired' => 'Toujours aucune confirmation : transaction expirée',
                        default => 'Paiement toujours en attente chez FlexPay',
                    })
                    ->status(match ($status) {
                        'paid' => 'success',
                        'failed' => 'danger',
                        'review' => 'info',
                        default => 'warning',
                    })
                    ->send();
            });
    }

    public static function approveAction(): Action
    {
        return Action::make('approve')
            ->label('Valider')
            ->icon('heroicon-o-check-badge')
            ->color('success')
            ->visible(fn (Payment $record) => auth()->user()?->canManage(Payment::class) && $record->status === 'review')
            ->requiresConfirmation()
            ->modalHeading('Valider ce paiement ?')
            ->modalDescription(fn (Payment $record) => $record->failure_reason . ' Après vérification, le paiement sera confirmé et le reçu envoyé au payeur.')
            ->schema([Textarea::make('notes')->label('Justification (conservée dans le journal)')->required()])
            ->action(function (Payment $record, array $data) {
                app(PaymentManager::class)->approveReview($record, auth()->user(), $data['notes'] ?? null);
                Notification::make()->title('Paiement validé')->success()->send();
            });
    }

    public static function receiptAction(): Action
    {
        return Action::make('receipt')
            ->label('Reçu')
            ->icon('heroicon-o-document-arrow-down')
            ->color('gray')
            ->visible(fn (Payment $record) => $record->isPaid())
            ->url(fn (Payment $record) => $record->receiptUrl())
            ->openUrlInNewTab();
    }

    public static function payableUrl(Payment $record): ?string
    {
        try {
            return match (true) {
                $record->payable instanceof Admission => \App\Filament\Resources\Admissions\AdmissionResource::getUrl('view', ['record' => $record->payable]),
                $record->payable instanceof EventParticipant => \App\Filament\Resources\Events\EventResource::getUrl('edit', ['record' => $record->payable->event_id]),
                default => null,
            };
        } catch (\Throwable) {
            return null;
        }
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayments::route('/'),
            'view' => ViewPayment::route('/{record}'),
        ];
    }
}

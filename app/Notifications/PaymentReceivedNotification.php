<?php

namespace App\Notifications;

use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Notifications\Notification;

/** Prévient les administrateurs (cloche du backoffice) à chaque paiement confirmé. */
class PaymentReceivedNotification extends Notification
{
    public function __construct(public Payment $payment)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $payable = $this->payment->payable;

        return FilamentNotification::make()
            ->title('Paiement reçu : ' . $this->payment->amountLabel())
            ->body(($payable?->payerName() ?? '') . ' · ' . ($payable?->paymentLabel() ?? $this->payment->description) . ' · ' . $this->payment->methodLabel())
            ->icon('heroicon-o-banknotes')
            ->iconColor('success')
            ->actions([
                Action::make('voir')
                    ->label('Voir la transaction')
                    ->url(\App\Filament\Resources\Payments\PaymentResource::getUrl('view', ['record' => $this->payment], panel: 'backoffice'))
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }
}

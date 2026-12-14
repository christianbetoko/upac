<?php

namespace App\Services;

use App\Mail\EventRegistrationMail;
use App\Models\EventParticipant;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Confirmation des inscriptions aux événements (gratuites ou payées via FlexPay).
 * Le statut de paiement n'est jamais accepté tel quel depuis une requête entrante :
 * il est toujours revérifié auprès de FlexPay avec l'orderNumber.
 */
class EventPaymentService
{
    public function __construct(protected FlexPayService $flexPay)
    {
    }

    /**
     * Interroge FlexPay et met à jour l'inscription.
     *
     * @return string 'paid' | 'failed' | 'pending'
     */
    public function sync(EventParticipant $participant): string
    {
        if ($participant->payment_status === 'paid') {
            return 'paid';
        }

        if (! $participant->order_number) {
            return $participant->payment_status === 'failed' ? 'failed' : 'pending';
        }

        $status = $this->flexPay->transactionStatus($participant->order_number);

        if ($status === 'paid') {
            $this->markPaid($participant);
        } elseif ($status === 'failed') {
            $participant->update(['payment_status' => 'failed']);
        }

        return $status;
    }

    public function markPaid(EventParticipant $participant, ?string $method = null): void
    {
        $alreadyPaid = $participant->payment_status === 'paid';

        $participant->update([
            'payment_status' => 'paid',
            'payment_method' => $method ?? $participant->payment_method,
            'amount_paid' => $participant->amount_paid ?? $participant->event->ticket_price,
            'paid_at' => $participant->paid_at ?? now(),
            'status' => $participant->status === 'cancelled' ? 'registered' : $participant->status,
        ]);

        if (! $alreadyPaid) {
            $this->sendConfirmation($participant);
        }
    }

    public function sendConfirmation(EventParticipant $participant): void
    {
        try {
            Mail::to($participant->email)->send(new EventRegistrationMail($participant));
        } catch (\Exception $e) {
            Log::error("Échec d'envoi de l'email d'inscription à l'événement : " . $e->getMessage());
        }
    }
}

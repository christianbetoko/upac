<?php

namespace App\Services;

use App\Mail\EventRegistrationMail;
use App\Models\EventParticipant;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Inscriptions aux événements (gratuites ou payées via FlexPay).
 * Chaque tentative de paiement est enregistrée dans le journal des transactions (PaymentManager).
 */
class EventPaymentService
{
    public function __construct(protected PaymentManager $payments)
    {
    }

    public function isAvailable(): bool
    {
        return $this->payments->isAvailable();
    }

    /** @return array{type: 'push'|'redirect'|'error', payment?: Payment, url?: string, message?: string} */
    public function start(EventParticipant $participant, string $method, ?string $phone = null): array
    {
        $event = $participant->event;
        $back = route('event-details', $event->slug) . '?ref=' . $participant->reference;

        $result = $this->payments->initiate(
            $participant,
            $method,
            (float) $event->ticket_price,
            $event->money ?: 'USD',
            'Inscription - ' . $event->title,
            $participant->reference,
            $phone,
            [
                'approve' => $back . '&retour=approve',
                'cancel' => $back . '&retour=cancel',
                'decline' => $back . '&retour=decline',
            ],
        );

        $payment = $result['payment'] ?? null;
        $participant->update([
            'payment_method' => $method,
            'payment_status' => $result['type'] === 'error' ? 'failed' : 'pending',
            'order_number' => $payment?->order_number ?? $participant->order_number,
        ]);

        return $result;
    }

    /**
     * Revérifie les tentatives en cours chez FlexPay et met à jour l'inscription.
     *
     * @return string 'paid' | 'failed' | 'pending' | 'expired' | 'review'
     */
    public function sync(EventParticipant $participant): string
    {
        if ($participant->payment_status === 'paid') {
            return 'paid';
        }

        $status = $this->payments->syncFor($participant);
        $participant->refresh();

        return match ($status) {
            'paid' => 'paid',
            'failed', 'cancelled' => 'failed',
            'expired', 'review' => $status,
            default => 'pending',
        };
    }

    public function latestPayment(EventParticipant $participant): ?Payment
    {
        return $this->payments->latestFor($participant);
    }

    /** Paiement reçu hors ligne (guichet), saisi dans le backoffice. */
    public function markPaid(EventParticipant $participant, ?string $method = null, ?string $notes = null): void
    {
        if ($participant->payment_status === 'paid') {
            return;
        }

        $this->payments->recordManual(
            $participant,
            $method ?? 'cash',
            (float) $participant->event->ticket_price,
            $participant->event->money ?: 'USD',
            $participant->reference,
            auth()->user(),
            $notes,
        );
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

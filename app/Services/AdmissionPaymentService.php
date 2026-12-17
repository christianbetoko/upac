<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Payment;

/**
 * Paiement des frais d'inscription d'un dossier d'admission.
 * Chaque tentative est enregistrée dans le journal des transactions (PaymentManager) ;
 * le statut n'est jamais pris depuis une requête entrante mais revérifié chez FlexPay.
 */
class AdmissionPaymentService
{
    public function __construct(protected PaymentManager $payments)
    {
    }

    public function isAvailable(): bool
    {
        return $this->payments->isAvailable();
    }

    /**
     * Lance le paiement.
     *
     * @return array{type: 'push'|'redirect'|'error', payment?: Payment, url?: string, message?: string}
     */
    public function start(Admission $admission, string $method, ?string $phone = null): array
    {
        if ($admission->isPaid()) {
            return ['type' => 'error', 'message' => 'Les frais de ce dossier sont déjà réglés.'];
        }

        $back = route('admission', ['dossier' => $admission->code]);

        $result = $this->payments->initiate(
            $admission,
            $method,
            Admission::fee(),
            Admission::feeCurrency(),
            'Frais d\'inscription UPAC - ' . $admission->code,
            $admission->code,
            $phone,
            [
                'approve' => $back . '&retour=approve',
                'cancel' => $back . '&retour=cancel',
                'decline' => $back . '&retour=decline',
            ],
        );

        $payment = $result['payment'] ?? null;
        $admission->update([
            'payment_method' => $method,
            'payment_phone' => $payment?->phone ?? ($method === 'mobile_money' ? FlexPayService::normalizePhone((string) $phone) : null),
            'payment_status' => $result['type'] === 'error' ? ($payment ? 'failed' : $admission->payment_status) : 'pending',
            'order_number' => $payment?->order_number ?? $admission->order_number,
        ]);

        return $result;
    }

    /**
     * Revérifie les tentatives en cours chez FlexPay et met à jour le dossier.
     *
     * @return string 'paid' | 'failed' | 'pending' | 'expired' | 'review' | 'unpaid'
     */
    public function sync(Admission $admission): string
    {
        if ($admission->isPaid()) {
            return 'paid';
        }

        $status = $this->payments->syncFor($admission);
        $admission->refresh();

        return match ($status) {
            'paid' => 'paid',
            'initiated', 'pending' => 'pending',
            'failed', 'cancelled' => 'failed',
            'expired', 'review' => $status,
            default => 'unpaid',
        };
    }

    public function latestPayment(Admission $admission): ?Payment
    {
        return $this->payments->latestFor($admission);
    }

    /** Paiement reçu hors ligne (guichet, banque), saisi dans le backoffice. */
    public function markPaid(Admission $admission, ?string $method = null, ?string $notes = null): void
    {
        if ($admission->isPaid()) {
            return;
        }

        $this->payments->recordManual(
            $admission,
            $method ?? 'cash',
            Admission::fee(),
            Admission::feeCurrency(),
            $admission->code,
            auth()->user(),
            $notes,
        );
    }
}

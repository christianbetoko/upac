<?php

namespace App\Services;

use App\Mail\AdmissionPaymentMail;
use App\Models\Admission;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Paiement des frais d'inscription d'un dossier d'admission via FlexPay.
 * Comme pour les événements, le statut n'est jamais pris tel quel depuis une requête
 * entrante : il est toujours revérifié auprès de FlexPay avec l'orderNumber.
 */
class AdmissionPaymentService
{
    public function __construct(protected FlexPayService $flexPay)
    {
    }

    public function isAvailable(): bool
    {
        return $this->flexPay->isConfigured();
    }

    /**
     * Lance le paiement.
     *
     * @return array{type: 'push'|'redirect'|'error', url?: string, message?: string}
     */
    public function start(Admission $admission, string $method, ?string $phone = null): array
    {
        if ($admission->isPaid()) {
            return ['type' => 'error', 'message' => 'Les frais de ce dossier sont déjà réglés.'];
        }

        if (! $this->isAvailable()) {
            return ['type' => 'error', 'message' => 'Le paiement en ligne est momentanément indisponible. Votre dossier est bien enregistré : vous pourrez payer plus tard.'];
        }

        $amount = Admission::fee();
        $currency = Admission::feeCurrency();
        // Référence unique par tentative : FlexPay refuse de réutiliser une référence
        $reference = $admission->code . '-' . now()->format('His');

        $admission->update([
            'payment_status' => 'pending',
            'payment_method' => $method,
            'payment_phone' => $method === 'mobile_money' ? FlexPayService::normalizePhone((string) $phone) : null,
            'order_number' => null,
        ]);

        try {
            if ($method === 'mobile_money') {
                $response = $this->flexPay->payMobileMoney((string) $phone, $amount, $reference, $currency);

                if ((string) data_get($response, 'code') === '0' && data_get($response, 'orderNumber')) {
                    $admission->update(['order_number' => $response['orderNumber']]);

                    return ['type' => 'push'];
                }
            } else {
                $back = route('admission', ['dossier' => $admission->code]);
                $response = $this->flexPay->payCard(
                    $amount,
                    $reference,
                    $currency,
                    'Frais d\'inscription UPAC - ' . $admission->code,
                    null,
                    [
                        'approve' => $back . '&retour=approve',
                        'cancel' => $back . '&retour=cancel',
                        'decline' => $back . '&retour=decline',
                    ],
                );

                if ((string) data_get($response, 'code') === '0' && data_get($response, 'url')) {
                    $admission->update(['order_number' => data_get($response, 'orderNumber')]);

                    return ['type' => 'redirect', 'url' => $response['url']];
                }
            }
        } catch (\Throwable $e) {
            Log::error('Erreur FlexPay frais d\'inscription : ' . $e->getMessage(), ['code' => $admission->code]);
            $response = [];
        }

        $admission->update(['payment_status' => 'failed']);

        return [
            'type' => 'error',
            'message' => data_get($response, 'message') ?: 'La demande de paiement n\'a pas pu être envoyée. Vérifiez le numéro et réessayez.',
        ];
    }

    /**
     * Interroge FlexPay et met à jour le dossier.
     *
     * @return string 'paid' | 'failed' | 'pending' | 'unpaid'
     */
    public function sync(Admission $admission): string
    {
        if ($admission->isPaid()) {
            return 'paid';
        }

        if (! $admission->order_number) {
            return in_array($admission->payment_status, ['failed', 'pending'], true) ? $admission->payment_status : 'unpaid';
        }

        $status = $this->flexPay->transactionStatus($admission->order_number);

        if ($status === 'paid') {
            $this->markPaid($admission);
        } elseif ($status === 'failed') {
            $admission->update(['payment_status' => 'failed']);
        }

        return $status;
    }

    public function markPaid(Admission $admission, ?string $method = null): void
    {
        $alreadyPaid = $admission->isPaid();

        $admission->update([
            'payment_status' => 'paid',
            'payment_method' => $method ?? $admission->payment_method,
            'amount_paid' => $admission->amount_paid ?? Admission::fee(),
            'payment_currency' => $admission->payment_currency ?? Admission::feeCurrency(),
            'paid_at' => $admission->paid_at ?? now(),
        ]);

        if (! $alreadyPaid) {
            try {
                Mail::to($admission->email)->send(new AdmissionPaymentMail($admission));
            } catch (\Throwable $e) {
                Log::error('Échec d\'envoi du reçu de paiement d\'admission : ' . $e->getMessage());
            }
        }
    }
}

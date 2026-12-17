<?php

namespace App\Services;

use App\Contracts\Payable;
use App\Models\Payment;
use App\Models\User;
use App\Notifications\PaymentReceivedNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Cœur de la gestion des paiements : chaque tentative est enregistrée dans `payments`,
 * son statut n'est jamais pris depuis une requête entrante mais toujours revérifié chez FlexPay,
 * le montant et la devise reçus sont contrôlés, et la confirmation n'est appliquée qu'une seule fois.
 */
class PaymentManager
{
    /** Délai après lequel une demande sans confirmation est considérée comme expirée (minutes). */
    public const EXPIRY_MINUTES = ['mobile_money' => 15, 'card' => 60];

    /** Une transaction expirée peut encore être confirmée par FlexPay pendant ce délai (heures). */
    public const LATE_CONFIRMATION_HOURS = 48;

    public function __construct(protected FlexPayService $flexPay)
    {
    }

    public function isAvailable(): bool
    {
        return $this->flexPay->isConfigured();
    }

    /**
     * Lance un paiement FlexPay.
     *
     * @param  Model&Payable  $payable
     * @return array{type: 'push'|'redirect'|'error', payment?: Payment, url?: string, message?: string}
     */
    public function initiate(Payable $payable, string $method, float $amount, string $currency, string $description, string $referenceBase, ?string $phone = null, array $returnUrls = []): array
    {
        if (! $this->isAvailable()) {
            return ['type' => 'error', 'message' => 'Le paiement en ligne est momentanément indisponible. Réessayez plus tard ou réglez au guichet de l\'université.'];
        }

        if (! in_array($method, ['mobile_money', 'card'], true)) {
            return ['type' => 'error', 'message' => 'Moyen de paiement non pris en charge.'];
        }

        if ($method === 'mobile_money') {
            $phone = FlexPayService::normalizePhone((string) $phone);
            if (! preg_match('/^243\d{9}$/', $phone)) {
                return ['type' => 'error', 'message' => 'Numéro Mobile Money invalide. Exemple attendu : 0812345678 ou +243 812 345 678.'];
            }
        } else {
            $phone = null;
        }

        if ($blocked = $this->throttle($phone)) {
            return ['type' => 'error', 'message' => $blocked];
        }

        // Les anciennes demandes jamais transmises à FlexPay sont annulées ; celles qui ont un numéro de commande
        // restent ouvertes : une confirmation peut encore arriver et sera prise en compte.
        $payable->payments()->where('status', 'initiated')->whereNull('order_number')->update(['status' => 'cancelled']);

        /** @var Payment $payment */
        $payment = $payable->payments()->create([
            'reference' => Payment::newReference($referenceBase),
            'provider' => 'flexpay',
            'method' => $method,
            'phone' => $phone,
            'amount' => round($amount, 2),
            'currency' => strtoupper($currency),
            'description' => mb_substr($description, 0, 255),
            'status' => 'initiated',
            'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES[$method]),
            'ip' => request()?->ip(),
        ]);

        try {
            $response = $method === 'mobile_money'
                ? $this->flexPay->payMobileMoney($phone, (float) $payment->amount, $payment->reference, $payment->currency)
                : $this->flexPay->payCard((float) $payment->amount, $payment->reference, $payment->currency, $payment->description ?? 'Paiement UPAC', null, $returnUrls);
        } catch (\Throwable $e) {
            Log::error('FlexPay injoignable : ' . $e->getMessage(), ['reference' => $payment->reference]);
            $payment->update(['status' => 'failed', 'failure_reason' => 'Le service de paiement est injoignable pour le moment.']);

            return ['type' => 'error', 'payment' => $payment, 'message' => 'Le service de paiement est injoignable pour le moment. Réessayez dans quelques minutes.'];
        }

        $code = (string) data_get($response, 'code');
        $orderNumber = data_get($response, 'orderNumber');
        $url = data_get($response, 'url');
        $accepted = $code === '0' && $orderNumber && ($method === 'mobile_money' || $url);

        if (! $accepted) {
            $reason = FlexPayService::friendlyError(data_get($response, 'message'));
            $payment->update([
                'status' => 'failed',
                'provider_code' => $code ?: null,
                'provider_message' => mb_substr((string) data_get($response, 'message'), 0, 255) ?: null,
                'failure_reason' => $reason,
            ]);

            return ['type' => 'error', 'payment' => $payment, 'message' => $reason];
        }

        $payment->update(['status' => 'pending', 'order_number' => $orderNumber, 'provider_code' => $code]);

        return $method === 'mobile_money'
            ? ['type' => 'push', 'payment' => $payment]
            : ['type' => 'redirect', 'payment' => $payment, 'url' => $url];
    }

    /**
     * Revérifie un paiement chez FlexPay et applique le résultat.
     *
     * @return string statut du paiement après vérification
     */
    public function sync(Payment $payment): string
    {
        if (in_array($payment->status, ['paid', 'failed', 'cancelled', 'review'], true)) {
            return $payment->status;
        }

        if (! $payment->order_number) {
            if ($payment->created_at?->lt(now()->subMinutes(10))) {
                $payment->update(['status' => 'failed', 'failure_reason' => 'La demande n\'a pas pu être transmise au service de paiement.']);
            }

            return $payment->status;
        }

        $result = $this->flexPay->check($payment->order_number);

        $payment->forceFill([
            'check_count' => $payment->check_count + 1,
            'checked_at' => now(),
            'provider_code' => $result['code'] ?: $payment->provider_code,
            'provider_payload' => $result['raw'] ?: $payment->provider_payload,
        ])->save();

        if ($result['status'] === 'paid') {
            $mismatch = $this->amountMismatch($payment, $result['amount'], $result['currency']);
            if ($mismatch) {
                Log::warning('FlexPay : montant ou devise inattendus', ['reference' => $payment->reference, 'detail' => $mismatch]);
                $payment->update(['status' => 'review', 'failure_reason' => $mismatch]);

                return 'review';
            }

            $this->markPaid($payment);

            return 'paid';
        }

        if ($result['status'] === 'failed') {
            $payment->update([
                'status' => 'failed',
                'provider_message' => mb_substr((string) $result['message'], 0, 255) ?: null,
                'failure_reason' => FlexPayService::friendlyError($result['message']),
            ]);
            $this->notifyFailure($payment);

            return 'failed';
        }

        // Toujours en attente : expiration après le délai prévu
        if ($payment->status !== 'expired' && $payment->expires_at?->isPast()) {
            $payment->update([
                'status' => 'expired',
                'failure_reason' => 'Aucune confirmation reçue dans le délai prévu. Si vous avez validé le paiement, il sera pris en compte automatiquement dès sa confirmation.',
            ]);
            $this->notifyFailure($payment);

            return 'expired';
        }

        return $payment->status;
    }

    /** Revérifie toutes les tentatives encore ouvertes d'un élément payable. Renvoie 'paid' si l'une est payée, sinon le statut de la plus récente. */
    public function syncFor(Payable $payable): string
    {
        $payments = $payable->payments()
            ->whereIn('status', ['initiated', 'pending', 'expired'])
            ->where('created_at', '>=', now()->subHours(self::LATE_CONFIRMATION_HOURS))
            ->latest('id')->get();

        foreach ($payments as $payment) {
            if ($this->sync($payment) === 'paid') {
                return 'paid';
            }
        }

        if ($payable->payments()->paid()->exists()) {
            return 'paid';
        }

        return $this->latestFor($payable)?->status ?? 'none';
    }

    public function latestFor(Payable $payable): ?Payment
    {
        return $payable->payments()->latest('id')->first();
    }

    /** Confirme un paiement une seule fois (verrou en base), puis prévient l'élément payé et la Finance. */
    public function markPaid(Payment $payment): void
    {
        $applied = DB::transaction(function () use ($payment) {
            $locked = Payment::whereKey($payment->id)->lockForUpdate()->first();
            if (! $locked || $locked->status === 'paid') {
                return false;
            }
            $locked->update(['status' => 'paid', 'paid_at' => $locked->paid_at ?? now(), 'failure_reason' => null]);

            return true;
        });

        $payment->refresh();

        if (! $applied) {
            return;
        }

        $payable = $payment->payable;
        if ($payable instanceof Payable) {
            $payable->onPaymentSucceeded($payment);
        }

        $this->notifyFinance($payment);
    }

    /** Paiement reçu hors ligne (guichet, banque), saisi dans le backoffice. */
    public function recordManual(Payable $payable, string $method, float $amount, string $currency, string $baseReference, ?User $by = null, ?string $notes = null): Payment
    {
        /** @var Payment $payment */
        $payment = $payable->payments()->create([
            'reference' => Payment::newReference($baseReference),
            'provider' => 'manual',
            'method' => $method,
            'amount' => round($amount, 2),
            'currency' => strtoupper($currency),
            'description' => mb_substr($payable->paymentLabel(), 0, 255),
            'status' => 'initiated',
            'recorded_by' => $by?->id,
            'notes' => $notes,
        ]);

        $this->markPaid($payment);

        return $payment->refresh();
    }

    /** Validation manuelle d'un paiement « à vérifier » après contrôle par la Finance. */
    public function approveReview(Payment $payment, ?User $by = null, ?string $notes = null): void
    {
        if ($payment->status !== 'review') {
            return;
        }
        $payment->update(['status' => 'pending', 'notes' => trim(($payment->notes ? $payment->notes . "\n" : '') . 'Validé manuellement' . ($by ? ' par ' . $by->name : '') . ($notes ? ' : ' . $notes : ''))]);
        $this->markPaid($payment);
    }

    protected function amountMismatch(Payment $payment, ?float $amount, ?string $currency): ?string
    {
        if ($currency !== null && strtoupper($currency) !== strtoupper($payment->currency)) {
            return "Devise reçue ({$currency}) différente de la devise attendue ({$payment->currency}).";
        }
        if ($amount !== null && $amount + 0.01 < (float) $payment->amount) {
            return 'Montant reçu (' . number_format($amount, 2, ',', ' ') . ") inférieur au montant attendu ({$payment->amountLabel()}).";
        }

        return null;
    }

    /** Limites anti-abus : par connexion et par numéro (évite d'inonder un téléphone de demandes de paiement). */
    protected function throttle(?string $phone): ?string
    {
        $keys = ['pay:ip:' . (request()?->ip() ?? 'cli') => 10];
        if ($phone) {
            $keys['pay:phone:' . $phone] = 3;
        }

        foreach ($keys as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

                return "Trop de demandes de paiement en peu de temps. Réessayez dans {$minutes} minute" . ($minutes > 1 ? 's' : '') . '.';
            }
        }
        foreach (array_keys($keys) as $key) {
            RateLimiter::hit($key, 600);
        }

        return null;
    }

    /** Prévient l'élément payé seulement si l'échec concerne sa tentative la plus récente et qu'il n'est pas déjà payé. */
    protected function notifyFailure(Payment $payment): void
    {
        $payable = $payment->payable;
        if (! $payable instanceof Payable) {
            return;
        }
        $latest = $payable->payments()->latest('id')->first();
        if ($latest?->is($payment) && ! $payable->payments()->paid()->exists()) {
            $payable->onPaymentFailed($payment);
        }
    }

    protected function notifyFinance(Payment $payment): void
    {
        try {
            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new PaymentReceivedNotification($payment));
            }
        } catch (\Throwable $e) {
            Log::warning('Notification Finance non envoyée : ' . $e->getMessage());
        }
    }
}

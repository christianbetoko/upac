<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlexPayService
{
    protected ?string $bearerToken;
    protected string $merchantCode;

    protected string $mobileMoneyUrl = 'https://backend.flexpay.cd/api/rest/v1/paymentService';
    protected string $cardPaymentUrl = 'https://cardpayment.flexpay.cd/v1.1/pay';
    protected string $checkOrderUrl = 'https://backend.flexpay.cd/api/rest/v1/check/';

    public function __construct()
    {
        // Identifiants lus depuis le .env (FLEXPAY_TOKEN, FLEXPAY_MERCHANT) via config/services.php
        $this->bearerToken = config('services.flexpay.token');
        $this->merchantCode = config('services.flexpay.merchant', 'UPAC');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->bearerToken);
    }

    /**
     * Met un numéro au format attendu par FlexPay : 243XXXXXXXXX
     * (accepte 0812345678, +243 81 234 5678, 812345678...).
     */
    public static function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (str_starts_with($digits, '00243')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '0') && strlen($digits) === 10) {
            $digits = '243' . substr($digits, 1);
        }
        if (strlen($digits) === 9) {
            $digits = '243' . $digits;
        }

        return $digits;
    }

    /**
     * Initialise un paiement Mobile Money (USSD Push)
     */
    public function payMobileMoney(string $phone, float $amount, string $reference, string $currency = 'USD', ?string $callbackUrl = null): array
    {
        $response = Http::withToken($this->bearerToken)
            ->timeout(60)
            ->post($this->mobileMoneyUrl, [
                'merchant'    => $this->merchantCode,
                'type'        => '1', // 1 pour Mobile Money
                'phone'       => self::normalizePhone($phone),
                'reference'   => $reference,
                'amount'      => (string) $amount,
                'currency'    => $currency,
                'callbackUrl' => $callbackUrl ?? route('flexpay.callback'),
            ]);

        Log::info('FlexPay Mobile Money', ['reference' => $reference, 'phone' => \App\Models\Payment::maskPhone($phone), 'status' => $response->status(), 'code' => data_get($response->json(), 'code'), 'message' => data_get($response->json(), 'message')]);

        return $response->json() ?? [];
    }

    /**
     * Génère une session de paiement par Carte Bancaire (Redirection)
     * $returnUrls permet de personnaliser les pages de retour : ['approve' => ..., 'cancel' => ..., 'decline' => ...]
     */
    public function payCard(float $amount, string $reference, string $currency = 'USD', string $description = 'Paiement', ?string $callbackUrl = null, array $returnUrls = []): array
    {
        $response = Http::withToken($this->bearerToken)
            ->timeout(60)
            ->post($this->cardPaymentUrl, [
                'merchant'     => $this->merchantCode,
                'reference'    => $reference,
                'amount'       => (string) $amount,
                'currency'     => $currency,
                'description'  => $description,
                'callback_url' => $callbackUrl ?? route('flexpay.callback'),
                'approve_url'  => $returnUrls['approve'] ?? route('flexpay.approve'),
                'cancel_url'   => $returnUrls['cancel'] ?? route('flexpay.cancel'),
                'decline_url'  => $returnUrls['decline'] ?? route('flexpay.decline'),
            ]);

        Log::info('FlexPay Carte', ['reference' => $reference, 'status' => $response->status(), 'code' => data_get($response->json(), 'code'), 'message' => data_get($response->json(), 'message')]);

        return $response->json() ?? [];
    }

    /**
     * Vérifie l'état d'une transaction à partir de son orderNumber
     */
    public function checkTransaction(string $orderNumber): array
    {
        $response = Http::withToken($this->bearerToken)
            ->timeout(30)
            ->get($this->checkOrderUrl . $orderNumber);

        return $response->json() ?? [];
    }

    /**
     * Vérification complète d'une transaction chez FlexPay.
     *
     * @return array{status: string, amount: ?float, currency: ?string, message: ?string, code: ?string, raw: array}
     *               status : 'paid' | 'failed' | 'pending'
     */
    public function check(string $orderNumber): array
    {
        try {
            $response = $this->checkTransaction($orderNumber);
        } catch (\Throwable $e) {
            Log::error('FlexPay check impossible : ' . $e->getMessage());

            return ['status' => 'pending', 'amount' => null, 'currency' => null, 'message' => null, 'code' => null, 'raw' => []];
        }

        $txStatus = data_get($response, 'transaction.status');
        $status = ((string) data_get($response, 'code') !== '0' || $txStatus === null)
            ? 'pending'
            : match ((string) $txStatus) {
                '0' => 'paid',
                '1' => 'failed',
                default => 'pending',
            };

        $amount = data_get($response, 'transaction.amount');

        return [
            'status' => $status,
            'amount' => is_numeric($amount) ? (float) $amount : null,
            'currency' => data_get($response, 'transaction.currency'),
            'message' => data_get($response, 'transaction.message') ?? data_get($response, 'message'),
            'code' => (string) data_get($response, 'code'),
            'raw' => is_array($response) ? $response : [],
        ];
    }

    /** Traduit un message d'erreur FlexPay / opérateur en explication claire pour le payeur. */
    public static function friendlyError(?string $message): string
    {
        $m = mb_strtolower((string) $message);

        return match (true) {
            $m === '' => 'Le paiement n\'a pas abouti.',
            str_contains($m, 'insuffi') || str_contains($m, 'balance') || str_contains($m, 'solde') => 'Solde insuffisant sur votre compte Mobile Money.',
            str_contains($m, 'timeout') || str_contains($m, 'expir') || str_contains($m, 'délai') || str_contains($m, 'delai') => 'Le délai de validation est dépassé : la demande n\'a pas été confirmée à temps sur le téléphone.',
            str_contains($m, 'cancel') || str_contains($m, 'annul') || str_contains($m, 'reject') || str_contains($m, 'refus') => 'Le paiement a été refusé ou annulé sur le téléphone.',
            str_contains($m, 'pin') => 'Code PIN incorrect.',
            str_contains($m, 'phone') || str_contains($m, 'numéro') || str_contains($m, 'numero') || str_contains($m, 'msisdn') || str_contains($m, 'invalid') => 'Numéro de téléphone invalide ou non éligible au Mobile Money.',
            str_contains($m, 'limit') || str_contains($m, 'plafond') => 'Plafond de transaction atteint sur ce compte.',
            str_contains($m, 'card') || str_contains($m, 'carte') || str_contains($m, 'declin') => 'La carte a été refusée par la banque.',
            default => 'Le paiement n\'a pas abouti (' . mb_substr((string) $message, 0, 120) . ').',
        };
    }

    /**
     * Interprète la réponse de checkTransaction().
     * FlexPay : transaction.status "0" = succès, "1" = échec, autre = en attente.
     *
     * @return string 'paid' | 'failed' | 'pending'
     */
    public function transactionStatus(string $orderNumber): string
    {
        try {
            $response = $this->checkTransaction($orderNumber);
        } catch (\Throwable $e) {
            Log::error('FlexPay check impossible : ' . $e->getMessage());

            return 'pending';
        }

        $status = data_get($response, 'transaction.status');

        if ((string) data_get($response, 'code') !== '0' || $status === null) {
            return 'pending';
        }

        return match ((string) $status) {
            '0' => 'paid',
            '1' => 'failed',
            default => 'pending',
        };
    }
}

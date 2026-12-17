<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/** Une tentative de paiement (FlexPay ou saisie au guichet) et son suivi. */
class Payment extends Model
{
    public const STATUSES = [
        'initiated' => 'Initié',
        'pending' => 'En attente',
        'paid' => 'Payé',
        'failed' => 'Échoué',
        'expired' => 'Expiré',
        'cancelled' => 'Annulé',
        'review' => 'À vérifier',
    ];

    public const STATUS_COLORS = [
        'initiated' => 'gray', 'pending' => 'warning', 'paid' => 'success', 'failed' => 'danger',
        'expired' => 'gray', 'cancelled' => 'gray', 'review' => 'info',
    ];

    public const METHODS = [
        'mobile_money' => 'Mobile Money',
        'card' => 'Carte bancaire',
        'cash' => 'Espèces (guichet)',
        'bank' => 'Virement / dépôt bancaire',
    ];

    /** Statuts encore « ouverts » : une confirmation peut encore arriver de FlexPay. */
    public const OPEN = ['initiated', 'pending'];

    protected $fillable = [
        'reference', 'order_number', 'provider', 'method', 'phone', 'amount', 'currency', 'description',
        'status', 'failure_reason', 'provider_code', 'provider_message', 'provider_payload',
        'check_count', 'checked_at', 'paid_at', 'expires_at', 'ip', 'recorded_by', 'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'provider_payload' => 'array',
        'checked_at' => 'datetime',
        'paid_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public static function newReference(string $base): string
    {
        $base = Str::upper(preg_replace('/[^A-Za-z0-9]/', '', $base));
        do {
            $reference = substr($base, 0, 24) . '-' . Str::upper(Str::random(6));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::OPEN);
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isOpen(): bool
    {
        return in_array($this->status, self::OPEN, true);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? (string) $this->method;
    }

    public function amountLabel(): string
    {
        $amount = (float) $this->amount;
        $formatted = floor($amount) == $amount ? number_format($amount, 0, ',', ' ') : number_format($amount, 2, ',', ' ');

        return $this->currency === 'USD' ? $formatted . ' $' : $formatted . ' ' . $this->currency;
    }

    /** Numéro masqué pour l'affichage : +243 81•••••78. */
    public static function maskPhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if (strlen($digits) < 6) {
            return $digits === '' ? '' : str_repeat('•', strlen($digits));
        }
        if (str_starts_with($digits, '243')) {
            return '+243 ' . substr($digits, 3, 2) . str_repeat('•', max(1, strlen($digits) - 7)) . substr($digits, -2);
        }

        return substr($digits, 0, 2) . str_repeat('•', strlen($digits) - 4) . substr($digits, -2);
    }

    public function maskedPhone(): string
    {
        return self::maskPhone($this->phone);
    }

    /** Lien signé (sans compte) vers le reçu PDF d'un paiement confirmé. */
    public function receiptUrl(): string
    {
        return URL::signedRoute('payments.receipt', ['payment' => $this->reference]);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class EventParticipant extends Model implements \App\Contracts\Payable
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'reference',
        'first_name',
        'last_name',
        'email',
        'phone',
        'status',
        'payment_status',
        'payment_method',
        'order_number',
        'amount_paid',
        'paid_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public const STATUSES = [
        'registered' => 'Inscrit',
        'attended' => 'Présent',
        'cancelled' => 'Annulé',
    ];

    public const PAYMENT_STATUSES = [
        'free' => 'Gratuit',
        'pending' => 'En attente',
        'paid' => 'Payé',
        'failed' => 'Échoué',
    ];

    public const PAYMENT_METHODS = [
        'mobile_money' => 'Mobile Money',
        'card' => 'Carte bancaire',
        'manual' => 'Manuel (caisse / virement)',
        'cash' => 'Espèces (guichet)',
        'bank' => 'Virement / dépôt bancaire',
    ];

    // --- Journal des transactions (App\Contracts\Payable) ---

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function paymentLabel(): string
    {
        return 'Inscription « ' . ($this->event?->title ?? 'événement') . ' » · ' . $this->reference;
    }

    public function payerName(): string
    {
        return $this->fullName();
    }

    public function payerEmail(): ?string
    {
        return $this->email;
    }

    public function onPaymentSucceeded(Payment $payment): void
    {
        if ($this->payment_status === 'paid') {
            return;
        }

        $this->update([
            'payment_status' => 'paid',
            'payment_method' => $payment->method,
            'order_number' => $payment->order_number ?? $this->order_number,
            'amount_paid' => $payment->amount,
            'paid_at' => $payment->paid_at ?? now(),
            'status' => $this->status === 'cancelled' ? 'registered' : $this->status,
        ]);

        app(\App\Services\EventPaymentService::class)->sendConfirmation($this);
    }

    public function onPaymentFailed(Payment $payment): void
    {
        if ($this->payment_status !== 'paid') {
            $this->update(['payment_status' => 'failed']);
        }
    }

    /** Inscription confirmée : gratuite ou payée, et non annulée. */
    public function scopeConfirmed($query)
    {
        return $query->where('status', '!=', 'cancelled')
            ->whereIn('payment_status', ['free', 'paid']);
    }

    public function isConfirmed(): bool
    {
        return $this->status !== 'cancelled' && in_array($this->payment_status, ['free', 'paid'], true);
    }

    public static function generateReference(): string
    {
        do {
            $reference = 'EVT' . strtoupper(\Illuminate\Support\Str::random(9));
        } while (static::where('reference', $reference)->exists());

        return $reference;
    }

    public function fullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }
}

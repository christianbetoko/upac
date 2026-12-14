<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventParticipant extends Model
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
    ];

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

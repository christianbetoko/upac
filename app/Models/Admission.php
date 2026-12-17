<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class Admission extends Model implements \App\Contracts\Payable
{
    use HasFactory;
    protected $fillable=[
        
        'code',
        'photo',
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone',
        'gender',
        'birth_date',
        'school_name',
        'school_option',
        'school_grad_year',
        'school_percentage',
        'school_file',
        'university_name',
        'university_option',
        'university_grad_year',
        'university_mention',
        'university_percentage',
        'university_file',
        'department_id',
        'level_id',
        'national_id',
        'birth_certificate',
        'good_conduct_certificate',

        'status',
        'payment_status',
        'order_number',
        'payment_method',
        'payment_phone',
        'amount_paid',
        'payment_currency',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'amount_paid' => 'decimal:2',
    ];

    public const PAYMENT_STATUSES = [
        'unpaid' => 'Non payé',
        'pending' => 'Paiement en attente',
        'paid' => 'Payé',
        'failed' => 'Paiement échoué',
    ];

    // --- Journal des transactions (App\Contracts\Payable) ---

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function paymentLabel(): string
    {
        return 'Frais d\'inscription · ' . $this->code;
    }

    public function payerName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function payerEmail(): ?string
    {
        return $this->email;
    }

    public function onPaymentSucceeded(Payment $payment): void
    {
        if ($this->isPaid()) {
            return;
        }

        $this->update([
            'payment_status' => 'paid',
            'payment_method' => $payment->method,
            'payment_phone' => $payment->phone ?? $this->payment_phone,
            'order_number' => $payment->order_number ?? $this->order_number,
            'amount_paid' => $payment->amount,
            'payment_currency' => $payment->currency,
            'paid_at' => $payment->paid_at ?? now(),
        ]);

        try {
            Mail::to($this->email)->send(new \App\Mail\AdmissionPaymentMail($this, $payment));
        } catch (\Throwable $e) {
            Log::error('Échec d\'envoi du reçu de paiement d\'admission : ' . $e->getMessage());
        }
    }

    public function onPaymentFailed(Payment $payment): void
    {
        if (! $this->isPaid()) {
            $this->update(['payment_status' => 'failed']);
        }
    }

    public const PAYMENT_METHODS = [
        'mobile_money' => 'Mobile Money',
        'card' => 'Carte bancaire',
        'cash' => 'Espèces / guichet',
        'bank' => 'Virement / dépôt bancaire',
    ];

    /** Montant des frais d'inscription (FLEXPAY_ADMISSION_FEE dans le .env, 50 par défaut). */
    public static function fee(): float
    {
        return (float) config('services.flexpay.admission_fee', 50);
    }

    public static function feeCurrency(): string
    {
        return (string) config('services.flexpay.admission_currency', 'USD');
    }

    public static function feeLabel(): string
    {
        $fee = self::fee();
        $amount = floor($fee) == $fee ? number_format($fee, 0, ',', ' ') : number_format($fee, 2, ',', ' ');

        return self::feeCurrency() === 'USD' ? $amount . ' $' : $amount . ' ' . self::feeCurrency();
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? 'Non payé';
    }

    /** Lien pour régler plus tard les frais d'un dossier envoyé sans paiement. */
    public function paymentUrl(): string
    {
        return route('admission', ['dossier' => $this->code]) . '#paiement';
    }

    public function department(){
        return $this->belongsTo(Department::class,'department_id');
    }
 public function level(){
        return $this->belongsTo(Level::class,'level_id');
    }


    
}

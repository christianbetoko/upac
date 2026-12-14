<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Admission extends Model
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

    public const PAYMENT_METHODS = [
        'mobile_money' => 'Mobile Money',
        'card' => 'Carte bancaire',
        'cash' => 'Espèces / guichet',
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

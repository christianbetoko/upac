<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/** Compte bancaire officiel de l'UPAC, affiché dans le bloc « Comment payer » quand il est actif. */
class CompteBancaire extends Model
{
    use HasFactory, HasTranslations;

    public const CURRENCIES = ['USD' => 'Dollar américain (USD)', 'CDF' => 'Franc congolais (CDF)', 'EUR' => 'Euro (EUR)'];

    protected $fillable = [
        'name',
        'number',
        'holder',
        'currency',
        'swift',
        'iban',
        'purpose',
        'status',
        'sort',
        'translations',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort' => 'integer',
        'translations' => 'array',
    ];

    /** Comptes affichés sur le site, dans l'ordre choisi au backoffice. */
    public function scopePublic(Builder $query): Builder
    {
        return $query->where('status', true)->whereNotNull('number')->where('number', '!=', '')->orderBy('sort')->orderBy('id');
    }

    public function holderLabel(): string
    {
        return $this->holder ?: 'Université Panafricaine du Congo';
    }
}

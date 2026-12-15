<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Enterprise extends Model
{
     use HasFactory;
    protected $fillable = [
        'name',
        'about',
        'slogan',
        'description',
        'mission',
        'vision',
        'address',
        'phone',
        'email',
        'logo_with_bg',
        'logo_without_bg',
        'longitude',
        'latitude',
        'is_maintenance', // <-- Autoriser le remplissage
        'show_credit',
];

protected $casts = [
    'is_maintenance' => 'boolean', // <-- Cast automatique
    'show_credit' => 'boolean',
];

    /** Coordonnées de l'université (fiche « Entreprise » du backoffice), partagées par tout le site. */
    public static function current(): ?self
    {
        return static::first();
    }

    /** Numéros saisis dans le champ téléphone (plusieurs possibles, séparés par « / » ou « ; »). */
    public function phones(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[\/;]/', (string) $this->phone))));
    }

    /** Lien « tel: » propre (sans espaces ni points) pour un numéro, par défaut le premier. */
    public function telLink(?string $phone = null): string
    {
        return 'tel:' . preg_replace('/[^0-9+]/', '', $phone ?? ($this->phones()[0] ?? ''));
    }
}

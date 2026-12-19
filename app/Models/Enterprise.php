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

    /** Position du campus si aucune n'est saisie dans le backoffice (entrée de l'UPAC, Mont-Ngafula). */
    public const DEFAULT_COORDINATES = [-4.4353996, 15.2578200];

    /** [latitude, longitude] du campus : celles du backoffice si elles sont valides, sinon la position par défaut. */
    public function coordinates(): array
    {
        $lat = is_numeric($this->latitude) ? (float) $this->latitude : null;
        $lng = is_numeric($this->longitude) ? (float) $this->longitude : null;

        if ($lat !== null && $lng !== null && abs($lat) <= 90 && abs($lng) <= 180 && ($lat != 0 || $lng != 0)) {
            return [$lat, $lng];
        }

        return self::DEFAULT_COORDINATES;
    }

    /** Lien « Itinéraire » (ouvre Google Maps ou l'application GPS du téléphone, hors du site : aucun cookie déposé ici). */
    public function directionsUrl(): string
    {
        [$lat, $lng] = $this->coordinates();

        return 'https://www.google.com/maps/dir/?api=1&destination=' . $lat . ',' . $lng;
    }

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

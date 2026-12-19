<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory;
    use Concerns\HasTranslations;

    /** Cadrage de la photo : partie de l'image gardée visible quand elle est rognée. */
    public const POSITIONS = [
        'center' => 'Centre',
        'top' => 'Haut',
        'bottom' => 'Bas',
        'left' => 'Gauche',
        'right' => 'Droite',
    ];

    protected $fillable = [
        'name',
        'kicker',
        'image',
        'image_position',
        'link',
        'button_label',
        'description',
        'status',
        'sort',
        'translations',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort' => 'integer',
    ];

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort')->orderBy('id');
    }

    public function backgroundPosition(): string
    {
        return array_key_exists($this->image_position, self::POSITIONS) ? $this->image_position : 'center';
    }
}

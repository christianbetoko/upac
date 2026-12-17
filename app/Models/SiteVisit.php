<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Une page vue publique (détail conservé 90 jours, voir la commande visits:aggregate). */
class SiteVisit extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['visited_on', 'hour', 'visitor', 'path', 'referrer_host', 'device', 'browser'];

    protected $casts = [
        'visited_on' => 'date',
        'hour' => 'integer',
    ];
}

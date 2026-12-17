<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Agrégat journalier de l'audience, conservé indéfiniment. */
class SiteVisitDay extends Model
{
    protected $fillable = ['day', 'page_views', 'visitors', 'top_pages', 'sources', 'devices', 'browsers'];

    protected $casts = [
        'day' => 'date',
        'page_views' => 'integer',
        'visitors' => 'integer',
        'top_pages' => 'array',
        'sources' => 'array',
        'devices' => 'array',
        'browsers' => 'array',
    ];
}

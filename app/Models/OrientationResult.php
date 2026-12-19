<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Résultat anonyme d'un quiz d'orientation terminé (statistiques du backoffice). */
class OrientationResult extends Model
{
    protected $fillable = ['top1', 'top2', 'top3', 'level', 'works', 'locale', 'answers', 'emailed_at'];

    protected $casts = ['answers' => 'array', 'works' => 'boolean', 'emailed_at' => 'datetime'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Contenu de la page d'accueil, modifiable dans le backoffice (une seule ligne). */
class HomeSetting extends Model
{
    protected $fillable = ['content'];

    protected $casts = ['content' => 'array'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('home.content'));
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static(['content' => []]);
    }

    /** Contenu enregistré (mis en cache 10 minutes, vidé à chaque modification). */
    public static function content(): array
    {
        return Cache::remember('home.content', 600, fn () => (array) (static::query()->first()?->content ?? []));
    }
}

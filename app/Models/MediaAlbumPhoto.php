<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MediaAlbumPhoto extends Model
{
    protected $fillable = ['media_album_id', 'image', 'caption', 'sort_order'];

    protected $casts = ['sort_order' => 'integer'];

    public function album(): BelongsTo
    {
        return $this->belongsTo(MediaAlbum::class, 'media_album_id');
    }

    public function url(): string
    {
        return asset('storage/' . ltrim($this->image, '/'));
    }
}

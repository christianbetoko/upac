<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class EventSpeaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'image',
        'bio',
        'email',
        'phone',
        'linkedin',
        'twitter',
        'facebook',
        'instagram',
        'tiktok',
        'youtube',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_speaker_relations', 'speaker_id', 'event_id')
            ->withPivot(['role'])
            ->withTimestamps();
    }
}

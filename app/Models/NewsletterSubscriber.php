<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NewsletterSubscriber extends Model
{
    public const STATUSES = [
        'pending' => 'En attente de confirmation',
        'confirmed' => 'Abonné',
        'unsubscribed' => 'Désinscrit',
    ];

    protected $fillable = ['email', 'name', 'status', 'token', 'source', 'confirmed_at', 'unsubscribed_at', 'confirmation_sent_at'];

    protected $casts = [
        'confirmed_at' => 'datetime',
        'unsubscribed_at' => 'datetime',
        'confirmation_sent_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $subscriber) {
            $subscriber->email = Str::lower(trim($subscriber->email));
            $subscriber->token ??= Str::random(48);
        });
    }

    public function scopeConfirmed(Builder $query): Builder
    {
        return $query->where('status', 'confirmed');
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function confirm(): void
    {
        $this->forceFill(['status' => 'confirmed', 'confirmed_at' => $this->confirmed_at ?? now(), 'unsubscribed_at' => null])->save();
    }

    public function unsubscribe(): void
    {
        $this->forceFill(['status' => 'unsubscribed', 'unsubscribed_at' => now()])->save();
    }

    public function confirmUrl(): string
    {
        return route('newsletter.confirm', $this->token);
    }

    public function unsubscribeUrl(): string
    {
        return route('newsletter.unsubscribe', $this->token);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Newsletter extends Model
{
    public const STATUSES = [
        'draft' => 'Brouillon',
        'sending' => 'Envoi en cours',
        'sent' => 'Envoyée',
    ];

    protected $fillable = ['user_id', 'subject', 'preheader', 'content', 'include_latest', 'status', 'recipients_count', 'sent_at'];

    protected $casts = [
        'include_latest' => 'boolean',
        'sent_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Met en file d'attente un email par abonné confirmé, puis marque la lettre comme envoyée.
     * Les envois partent via le worker de file d'attente (php artisan queue:work).
     */
    public function sendToSubscribers(): int
    {
        $count = 0;
        $this->forceFill(['status' => 'sending'])->save();

        NewsletterSubscriber::confirmed()->orderBy('id')->chunkById(200, function ($subscribers) use (&$count) {
            foreach ($subscribers as $subscriber) {
                \Illuminate\Support\Facades\Mail::to($subscriber->email)->queue(new \App\Mail\NewsletterMail($this, $subscriber));
                $count++;
            }
        });

        $this->forceFill(['status' => 'sent', 'recipients_count' => $count, 'sent_at' => now()])->save();

        return $count;
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    /**
     * Derniers contenus publiés, ajoutés en bas de la lettre si l'option est cochée.
     *
     * @return array{posts: \Illuminate\Support\Collection, events: \Illuminate\Support\Collection, communiques: \Illuminate\Support\Collection}
     */
    public function latestContent(): array
    {
        if (! $this->include_latest) {
            return ['posts' => collect(), 'events' => collect(), 'communiques' => collect()];
        }

        return [
            'posts' => Post::where('status', 'published')->with('subCategory')->orderByDesc('published_at')->limit(3)->get(),
            'events' => Event::published()->upcoming()->orderBy('event_date')->limit(3)->get(),
            'communiques' => Communique::published()->ordered()->limit(3)->get(),
        ];
    }
}

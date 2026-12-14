<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'image_cover',
        'status',
        'views_count',
        'event_date',
        'event_start_time',
        'event_end_time',
        'location',
        'ticket_price',
        'money',
        'available_tickets',
        'registration_enabled',
        'is_online',
        'online_link',
    ];

    protected $casts = [
        'event_date' => 'date',
        'ticket_price' => 'decimal:2',
        'available_tickets' => 'integer',
        'registration_enabled' => 'boolean',
        'is_online' => 'boolean',
        'views_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function speakerRelations(): HasMany
    {
        return $this->hasMany(EventSpeakerRelation::class, 'event_id');
    }

    public function speakers(): BelongsToMany
    {
        return $this->belongsToMany(EventSpeaker::class, 'event_speaker_relations', 'event_id', 'speaker_id')
            ->withPivot(['role'])
            ->withTimestamps();
    }

    public function participants(): HasMany
    {
        return $this->hasMany(EventParticipant::class, 'event_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('event_date', '>=', today());
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->whereDate('event_date', '<', today());
    }

    public function isPast(): bool
    {
        return $this->event_date !== null && $this->event_date->lt(today());
    }

    public function isFree(): bool
    {
        return empty($this->ticket_price) || (float) $this->ticket_price <= 0;
    }

    /** Nombre d'inscriptions confirmées (gratuites ou payées, hors annulations). */
    public function registeredCount(): int
    {
        return $this->participants()->confirmed()->count();
    }

    /** Places restantes, ou null si illimité. */
    public function remainingTickets(): ?int
    {
        if ($this->available_tickets === null) {
            return null;
        }

        return max(0, $this->available_tickets - $this->registeredCount());
    }

    public function canRegister(): bool
    {
        if (! $this->registration_enabled || $this->isPast()) {
            return false;
        }

        $remaining = $this->remainingTickets();

        return $remaining === null || $remaining > 0;
    }

    /** "09:00 - 15:40", "09:00" ou null. */
    public function timeRange(): ?string
    {
        $start = $this->event_start_time ? Carbon::parse($this->event_start_time)->format('H:i') : null;
        $end = $this->event_end_time ? Carbon::parse($this->event_end_time)->format('H:i') : null;

        if ($start && $end) {
            return $start . ' - ' . $end;
        }

        return $start ?? $end;
    }

    public function placeLabel(): string
    {
        return $this->is_online ? 'En ligne' : ($this->location ?: 'U.PA.C');
    }

    public function priceLabel(): string
    {
        return $this->isFree()
            ? 'Gratuit'
            : rtrim(rtrim(number_format((float) $this->ticket_price, 2, ',', ' '), '0'), ',') . ' ' . $this->money;
    }
}

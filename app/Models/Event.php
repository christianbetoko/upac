<?php

namespace App\Models;

use App\Models\Concerns\HasDocument;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use HasDocument, HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'image_cover',
        'document',
        'document_name',
        'document_title',
        'status',
        'views_count',
        'downloads_count',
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
        return $this->hasMany(EventSpeakerRelation::class, 'event_id')->orderBy('sort');
    }

    public function speakers(): BelongsToMany
    {
        return $this->belongsToMany(EventSpeaker::class, 'event_speaker_relations', 'event_id', 'speaker_id')
            ->withPivot(['role', 'sort'])
            ->orderByPivot('sort')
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

    /** Précharge le nombre d'inscriptions confirmées. */
    public function scopeWithConfirmedCount(Builder $query): Builder
    {
        return $query->withCount(['participants as confirmed_count' => fn ($q) => $q->confirmed()]);
    }

    /** Précharge les intervenants actifs, dans l'ordre choisi. */
    public function scopeWithActiveSpeakers(Builder $query): Builder
    {
        return $query->with(['speakers' => fn ($q) => $q->where('event_speakers.status', true)]);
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
        // Utilise le compte préchargé (withConfirmedCount) quand il existe, pour éviter une requête par événement
        if (array_key_exists('confirmed_count', $this->attributes)) {
            return (int) $this->attributes['confirmed_count'];
        }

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

    /** Date et heure de début, dans le fuseau des événements (heure de début, sinon le début de la journée). */
    public function startsAt(): ?Carbon
    {
        if (! $this->event_date) {
            return null;
        }

        return $this->atEventTime($this->event_start_time ? Carbon::parse($this->event_start_time)->format('H:i') : '00:00');
    }

    /** Date et heure de fin (heure de fin, sinon 2 h après le début, sinon la fin de la journée). */
    public function endsAt(): ?Carbon
    {
        if (! $this->event_date) {
            return null;
        }

        if ($this->event_end_time) {
            return $this->atEventTime(Carbon::parse($this->event_end_time)->format('H:i'));
        }

        return $this->event_start_time ? $this->startsAt()->addHours(2) : $this->atEventTime('23:59');
    }

    protected function atEventTime(string $time): Carbon
    {
        return Carbon::parse($this->event_date->format('Y-m-d') . ' ' . $time, config('app.event_timezone', 'Africa/Kinshasa'));
    }

    /** Événement en cours (aujourd'hui, entre le début et la fin). */
    public function isOngoing(): bool
    {
        $start = $this->startsAt();
        $end = $this->endsAt();

        return $start && $end && now()->between($start, $end);
    }

    /** Taux de remplissage en pourcentage, ou null si les places sont illimitées. */
    public function fillRate(): ?int
    {
        if (! $this->available_tickets) {
            return null;
        }

        return (int) min(100, round($this->registeredCount() * 100 / $this->available_tickets));
    }

    public function documentLabel(): string
    {
        return $this->document_title ?: 'Programme de l\'événement';
    }

    protected function documentFilePrefix(): string
    {
        return 'evenement';
    }

    /** Lien « Ajouter à Google Agenda ». */
    public function googleCalendarUrl(): ?string
    {
        if (! $this->startsAt()) {
            return null;
        }

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => $this->title,
            'dates' => $this->startsAt()->utc()->format('Ymd\THis\Z') . '/' . $this->endsAt()->utc()->format('Ymd\THis\Z'),
            'details' => route('event-details', $this->slug),
            'location' => $this->is_online ? ($this->online_link ?: 'En ligne') : $this->placeLabel(),
        ]);
    }

    /** Fichier iCalendar (.ics) pour Outlook, Apple Calendrier, etc. */
    public function toIcs(): string
    {
        $escape = fn (?string $text) => addcslashes(str_replace(["\r\n", "\n"], ' ', (string) $text), ',;\\');
        $description = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<\/(p|div|li|h[1-6])>|<br\s*\/?>/i', ' ', (string) $this->description)))));

        $lines = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//U.PA.C//Evenements//FR',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'BEGIN:VEVENT',
            'UID:event-' . $this->id . '@' . parse_url(config('app.url'), PHP_URL_HOST),
            'DTSTAMP:' . now()->utc()->format('Ymd\THis\Z'),
            'DTSTART:' . $this->startsAt()->utc()->format('Ymd\THis\Z'),
            'DTEND:' . $this->endsAt()->utc()->format('Ymd\THis\Z'),
            'SUMMARY:' . $escape($this->title),
            'DESCRIPTION:' . $escape(\Illuminate\Support\Str::limit($description, 500) . ' ' . route('event-details', $this->slug)),
            'LOCATION:' . $escape($this->is_online ? ($this->online_link ?: 'En ligne') : $this->placeLabel()),
            'URL:' . route('event-details', $this->slug),
            'END:VEVENT',
            'END:VCALENDAR',
        ];

        // Les lignes iCalendar ne dépassent pas 75 octets : on les replie
        $fold = function (string $line): string {
            $parts = [];
            while (strlen($line) > 74) {
                $part = mb_strcut($line, 0, 74, 'UTF-8'); // coupe sans casser un caractère accentué
                $parts[] = $part;
                $line = substr($line, strlen($part));
            }
            $parts[] = $line;

            return implode("\r\n ", $parts);
        };

        return implode("\r\n", array_map($fold, $lines)) . "\r\n";
    }

    /** Badge d'état affiché sur les cartes : [libellé, classe CSS] ou null. */
    public function statusBadge(): ?array
    {
        if ($this->isOngoing()) {
            return ['En cours', 'is-live'];
        }

        if ($this->isPast() || ($this->endsAt() && $this->endsAt()->isPast())) {
            return ['Terminé', 'is-past'];
        }

        $remaining = $this->remainingTickets();

        if ($remaining === 0) {
            return ['Complet', 'is-full'];
        }

        if ($remaining !== null && $remaining <= max(5, (int) ceil($this->available_tickets * 0.1))) {
            return ['Plus que ' . $remaining . ' place' . ($remaining > 1 ? 's' : ''), 'is-hot'];
        }

        if ($this->event_date?->isToday()) {
            return ["Aujourd'hui", 'is-soon'];
        }

        if ($this->event_date?->isTomorrow()) {
            return ['Demain', 'is-soon'];
        }

        return null;
    }

    /** Court résumé de la description pour les cartes et les balises meta. */
    public function excerpt(int $limit = 140): string
    {
        $text = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(preg_replace('/<\/(p|div|li|h[1-6])>|<br\s*\/?>/i', ' ', (string) $this->description)))));

        return \Illuminate\Support\Str::limit($text, $limit);
    }

    public function coverUrl(): string
    {
        return $this->image_cover ? asset('storage/' . $this->image_cover) : asset('assets/upacvue.jpg');
    }
}

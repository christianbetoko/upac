<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    /**
     * Téléchargement du document joint à un événement publié (compte les téléchargements).
     */
    public function document(string $slug)
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        abort_unless($event->hasDocument() && Storage::disk('public')->exists($event->document), 404);

        $event->increment('downloads_count');

        return Storage::disk('public')->download($event->document, $event->downloadName());
    }

    /**
     * Fichier .ics pour ajouter l'événement à son agenda (Outlook, Apple Calendrier, etc.).
     */
    public function calendar(string $slug)
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        abort_unless($event->startsAt(), 404);

        return response($event->toIcs(), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . Str::slug($event->title) . '.ics"',
        ]);
    }
}

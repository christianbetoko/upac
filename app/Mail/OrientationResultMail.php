<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Résultat du quiz d'orientation, envoyé à la demande du visiteur. */
class OrientationResultMail extends Mailable
{
    use Queueable;

    /**
     * @param  array<int, array{slug: string, level: string, reasons: array<int, string>}>  $results  3 premières filières
     * @param  array<string, array{name: string, tagline: ?string, url: string, apply: string}>  $departments
     */
    public function __construct(public array $results, public array $departments, public bool $works = false)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: __('Votre résultat au quiz d\'orientation') . ' - U.PA.C');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.orientation-result');
    }
}

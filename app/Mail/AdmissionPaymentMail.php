<?php

namespace App\Mail;

use App\Models\Admission;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Reçu envoyé quand les frais d'inscription d'un dossier sont payés. */
class AdmissionPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Admission $admission)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Reçu de paiement - Frais d\'inscription U.PA.C');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.admission-payment');
    }
}

<?php

namespace App\Mail;

use App\Models\Admission;
use App\Models\Payment;
use App\Support\PaymentReceipt;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Reçu envoyé quand les frais d'inscription d'un dossier sont payés. */
class AdmissionPaymentMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Admission $admission, public ?Payment $payment = null)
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

    public function attachments(): array
    {
        if (! $this->payment) {
            return [];
        }

        return [
            Attachment::fromData(fn () => PaymentReceipt::content($this->payment), PaymentReceipt::filename($this->payment))->withMime('application/pdf'),
        ];
    }
}

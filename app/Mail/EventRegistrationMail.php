<?php

namespace App\Mail;

use App\Models\EventParticipant;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public EventParticipant $participant;

    public function __construct(EventParticipant $participant)
    {
        $this->participant = $participant->loadMissing('event');
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Confirmation d\'inscription : ' . $this->participant->event->title . ' - U.PA.C',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.event-registration',
        );
    }

    public function attachments(): array
    {
        $payment = $this->participant->payment_status === 'paid'
            ? $this->participant->payments()->paid()->latest('id')->first()
            : null;

        return $payment
            ? [\Illuminate\Mail\Mailables\Attachment::fromData(fn () => \App\Support\PaymentReceipt::content($payment), \App\Support\PaymentReceipt::filename($payment))->withMime('application/pdf')]
            : [];
    }
}

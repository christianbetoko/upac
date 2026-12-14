<?php

namespace App\Mail;

use App\Models\Newsletter;
use App\Models\NewsletterSubscriber;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;

/** Lettre d'information envoyée à un abonné (mise en file d'attente). */
class NewsletterMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Newsletter $newsletter, public ?NewsletterSubscriber $subscriber = null)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->newsletter->subject);
    }

    public function headers(): Headers
    {
        // Lien de désinscription en un clic reconnu par Gmail, Outlook…
        return new Headers(text: $this->subscriber ? [
            'List-Unsubscribe' => '<' . $this->subscriber->unsubscribeUrl() . '>',
        ] : []);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.newsletter.campaign', with: [
            'unsubscribeUrl' => $this->subscriber?->unsubscribeUrl(),
        ]);
    }
}

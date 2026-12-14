<?php

namespace App\Livewire\Components;

use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Formulaire d'inscription à la newsletter (footer, blog…).
 * Inscription en double opt-in : l'abonné confirme son adresse par email.
 */
class NewsletterForm extends Component
{
    use \App\Livewire\Concerns\WithUpacAlerts;

    protected function invalidFormTitle(): string
    {
        return 'Adresse email à vérifier';
    }

    #[Locked]
    public string $variant = 'footer';

    #[Locked]
    public string $source = 'footer';

    public string $email = '';

    /** Piège à robots : champ invisible qui doit rester vide. */
    public string $website = '';

    /** null | 'sent' | 'already' */
    public ?string $state = null;

    public function mount(string $variant = 'footer', ?string $source = null): void
    {
        $this->variant = in_array($variant, ['footer', 'card'], true) ? $variant : 'footer';
        $this->source = Str::limit($source ?? $this->variant, 50, '');
    }

    protected function rules(): array
    {
        return ['email' => ['required', 'email:rfc', 'max:255']];
    }

    protected function messages(): array
    {
        return [
            'email.required' => 'Indiquez votre adresse email.',
            'email.email' => 'Cette adresse email n\'est pas valide.',
            'email.max' => 'Cette adresse email est trop longue.',
        ];
    }

    public function subscribe(): void
    {
        if ($this->website !== '') {
            $this->state = 'sent'; // on ne signale rien au robot

            return;
        }

        $this->email = trim($this->email);
        $this->validate();

        $key = 'newsletter:' . request()->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $this->addError('email', 'Trop de tentatives. Réessayez dans quelques minutes.');
            $this->alertWarning('Un peu de patience…', 'Trop de tentatives depuis votre connexion. Réessayez dans quelques minutes.');

            return;
        }
        RateLimiter::hit($key, 600);

        $email = Str::lower(trim($this->email));
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => $email]);

        if ($subscriber->exists && $subscriber->isConfirmed()) {
            $this->state = 'already';
            $this->alertInfo('Vous êtes déjà abonné(e) !', null, 'L\'adresse <b>' . e($email) . '</b> reçoit déjà les nouvelles de l\'UPAC. Merci de votre fidélité.');

            return;
        }

        // Pas de renvoi en rafale du même email de confirmation
        $recentlySent = $subscriber->confirmation_sent_at && $subscriber->confirmation_sent_at->gt(now()->subMinutes(2));

        $subscriber->fill(['status' => 'pending', 'source' => $subscriber->source ?? $this->source])->save();

        if (! $recentlySent) {
            try {
                Mail::to($subscriber->email)->send(new NewsletterConfirmationMail($subscriber));
                $subscriber->forceFill(['confirmation_sent_at' => now()])->save();
            } catch (\Throwable $e) {
                Log::error('Newsletter : envoi de la confirmation impossible', ['subscriber' => $subscriber->id, 'error' => $e->getMessage()]);
                $this->addError('email', 'L\'email de confirmation n\'a pas pu être envoyé. Réessayez plus tard.');
                $this->alertError('Envoi impossible pour le moment', 'L\'email de confirmation n\'a pas pu partir. Réessayez dans quelques minutes.');

                return;
            }
        }

        $this->state = 'sent';
        $this->alertSuccess('Plus qu\'une étape !', null, 'Un email de confirmation vient d\'être envoyé à <b>' . e($email) . '</b>. Cliquez sur le lien qu\'il contient pour valider votre abonnement.', 9000);
    }

    public function again(): void
    {
        $this->reset('email', 'state');
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.components.newsletter-form');
    }
}

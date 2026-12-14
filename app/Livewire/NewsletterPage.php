<?php

namespace App\Livewire;

use App\Models\NewsletterSubscriber;
use Livewire\Attributes\Locked;
use Livewire\Component;

/** Pages publiques de confirmation et de désinscription de la newsletter. */
class NewsletterPage extends Component
{
    #[Locked]
    public string $mode = 'confirm';

    #[Locked]
    public string $token = '';

    /** confirmed | invalid | ask | unsubscribed | resubscribed */
    public string $result = 'invalid';

    public function mount(string $token): void
    {
        $this->token = $token;
        $this->mode = request()->routeIs('newsletter.unsubscribe') ? 'unsubscribe' : 'confirm';
        $subscriber = $this->subscriber();

        if (! $subscriber) {
            $this->result = 'invalid';
        } elseif ($this->mode === 'confirm') {
            $subscriber->confirm();
            $this->result = 'confirmed';
        } else {
            $this->result = $subscriber->status === 'unsubscribed' ? 'unsubscribed' : 'ask';
        }
    }

    protected function subscriber(): ?NewsletterSubscriber
    {
        return strlen($this->token) >= 32 ? NewsletterSubscriber::where('token', $this->token)->first() : null;
    }

    public function unsubscribe(): void
    {
        $this->subscriber()?->unsubscribe();
        $this->result = 'unsubscribed';
    }

    public function resubscribe(): void
    {
        $this->subscriber()?->confirm();
        $this->result = 'resubscribed';
    }

    public function render()
    {
        return view('livewire.newsletter-page')
            ->title(($this->mode === 'confirm' ? 'Inscription à la newsletter' : 'Désinscription de la newsletter') . ' - U.PA.C');
    }
}

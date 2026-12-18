<?php

namespace App\Livewire\Components;

use App\Support\SiteSearch as Engine;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

/** Fenêtre de recherche du site (bouton loupe du menu, raccourci Ctrl+K ou « / »). */
class SiteSearch extends Component
{
    public string $q = '';

    public function updatedQ(): void
    {
        $this->q = mb_substr($this->q, 0, 80);
    }

    public function render()
    {
        $groups = [];
        $limited = false;
        if (mb_strlen(trim($this->q)) >= 2) {
            // Protection contre les abus : 60 recherches par minute et par visiteur
            $key = 'site-search:' . sha1((string) request()->ip());
            if (RateLimiter::tooManyAttempts($key, 60)) {
                $limited = true;
            } else {
                RateLimiter::hit($key, 60);
                $groups = Engine::run($this->q);
            }
        }

        return view('livewire.components.site-search', [
            'groups' => $groups,
            'limited' => $limited,
            'terms' => mb_strlen(trim($this->q)) >= 2 ? Engine::terms($this->q) : [],
            'count' => collect($groups)->sum(fn ($g) => count($g['items'])),
        ]);
    }
}

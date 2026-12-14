<?php

namespace App\Livewire;

use App\Models\Communique;
use Carbon\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Communiqué - U.PA.C')]
class CommuniqueDetailsPage extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
        $communique = $this->communique();

        // Compteur de vues : une fois par session
        $viewedKey = 'communique_viewed_' . $communique->id;
        if (! session()->has($viewedKey)) {
            $communique->increment('views_count');
            session()->put($viewedKey, true);
        }
    }

    protected function communique(): Communique
    {
        return Communique::published()->where('slug', $this->slug)->firstOrFail();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $communique = $this->communique();
        $recent = Communique::published()
            ->where('id', '!=', $communique->id)
            ->ordered()
            ->take(5)
            ->get();

        $enterprise = \App\Models\Enterprise::current();

        return view('livewire.communique-details-page', compact('communique', 'recent', 'enterprise'))
            ->title($communique->title . ' - U.PA.C');
    }
}

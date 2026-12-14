<?php

namespace App\Livewire;

use App\Models\Event;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Événements - U.PA.C')]
class EventPage extends Component
{
    use WithPagination;

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    /** 'a-venir' ou 'passes' */
    #[Url]
    public string $periode = 'a-venir';

    public function setPeriode(string $periode): void
    {
        $this->periode = $periode === 'passes' ? 'passes' : 'a-venir';
        $this->resetPage();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $base = fn () => Event::published()->withActiveSpeakers()->withConfirmedCount();

        // Le prochain événement est mis en avant en haut de la page « À venir »
        $featured = null;
        $query = $base();

        if ($this->periode === 'passes') {
            $query->past()->orderBy('event_date', 'desc')->orderBy('event_start_time', 'desc');
        } else {
            $featured = $base()->upcoming()->orderBy('event_date')->orderBy('event_start_time')->first();
            $query->upcoming()->orderBy('event_date')->orderBy('event_start_time');
            if ($featured) {
                $query->whereKeyNot($featured->getKey());
            }
        }

        $events = $query->paginate(9);

        $counts = [
            'a-venir' => Event::published()->upcoming()->count(),
            'passes' => Event::published()->past()->count(),
        ];

        return view('livewire.event-page', compact('events', 'featured', 'counts'));
    }
}

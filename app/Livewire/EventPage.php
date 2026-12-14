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

    protected $paginationTheme = 'bootstrap';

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

        $query = Event::published();

        if ($this->periode === 'passes') {
            $query->past()->orderBy('event_date', 'desc');
        } else {
            $query->upcoming()->orderBy('event_date')->orderBy('event_start_time');
        }

        $events = $query->paginate(9);

        return view('livewire.event-page', compact('events'));
    }
}

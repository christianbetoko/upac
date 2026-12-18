<?php

namespace App\Livewire;

use App\Models\JobOffer;
use Livewire\Component;

class CareerDetailsPage extends Component
{
    public JobOffer $offer;

    public function mount(string $slug): void
    {
        $this->offer = JobOffer::published()->where('slug', $slug)->with('department:id,name,slug')->firstOrFail();

        // Une vue par session et par offre
        $key = 'job_viewed_' . $this->offer->id;
        if (! session()->has($key)) {
            session()->put($key, true);
            $this->offer->increment('views_count');
        }
    }

    public function render()
    {
        return view('livewire.career-details-page', [
            'others' => JobOffer::published()->open()->whereKeyNot($this->offer->id)->latest('published_at')->limit(3)->get(),
        ])->title($this->offer->tr('title') . ' - ' . __('Carrières') . ' U.PA.C');
    }
}

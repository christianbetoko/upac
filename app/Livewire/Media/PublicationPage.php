<?php

namespace App\Livewire\Media;

use App\Models\Publication;
use Carbon\Carbon;
use Livewire\Component;

class PublicationPage extends Component
{
    public Publication $publication;

    public function mount(string $slug): void
    {
        $this->publication = Publication::published()->with('department:id,name,slug')->where('slug', $slug)->firstOrFail();

        $key = 'viewed.publication.' . $this->publication->id;
        if (! session()->has($key)) {
            $this->publication->increment('views_count');
            session()->put($key, true);
        }
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $related = Publication::published()
            ->whereKeyNot($this->publication->id)
            ->where(fn ($q) => $q->where('type', $this->publication->type)
                ->when($this->publication->department_id, fn ($w) => $w->orWhere('department_id', $this->publication->department_id)))
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('livewire.media.publication-page', compact('related'))
            ->title(\Illuminate\Support\Str::limit($this->publication->title, 60) . ' - Publications - U.PA.C');
    }
}

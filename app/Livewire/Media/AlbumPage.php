<?php

namespace App\Livewire\Media;

use App\Models\MediaAlbum;
use Carbon\Carbon;
use Livewire\Component;

class AlbumPage extends Component
{
    public MediaAlbum $album;

    public function mount(string $slug): void
    {
        $this->album = MediaAlbum::published()->where('slug', $slug)->whereHas('photos')->firstOrFail();

        $key = 'viewed.album.' . $this->album->id;
        if (! session()->has($key)) {
            $this->album->increment('views_count');
            session()->put($key, true);
        }
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $photos = $this->album->photos()->get();
        $others = MediaAlbum::published()
            ->whereHas('photos')
            ->whereKeyNot($this->album->id)
            ->withCount('photos')
            ->with(['photos' => fn ($q) => $q->limit(1)])
            ->orderByRaw('category = ? desc', [$this->album->category])
            ->latestFirst()
            ->limit(3)
            ->get();

        return view('livewire.media.album-page', compact('photos', 'others'))
            ->title($this->album->title . ' - Galerie photos - U.PA.C');
    }
}

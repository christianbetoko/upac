<?php

namespace App\Livewire\Media;

use App\Models\Podcast;
use Carbon\Carbon;
use Livewire\Component;

class PodcastPage extends Component
{
    public Podcast $podcast;

    public function mount(string $slug): void
    {
        $this->podcast = Podcast::published()->where('slug', $slug)->firstOrFail();
    }

    public function played(): void
    {
        $key = 'played.podcast.' . $this->podcast->id;
        if (! session()->has($key)) {
            $this->podcast->increment('plays_count');
            session()->put($key, true);
        }
        $this->skipRender();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $base = Podcast::published();
        $previous = (clone $base)->where('published_at', '<', $this->podcast->published_at)->orderByDesc('published_at')->first();
        $next = (clone $base)->where('published_at', '>', $this->podcast->published_at)->orderBy('published_at')->first();
        $others = (clone $base)->whereKeyNot($this->podcast->id)->latestFirst()->limit(4)->get();

        return view('livewire.media.podcast-page', compact('previous', 'next', 'others'))
            ->title(\Illuminate\Support\Str::limit($this->podcast->title, 60) . ' - Podcasts - U.PA.C');
    }
}

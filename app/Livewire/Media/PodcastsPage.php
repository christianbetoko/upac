<?php

namespace App\Livewire\Media;

use App\Models\Podcast;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Podcasts & interviews - U.PA.C')]
class PodcastsPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'type')]
    public string $type = '';

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setType(string $type): void
    {
        $this->type = \App\Models\LookupOption::has('podcast_type', $type) ? $type : '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'type');
        $this->resetPage();
    }

    /** Compte une écoute (une fois par session et par épisode). */
    public function played(int $id): void
    {
        $key = 'played.podcast.' . $id;
        if (! session()->has($key) && Podcast::published()->whereKey($id)->exists()) {
            Podcast::whereKey($id)->increment('plays_count');
            session()->put($key, true);
        }
        $this->skipRender();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $filtering = $this->search !== '' || $this->type !== '';
        $featured = $filtering ? null : Podcast::published()->latestFirst()->first();

        $episodes = Podcast::published()
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('guest_name', 'like', '%' . $this->search . '%')
                ->orWhere('summary', 'like', '%' . $this->search . '%')))
            ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
            ->latestFirst()
            ->paginate(8);

        $counts = Podcast::published()->selectRaw('type, count(*) as total')->groupBy('type')->pluck('total', 'type');
        $total = $counts->sum();

        return view('livewire.media.podcasts-page', compact('featured', 'episodes', 'counts', 'total', 'filtering'));
    }
}

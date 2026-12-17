<?php

namespace App\Livewire\Media;

use App\Models\MediaVideo;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Galerie vidéos - U.PA.C')]
class VideoGalleryPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'categorie')]
    public string $category = '';

    /** Vidéo ouverte directement depuis un lien partagé (?video=slug). */
    #[Url(as: 'video')]
    public string $open = '';

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->category = \App\Models\LookupOption::has('video_category', $category) ? $category : '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'category');
        $this->resetPage();
    }

    /** Compte une lecture (une fois par session et par vidéo). */
    public function played(int $id): void
    {
        $key = 'viewed.video.' . $id;
        if (! session()->has($key) && MediaVideo::published()->whereKey($id)->exists()) {
            MediaVideo::whereKey($id)->increment('views_count');
            session()->put($key, true);
        }
        $this->skipRender();
    }

    public static function payload(MediaVideo $video): array
    {
        return [
            'id' => $video->id,
            'slug' => $video->slug,
            'title' => $video->title,
            'meta' => trim($video->categoryLabel() . ' · ' . $video->published_at->translatedFormat('d F Y') . ($video->duration ? ' · ' . $video->duration : '')),
            'description' => $video->excerpt(240),
            'embed' => $video->embedUrl(true),
            'link' => $video->url,
            'provider' => $video->providerLabel(),
        ];
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $filtering = $this->search !== '' || $this->category !== '';
        $featured = $filtering ? null : MediaVideo::published()->latestFirst()->first();

        $videos = MediaVideo::published()
            ->when($featured, fn ($q) => $q->whereKeyNot($featured->id))
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%')))
            ->when($this->category !== '', fn ($q) => $q->where('category', $this->category))
            ->latestFirst()
            ->paginate(9);

        $categories = MediaVideo::published()->select('category')->distinct()->pluck('category')
            ->mapWithKeys(fn ($key) => [$key => \App\Models\LookupOption::label('video_category', $key)]);
        $total = MediaVideo::published()->count();
        $deepLink = $this->open !== '' ? MediaVideo::published()->where('slug', $this->open)->first() : null;

        return view('livewire.media.video-gallery-page', compact('featured', 'videos', 'categories', 'total', 'deepLink', 'filtering'));
    }
}

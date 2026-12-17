<?php

namespace App\Livewire\Media;

use App\Models\MediaAlbum;
use App\Models\MediaAlbumPhoto;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Galerie photos - U.PA.C')]
class PhotoGalleryPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'categorie')]
    public string $category = '';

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
        $this->category = \App\Models\LookupOption::has('album_category', $category) ? $category : '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'category');
        $this->resetPage();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $albums = MediaAlbum::published()
            ->whereHas('photos')
            ->withCount('photos')
            ->with(['photos' => fn ($q) => $q->limit(1)])
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%')
                ->orWhere('location', 'like', '%' . $this->search . '%')))
            ->when($this->category !== '', fn ($q) => $q->where('category', $this->category))
            ->latestFirst()
            ->paginate(12);

        $published = MediaAlbum::published()->whereHas('photos');
        $categories = (clone $published)->select('category')->distinct()->pluck('category')
            ->mapWithKeys(fn ($key) => [$key => \App\Models\LookupOption::label('album_category', $key)]);
        $totalAlbums = (clone $published)->count();
        $totalPhotos = MediaAlbumPhoto::whereIn('media_album_id', (clone $published)->select('id'))->count();

        return view('livewire.media.photo-gallery-page', compact('albums', 'categories', 'totalAlbums', 'totalPhotos'));
    }
}

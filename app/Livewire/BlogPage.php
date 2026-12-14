<?php

namespace App\Livewire;

use App\Models\Post;
use App\Models\SubCategory;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Actualités - U.PA.C')]
class BlogPage extends Component
{
    use WithPagination;

    /** Rubrique choisie (id de sous-catégorie) ; un tableau pour rester compatible avec les anciens liens. */
    #[Url]
    public $selected_category = [];

    #[Url]
    public $searchTerm = '';

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    public function updatedSearchTerm(): void
    {
        $this->resetPage();
    }

    public function setCategory(?int $id = null): void
    {
        $this->selected_category = $id ? [$id] : [];
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->searchTerm = '';
        $this->selected_category = [];
        $this->resetPage();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $categoryIds = array_filter((array) $this->selected_category);
        $search = trim((string) $this->searchTerm);
        $filtered = $search !== '' || $categoryIds;

        $posts = Post::where('status', 'published')
            ->with(['subCategory', 'author'])
            ->when($search !== '', fn ($q) => $q->where('title', 'like', '%' . $search . '%'))
            ->when($categoryIds, fn ($q) => $q->whereIn('sub_category_id', $categoryIds))
            ->orderByDesc('published_at')
            ->paginate(9);

        $categories = SubCategory::whereHas('posts', fn ($q) => $q->where('status', 'published'))
            ->withCount(['posts' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $total = Post::where('status', 'published')->count();

        // L'article le plus récent est mis en avant sur la première page, sans filtre
        $featured = ! $filtered && $posts->onFirstPage() ? $posts->first() : null;

        return view('livewire.blog-page', compact('posts', 'categories', 'total', 'featured', 'filtered', 'categoryIds'));
    }
}

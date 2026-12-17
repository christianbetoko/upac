<?php

namespace App\Livewire;

use App\Models\Communique;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Communiqués officiels - U.PA.C')]
class CommuniquePage extends Component
{
    use WithPagination;

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->resetPage();
    }

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'categorie')]
    public string $category = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function setCategory(string $category): void
    {
        $this->category = \App\Models\LookupOption::has('communique_category', $category) ? $category : '';
        $this->resetPage();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $communiques = Communique::published()
            ->when($this->search !== '', function ($query) {
                $term = '%' . $this->search . '%';
                $query->where(fn ($q) => $q->where('title', 'like', $term)
                    ->orWhere('reference', 'like', $term)
                    ->orWhere('summary', 'like', $term));
            })
            ->when($this->category !== '', fn ($query) => $query->where('category', $this->category))
            ->ordered()
            ->paginate(10);

        // Catégories qui ont au moins un communiqué publié
        $categories = Communique::published()
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->mapWithKeys(fn ($key) => [$key => \App\Models\LookupOption::label('communique_category', $key)]);

        $total = Communique::published()->count();
        $pinned = Communique::published()->where('is_pinned', true)->count();
        $latest = Communique::published()->max('published_at');

        return view('livewire.communique-page', compact('communiques', 'categories', 'total', 'pinned', 'latest'));
    }
}

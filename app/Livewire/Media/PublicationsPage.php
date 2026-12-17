<?php

namespace App\Livewire\Media;

use App\Models\Department;
use App\Models\Publication;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Publications & revues - U.PA.C')]
class PublicationsPage extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'type')]
    public string $type = '';

    #[Url(as: 'filiere')]
    public string $department = '';

    #[Url(as: 'annee')]
    public string $year = '';

    /** Publication ouverte dans la liseuse depuis un lien partagé (?lire=slug). */
    #[Url(as: 'lire')]
    public string $reading = '';

    public function paginationView(): string
    {
        return 'partials.upac-pagination';
    }

    public function updated($property): void
    {
        if (in_array($property, ['search', 'department', 'year'], true)) {
            $this->resetPage();
        }
    }

    public function setType(string $type): void
    {
        $this->type = \App\Models\LookupOption::has('publication_type', $type) ? $type : '';
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'type', 'department', 'year');
        $this->resetPage();
    }

    /** Compte une consultation depuis la fenêtre de lecture (une fois par session). */
    public function read(int $id): void
    {
        $key = 'viewed.publication.' . $id;
        if (! session()->has($key) && Publication::published()->whereKey($id)->exists()) {
            Publication::whereKey($id)->increment('views_count');
            session()->put($key, true);
        }
        $this->skipRender();
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $publications = Publication::published()
            ->with('department:id,name,slug')
            ->when($this->search !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('title', 'like', '%' . $this->search . '%')
                ->orWhere('author', 'like', '%' . $this->search . '%')
                ->orWhere('journal', 'like', '%' . $this->search . '%')
                ->orWhere('keywords', 'like', '%' . $this->search . '%')
                ->orWhere('description', 'like', '%' . $this->search . '%')))
            ->when($this->type !== '', fn ($q) => $q->where('type', $this->type))
            ->when($this->department !== '', fn ($q) => $q->whereHas('department', fn ($d) => $d->where('slug', $this->department)))
            ->when(ctype_digit($this->year), fn ($q) => $q->whereYear('published_at', (int) $this->year))
            ->latestFirst()
            ->paginate(10);

        $base = Publication::published();
        $types = (clone $base)->select('type')->distinct()->pluck('type')
            ->mapWithKeys(fn ($t) => [$t => \App\Models\LookupOption::label('publication_type', $t)]);
        $departments = Department::whereIn('id', (clone $base)->whereNotNull('department_id')->select('department_id'))
            ->orderBy('name')->get(['id', 'name', 'slug']);
        $years = (clone $base)->pluck('published_at')->map(fn ($d) => $d->format('Y'))->unique()->sortDesc()->values();
        $total = (clone $base)->count();
        $deepLink = $this->reading !== ''
            ? Publication::published()->where('slug', $this->reading)->whereNotNull('file')->first()
            : null;
        $filtering = $this->search !== '' || $this->type !== '' || $this->department !== '' || $this->year !== '';

        return view('livewire.media.publications-page', compact('publications', 'types', 'departments', 'years', 'total', 'filtering', 'deepLink'));
    }
}

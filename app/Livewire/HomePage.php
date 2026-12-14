<?php

namespace App\Livewire;

use App\Models\Alumnus;
use App\Models\CampusLifePhoto;
use App\Models\Communique;
use App\Models\Department;
use App\Models\Enterprise;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\Member;
use App\Models\Post;
use App\Models\Program;
use App\Models\Slide;
use App\Models\Stat;
use Carbon\Carbon;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Accueil - U.PA.C')]
class HomePage extends Component
{
    public function render()
    {
        Carbon::setLocale('fr');

        $slides = Slide::where('status', true)->get();
        $enterprise = Enterprise::current();

        // Filières, regroupées par faculté pour le filtre
        $departments = Department::where('status', true)
            ->with('faculty')
            ->withCount(['programs' => fn ($q) => $q->where('status', true)])
            ->orderBy('sort')->orderBy('name')
            ->get();
        $faculties = $departments->pluck('faculty')->filter()->unique('id')->values();
        $degrees = Program::where('status', true)->get(['department_id', 'degree'])->groupBy('department_id')
            ->map(fn ($programs) => $programs->pluck('degree')->unique()->map(fn ($d) => ucfirst($d))->values());

        // Chiffres : ceux saisis dans l'administration, sinon des chiffres calculés
        $stats = Stat::where('status', true)->get()->map(fn ($s) => [
            'value' => $s->number, 'suffix' => '', 'label' => $s->title, 'text' => $s->description,
        ]);
        if ($stats->isEmpty()) {
            $stats = collect([
                ['value' => 2010, 'suffix' => '', 'label' => 'Année de l\'agrément', 'text' => 'Arrêté ministériel du 7 janvier 2010'],
                ['value' => $departments->count(), 'suffix' => '', 'label' => 'Filières', 'text' => 'Du droit à l\'intelligence artificielle'],
                ['value' => max(Faculty::where('status', true)->count(), $faculties->count()), 'suffix' => '', 'label' => 'Facultés', 'text' => 'Sciences, santé et sciences sociales'],
                ['value' => 2, 'suffix' => '', 'label' => 'Vacations', 'text' => 'Cours de jour et cours du soir'],
            ]);
        }

        // La gouvernance prend la parole
        $leaders = collect([
            ['slug' => 'william-makiala', 'page' => 'mot-du-president', 'quote' => 'Système LMD, excellence assurée : l\'UPAC trace la voie.'],
            ['slug' => 'willy-bongo-pasi', 'page' => 'mot-du-recteur', 'quote' => 'L\'éducation est l\'arme la plus puissante pour changer le monde.'],
        ])->map(function ($leader) {
            $member = Member::active()->where('slug', $leader['slug'])->first();

            return $member ? $leader + ['member' => $member] : null;
        })->filter()->values();

        $alumni = Alumnus::active()->orderByDesc('is_featured')->ordered()->take(10)->get();

        $posts = Post::where('status', 'published')->with(['subCategory', 'author'])->latest('published_at')->take(3)->get();
        $communiques = Communique::published()->ordered()->take(4)->get();
        $events = Event::published()->upcoming()->orderBy('event_date')->orderBy('event_start_time')->take(3)->get();

        // Vie au campus : photos de l'administration, sinon celles du campus fournies avec le site
        $campus = CampusLifePhoto::where('status', true)->inRandomOrder()->take(6)->get()
            ->map(fn ($p) => ['src' => asset('storage/' . $p->image_path), 'title' => $p->title]);
        if ($campus->count() < 5) {
            $campus = collect([
                ['facade-upac', 'Le campus de Mont-Ngafula'],
                ['amphitheatre', 'Les amphithéâtres'],
                ['salle-informatique', 'La salle informatique'],
                ['bibliotheque', 'La bibliothèque'],
                ['salle-de-cours', 'Des salles à effectif réduit'],
            ])->map(fn ($p) => ['src' => asset('storage/pages/seed/' . $p[0] . '.jpg'), 'title' => $p[1]]);
        }

        $academicYear = now()->month >= 7 ? now()->year : now()->year - 1;

        return view('livewire.home-page', compact(
            'slides', 'enterprise', 'departments', 'faculties', 'degrees', 'stats', 'leaders',
            'alumni', 'posts', 'communiques', 'events', 'campus', 'academicYear'
        ));
    }
}

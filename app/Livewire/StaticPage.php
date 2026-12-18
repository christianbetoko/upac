<?php

namespace App\Livewire;

use App\Models\Page;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Page statique (À propos, Historique, Gouvernance...) gérée dans Filament.
 */
class StaticPage extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
    }

    public function render()
    {
        $page = Page::active()->where('slug', $this->slug)->firstOrFail();

        // Pages de la même rubrique, pour la navigation en bas de page
        $siblings = $page->menu_group
            ? Page::active()->where('menu_group', $page->menu_group)->whereKeyNot($page->id)->orderBy('sort')->get(['title', 'slug', 'hero_image', 'translations'])
            : collect();

        return view('livewire.static-page', compact('page', 'siblings'))
            ->title($page->tr('title') . ' - U.PA.C');
    }
}

<?php

namespace App\Livewire;

use App\Models\CampusLifePhoto;
use App\Models\Enterprise;
use Livewire\Attributes\Title;
use Livewire\Component;

/** Plan d'accès et visite du campus en images. */
#[Title('Plan d\'accès et visite du campus - U.PA.C')]
class AccessPage extends Component
{
    public function render()
    {
        // Photos du campus : celles de l'administration (Vie au campus), sinon celles fournies avec le site
        $photos = CampusLifePhoto::where('status', true)->latest()->take(12)->get()
            ->map(fn ($p) => ['src' => asset('storage/' . $p->image_path), 'title' => $p->title]);
        if ($photos->count() < 4) {
            $photos = collect([
                ['facade-upac', 'Le bâtiment de l\'UPAC'],
                ['amphitheatre', 'Un amphithéâtre'],
                ['salle-de-cours', 'Une salle de cours'],
                ['bibliotheque', 'La bibliothèque'],
                ['salle-informatique', 'La salle informatique'],
                ['15ans-atelier-architecture', 'Atelier d\'architecture'],
                ['15ans-examens-licence', 'Session d\'examens'],
                ['15ans-collation-2024-2025', 'Collation des grades'],
            ])->map(fn ($p) => ['src' => asset('storage/pages/seed/' . $p[0] . '.jpg'), 'title' => $p[1]]);
        }

        return view('livewire.access-page', [
            'enterprise' => Enterprise::current(),
            'photos' => $photos,
        ]);
    }
}

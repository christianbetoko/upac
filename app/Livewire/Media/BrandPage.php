<?php

namespace App\Livewire\Media;

use App\Models\BrandAsset;
use App\Models\Enterprise;
use App\Models\Page;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Ressources de marque - U.PA.C')]
class BrandPage extends Component
{
    public function render()
    {
        $assets = BrandAsset::active()->ordered()->get()->groupBy('category')->toBase();
        $enterprise = Enterprise::first();
        $identityPage = Page::where('slug', 'identite-visuelle')->where('status', true)->first();

        // Sans logo publié dans la médiathèque, on propose ceux des paramètres du site
        $fallbackLogos = collect();
        if (! $assets->has('logo') && $enterprise) {
            $fallbackLogos = collect([
                ['title' => 'Logo sur fond', 'path' => $enterprise->logo_with_bg, 'bg' => 'light'],
                ['title' => 'Logo détouré (fond transparent)', 'path' => $enterprise->logo_without_bg, 'bg' => 'dark'],
            ])->filter(fn ($l) => $l['path']);
        }

        $colors = [
            ['name' => 'Bleu UPAC', 'hex' => '#003A65', 'rgb' => '0, 58, 101', 'role' => 'Couleur principale : titres, boutons, fonds institutionnels.', 'dark' => true],
            ['name' => 'Jaune UPAC', 'hex' => '#FDC72F', 'rgb' => '253, 199, 47', 'role' => "Couleur d'accent : mises en valeur, appels à l'action.", 'dark' => false],
            ['name' => 'Bleu nuit', 'hex' => '#001F38', 'rgb' => '0, 31, 56', 'role' => 'Fonds sombres, entêtes, pied de page.', 'dark' => true],
            ['name' => 'Rouge', 'hex' => '#D7141A', 'rgb' => '215, 20, 26', 'role' => "Rappel du blason, à utiliser avec parcimonie.", 'dark' => true],
            ['name' => 'Crème', 'hex' => '#F6F4EE', 'rgb' => '246, 244, 238', 'role' => 'Fonds clairs et respirations.', 'dark' => false],
        ];

        return view('livewire.media.brand-page', compact('assets', 'enterprise', 'identityPage', 'fallbackLogos', 'colors'));
    }
}

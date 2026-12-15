<?php

namespace App\Livewire;

use App\Support\SiteMap;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Plan du site - U.PA.C')]
class SitemapPage extends Component
{
    public function render()
    {
        return view('livewire.sitemap-page', ['sections' => SiteMap::sections()]);
    }
}

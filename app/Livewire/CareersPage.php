<?php

namespace App\Livewire;

use App\Models\JobOffer;
use App\Models\LookupOption;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/** Rubrique Carrières : offres de stages, d'emplois et recrutements de l'université. */
#[Title('Carrières : stages et emplois - U.PA.C')]
class CareersPage extends Component
{
    #[Url(as: 'type', except: '')]
    public string $type = '';

    public function render()
    {
        $types = LookupOption::options('job_type');
        $type = array_key_exists($this->type, $types) ? $this->type : '';

        $offers = JobOffer::published()->with('department:id,name')
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByRaw('CASE WHEN deadline IS NULL OR deadline >= ? THEN 0 ELSE 1 END', [today()->toDateString()])
            ->latest('published_at')
            ->limit(60)
            ->get();

        return view('livewire.careers-page', compact('offers', 'types', 'type'));
    }
}

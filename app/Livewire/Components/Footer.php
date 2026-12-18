<?php

namespace App\Livewire\Components;

use App\Models\Department;
use App\Models\Enterprise;
use App\Models\Page;
use App\Models\Social;
use Carbon\Carbon;
use Livewire\Component;

class Footer extends Component
{
    public function render()
    {
        Carbon::setLocale('fr');
        $enterprise = Enterprise::first();
        $socials = Social::where('status', true)->get();
        $departments = Department::where('status', true)->orderBy('sort')->orderBy('name')->get(['name', 'slug', 'translations']);
        $pages = Page::where('status', true)
            ->whereIn('slug', ['a-propos', 'historique', 'mot-du-president', 'mot-du-recteur', 'organisation-administrative', 'infrastructures', 'alumni'])
            ->orderBy('sort')->get(['title', 'slug', 'translations']);
        $academicYear = now()->month >= 7 ? now()->year : now()->year - 1;

        return view('livewire.components.footer', compact('enterprise', 'socials', 'departments', 'pages', 'academicYear'));
    }
}

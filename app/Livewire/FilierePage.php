<?php

namespace App\Livewire;

use App\Models\Department;
use App\Models\Enterprise;
use Carbon\Carbon;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Formations - U.PA.C')]
class FilierePage extends Component
{
    #[Locked]
    public string $slug;

    public function mount(string $slug): void
    {
        $this->slug = $slug;
    }

    public function render()
    {
        Carbon::setLocale('fr');

        $department = Department::active()
            ->where('slug', $this->slug)
            ->with(['faculty', 'programs' => fn ($q) => $q->active()->with('courses')])
            ->firstOrFail();

        $programs = $department->programs;

        // Données du programme des cours pour l'explorateur (Alpine.js)
        $explorer = $programs->map(fn ($program) => [
            'id' => $program->id,
            'label' => $program->label(),
            'prefix' => $program->yearPrefix(),
            'semesters' => $program->semesters()->map(fn ($s) => [
                'number' => $s['number'],
                'year' => $s['year'],
                'credits' => $s['credits'],
                'cm' => $s['cm'],
                'td' => $s['td'],
                'tp' => $s['tp'],
                'hours' => $s['hours'],
                'courses' => $s['courses']->map(fn ($c) => [
                    'id' => $c->id,
                    'code' => $c->code,
                    'title' => $c->title,
                    'group' => $c->group_title,
                    'note' => $c->description,
                    'type' => $c->unit_type,
                    'cm' => $c->cm_hours,
                    'td' => $c->td_hours,
                    'tp' => $c->tp_hours,
                    'hours' => $c->totalHours(),
                    'credits' => $c->credits,
                ])->values(),
            ])->values(),
        ])->values();

        // Coordonnées : celles de l'université (fiche Entreprise), sauf si la filière a les siennes
        $enterprise = Enterprise::current();
        $contactEmail = $department->contact_email ?: $enterprise?->email;
        $contactPhones = array_values(array_filter(array_map('trim', preg_split('/[\/;]/', (string) ($department->contact_phone ?: $enterprise?->phone)))));

        return view('livewire.filiere-page', compact('department', 'programs', 'explorer', 'contactEmail', 'contactPhones'))
            ->title($department->name . ' - U.PA.C');
    }
}

<?php

namespace App\Livewire;

use App\Models\Department;
use App\Support\OrientationQuiz;
use Livewire\Attributes\Title;
use Livewire\Component;

/** Quiz d'orientation : tout se passe dans le navigateur (aucune requête pendant le quiz). */
#[Title('Quelle filière est faite pour moi ? - U.PA.C')]
class OrientationPage extends Component
{
    public function render()
    {
        $departments = Department::where('status', true)->get(['name', 'slug', 'tagline', 'image', 'translations'])
            ->mapWithKeys(fn ($d) => [$d->slug => [
                'name' => $d->tr('name'),
                'tagline' => $d->tr('tagline'),
                'url' => route('filiere', $d->slug),
                'image' => $d->image ? asset('storage/' . $d->image) : null,
            ]]);

        return view('livewire.orientation-page', [
            // Questions et réponses traduites (fichier lang/en.json) sur la version anglaise
            'questions' => collect(OrientationQuiz::questions())->map(fn ($q) => array_merge($q, [
                'q' => __($q['q']),
                'options' => array_map(fn ($o) => [__($o[0]), $o[1]], $q['options']),
            ]))->all(),
            'max' => OrientationQuiz::maxScores(),
            'departments' => $departments,
        ]);
    }
}

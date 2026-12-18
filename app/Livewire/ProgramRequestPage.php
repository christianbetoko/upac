<?php

namespace App\Livewire;

use App\Models\ProgramRequest;
use App\Models\User;
use App\Notifications\ProgramRequestSubmittedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Formulaire privé (lien avec jeton) où une filière fournit le programme de cours d'un niveau :
 * présentation, compétences, métiers, puis les UE des deux semestres avec heures et crédits.
 */
#[Title('Programme des cours - U.PA.C')]
class ProgramRequestPage extends Component
{
    #[Locked]
    public string $token;

    public array $data = [];

    public array $respondent = ['name' => '', 'role' => '', 'email' => '', 'phone' => ''];

    public ?string $savedAt = null;

    public bool $confirm = false;

    public function mount(string $token): void
    {
        $this->token = $token;
        $request = $this->request();

        if (! $request->opened_at) {
            $request->forceFill(['opened_at' => now()])->saveQuietly();
        }

        $this->data = $request->data ?: $request->initialData();
        foreach ([1, 2] as $s) {
            if (empty($this->data['semesters'][$s])) {
                $this->data['semesters'][$s] = [$this->emptyCourse()];
            }
        }
        foreach (['skills', 'careers'] as $field) {
            if (empty($this->data['program'][$field])) {
                $this->data['program'][$field] = [''];
            }
        }
        $this->respondent = [
            'name' => (string) $request->respondent_name,
            'role' => (string) $request->respondent_role,
            'email' => (string) $request->respondent_email,
            'phone' => (string) $request->respondent_phone,
        ];
    }

    protected function request(): ProgramRequest
    {
        return ProgramRequest::with(['department:id,name', 'level:id,name,code', 'program.courses'])
            ->where('token', $this->token)->firstOrFail();
    }

    protected function emptyCourse(string $type = 'majeure'): array
    {
        return ['unit_type' => $type, 'code' => '', 'title' => '', 'cm' => null, 'td' => null, 'tp' => null, 'credits' => null];
    }

    public function addCourse(int $semester): void
    {
        $last = end($this->data['semesters'][$semester]) ?: [];
        $this->data['semesters'][$semester][] = $this->emptyCourse($last['unit_type'] ?? 'majeure');
    }

    public function removeCourse(int $semester, int $index): void
    {
        unset($this->data['semesters'][$semester][$index]);
        $this->data['semesters'][$semester] = array_values($this->data['semesters'][$semester]);
        if (! $this->data['semesters'][$semester]) {
            $this->data['semesters'][$semester][] = $this->emptyCourse();
        }
    }

    public function moveCourse(int $semester, int $index, int $direction): void
    {
        $rows = $this->data['semesters'][$semester];
        $target = $index + $direction;
        if (isset($rows[$index], $rows[$target])) {
            [$rows[$index], $rows[$target]] = [$rows[$target], $rows[$index]];
            $this->data['semesters'][$semester] = $rows;
        }
    }

    public function addItem(string $field): void
    {
        if (in_array($field, ['skills', 'careers'], true)) {
            $this->data['program'][$field][] = '';
        }
    }

    public function removeItem(string $field, int $index): void
    {
        if (in_array($field, ['skills', 'careers'], true)) {
            unset($this->data['program'][$field][$index]);
            $this->data['program'][$field] = array_values($this->data['program'][$field]) ?: [''];
        }
    }

    protected function rules(bool $final): array
    {
        $req = $final ? 'required' : 'nullable';

        return [
            'respondent.name' => "$req|string|max:160",
            'respondent.role' => 'nullable|string|max:160',
            'respondent.email' => "$req|email|max:160",
            'respondent.phone' => 'nullable|string|max:40',
            'data.program.name' => "$req|string|max:255",
            'data.program.mention' => 'nullable|string|max:255',
            'data.program.diploma' => 'nullable|string|max:255',
            'data.program.summary' => 'nullable|string|max:3000',
            'data.program.skills.*' => 'nullable|string|max:255',
            'data.program.careers.*' => 'nullable|string|max:255',
            'data.semesters.*.*.unit_type' => 'nullable|in:majeure,mineure,decouverte,stage',
            'data.semesters.*.*.code' => 'nullable|string|max:30',
            'data.semesters.*.*.title' => 'nullable|string|max:255',
            'data.semesters.*.*.cm' => 'nullable|integer|min:0|max:600',
            'data.semesters.*.*.td' => 'nullable|integer|min:0|max:600',
            'data.semesters.*.*.tp' => 'nullable|integer|min:0|max:600',
            'data.semesters.*.*.credits' => 'nullable|integer|min:0|max:60',
            'data.remarks' => 'nullable|string|max:3000',
        ];
    }

    protected function messages(): array
    {
        return [
            'respondent.name.required' => 'Indiquez le nom de la personne qui remplit le formulaire.',
            'respondent.email.required' => 'Indiquez une adresse email pour vous recontacter.',
            'respondent.email.email' => 'Adresse email invalide.',
            'data.program.name.required' => 'Indiquez l\'intitulé de la formation.',
            'data.semesters.*.*.*.integer' => 'Nombre entier attendu.',
            'data.semesters.*.*.*.min' => 'Valeur négative impossible.',
            'data.semesters.*.*.*.max' => 'Valeur trop élevée.',
        ];
    }

    /** Lignes vides retirées, nombres convertis, listes nettoyées. */
    protected function cleanData(): array
    {
        $data = $this->data;
        foreach ([1, 2] as $s) {
            $data['semesters'][$s] = array_values(array_map(function ($c) {
                foreach (['cm', 'td', 'tp', 'credits'] as $n) {
                    $c[$n] = ($c[$n] ?? '') === '' || $c[$n] === null ? null : (int) $c[$n];
                }
                $c['code'] = trim((string) ($c['code'] ?? ''));
                $c['title'] = trim((string) ($c['title'] ?? ''));

                return $c;
            }, array_filter($data['semesters'][$s] ?? [], fn ($c) => filled(trim((string) ($c['title'] ?? ''))) || filled($c['credits'] ?? null))));
        }
        foreach (['skills', 'careers'] as $field) {
            $data['program'][$field] = array_values(array_filter(array_map('trim', (array) ($data['program'][$field] ?? []))));
        }

        return $data;
    }

    protected function store(string $status): ProgramRequest
    {
        $request = $this->request();
        abort_unless($request->isEditable(), 403);

        $key = 'program-request:' . $request->id;
        abort_if(RateLimiter::tooManyAttempts($key, 60), 429);
        RateLimiter::hit($key, 3600);

        $request->update([
            'data' => $this->cleanData(),
            'status' => $status,
            'respondent_name' => trim($this->respondent['name']) ?: null,
            'respondent_role' => trim($this->respondent['role']) ?: null,
            'respondent_email' => mb_strtolower(trim($this->respondent['email'])) ?: null,
            'respondent_phone' => trim($this->respondent['phone']) ?: null,
            'submitted_at' => $status === 'submitted' ? now() : $request->submitted_at,
        ]);

        return $request;
    }

    public function saveDraft(): void
    {
        $this->validate($this->rules(false));
        $this->store('draft');
        $this->savedAt = now()->format('H:i');
    }

    public function submit(): void
    {
        $this->validate($this->rules(true));

        $data = $this->cleanData();
        $missing = collect([1, 2])->filter(fn ($s) => empty($data['semesters'][$s]));
        if ($missing->isNotEmpty()) {
            $this->addError('semesters', 'Ajoutez au moins une unité d\'enseignement pour chaque semestre (' . $missing->map(fn ($s) => 'semestre ' . $s)->implode(', ') . ').');

            return;
        }
        foreach ([1, 2] as $s) {
            foreach ($data['semesters'][$s] as $i => $c) {
                if ($c['title'] === '') {
                    $this->addError("semesters", "Semestre $s, ligne " . ($i + 1) . ' : l\'intitulé de l\'UE est obligatoire.');

                    return;
                }
                if ($c['credits'] === null) {
                    $this->addError("semesters", "Semestre $s, « {$c['title']} » : indiquez le nombre de crédits.");

                    return;
                }
            }
        }
        if (! $this->confirm) {
            $this->addError('confirm', 'Cochez la case pour confirmer l\'envoi.');

            return;
        }

        $request = $this->store('submitted');

        try {
            $admins = User::where('is_admin', true)->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new ProgramRequestSubmittedNotification($request));
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function render()
    {
        $request = $this->request();
        $totals = [];
        foreach ([1, 2] as $s) {
            $rows = collect($this->data['semesters'][$s] ?? []);
            $totals[$s] = [
                'cm' => (int) $rows->sum(fn ($c) => (int) ($c['cm'] ?? 0)),
                'td' => (int) $rows->sum(fn ($c) => (int) ($c['td'] ?? 0)),
                'tp' => (int) $rows->sum(fn ($c) => (int) ($c['tp'] ?? 0)),
                'credits' => (int) $rows->sum(fn ($c) => (int) ($c['credits'] ?? 0)),
            ];
        }

        $types = ['majeure' => 'UE majeure', 'mineure' => 'UE mineure', 'decouverte' => 'UE de découverte', 'stage' => 'Stage / projet'];

        return view('livewire.program-request-page', [
            'request' => $request,
            'totals' => $totals,
            'types' => $types,
            'semesterNumbers' => $request->programSemesters(),
            'expected' => ProgramRequest::CREDITS_PER_SEMESTER,
        ]);
    }
}

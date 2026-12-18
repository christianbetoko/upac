<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Demande de programme de cours envoyée à une filière pour un niveau (L1, M1…).
 * La filière remplit le formulaire par un lien privé (token) ; l'administration valide puis importe dans le parcours.
 *
 * data = [
 *   'program' => ['name', 'mention', 'diploma', 'summary', 'skills' => [..], 'careers' => [..]],
 *   'semesters' => [1 => [['unit_type','code','title','cm','td','tp','credits'], ...], 2 => [...]],
 *   'remarks' => '...',
 * ]
 */
class ProgramRequest extends Model
{
    public const STATUSES = [
        'pending' => 'Envoyée',
        'draft' => 'En cours de saisie',
        'submitted' => 'Reçue — à vérifier',
        'validated' => 'Validée',
        'imported' => 'Importée sur le site',
    ];

    public const STATUS_COLORS = [
        'pending' => 'gray', 'draft' => 'info', 'submitted' => 'warning', 'validated' => 'success', 'imported' => 'success',
    ];

    /** Crédits attendus par semestre dans le système LMD. */
    public const CREDITS_PER_SEMESTER = 30;

    protected $fillable = [
        'department_id', 'level_id', 'program_id', 'status', 'due_date',
        'respondent_name', 'respondent_role', 'respondent_email', 'respondent_phone',
        'data', 'admin_note', 'opened_at', 'submitted_at', 'imported_at',
    ];

    protected $casts = [
        'data' => 'array',
        'due_date' => 'date',
        'opened_at' => 'datetime',
        'submitted_at' => 'datetime',
        'imported_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (ProgramRequest $request) {
            $request->token ??= Str::random(48);
        });
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function url(): string
    {
        return route('program-request', $this->token);
    }

    public function title(): string
    {
        return ($this->department?->name ?? 'Filière') . ' — ' . ($this->level?->name ?? 'Tous niveaux');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** La filière peut encore modifier ses réponses. */
    public function isEditable(): bool
    {
        return in_array($this->status, ['pending', 'draft'], true);
    }

    /** Cycle du niveau : licence, master ou doctorat (d'après le code L1, M2, D1…). */
    public function degree(): string
    {
        return match (strtoupper(substr((string) $this->level?->code, 0, 1))) {
            'M' => 'master',
            'D' => 'doctorat',
            default => 'licence',
        };
    }

    /** Année dans le cycle : L3 → 3, M1 → 1. */
    public function yearInCycle(): int
    {
        return max(1, (int) preg_replace('/\D/', '', (string) $this->level?->code) ?: 1);
    }

    /** Numéros de semestre dans le parcours : M1 → [1, 2], M2 → [3, 4], L3 → [5, 6]. */
    public function programSemesters(): array
    {
        $first = ($this->yearInCycle() - 1) * 2 + 1;

        return [1 => $first, 2 => $first + 1];
    }

    /** Lignes d'UE saisies pour un semestre de l'année (1 ou 2). */
    public function coursesOf(int $semester): Collection
    {
        return collect(data_get($this->data, "semesters.$semester", []))->filter(fn ($c) => filled($c['title'] ?? null))->values();
    }

    public function totalsOf(int $semester): array
    {
        $courses = $this->coursesOf($semester);

        return [
            'count' => $courses->count(),
            'cm' => (int) $courses->sum(fn ($c) => (int) ($c['cm'] ?? 0)),
            'td' => (int) $courses->sum(fn ($c) => (int) ($c['td'] ?? 0)),
            'tp' => (int) $courses->sum(fn ($c) => (int) ($c['tp'] ?? 0)),
            'credits' => (int) $courses->sum(fn ($c) => (int) ($c['credits'] ?? 0)),
        ];
    }

    /** Pré-remplissage à partir du parcours existant, pour que la filière n'ait qu'à corriger. */
    public function initialData(): array
    {
        $program = $this->program;
        $semesters = [1 => [], 2 => []];

        if ($program) {
            foreach ($this->programSemesters() as $local => $global) {
                $semesters[$local] = $program->courses->where('semester', $global)->map(fn (ProgramCourse $c) => [
                    'unit_type' => $c->unit_type ?: 'majeure',
                    'code' => $c->code,
                    'title' => $c->title,
                    'cm' => $c->cm_hours,
                    'td' => $c->td_hours,
                    'tp' => $c->tp_hours,
                    'credits' => $c->credits,
                ])->values()->all();
            }
        }

        return [
            'program' => [
                'name' => $program?->name,
                'mention' => $program?->mention,
                'diploma' => $program?->diploma,
                'summary' => $program ? strip_tags((string) $program->summary) : null,
                'skills' => $program?->listOf('skills')->all() ?: [],
                'careers' => $program?->listOf('careers')->all() ?: [],
            ],
            'semesters' => $semesters,
            'remarks' => null,
        ];
    }

    /**
     * Importe les UE reçues dans le parcours : remplace uniquement les cours des deux semestres de ce niveau.
     * Les compétences et métiers ne sont repris que si la filière en a fourni.
     */
    public function importIntoProgram(): int
    {
        $program = $this->program;
        if (! $program) {
            throw new \RuntimeException('Choisissez d\'abord le parcours à mettre à jour.');
        }

        return DB::transaction(function () use ($program) {
            $count = 0;
            foreach ($this->programSemesters() as $local => $global) {
                $courses = $this->coursesOf($local);
                if ($courses->isEmpty()) {
                    continue;
                }
                $program->courses()->where('semester', $global)->delete();
                foreach ($courses as $i => $c) {
                    $program->courses()->create([
                        'semester' => $global,
                        'unit_type' => $c['unit_type'] ?? null,
                        'code' => $c['code'] ?? null,
                        'title' => $c['title'],
                        'cm_hours' => (int) ($c['cm'] ?? 0),
                        'td_hours' => (int) ($c['td'] ?? 0),
                        'tp_hours' => (int) ($c['tp'] ?? 0),
                        'credits' => (int) ($c['credits'] ?? 0),
                        'sort' => $i + 1,
                    ]);
                    $count++;
                }
            }

            $info = (array) data_get($this->data, 'program', []);
            $updates = [];
            foreach (['skills', 'careers'] as $field) {
                $items = array_values(array_filter(array_map('trim', (array) ($info[$field] ?? []))));
                if ($items) {
                    $updates[$field] = $items;
                }
            }
            foreach (['mention', 'diploma'] as $field) {
                if (filled($info[$field] ?? null)) {
                    $updates[$field] = $info[$field];
                }
            }
            if ($updates) {
                $program->update($updates);
            }

            $this->update(['status' => 'imported', 'imported_at' => now()]);

            return $count;
        });
    }
}

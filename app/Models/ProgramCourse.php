<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Unité d'enseignement (UE) ou élément constitutif (EC) d'un parcours.
 */
class ProgramCourse extends Model
{
    public const UNIT_TYPES = [
        'majeure' => 'UE majeures',
        'mineure' => 'UE mineures',
        'decouverte' => 'UE de découverte',
        'stage' => 'Stages & projets',
    ];

    protected $fillable = [
        'program_id', 'semester', 'unit_type', 'code', 'group_title', 'title', 'description',
        'cm_hours', 'td_hours', 'tp_hours', 'credits', 'sort',
    ];

    protected $casts = [
        'semester' => 'integer',
        'cm_hours' => 'integer',
        'td_hours' => 'integer',
        'tp_hours' => 'integer',
        'credits' => 'integer',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function totalHours(): int
    {
        return $this->cm_hours + $this->td_hours + $this->tp_hours;
    }

    public function unitTypeLabel(): ?string
    {
        return $this->unit_type ? (self::UNIT_TYPES[$this->unit_type] ?? $this->unit_type) : null;
    }
}

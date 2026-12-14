<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'faculty_id', 'icon', 'image', 'slug', 'description', 'status',
        // Contenu de la page publique de la filière
        'tagline', 'content', 'key_figures', 'highlights', 'partners', 'admission_steps',
        'contact_phone', 'contact_email', 'location', 'meta_description', 'sort',
    ];

    protected $casts = [
        'status' => 'boolean',
        'key_figures' => 'array',
        'highlights' => 'array',
        'partners' => 'array',
        'admission_steps' => 'array',
    ];

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }

    public function programs(): HasMany
    {
        return $this->hasMany(Program::class)->orderBy('sort')->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', true);
    }

    public function coverUrl(): string
    {
        return $this->image ? asset('storage/' . $this->image) : asset('assets/upacvue.jpg');
    }
}

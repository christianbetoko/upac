<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Ressource de marque téléchargeable (logo, charte graphique, modèle de document...). */
class BrandAsset extends Model
{
    public const CATEGORIES = [
        'logo' => 'Logos',
        'charte' => 'Charte graphique',
        'modele' => 'Modèles de documents',
        'presentation' => 'Présentations',
        'photo' => 'Photos officielles',
        'autre' => 'Autres ressources',
    ];

    protected $fillable = [
        'title', 'description', 'category', 'file', 'file_name', 'preview', 'preview_background',
        'sort_order', 'is_active', 'downloads_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'downloads_count' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function extension(): string
    {
        return strtolower(pathinfo((string) $this->file, PATHINFO_EXTENSION));
    }

    public function isImage(): bool
    {
        return in_array($this->extension(), ['png', 'jpg', 'jpeg', 'webp', 'svg', 'gif'], true);
    }

    /** Aperçu : image dédiée, sinon le fichier lui-même s'il s'agit d'une image. */
    public function previewUrl(): ?string
    {
        $path = $this->preview ?: ($this->isImage() ? $this->file : null);

        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    }

    public function fileSize(): ?string
    {
        try {
            $bytes = Storage::disk('public')->size($this->file);
        } catch (\Throwable) {
            return null;
        }

        $units = ['o', 'Ko', 'Mo', 'Go'];
        $i = 0;
        while ($bytes >= 1024 && $i < 3) {
            $bytes /= 1024;
            $i++;
        }

        return str_replace('.', ',', (string) round($bytes, $i ? 1 : 0)) . ' ' . $units[$i];
    }

    public function downloadName(): string
    {
        return $this->file_name ?: 'upac-' . Str::slug($this->title) . '.' . $this->extension();
    }
}

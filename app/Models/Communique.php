<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Communique extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'reference',
        'category',
        'summary',
        'content',
        'document',
        'document_name',
        'signatory',
        'published_at',
        'is_pinned',
        'status',
        'views_count',
        'downloads_count',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_pinned' => 'boolean',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
    ];

    public const CATEGORIES = [
        'academique' => 'Académique',
        'administratif' => 'Administratif',
        'admissions' => 'Admissions & Inscriptions',
        'examens' => 'Examens & Délibérations',
        'vie_etudiante' => 'Vie étudiante',
        'autre' => 'Autre',
    ];

    public const STATUSES = [
        'draft' => 'Brouillon',
        'published' => 'Publié',
        'archived' => 'Archivé',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Publiés et dont la date de publication est atteinte. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')->whereDate('published_at', '<=', today());
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_pinned')->orderByDesc('published_at')->orderByDesc('id');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function hasDocument(): bool
    {
        return ! empty($this->document);
    }

    public function documentExtension(): ?string
    {
        return $this->document ? strtolower(pathinfo($this->document, PATHINFO_EXTENSION)) : null;
    }

    public function isPdf(): bool
    {
        return $this->documentExtension() === 'pdf';
    }

    public function isImage(): bool
    {
        return in_array($this->documentExtension(), ['jpg', 'jpeg', 'png', 'webp'], true);
    }

    public function documentUrl(): ?string
    {
        return $this->document ? asset('storage/' . $this->document) : null;
    }

    /** Nom proposé au téléchargement : nom d'origine, sinon dérivé du titre. */
    public function downloadName(): string
    {
        if ($this->document_name) {
            return $this->document_name;
        }

        return 'communique-' . Str::slug($this->title) . '.' . ($this->documentExtension() ?? 'pdf');
    }

    /** Texte court pour les listes et les balises meta. */
    public function excerpt(int $limit = 180): string
    {
        $text = $this->summary ?: strip_tags((string) $this->content);

        return Str::limit(trim(preg_replace('/\s+/', ' ', $text)), $limit);
    }
}

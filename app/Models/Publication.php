<?php

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Publication scientifique ou revue de l'université (PDF téléversé et/ou lien externe). */
class Publication extends Model
{
    use HasFactory, Publishable;

    public const TYPES = [
        'article' => 'Article scientifique',
        'revue' => 'Numéro de revue',
        'ouvrage' => 'Ouvrage',
        'chapitre' => "Chapitre d'ouvrage",
        'actes' => 'Actes de colloque',
        'rapport' => "Rapport d'étude",
        'these' => 'Thèse & mémoire',
    ];

    public const TYPE_ICONS = [
        'article' => 'ri-article-line',
        'revue' => 'ri-book-open-line',
        'ouvrage' => 'ri-book-2-line',
        'chapitre' => 'ri-bookmark-3-line',
        'actes' => 'ri-presentation-line',
        'rapport' => 'ri-file-chart-line',
        'these' => 'ri-graduation-cap-line',
    ];

    protected $fillable = [
        'user_id', 'department_id', 'title', 'slug', 'type', 'description', 'image', 'file', 'file_name',
        'external_url', 'author', 'journal', 'volume', 'issue', 'pages', 'doi', 'isbn', 'keywords',
        'published_at', 'is_featured', 'status', 'views_count', 'downloads_count',
    ];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? ucfirst((string) $this->type);
    }

    public function typeIcon(): string
    {
        return self::TYPE_ICONS[$this->type] ?? 'ri-article-line';
    }

    public function coverUrl(): ?string
    {
        return $this->storageUrl($this->image);
    }

    public function hasFile(): bool
    {
        return ! empty($this->file);
    }

    public function isPdf(): bool
    {
        return strtolower(pathinfo((string) $this->file, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function fileUrl(): ?string
    {
        return $this->storageUrl($this->file);
    }

    /** Taille du fichier, ex. « 2,4 Mo » (null si introuvable). */
    public function fileSize(): ?string
    {
        if (! $this->hasFile()) {
            return null;
        }
        try {
            $bytes = Storage::disk('public')->size($this->file);
        } catch (\Throwable) {
            return null;
        }

        return $bytes >= 1048576
            ? number_format($bytes / 1048576, 1, ',', ' ') . ' Mo'
            : max(1, (int) round($bytes / 1024)) . ' Ko';
    }

    /** Données pour la fenêtre de lecture de la liste. */
    public function readerPayload(): array
    {
        return [
            'id' => $this->id,
            'src' => $this->fileUrl(),
            'download' => route('media.publication.download', $this->slug),
            'page' => route('media.publication', $this->slug),
            'title' => $this->title,
            'meta' => trim($this->typeLabel() . ' · ' . $this->published_at?->format('Y') . ($this->author ? ' · ' . $this->author : '')),
            'file' => $this->downloadName(),
        ];
    }

    public function downloadName(): string
    {
        return $this->file_name ?: 'publication-' . Str::slug(Str::limit($this->title, 80, '')) . '.' . (pathinfo((string) $this->file, PATHINFO_EXTENSION) ?: 'pdf');
    }

    public function doiUrl(): ?string
    {
        if (! $this->doi) {
            return null;
        }

        return str_starts_with($this->doi, 'http') ? $this->doi : 'https://doi.org/' . ltrim($this->doi, '/');
    }

    /** @return string[] */
    public function keywordList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,;]/', (string) $this->keywords))));
    }

    /** Référence prête à citer (style APA simplifié). */
    public function citation(): string
    {
        $parts = [];
        $parts[] = trim(($this->author ?: 'Université Panafricaine du Congo') . ' (' . ($this->published_at?->format('Y') ?? 's. d.') . ').');
        $parts[] = rtrim($this->title, '.') . '.';

        if ($this->journal) {
            $source = $this->journal;
            if ($this->volume) {
                $source .= ', ' . $this->volume . ($this->issue ? '(' . $this->issue . ')' : '');
            } elseif ($this->issue) {
                $source .= ', n° ' . $this->issue;
            }
            if ($this->pages) {
                $source .= ', ' . $this->pages;
            }
            $parts[] = $source . '.';
        }

        if ($this->isbn) {
            $parts[] = 'ISBN ' . $this->isbn . '.';
        }

        if ($url = $this->doiUrl()) {
            $parts[] = $url;
        }

        return implode(' ', $parts);
    }

    public function excerpt(int $limit = 220): string
    {
        return Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $this->description))), $limit);
    }
}

<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Document joint (colonnes `document` et `document_name`) stocké sur le disque public,
 * lisible en ligne (PDF ou image) et téléchargeable.
 */
trait HasDocument
{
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

    /** Lisible directement dans la page (PDF ou image). */
    public function isReadableOnline(): bool
    {
        return $this->isPdf() || $this->isImage();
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

        return $this->documentFilePrefix() . '-' . Str::slug($this->title) . '.' . ($this->documentExtension() ?? 'pdf');
    }

    protected function documentFilePrefix(): string
    {
        return 'document';
    }
}

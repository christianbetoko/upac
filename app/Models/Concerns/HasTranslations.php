<?php

namespace App\Models\Concerns;

use App\Support\Locale;

/**
 * Version anglaise d'un contenu : colonne JSON « translations » = ['en' => ['champ' => valeur]].
 * tr('champ') renvoie la traduction de la langue affichée si elle existe, sinon le texte français.
 */
trait HasTranslations
{
    public function initializeHasTranslations(): void
    {
        $this->mergeCasts(['translations' => 'array']);
        if (! in_array('translations', $this->fillable, true) && $this->fillable !== []) {
            $this->fillable[] = 'translations';
        }
    }

    public function tr(string $field, mixed $default = null): mixed
    {
        $value = $this->getAttribute($field);
        $locale = Locale::current();

        if ($locale !== Locale::DEFAULT) {
            $translated = data_get($this->translations, $locale . '.' . $field);
            if (filled($translated)) {
                return $translated;
            }
        }

        return $value ?? $default;
    }
}

<?php

namespace App\Filament\Support;

use Filament\Forms;
use Filament\Schemas\Components\Section;

/**
 * Section « Version anglaise » des formulaires : champs enregistrés dans translations.en.*.
 * Un champ laissé vide affiche le texte français sur la version anglaise du site.
 */
class EnglishFields
{
    /**
     * @param  array<string, array{0: string, 1: string}>  $fields  champ => [libellé, type : text | textarea | rich]
     */
    public static function section(array $fields, bool $collapsed = true): Section
    {
        return Section::make('Version anglaise (English)')
            ->description('Texte affiché sur la version anglaise du site (/en). Laissez un champ vide pour afficher le texte français.')
            ->icon('heroicon-o-language')
            ->collapsible()->collapsed($collapsed)
            ->schema(static::fields($fields));
    }

    public static function fields(array $fields): array
    {
        return collect($fields)->map(function (array $def, string $name) {
            [$label, $type] = $def + [1 => 'text'];
            $path = 'translations.en.' . $name;

            return match ($type) {
                'rich' => Forms\Components\RichEditor::make($path)->label($label),
                'textarea' => Forms\Components\Textarea::make($path)->label($label)->rows(3),
                default => Forms\Components\TextInput::make($path)->label($label)->maxLength(255),
            };
        })->values()->all();
    }
}

<?php

namespace App\Filament\Support;

use App\Models\LookupOption;
use App\Support\Lookups;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Filters\SelectFilter;

/**
 * Champs du backoffice branchés sur les listes de référence (menu « Listes de référence ») :
 * aucune option écrite dans le code, et un bouton « + » pour en créer une sans quitter le formulaire.
 */
class LookupField
{
    public static function select(string $name, string $list): Select
    {
        $select = Select::make($name)
            ->options(fn ($state) => LookupOption::options($list, is_array($state) ? $state : (string) $state))
            ->native(false)
            ->searchable();

        if (Lookups::isExtensible($list)) {
            $select
                ->createOptionForm([
                    TextInput::make('label')
                        ->label('Libellé de la nouvelle option')
                        ->required()
                        ->maxLength(120),
                ])
                ->createOptionModalHeading('Nouvelle option : ' . Lookups::label($list))
                ->createOptionUsing(function (array $data) use ($list): string {
                    $existing = LookupOption::where('list', $list)->whereRaw('LOWER(label) = ?', [mb_strtolower(trim($data['label']))])->first();
                    if ($existing) {
                        $existing->update(['is_active' => true]);

                        return $existing->value;
                    }

                    return LookupOption::create(['list' => $list, 'label' => trim($data['label'])])->value;
                });
        }

        return $select;
    }

    public static function filter(string $name, string $list): SelectFilter
    {
        return SelectFilter::make($name)->options(fn () => LookupOption::options($list));
    }

    /** Pour formatStateUsing des colonnes : affiche le libellé d'une valeur. */
    public static function labelFor(string $list): \Closure
    {
        return fn (?string $state) => LookupOption::label($list, $state, $state);
    }
}

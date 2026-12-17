<?php

namespace App\Filament\Resources\MenuItems\RelationManagers;

use App\Filament\Resources\MenuItems\MenuItemResource;
use App\Models\MenuItem;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/** Sous-éléments : colonnes d'une rubrique, ou liens d'une colonne (3 niveaux au plus). */
class ChildrenRelationManager extends RelationManager
{
    protected static string $relationship = 'children';

    public static function canViewForRecord(Model $ownerRecord, string $pageClass): bool
    {
        return $ownerRecord instanceof MenuItem && $ownerRecord->depth() < 3 && $ownerRecord->type !== 'departments';
    }

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return $ownerRecord->parent_id === null ? 'Colonnes et liens de la rubrique' : 'Liens de la colonne';
    }

    public function form(Schema $schema): Schema
    {
        return $schema->components(MenuItemResource::fields(isRoot: false));
    }

    public function table(Table $table): Table
    {
        $isRoot = $this->getOwnerRecord()->parent_id === null;

        return MenuItemResource::menuTable($table)
            ->description($isRoot
                ? 'Un sous-élément qui a lui-même des liens devient une colonne du méga-menu. Sinon la rubrique s\'affiche en menu déroulant.'
                : null)
            ->headerActions([
                CreateAction::make()->label($isRoot ? 'Ajouter une colonne ou un lien' : 'Ajouter un lien'),
            ])
            ->pushRecordActions([EditAction::make()->label('Modifier')]);
    }
}

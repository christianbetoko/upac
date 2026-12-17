<?php

namespace App\Filament\Resources\MenuItems\Pages;

use App\Filament\Resources\MenuItems\MenuItemResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMenuItem extends EditRecord
{
    protected static string $resource = MenuItemResource::class;

    public function getBreadcrumbs(): array
    {
        $crumbs = [MenuItemResource::getUrl() => 'Menu du site'];
        $chain = [];
        $parent = $this->getRecord()->parent;
        while ($parent) {
            array_unshift($chain, $parent);
            $parent = $parent->parent;
        }
        foreach ($chain as $item) {
            $crumbs[MenuItemResource::getUrl('edit', ['record' => $item])] = $item->label;
        }
        $crumbs[] = $this->getRecord()->label;

        return $crumbs;
    }

    protected function getHeaderActions(): array
    {
        $parent = $this->getRecord()->parent;

        return [
            Action::make('up')->label($parent ? 'Retour à « ' . $parent->label . ' »' : 'Retour au menu')
                ->icon('heroicon-o-arrow-uturn-left')->color('gray')
                ->url($parent ? MenuItemResource::getUrl('edit', ['record' => $parent]) : MenuItemResource::getUrl()),
            DeleteAction::make()
                ->successRedirectUrl($parent ? MenuItemResource::getUrl('edit', ['record' => $parent]) : MenuItemResource::getUrl()),
        ];
    }
}
